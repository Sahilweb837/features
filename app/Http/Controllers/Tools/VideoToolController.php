<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessVideoJob;
use App\Models\PlatformOAuthToken;
use App\Models\SystemSetting;
use App\Models\VideoProcessingJob;
use App\Services\ToolTelemetryService;
use App\Services\Video\FfmpegProcessingService;
use App\Services\Video\InstagramGraphService;
use App\Services\Video\UrlValidatorService;
use App\Services\Video\YouTubeDataService;
use App\Services\Video\YtDlpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class VideoToolController extends Controller
{
    public function showYouTube(Request $request, YouTubeDataService $yt, FfmpegProcessingService $ffmpeg): View
    {
        $maxMb = (int) SystemSetting::getValue('video_max_upload_mb', config('video_tools.max_upload_mb', 100));
        $history = $this->recentJobsQuery($request, 'youtube')->limit(10)->get();

        return view('tools.video.youtube', [
            'maxMb' => $maxMb,
            'ytConfigured' => $yt->isConfigured(),
            'ffmpegAvailable' => $ffmpeg->isAvailable(),
            'history' => $history,
        ]);
    }

    public function showDownloader(Request $request, FfmpegProcessingService $ffmpeg, YtDlpService $ytDlp): View
    {
        $maxMb = (int) SystemSetting::getValue('video_max_upload_mb', config('video_tools.max_upload_mb', 100));
        $history = $this->recentJobsQuery($request, 'downloader')->limit(10)->get();

        return view('tools.video.downloader', [
            'maxMb' => $maxMb,
            'ffmpegAvailable' => $ffmpeg->isAvailable(),
            'ytDlpAvailable' => $ytDlp->isAvailable(),
            'history' => $history,
        ]);
    }

    public function inspectPermittedUrl(Request $request, YtDlpService $ytDlp): JsonResponse
    {
        if ($limited = $this->enforceVideoRateLimit($request, 'ytdlp-inspect')) {
            return $limited;
        }

        $data = $request->validate([
            'url' => ['required', 'string', 'max:500'],
        ]);

        try {
            $meta = $ytDlp->inspectMetadata($data['url']);
            return response()->json(['ok' => true, 'metadata' => $meta]);
        } catch (Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function queuePermittedDownload(
        Request $request,
        YtDlpService $ytDlp,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        if ($limited = $this->enforceVideoRateLimit($request, 'ytdlp-queue')) {
            return $limited;
        }

        $allowedRes = implode(',', array_keys(config('video_tools.allowed_resolutions', ['original' => null, '1080p' => 1080, '720p' => 720, '480p' => 480, '360p' => 360])));
        $data = $request->validate([
            'url' => ['required', 'string', 'max:500'],
            'output_format' => ['required', 'in:mp4,mp3'],
            'resolution' => ['required', "in:{$allowedRes}"],
            'authorized_confirmed' => ['required', 'accepted'],
        ], [
            'authorized_confirmed.accepted' => 'You must confirm that you own or have explicit permission to download this media.',
        ]);

        if (! $ytDlp->isAvailable()) {
            return response()->json([
                'ok' => false,
                'message' => 'yt-dlp is not installed or configured on this server (YTDLP_BINARY).',
            ], 503);
        }

        try {
            $safeUrl = $ytDlp->validatePublicMediaUrl($data['url']);
            $job = VideoProcessingJob::create([
                'uuid' => (string) Str::uuid(),
                'user_id' => $request->user()?->id,
                'session_id' => $request->session()->getId(),
                'platform' => 'downloader',
                'action' => 'ytdlp_download',
                'source_url' => $safeUrl,
                'original_filename' => 'permitted-media-' . now()->format('His'),
                'output_format' => $data['output_format'],
                'resolution' => $data['output_format'] === 'mp3' ? 'original' : $data['resolution'],
                'status' => 'queued',
                'progress' => 10,
                'expires_at' => now()->addMinutes((int) config('video_tools.temp_ttl_minutes', 60)),
                'ip_address' => $request->ip(),
            ]);

            $this->dispatchVideoJob($job->id);
            $telemetry->record($request, 'video-audio-downloader', 90, 'success', ['format' => $job->output_format]);

            return response()->json(['ok' => true, 'job' => $this->formatJobResponse($job)], 202);
        } catch (Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function showInstagram(Request $request, InstagramGraphService $ig, FfmpegProcessingService $ffmpeg): View
    {
        $maxMb = (int) SystemSetting::getValue('video_max_upload_mb', config('video_tools.max_upload_mb', 100));
        $token = $this->currentInstagramToken($request);
        $history = $this->recentJobsQuery($request, 'instagram')->limit(10)->get();

        return view('tools.video.instagram', [
            'maxMb' => $maxMb,
            'igConfigured' => $ig->isConfigured(),
            'ffmpegAvailable' => $ffmpeg->isAvailable(),
            'connectedAccount' => $token && ! $token->isExpired() ? [
                'username' => $token->username,
                'account_id' => $token->account_id,
                'expires_at' => $token->expires_at?->diffForHumans(),
            ] : null,
            'history' => $history,
        ]);
    }

    public function fetchYouTubeMetadata(
        Request $request,
        UrlValidatorService $validator,
        YouTubeDataService $yt,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        if ($limited = $this->enforceVideoRateLimit($request, 'yt-meta')) {
            return $limited;
        }

        $data = $request->validate([
            'url' => ['required', 'string', 'max:500'],
        ]);

        try {
            $parsed = $validator->validateYouTubeUrl($data['url']);
            $meta = $yt->fetchMetadata($parsed['video_id']);

            $job = VideoProcessingJob::create([
                'uuid' => (string) Str::uuid(),
                'user_id' => $request->user()?->id,
                'session_id' => $request->session()->getId(),
                'platform' => 'youtube',
                'action' => 'metadata',
                'source_url' => $parsed['canonical_url'],
                'external_media_id' => $parsed['video_id'],
                'status' => 'completed',
                'progress' => 100,
                'metadata_json' => $meta,
                'ip_address' => $request->ip(),
            ]);

            $telemetry->record($request, 'youtube-video-tool', 120, 'success', ['video_id' => $parsed['video_id']]);

            return response()->json([
                'ok' => true,
                'job_uuid' => $job->uuid,
                'metadata' => $meta,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function instagramOAuthRedirect(Request $request, InstagramGraphService $ig): RedirectResponse
    {
        try {
            $state = Str::random(40);
            $request->session()->put('ig_oauth_state', $state);
            $redirectUri = config('services.instagram.redirect_uri') ?: route('tools.video.instagram.callback');

            return redirect()->away($ig->getAuthorizationUrl($state, $redirectUri));
        } catch (Throwable $e) {
            return redirect()->route('tools.video.instagram')->withErrors(['instagram' => $e->getMessage()]);
        }
    }

    public function instagramOAuthCallback(Request $request, InstagramGraphService $ig): RedirectResponse
    {
        $expectedState = (string) $request->session()->pull('ig_oauth_state', '');
        if ($expectedState === '' || ! hash_equals($expectedState, (string) $request->query('state', ''))) {
            return redirect()->route('tools.video.instagram')->withErrors(['instagram' => 'Invalid OAuth state. Please try connecting again.']);
        }

        if ($request->filled('error')) {
            return redirect()->route('tools.video.instagram')->withErrors(['instagram' => 'Instagram authorization was cancelled or denied.']);
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('tools.video.instagram')->withErrors(['instagram' => 'Missing OAuth authorization code.']);
        }

        try {
            $redirectUri = config('services.instagram.redirect_uri') ?: route('tools.video.instagram.callback');
            $tokenData = $ig->exchangeCodeForToken($code, $redirectUri);

            PlatformOAuthToken::updateOrCreate(
                [
                    'user_id' => $request->user()?->id,
                    'session_id' => $request->user() ? null : $request->session()->getId(),
                    'platform' => 'instagram',
                ],
                [
                    'account_id' => $tokenData['account_id'],
                    'username' => $tokenData['username'],
                    'access_token' => $tokenData['access_token'],
                    'scopes' => $tokenData['scopes'],
                    'expires_at' => $tokenData['expires_in'] ? now()->addSeconds($tokenData['expires_in']) : now()->addDays(59),
                ]
            );

            return redirect()->route('tools.video.instagram')->with('status', 'Connected Instagram Professional account' . ($tokenData['username'] ? ' @' . $tokenData['username'] : '') . '.');
        } catch (Throwable $e) {
            return redirect()->route('tools.video.instagram')->withErrors(['instagram' => $e->getMessage()]);
        }
    }

    public function instagramDisconnect(Request $request): RedirectResponse
    {
        if ($token = $this->currentInstagramToken($request)) {
            $token->delete();
        }

        return redirect()->route('tools.video.instagram')->with('status', 'Disconnected Instagram Graph API session.');
    }

    public function fetchInstagramMedia(
        Request $request,
        UrlValidatorService $validator,
        InstagramGraphService $ig,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        if ($limited = $this->enforceVideoRateLimit($request, 'ig-media')) {
            return $limited;
        }

        $data = $request->validate([
            'url' => ['required', 'string', 'max:500'],
            'queue_download' => ['nullable', 'boolean'],
        ]);

        try {
            $parsed = $validator->validateInstagramUrl($data['url']);
            $token = $this->currentInstagramToken($request);

            if (! $token || $token->isExpired()) {
                return response()->json([
                    'ok' => false,
                    'requires_oauth' => true,
                    'parsed' => $parsed,
                    'message' => 'Connect your Instagram Professional account via Meta Graph OAuth to inspect and download authorized media.',
                ], 403);
            }

            $media = $ig->fetchAuthorizedMediaByShortcode($token, $parsed['shortcode']);
            $publicMedia = collect($media)->except('authorized_media_url')->all();

            $job = VideoProcessingJob::create([
                'uuid' => (string) Str::uuid(),
                'user_id' => $request->user()?->id,
                'session_id' => $request->session()->getId(),
                'platform' => 'instagram',
                'action' => ($request->boolean('queue_download') && $media['authorized_download_available'])
                    ? 'authorized_download'
                    : 'metadata',
                'source_url' => $parsed['canonical_url'],
                'external_media_id' => $media['media_id'] ?? $parsed['shortcode'],
                'original_filename' => 'instagram-' . $parsed['shortcode'] . '.mp4',
                'output_format' => 'mp4',
                'status' => ($request->boolean('queue_download') && $media['authorized_download_available'])
                    ? 'queued'
                    : 'completed',
                'progress' => ($request->boolean('queue_download') && $media['authorized_download_available']) ? 5 : 100,
                'metadata_json' => $media,
                'ip_address' => $request->ip(),
            ]);

            if ($job->action === 'authorized_download') {
                $this->dispatchVideoJob($job->id);
            }

            $telemetry->record($request, 'instagram-video-tool', 150, 'success', ['shortcode' => $parsed['shortcode']]);

            return response()->json([
                'ok' => true,
                'job_uuid' => $job->uuid,
                'status' => $job->status,
                'media' => $publicMedia,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function uploadAndProcess(
        Request $request,
        FfmpegProcessingService $ffmpeg,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        if ($limited = $this->enforceVideoRateLimit($request, 'video-upload')) {
            return $limited;
        }

        $maxMb = (int) SystemSetting::getValue('video_max_upload_mb', config('video_tools.max_upload_mb', 100));
        $maxKb = $maxMb * 1024;
        $allowedExts = implode(',', config('video_tools.allowed_extensions', ['mp4', 'mov', 'webm', 'mkv', 'avi', 'm4v']));
        $allowedRes = implode(',', array_keys(config('video_tools.allowed_resolutions', ['original' => null, '1080p' => 1080, '720p' => 720, '480p' => 480, '360p' => 360])));

        $data = $request->validate([
            'video' => ['required', 'file', "max:{$maxKb}", "mimes:{$allowedExts}"],
            'output_format' => ['required', 'in:mp4,mp3,compress'],
            'resolution' => ['required', "in:{$allowedRes}"],
            'platform' => ['nullable', 'in:youtube,instagram,upload'],
        ]);

        if (! $ffmpeg->isAvailable()) {
            return response()->json([
                'ok' => false,
                'message' => 'FFmpeg is not installed or configured on this server (FFMPEG_BINARY). Please configure FFmpeg in the environment to process uploaded videos.',
            ], 503);
        }

        $file = $request->file('video');
        $uuid = (string) Str::uuid();
        $dir = trim((string) config('video_tools.storage_dir', 'private/video-tools'), '/');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'mp4');
        $inputRel = $file->storeAs($dir, "in_{$uuid}.{$ext}", config('video_tools.storage_disk', 'local'));

        $isCompress = $data['output_format'] === 'compress';
        $isMp3 = $data['output_format'] === 'mp3';

        $job = VideoProcessingJob::create([
            'uuid' => $uuid,
            'user_id' => $request->user()?->id,
            'session_id' => $request->session()->getId(),
            'platform' => $data['platform'] ?? 'upload',
            'action' => $isMp3 ? 'extract_mp3' : ($isCompress ? 'compress_video' : 'convert_mp4'),
            'original_filename' => mb_substr($file->getClientOriginalName(), 0, 200),
            'input_path' => $inputRel,
            'output_format' => $isMp3 ? 'mp3' : 'mp4',
            'resolution' => $isMp3 ? 'original' : $data['resolution'],
            'file_size_bytes' => (int) $file->getSize(),
            'status' => 'queued',
            'progress' => 5,
            'expires_at' => now()->addMinutes((int) config('video_tools.temp_ttl_minutes', 60)),
            'ip_address' => $request->ip(),
        ]);

        $this->dispatchVideoJob($job->id);

        $telemetry->record($request, ($data['platform'] ?? 'youtube') === 'instagram' ? 'instagram-video-tool' : 'youtube-video-tool', 80, 'success', [
            'action' => $job->action,
            'format' => $job->output_format,
        ]);

        return response()->json([
            'ok' => true,
            'job' => $this->formatJobResponse($job),
        ], 202);
    }

    public function jobStatus(Request $request, string $uuid): JsonResponse
    {
        $job = $this->findOwnedJob($request, $uuid);
        abort_if(! $job, 404);

        return response()->json([
            'ok' => true,
            'job' => $this->formatJobResponse($job),
        ]);
    }

    public function download(Request $request, string $uuid): StreamedResponse
    {
        $job = $this->findOwnedJob($request, $uuid);
        abort_if(! $job || ! $job->hasDownloadableFile(), 404, 'Authorized output file is not available or has expired.');

        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        $base = pathinfo($job->original_filename ?: 'toolswallet-video', PATHINFO_FILENAME);
        $safeBase = Str::slug($base) ?: 'toolswallet-video';
        $ext = $job->output_format === 'mp3' ? 'mp3' : 'mp4';
        $mime = $ext === 'mp3' ? 'audio/mpeg' : 'video/mp4';

        return $disk->download($job->output_path, "{$safeBase}.{$ext}", [
            'Content-Type' => $mime,
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function youtubeThumbnail(Request $request)
    {
        $videoId = (string) $request->query('id', '');
        abort_if(! preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId), 422, 'Invalid YouTube video ID.');

        $res = Http::timeout(10)->get("https://i.ytimg.com/vi/{$videoId}/maxresdefault.jpg");
        if (! $res->successful()) {
            $res = Http::timeout(10)->get("https://i.ytimg.com/vi/{$videoId}/hqdefault.jpg");
        }
        abort_if(! $res->successful(), 404, 'Thumbnail not available.');

        return response($res->body(), 200, [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => "attachment; filename=\"youtube-{$videoId}.jpg\"",
            'Cache-Control' => 'no-store',
        ]);
    }

    private function dispatchVideoJob(int $jobId): void
    {
        $mode = config('video_tools.queue_mode', 'after_response');
        if ($mode === 'queue') {
            ProcessVideoJob::dispatch($jobId);
        } elseif ($mode === 'sync') {
            ProcessVideoJob::dispatchSync($jobId);
        } else {
            ProcessVideoJob::dispatchAfterResponse($jobId);
        }
    }

    public function thumbnail(Request $request, string $uuid): StreamedResponse
    {
        $job = $this->findOwnedJob($request, $uuid);
        $thumbRel = $job?->metadata_json['thumbnail_path'] ?? null;
        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        abort_if(! $job || ! is_string($thumbRel) || ! $disk->exists($thumbRel), 404);

        return $disk->response($thumbRel, null, ['Content-Type' => 'image/jpeg']);
    }

    public function history(Request $request): JsonResponse
    {
        $platform = $request->query('platform');
        $jobs = $this->recentJobsQuery($request, is_string($platform) ? $platform : null)
            ->limit(15)
            ->get()
            ->map(fn (VideoProcessingJob $job) => $this->formatJobResponse($job));

        return response()->json(['ok' => true, 'jobs' => $jobs]);
    }

    private function formatJobResponse(VideoProcessingJob $job): array
    {
        $hasFile = $job->hasDownloadableFile();
        $thumbRel = $job->metadata_json['thumbnail_path'] ?? null;
        $hasThumb = is_string($thumbRel) && Storage::disk(config('video_tools.storage_disk', 'local'))->exists($thumbRel);

        return [
            'uuid' => $job->uuid,
            'platform' => $job->platform,
            'action' => $job->action,
            'original_filename' => $job->original_filename,
            'output_format' => $job->output_format,
            'resolution' => $job->resolution,
            'status' => $job->status,
            'progress' => $job->progress,
            'output_size_kb' => $job->output_size_bytes ? round($job->output_size_bytes / 1024, 1) : null,
            'probe' => $job->metadata_json['probe'] ?? null,
            'thumbnail_url' => $hasThumb ? route('tools.video.thumbnail', ['uuid' => $job->uuid]) : null,
            'error_message' => $job->error_message,
            'download_available' => $hasFile,
            'download_url' => $hasFile ? route('tools.video.download', ['uuid' => $job->uuid]) : null,
            'created_at' => $job->created_at?->diffForHumans(),
        ];
    }

    private function findOwnedJob(Request $request, string $uuid): ?VideoProcessingJob
    {
        return VideoProcessingJob::where('uuid', $uuid)
            ->where(function ($q) use ($request) {
                if ($request->user()) {
                    $q->where('user_id', $request->user()->id)
                      ->orWhere('session_id', $request->session()->getId());
                } else {
                    $q->where('session_id', $request->session()->getId());
                }
            })
            ->first();
    }

    private function recentJobsQuery(Request $request, ?string $platform = null)
    {
        return VideoProcessingJob::query()
            ->when($platform, fn ($q) => $q->where('platform', $platform))
            ->where(function ($q) use ($request) {
                if ($request->user()) {
                    $q->where('user_id', $request->user()->id)
                      ->orWhere('session_id', $request->session()->getId());
                } else {
                    $q->where('session_id', $request->session()->getId());
                }
            })
            ->latest();
    }

    private function currentInstagramToken(Request $request): ?PlatformOAuthToken
    {
        return PlatformOAuthToken::where('platform', 'instagram')
            ->where(function ($q) use ($request) {
                if ($request->user()) {
                    $q->where('user_id', $request->user()->id);
                } else {
                    $q->where('session_id', $request->session()->getId());
                }
            })
            ->latest()
            ->first();
    }

    private function enforceVideoRateLimit(Request $request, string $bucket): ?JsonResponse
    {
        $limit = (int) SystemSetting::getValue('video_rate_limit_per_min', config('video_tools.rate_limit_per_min', 15));
        $key = "video:{$bucket}:" . ($request->user()?->id ?? $request->ip());

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            $retry = RateLimiter::availableIn($key);
            return response()->json([
                'ok' => false,
                'message' => "Rate limit exceeded. Please wait {$retry} seconds before retrying.",
            ], 429);
        }

        RateLimiter::hit($key, 60);

        return null;
    }
}

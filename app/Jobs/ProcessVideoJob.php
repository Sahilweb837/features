<?php

namespace App\Jobs;

use App\Models\VideoProcessingJob;
use App\Services\Video\FfmpegProcessingService;
use App\Services\Video\InstagramGraphService;
use App\Services\Video\YtDlpService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ProcessVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 600;

    public function __construct(public readonly int $videoJobId)
    {
    }

    public function handle(FfmpegProcessingService $ffmpeg, InstagramGraphService $instagram, YtDlpService $ytDlp): void
    {
        $job = VideoProcessingJob::find($this->videoJobId);
        if (! $job) {
            return;
        }

        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        $ttlMinutes = (int) config('video_tools.temp_ttl_minutes', 60);

        try {
            $job->update(['status' => 'processing', 'progress' => 15, 'error_message' => null]);

            if ($job->action === 'authorized_download') {
                $mediaUrl = $job->metadata_json['authorized_media_url'] ?? null;
                if (! is_string($mediaUrl) || ! $instagram->isAllowedMediaCdnUrl($mediaUrl)) {
                    throw new RuntimeException('Authorized Meta Graph media URL is missing or failed host validation.');
                }

                $job->update(['progress' => 45]);
                $response = Http::timeout(60)->get($mediaUrl);
                if (! $response->successful()) {
                    throw new RuntimeException('Authorized media download failed (HTTP ' . $response->status() . ').');
                }

                $dir = trim((string) config('video_tools.storage_dir', 'private/video-tools'), '/');
                $outputRel = "{$dir}/ig_{$job->uuid}.mp4";
                $disk->put($outputRel, $response->body());
            } elseif ($job->action === 'ytdlp_download') {
                $outputRel = $ytDlp->downloadMedia($job, function (int $pct) use ($job) {
                    $job->update(['progress' => $pct]);
                });

                if ($job->output_format !== 'mp3' && $disk->exists($outputRel)) {
                    $thumbRel = $ffmpeg->generateThumbnail($disk->path($outputRel), $job->uuid);
                    if ($thumbRel) {
                        $meta = is_array($job->metadata_json) ? $job->metadata_json : [];
                        $meta['thumbnail_path'] = $thumbRel;
                        $job->update(['metadata_json' => $meta]);
                    }
                }
            } else {
                $inputAbs = $job->input_path && $disk->exists($job->input_path) ? $disk->path($job->input_path) : null;
                $probe = $inputAbs ? $ffmpeg->probe($inputAbs) : [];
                $thumbRel = $inputAbs ? $ffmpeg->generateThumbnail($inputAbs, $job->uuid) : null;

                $meta = is_array($job->metadata_json) ? $job->metadata_json : [];
                $meta['probe'] = $probe;
                if ($thumbRel) {
                    $meta['thumbnail_path'] = $thumbRel;
                }
                $job->update(['metadata_json' => $meta]);

                $outputRel = $ffmpeg->process($job, function (int $pct) use ($job) {
                    $job->update(['progress' => $pct]);
                });

                // Clean up raw uploaded input after conversion
                if ($job->input_path && $disk->exists($job->input_path)) {
                    $disk->delete($job->input_path);
                }
            }

            $outputSize = $disk->exists($outputRel) ? (int) $disk->size($outputRel) : 0;

            $job->update([
                'output_path' => $outputRel,
                'output_size_bytes' => $outputSize,
                'status' => 'completed',
                'progress' => 100,
                'expires_at' => now()->addMinutes($ttlMinutes),
            ]);
        } catch (Throwable $e) {
            $job->update([
                'status' => 'failed',
                'progress' => 0,
                'error_message' => mb_substr($e->getMessage(), 0, 500),
            ]);
        }
    }
}

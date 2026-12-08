<?php

namespace App\Services\Video;

use App\Models\SystemSetting;
use App\Models\VideoProcessingJob;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class YtDlpService
{
    public function binaryPath(): string
    {
        return (string) config('video_tools.yt_dlp_binary', 'yt-dlp');
    }

    public function isAvailable(): bool
    {
        $bin = $this->binaryPath();
        if (is_file($bin) && is_executable($bin)) {
            return true;
        }

        return (new ExecutableFinder())->find($bin) !== null;
    }

    /**
     * Validate a public HTTPS/HTTP URL and block private/reserved IPs (SSRF prevention).
     */
    public function validatePublicMediaUrl(string $rawUrl): string
    {
        $url = trim($rawUrl);
        if ($url === '' || strlen($url) > 500) {
            throw new InvalidArgumentException('Please enter a valid URL (max 500 characters).');
        }

        $parts = parse_url($url);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException('Please enter a complete URL starting with https://.');
        }

        $scheme = strtolower($parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException('Only HTTP and HTTPS URLs are permitted.');
        }

        if (! empty($parts['user']) || ! empty($parts['pass']) || ! empty($parts['port'])) {
            throw new InvalidArgumentException('Embedded credentials and custom ports are not allowed.');
        }

        $host = strtolower($parts['host']);
        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            throw new InvalidArgumentException('Localhost URLs are blocked.');
        }

        $resolvedIp = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
        if (
            filter_var($resolvedIp, FILTER_VALIDATE_IP) === false
            || filter_var($resolvedIp, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false
        ) {
            throw new InvalidArgumentException('Private or internal network addresses are blocked (SSRF protection).');
        }

        return $url;
    }

    /**
     * Inspect media metadata via yt-dlp without downloading.
     *
     * @return array<string, mixed>
     */
    public function inspectMetadata(string $url): array
    {
        $safeUrl = $this->validatePublicMediaUrl($url);
        if (! $this->isAvailable()) {
            throw new RuntimeException('yt-dlp binary is not installed or configured on this server (YTDLP_BINARY).');
        }

        $process = new Process([
            $this->binaryPath(),
            '--dump-single-json',
            '--no-playlist',
            '--skip-download',
            '--no-warnings',
            $safeUrl,
        ]);
        $process->setTimeout(30);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Unable to inspect media metadata: ' . mb_substr($process->getErrorOutput(), 0, 220));
        }

        $json = json_decode($process->getOutput(), true);
        if (! is_array($json)) {
            throw new RuntimeException('Invalid metadata response from yt-dlp.');
        }

        $dur = isset($json['duration']) ? (int) $json['duration'] : 0;

        return [
            'id' => $json['id'] ?? null,
            'title' => $json['title'] ?? 'Untitled Media',
            'channel' => $json['uploader'] ?? ($json['channel'] ?? 'Unknown Creator'),
            'thumbnail' => $json['thumbnail'] ?? null,
            'duration_formatted' => $dur > 0 ? gmdate($dur >= 3600 ? 'H:i:s' : 'i:s', $dur) : 'N/A',
            'extractor' => $json['extractor_key'] ?? 'Generic',
            'webpage_url' => $json['webpage_url'] ?? $safeUrl,
        ];
    }

    /**
     * Download permitted media via yt-dlp into private temporary storage.
     */
    public function downloadMedia(VideoProcessingJob $job, ?callable $onProgress = null): string
    {
        if (! $this->isAvailable()) {
            throw new RuntimeException('yt-dlp binary is not installed or configured on this server (YTDLP_BINARY).');
        }

        $safeUrl = $this->validatePublicMediaUrl((string) $job->source_url);
        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        $dir = trim((string) config('video_tools.storage_dir', 'private/video-tools'), '/');
        $maxMb = (int) SystemSetting::getValue('video_max_upload_mb', config('video_tools.max_upload_mb', 100));

        $ext = $job->output_format === 'mp3' ? 'mp3' : 'mp4';
        $outputRelTemplate = "{$dir}/dl_{$job->uuid}.%(ext)s";
        $outputAbsTemplate = $disk->path($outputRelTemplate);

        if (! is_dir(dirname($outputAbsTemplate))) {
            mkdir(dirname($outputAbsTemplate), 0755, true);
        }

        $args = [
            $this->binaryPath(),
            '--no-playlist',
            '--no-warnings',
            '--max-filesize', "{$maxMb}M",
            '-o', $outputAbsTemplate,
        ];

        $ffmpegBin = (string) config('video_tools.ffmpeg_binary', 'ffmpeg');
        if (is_file($ffmpegBin)) {
            $args[] = '--ffmpeg-location';
            $args[] = dirname($ffmpegBin);
        }

        if ($ext === 'mp3') {
            $args = array_merge($args, ['-x', '--audio-format', 'mp3', '--audio-quality', '192K']);
        } else {
            $height = config('video_tools.allowed_resolutions.' . $job->resolution);
            $fmt = is_int($height)
                ? "bestvideo[height<={$height}][ext=mp4]+bestaudio[ext=m4a]/best[height<={$height}][ext=mp4]/best[height<={$height}]/best"
                : 'bestvideo[ext=mp4]+bestaudio[ext=m4a]/best[ext=mp4]/best';
            $args = array_merge($args, ['-f', $fmt, '--merge-output-format', 'mp4']);
        }

        $args[] = $safeUrl;

        if ($onProgress) {
            $onProgress(35);
        }

        $process = new Process($args);
        $process->setTimeout(600);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('yt-dlp download failed: ' . mb_substr($process->getErrorOutput(), 0, 260));
        }

        $expectedRel = "{$dir}/dl_{$job->uuid}.{$ext}";
        if ($disk->exists($expectedRel)) {
            if ($onProgress) {
                $onProgress(95);
            }
            return $expectedRel;
        }

        // Locate matching output file if container extension differed
        foreach ($disk->files($dir) as $file) {
            if (str_contains($file, "dl_{$job->uuid}.")) {
                if ($onProgress) {
                    $onProgress(95);
                }
                return $file;
            }
        }

        throw new RuntimeException('yt-dlp completed but output file was not found in private storage.');
    }
}

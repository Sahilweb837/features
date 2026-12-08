<?php

namespace App\Services\Video;

use App\Models\VideoProcessingJob;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class FfmpegProcessingService
{
    public function binaryPath(): string
    {
        return (string) config('video_tools.ffmpeg_binary', 'ffmpeg');
    }

    public function ffprobePath(): string
    {
        return (string) config('video_tools.ffprobe_binary', 'ffprobe');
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
     * Extract video metadata (duration, width, height, codecs, bitrate) using FFprobe.
     *
     * @return array<string, mixed>
     */
    public function probe(string $inputAbs): array
    {
        $probeBin = $this->ffprobePath();
        $finder = new ExecutableFinder();
        if (! is_file($probeBin) && $finder->find($probeBin) === null) {
            return [];
        }

        $process = new Process([
            $probeBin,
            '-v', 'quiet',
            '-print_format', 'json',
            '-show_format',
            '-show_streams',
            $inputAbs,
        ]);
        $process->setTimeout(30);
        $process->run();

        if (! $process->isSuccessful()) {
            return [];
        }

        $json = json_decode($process->getOutput(), true);
        if (! is_array($json)) {
            return [];
        }

        $videoStream = collect($json['streams'] ?? [])->firstWhere('codec_type', 'video');
        $audioStream = collect($json['streams'] ?? [])->firstWhere('codec_type', 'audio');
        $durationSec = isset($json['format']['duration']) ? (float) $json['format']['duration'] : 0.0;

        return [
            'duration_seconds' => round($durationSec, 1),
            'duration_formatted' => $durationSec > 0 ? gmdate($durationSec >= 3600 ? 'H:i:s' : 'i:s', (int) round($durationSec)) : null,
            'width' => $videoStream['width'] ?? null,
            'height' => $videoStream['height'] ?? null,
            'video_codec' => $videoStream['codec_name'] ?? null,
            'audio_codec' => $audioStream['codec_name'] ?? null,
            'bitrate_kbps' => isset($json['format']['bit_rate']) ? (int) round(((int) $json['format']['bit_rate']) / 1000) : null,
        ];
    }

    /**
     * Generate a JPEG thumbnail frame from the uploaded video using FFmpeg.
     */
    public function generateThumbnail(string $inputAbs, string $uuid): ?string
    {
        if (! $this->isAvailable() || ! is_file($inputAbs)) {
            return null;
        }

        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        $thumbRel = trim((string) config('video_tools.storage_dir', 'private/video-tools'), '/')
            . '/thumb_' . $uuid . '.jpg';
        $thumbAbs = $disk->path($thumbRel);

        $process = new Process([
            $this->binaryPath(),
            '-y',
            '-ss', '00:00:01',
            '-i', $inputAbs,
            '-vframes', '1',
            '-vf', 'scale=640:-2',
            $thumbAbs,
        ]);
        $process->setTimeout(30);
        $process->run();

        return ($process->isSuccessful() && is_file($thumbAbs)) ? $thumbRel : null;
    }

    /**
     * Process an uploaded video into MP4 (with optional resolution scaling) or extract MP3 audio.
     */
    public function process(VideoProcessingJob $job, ?callable $onProgress = null): string
    {
        if (! $this->isAvailable()) {
            throw new RuntimeException('FFmpeg binary is not installed or configured on this server (FFMPEG_BINARY).');
        }

        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        if (empty($job->input_path) || ! $disk->exists($job->input_path)) {
            throw new RuntimeException('Source video file is missing from secure temporary storage.');
        }

        $inputAbs = $disk->path($job->input_path);
        $ext = $job->output_format === 'mp3' ? 'mp3' : 'mp4';
        $outputRel = trim((string) config('video_tools.storage_dir', 'private/video-tools'), '/')
            . '/out_' . $job->uuid . '.' . $ext;
        $outputAbs = $disk->path($outputRel);

        if (! is_dir(dirname($outputAbs))) {
            mkdir(dirname($outputAbs), 0755, true);
        }

        $args = [$this->binaryPath(), '-y', '-i', $inputAbs];

        if ($ext === 'mp3') {
            $args = array_merge($args, ['-vn', '-acodec', 'libmp3lame', '-b:a', '192k']);
        } else {
            $resHeight = config('video_tools.allowed_resolutions.' . $job->resolution);
            if (is_int($resHeight)) {
                $args = array_merge($args, ['-vf', "scale=-2:{$resHeight}"]);
            }
            $crf = $job->action === 'compress_video' ? '28' : '23';
            $preset = $job->action === 'compress_video' ? 'medium' : 'fast';
            $args = array_merge($args, ['-c:v', 'libx264', '-preset', $preset, '-crf', $crf, '-c:a', 'aac', '-movflags', '+faststart']);
        }

        $args[] = $outputAbs;

        if ($onProgress) {
            $onProgress(25);
        }

        $process = new Process($args);
        $process->setTimeout(600);
        $process->run();

        if (! $process->isSuccessful() || ! is_file($outputAbs)) {
            throw new RuntimeException('FFmpeg processing failed: ' . mb_substr($process->getErrorOutput(), 0, 300));
        }

        if ($onProgress) {
            $onProgress(95);
        }

        return $outputRel;
    }

    /**
     * Clean up expired temporary files and mark jobs as expired.
     */
    public function cleanupExpiredFiles(): int
    {
        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        $expiredJobs = VideoProcessingJob::whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->whereIn('status', ['completed', 'failed'])
            ->get();

        $deleted = 0;
        foreach ($expiredJobs as $job) {
            if ($job->input_path && $disk->exists($job->input_path)) {
                $disk->delete($job->input_path);
                $deleted++;
            }
            if ($job->output_path && $disk->exists($job->output_path)) {
                $disk->delete($job->output_path);
                $deleted++;
            }
            $job->update(['status' => 'expired']);
        }

        return $deleted;
    }

    /**
     * Calculate total storage used by video processing temp files in bytes.
     */
    public function storageUsageBytes(): int
    {
        $disk = Storage::disk(config('video_tools.storage_disk', 'local'));
        $dir = trim((string) config('video_tools.storage_dir', 'private/video-tools'), '/');
        if (! $disk->exists($dir)) {
            return 0;
        }

        $total = 0;
        foreach ($disk->allFiles($dir) as $file) {
            $total += $disk->size($file);
        }

        return $total;
    }
}

<?php

namespace App\Services\Image;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class ImageProcessingService
{
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function compress(UploadedFile $file, int $quality = 75): array
    {
        $quality = max(10, min(100, $quality));
        [$image, $mime, $width, $height] = $this->loadGdImage($file);
        $ext = self::ALLOWED_MIMES[$mime];

        $bytes = $this->encode($image, $ext, $quality);
        imagedestroy($image);

        return $this->storeResult($bytes, $ext, $file->getSize(), $width, $height);
    }

    public function reduceToTargetKb(UploadedFile $file, int $targetKb): array
    {
        $targetBytes = max(5, min(5000, $targetKb)) * 1024;
        [$image, $mime, $width, $height] = $this->loadGdImage($file);
        $ext = self::ALLOWED_MIMES[$mime];

        // For PNG, converting to JPG or WebP achieves target KB much more reliably; keep JPG if PNG is huge
        $encodeExt = $ext === 'png' ? 'jpg' : $ext;

        $bestBytes = null;
        $low = 12;
        $high = 95;

        while ($low <= $high) {
            $mid = intdiv($low + $high, 2);
            $candidate = $this->encode($image, $encodeExt, $mid);
            if (strlen($candidate) <= $targetBytes) {
                $bestBytes = $candidate;
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        // If still larger than target at quality 12, scale dimensions down iteratively
        $scale = 0.85;
        $working = $image;
        while (($bestBytes === null || strlen($bestBytes) > $targetBytes) && $scale >= 0.25) {
            $newW = max(64, (int) round($width * $scale));
            $newH = max(64, (int) round($height * $scale));
            $resized = $this->resizeImage($image, $width, $height, $newW, $newH);
            $candidate = $this->encode($resized, $encodeExt, 45);
            if ($bestBytes === null || strlen($candidate) < strlen($bestBytes)) {
                $bestBytes = $candidate;
            }
            if (strlen($candidate) <= $targetBytes) {
                $bestBytes = $candidate;
                imagedestroy($resized);
                break;
            }
            imagedestroy($resized);
            $scale -= 0.15;
        }

        imagedestroy($image);

        return $this->storeResult($bestBytes, $encodeExt, $file->getSize(), $width, $height);
    }

    public function convert(UploadedFile $file, string $targetFormat, int $quality = 85): array
    {
        $targetFormat = strtolower($targetFormat);
        if (! in_array($targetFormat, ['jpg', 'png', 'webp'], true)) {
            throw new InvalidArgumentException('Unsupported target format. Choose JPG, PNG, or WebP.');
        }

        $quality = max(10, min(100, $quality));
        [$image, $mime, $width, $height] = $this->loadGdImage($file);

        $bytes = $this->encode($image, $targetFormat, $quality);
        imagedestroy($image);

        return $this->storeResult($bytes, $targetFormat, $file->getSize(), $width, $height);
    }

    private function loadGdImage(UploadedFile $file): array
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($file->getRealPath());

        if (! isset(self::ALLOWED_MIMES[$detectedMime])) {
            throw new InvalidArgumentException('Invalid image file. Only JPG, PNG, and WebP are allowed.');
        }

        $image = match ($detectedMime) {
            'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
            'image/png' => @imagecreatefrompng($file->getRealPath()),
            'image/webp' => @imagecreatefromwebp($file->getRealPath()),
        };

        if (! $image instanceof GdImage) {
            throw new RuntimeException('Unable to decode image file.');
        }

        $width = imagesx($image);
        $height = imagesy($image);

        return [$image, $detectedMime, $width, $height];
    }

    private function encode(GdImage $source, string $ext, int $quality): string
    {
        $width = imagesx($source);
        $height = imagesy($source);

        ob_start();
        if ($ext === 'jpg') {
            $canvas = imagecreatetruecolor($width, $height);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefill($canvas, 0, 0, $white);
            imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);
            imagejpeg($canvas, null, $quality);
            imagedestroy($canvas);
        } elseif ($ext === 'png') {
            imagealphablending($source, false);
            imagesavealpha($source, true);
            $compression = (int) round((100 - $quality) * 9 / 100);
            imagepng($source, null, max(0, min(9, $compression)));
        } else {
            imagealphablending($source, false);
            imagesavealpha($source, true);
            imagewebp($source, null, $quality);
        }

        return ob_get_clean() ?: '';
    }

    private function resizeImage(GdImage $source, int $srcW, int $srcH, int $dstW, int $dstH): GdImage
    {
        $dst = imagecreatetruecolor($dstW, $dstH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        return $dst;
    }

    private function storeResult(string $bytes, string $ext, int $originalSize, int $width, int $height): array
    {
        $this->purgeExpiredFiles();

        $filename = Str::uuid()->toString() . '.' . $ext;
        $relativePath = 'processed/' . $filename;
        Storage::disk('local')->put($relativePath, $bytes);

        $newSize = strlen($bytes);
        $savedPercent = $originalSize > 0
            ? round((($originalSize - $newSize) / $originalSize) * 100, 1)
            : 0;

        return [
            'filename' => $filename,
            'ext' => $ext,
            'original_kb' => round($originalSize / 1024, 2),
            'new_kb' => round($newSize / 1024, 2),
            'saved_percent' => $savedPercent,
            'width' => $width,
            'height' => $height,
            'download_url' => route('tools.image.download', ['filename' => $filename]),
        ];
    }

    private function purgeExpiredFiles(): void
    {
        $files = Storage::disk('local')->files('processed');
        $cutoff = now()->subMinutes(30)->timestamp;

        foreach ($files as $path) {
            if (Storage::disk('local')->lastModified($path) < $cutoff) {
                Storage::disk('local')->delete($path);
            }
        }
    }
}

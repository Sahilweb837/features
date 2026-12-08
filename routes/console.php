<?php

use App\Services\Video\FfmpegProcessingService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('video:cleanup', function (FfmpegProcessingService $ffmpeg) {
    $deleted = $ffmpeg->cleanupExpiredFiles();
    $this->info("Cleaned {$deleted} expired temporary video file(s).");
})->purpose('Delete expired temporary video processing files');

Schedule::command('video:cleanup')->hourly();

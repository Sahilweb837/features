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

Artisan::command('admin:password {email} {password}', function (string $email, string $password) {
    $user = \App\Models\User::where('email', strtolower(trim($email)))->first();
    if (! $user) {
        $this->error("User not found: {$email}");
        return 1;
    }
    $user->forceFill([
        'password' => \Illuminate\Support\Facades\Hash::make($password),
        'role' => 'admin',
        'status' => 'active',
    ])->save();
    $this->info("Updated admin password for {$user->email}.");
})->purpose('Securely set or rotate an administrator password');

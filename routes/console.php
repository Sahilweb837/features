<?php

use App\Services\Video\FfmpegProcessingService;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('video:cleanup', function (FfmpegProcessingService $ffmpeg) {
    $deleted = $ffmpeg->cleanupExpiredFiles();
    $this->info("Cleaned {$deleted} expired temporary video file(s).");
})->purpose('Delete expired temporary video processing files');

Schedule::command('video:cleanup')->hourly();

Artisan::command('admin:password {email?}', function (?string $email = null) {
    $email = strtolower(trim($email ?? config('auth.admin_email')));
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Enter a valid administrator email.');
        return 1;
    }
    if (! Schema::hasColumns('users', ['id', 'name', 'email', 'password', 'role', 'status', 'remember_token', 'last_active_at', 'last_login_ip', 'created_at', 'updated_at'])) {
        $this->error('The users table is missing required account columns. Check php artisan migrate:status and php artisan db:table users.');
        return 1;
    }

    $password = $this->secret('New administrator password');
    $confirmation = $this->secret('Confirm administrator password');
    $passwordRule = \Illuminate\Validation\Rules\Password::min(12)->mixedCase()->numbers()->symbols();
    if (! is_string($password) || Validator::make(['password' => $password], ['password' => ['required', $passwordRule]])->fails()) {
        $this->error('Password must be at least 12 characters and include upper/lowercase letters, a number, and a symbol.');
        return 1;
    }
    if (! is_string($confirmation) || ! hash_equals($password, $confirmation)) {
        $this->error('The password confirmation did not match.');
        return 1;
    }

    $user = User::firstOrNew(['email' => $email]);
    if (! $user->exists) {
        $user->name = 'ToolsWallet Admin';
    }
    $user->forceFill([
        'password' => \Illuminate\Support\Facades\Hash::make($password),
        'remember_token' => null,
        'role' => 'admin',
        'status' => 'active',
    ])->save();
    $this->info("Updated admin password for {$user->email}.");
})->purpose('Securely set or rotate an administrator password');

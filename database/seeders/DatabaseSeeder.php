<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use App\Models\Tool;
use App\Models\User;
use App\Services\ToolCatalogService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = (string) env('ADMIN_PASSWORD', '');
        if ($adminPassword !== '') {
            $adminEmail = config('auth.admin_email');
            if (! filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('ADMIN_EMAIL must be a valid email address.');
            }

            $passwordRule = Password::min(12)->mixedCase()->numbers()->symbols();
            $localDemo = app()->environment('local', 'testing') && $adminPassword === 'admin123';
            if (! $localDemo && Validator::make(['password' => $adminPassword], ['password' => [$passwordRule]])->fails()) {
                throw new \RuntimeException('ADMIN_PASSWORD must be at least 12 characters and include upper/lowercase letters, a number, and a symbol.');
            }

            $admin = User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'ToolsWallet Admin',
                    'password' => Hash::make($adminPassword),
                    'email_verified_at' => now(),
                ]
            );
            $admin->role = 'admin';
            $admin->status = 'active';
            $admin->save();
        }

        $order = 1;
        foreach (ToolCatalogService::all() as $item) {
            Tool::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'route_name' => $item['route_name'],
                    'is_featured' => $item['is_featured'],
                    'rate_limit_per_min' => $item['rate_limit_per_min'],
                    'sort_order' => $order++,
                ]
            );
        }

        SystemSetting::setValue('maintenance_mode', false, 'boolean');
        SystemSetting::setValue('max_upload_mb', 10, 'integer');
        SystemSetting::setValue('site_tagline', 'Precision digital utilities crafted in Black, White & Coco.', 'string');
    }
}

<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use App\Models\Tool;
use App\Models\User;
use App\Services\ToolCatalogService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'owner@toolswallet.online');
        $adminPassword = env('ADMIN_PASSWORD') ?: Str::random(24);

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'ToolsWallet Owner',
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]
        );
        $admin->role = 'admin';
        $admin->status = 'active';
        $admin->save();

        $user = User::updateOrCreate(
            ['email' => 'user@toolswallet.local'],
            [
                'name' => 'Demo Member',
                'password' => Hash::make('User@ToolsWallet2026!'),
                'email_verified_at' => now(),
            ]
        );
        $user->role = 'user';
        $user->status = 'active';
        $user->save();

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

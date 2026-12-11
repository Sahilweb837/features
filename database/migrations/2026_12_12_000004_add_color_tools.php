<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $tools = [
        ['slug' => 'color-palette-generator', 'name' => 'Color Palette Generator', 'category' => 'developer', 'description' => 'Generate analogous, complementary, triadic, or monochromatic palettes from a base color.', 'route_name' => 'tools.studio', 'is_featured' => true, 'engine' => 'dev_suite', 'engine_mode' => 'palette'],
        ['slug' => 'color-mixer', 'name' => 'Color Mixer & Blend Tool', 'category' => 'developer', 'description' => 'Mix two colors with an adjustable blend ratio and copy the resulting HEX, RGB, and HSL values.', 'route_name' => 'tools.studio', 'is_featured' => false, 'engine' => 'dev_suite', 'engine_mode' => 'color_mix'],
        ['slug' => 'color-picker', 'name' => 'Color Picker', 'category' => 'developer', 'description' => 'Pick a color visually and get its HEX, RGB, and HSL values instantly.', 'route_name' => 'tools.studio', 'is_featured' => false, 'engine' => 'dev_suite', 'engine_mode' => 'color_pick'],
    ];

    public function up(): void
    {
        $nextOrder = ((int) DB::table('tools')->max('sort_order')) + 1;
        foreach ($this->tools as $index => $tool) {
            DB::table('tools')->updateOrInsert(
                ['slug' => $tool['slug']],
                [
                    'name' => $tool['name'],
                    'category' => $tool['category'],
                    'description' => $tool['description'],
                    'route_name' => $tool['route_name'],
                    'is_active' => true,
                    'is_featured' => $tool['is_featured'],
                    'rate_limit_per_min' => 120,
                    'sort_order' => $nextOrder + $index,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('tools')->whereIn('slug', array_column($this->tools, 'slug'))->delete();
    }
};

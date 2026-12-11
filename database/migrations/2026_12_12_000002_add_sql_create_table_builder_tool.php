<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $now = now();
        DB::table('tools')->updateOrInsert(
            ['slug' => 'sql-create-table'],
            [
                'name' => 'SQL CREATE TABLE Builder',
                'category' => 'developer',
                'description' => 'Generate validated CREATE TABLE statements for MySQL, PostgreSQL, or SQLite from readable column definitions.',
                'route_name' => 'tools.studio',
                'is_active' => true,
                'is_featured' => false,
                'rate_limit_per_min' => 120,
                'sort_order' => (int) DB::table('tools')->where('category', 'developer')->max('sort_order') + 1,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tools')->where('slug', 'sql-create-table')->delete();
    }
};

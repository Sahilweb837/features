<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tools')->where('slug', 'csv-viewer')->update([
            'name' => 'CSV & TSV File Viewer',
            'description' => 'Open, search, sort, and inspect CSV/TSV text files in an interactive table.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('tools')->where('slug', 'csv-viewer')->update([
            'name' => 'CSV & Excel Sheet Viewer',
            'description' => 'Open, search, sort, and inspect CSV/TSV spreadsheets in a clean interactive table.',
            'updated_at' => now(),
        ]);
    }
};

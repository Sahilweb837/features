<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('page_visits') || ! Schema::hasColumn('page_visits', 'referrer_url')) {
            return;
        }

        DB::table('page_visits')->update(['referrer_url' => null]);

        Schema::table('page_visits', function (Blueprint $table) {
            $table->dropColumn('referrer_url');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('page_visits') && ! Schema::hasColumn('page_visits', 'referrer_url')) {
            Schema::table('page_visits', function (Blueprint $table) {
                $table->string('referrer_url', 500)->nullable();
            });
        }
    }
};

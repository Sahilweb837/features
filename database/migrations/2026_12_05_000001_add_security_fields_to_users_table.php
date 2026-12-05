<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->index()->after('password');
            $table->string('status', 20)->default('active')->index()->after('role');
            $table->timestamp('last_active_at')->nullable()->index()->after('status');
            $table->string('last_login_ip', 45)->nullable()->after('last_active_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'status', 'last_active_at', 'last_login_ip']);
        });
    }
};

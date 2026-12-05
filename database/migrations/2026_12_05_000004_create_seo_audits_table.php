<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seo_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('url', 2048);
            $table->string('domain', 255)->index();
            $table->unsignedTinyInteger('score')->default(0);
            $table->unsignedInteger('issues_count')->default(0);
            $table->unsignedInteger('warnings_count')->default(0);
            $table->unsignedInteger('passed_count')->default(0);
            $table->json('report_json');
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_audits');
    }
};

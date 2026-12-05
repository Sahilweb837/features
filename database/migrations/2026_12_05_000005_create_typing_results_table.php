<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('typing_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('guest_name', 60)->nullable();
            $table->string('language', 10)->index(); // 'en' or 'hi'
            $table->string('mode', 30); // e.g., '60s', '30s', '50words'
            $table->unsignedSmallInteger('wpm');
            $table->unsignedSmallInteger('raw_wpm');
            $table->decimal('accuracy', 5, 2);
            $table->unsignedSmallInteger('duration_sec');
            $table->unsignedSmallInteger('errors_count')->default(0);
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['language', 'wpm']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('typing_results');
    }
};

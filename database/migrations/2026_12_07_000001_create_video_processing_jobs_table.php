<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('video_processing_jobs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('platform', 30)->index(); // youtube, instagram, upload
            $table->string('action', 40); // metadata, convert_mp4, extract_mp3, authorized_download
            $table->string('source_url', 500)->nullable();
            $table->string('external_media_id', 120)->nullable()->index();
            $table->string('original_filename', 255)->nullable();
            $table->string('input_path', 500)->nullable();
            $table->string('output_path', 500)->nullable();
            $table->string('output_format', 16)->nullable(); // mp4, mp3
            $table->string('resolution', 20)->default('original');
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->unsignedBigInteger('output_size_bytes')->default(0);
            $table->string('status', 24)->default('queued')->index(); // queued, processing, completed, failed, expired
            $table->unsignedTinyInteger('progress')->default(0);
            $table->json('metadata_json')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_processing_jobs');
    }
};

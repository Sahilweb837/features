<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class VideoProcessingJob extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'session_id',
        'platform',
        'action',
        'source_url',
        'external_media_id',
        'original_filename',
        'input_path',
        'output_path',
        'output_format',
        'resolution',
        'file_size_bytes',
        'output_size_bytes',
        'status',
        'progress',
        'metadata_json',
        'error_message',
        'expires_at',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'metadata_json' => 'array',
            'expires_at' => 'datetime',
            'progress' => 'integer',
            'file_size_bytes' => 'integer',
            'output_size_bytes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasDownloadableFile(): bool
    {
        if ($this->status !== 'completed' || empty($this->output_path)) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return Storage::disk(config('video_tools.storage_disk', 'local'))->exists($this->output_path);
    }
}

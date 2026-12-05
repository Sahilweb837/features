<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TypingResult extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'guest_name',
        'language',
        'mode',
        'wpm',
        'raw_wpm',
        'accuracy',
        'duration_sec',
        'errors_count',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'accuracy' => 'float',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

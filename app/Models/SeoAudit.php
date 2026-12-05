<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoAudit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'url',
        'domain',
        'score',
        'issues_count',
        'warnings_count',
        'passed_count',
        'report_json',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'report_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

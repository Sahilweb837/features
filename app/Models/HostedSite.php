<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HostedSite extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'entry_file',
        'file_count',
        'total_bytes',
        'views_count',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function storageRelativeDir(): string
    {
        return 'hosted-sites/' . $this->slug;
    }

    public function displayDomain(): string
    {
        return $this->slug . '.tools.wallet';
    }

    public function liveUrl(): string
    {
        return route('sites.serve', ['slug' => $this->slug]);
    }
}

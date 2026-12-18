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
        $root = rtrim((string) config('app.url'), '/');
        $host = parse_url($root, PHP_URL_HOST);
        if (! $host || in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)) {
            $host = request()->getHost() ?: '127.0.0.1:8000';
        }

        return $host . '/sites/' . $this->slug;
    }

    public function liveUrl(): string
    {
        return route('sites.serve', ['slug' => $this->slug]);
    }
}

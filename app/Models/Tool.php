<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tool extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'category',
        'description',
        'route_name',
        'is_active',
        'is_featured',
        'rate_limit_per_min',
        'usage_count',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'rate_limit_per_min' => 'integer',
            'usage_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function usageLogs(): HasMany
    {
        return $this->hasMany(ToolUsageLog::class);
    }
}

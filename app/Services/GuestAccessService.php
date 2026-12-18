<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class GuestAccessService
{
    public const FREE_GUEST_LIMIT = 5;

    public function limit(): int
    {
        return self::FREE_GUEST_LIMIT;
    }

    public function used(Request $request): int
    {
        if ($request->user()) {
            return 0;
        }

        return (int) Cache::get($this->cacheKey($request), 0);
    }

    public function remaining(Request $request): int
    {
        if ($request->user()) {
            return PHP_INT_MAX;
        }

        return max(0, self::FREE_GUEST_LIMIT - $this->used($request));
    }

    public function hasReachedLimit(Request $request): bool
    {
        if ($request->user()) {
            return false;
        }

        return $this->used($request) >= self::FREE_GUEST_LIMIT;
    }

    public function consume(Request $request): int
    {
        if ($request->user()) {
            return 0;
        }

        $key = $this->cacheKey($request);
        $count = (int) Cache::get($key, 0) + 1;
        Cache::put($key, $count, now()->endOfDay());

        return $count;
    }

    protected function cacheKey(Request $request): string
    {
        $identifier = $request->ip() ?: $request->session()->getId();

        return sprintf('guest_runs:%s:%s', now()->format('Y-m-d'), sha1((string) $identifier));
    }
}

<?php

namespace App\Services;

class CanonicalUrl
{
    public static function for(string $url): string
    {
        $root = rtrim((string) config('app.url'), '/');
        $host = parse_url($root, PHP_URL_HOST);
        if (! $host || in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)) {
            $root = request()->root();
        }

        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $base = rtrim(request()->getBaseUrl(), '/');
        if ($base !== '' && ($path === $base || str_starts_with($path, $base.'/'))) {
            $path = substr($path, strlen($base));
        }

        return rtrim($root, '/').'/'.trim($path, '/');
    }
}

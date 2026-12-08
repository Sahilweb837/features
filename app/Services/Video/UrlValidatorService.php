<?php

namespace App\Services\Video;

use InvalidArgumentException;

class UrlValidatorService
{
    private const YOUTUBE_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtu.be',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com',
    ];

    private const INSTAGRAM_HOSTS = [
        'instagram.com',
        'www.instagram.com',
        'm.instagram.com',
    ];

    /**
     * Validate a YouTube URL and extract its 11-character video ID.
     *
     * @return array{url: string, video_id: string, canonical_url: string}
     */
    public function validateYouTubeUrl(string $rawUrl): array
    {
        $parts = $this->parseSafePublicUrl($rawUrl, self::YOUTUBE_HOSTS);
        $host = strtolower($parts['host']);
        $path = trim($parts['path'] ?? '', '/');

        $videoId = null;

        if ($host === 'youtu.be') {
            $segments = explode('/', $path);
            $videoId = $segments[0] ?? null;
        } else {
            parse_str($parts['query'] ?? '', $query);
            if (! empty($query['v']) && is_string($query['v'])) {
                $videoId = $query['v'];
            } elseif (preg_match('#^(?:shorts|embed|live|v)/([A-Za-z0-9_-]{11})#', $path, $m)) {
                $videoId = $m[1];
            }
        }

        if (! $videoId || ! preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
            throw new InvalidArgumentException('Could not extract a valid 11-character YouTube video ID from that URL.');
        }

        return [
            'url' => trim($rawUrl),
            'video_id' => $videoId,
            'canonical_url' => 'https://www.youtube.com/watch?v=' . $videoId,
        ];
    }

    /**
     * Validate an Instagram Reel, Post, or TV URL and extract its shortcode.
     *
     * @return array{url: string, shortcode: string, media_kind: string, canonical_url: string}
     */
    public function validateInstagramUrl(string $rawUrl): array
    {
        $parts = $this->parseSafePublicUrl($rawUrl, self::INSTAGRAM_HOSTS);
        $path = trim($parts['path'] ?? '', '/');

        if (! preg_match('#^(?:[A-Za-z0-9._]+/)?(reel|reels|p|tv)/([A-Za-z0-9_-]{5,30})#i', $path, $m)) {
            throw new InvalidArgumentException('Please enter a valid Instagram Reel or Post URL (e.g. https://www.instagram.com/reel/...).');
        }

        $kind = strtolower($m[1]) === 'reels' ? 'reel' : strtolower($m[1]);
        $shortcode = $m[2];

        return [
            'url' => trim($rawUrl),
            'shortcode' => $shortcode,
            'media_kind' => $kind,
            'canonical_url' => "https://www.instagram.com/{$kind}/{$shortcode}/",
        ];
    }

    /**
     * Strict SSRF-safe URL parser: allows only https/http, no credentials, no custom ports, exact host allowlist.
     *
     * @param array<int, string> $allowedHosts
     * @return array<string, mixed>
     */
    private function parseSafePublicUrl(string $rawUrl, array $allowedHosts): array
    {
        $trimmed = trim($rawUrl);
        if ($trimmed === '' || strlen($trimmed) > 500) {
            throw new InvalidArgumentException('Invalid URL length.');
        }

        $parts = parse_url($trimmed);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException('Please enter a complete URL starting with https://.');
        }

        $scheme = strtolower($parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException('Only HTTP and HTTPS URLs are permitted.');
        }

        if (! empty($parts['user']) || ! empty($parts['pass']) || ! empty($parts['port'])) {
            throw new InvalidArgumentException('URLs with embedded credentials or custom ports are not allowed.');
        }

        $host = strtolower($parts['host']);
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            throw new InvalidArgumentException('Direct IP addresses are not permitted.');
        }

        if (! in_array($host, $allowedHosts, true)) {
            throw new InvalidArgumentException('Unsupported domain. Only official platform URLs are allowed.');
        }

        return $parts;
    }
}

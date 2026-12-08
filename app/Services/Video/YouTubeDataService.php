<?php

namespace App\Services\Video;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class YouTubeDataService
{
    public function isConfigured(): bool
    {
        return ! empty($this->getApiKey());
    }

    /**
     * Fetch official video metadata from YouTube Data API v3.
     * Note: YouTube Data API v3 provides metadata only and never provides downloadable video streams.
     *
     * @return array<string, mixed>
     */
    public function fetchMetadata(string $videoId): array
    {
        $apiKey = $this->getApiKey();
        if (! empty($apiKey)) {
            return $this->fetchFromDataApi($videoId, $apiKey);
        }

        return $this->fetchFromOEmbed($videoId);
    }

    /**
     * Zero-API-key official public YouTube oEmbed metadata lookup.
     *
     * @return array<string, mixed>
     */
    private function fetchFromOEmbed(string $videoId): array
    {
        $watchUrl = "https://www.youtube.com/watch?v={$videoId}";
        $response = Http::timeout(10)->get('https://www.youtube.com/oembed', [
            'url' => $watchUrl,
            'format' => 'json',
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('No public YouTube video metadata was found for ID: ' . $videoId);
        }

        $data = $response->json();

        return [
            'video_id' => $videoId,
            'title' => $data['title'] ?? 'Untitled Video',
            'channel' => $data['author_name'] ?? 'Unknown Channel',
            'channel_id' => null,
            'published_at' => null,
            'thumbnail' => $data['thumbnail_url'] ?? "https://i.ytimg.com/vi/{$videoId}/hqdefault.jpg",
            'duration_iso' => null,
            'duration_formatted' => 'Public Video (oEmbed)',
            'view_count' => null,
            'like_count' => null,
            'studio_download_url' => "https://studio.youtube.com/video/{$videoId}/edit",
            'watch_url' => $watchUrl,
            'api_notice' => 'Fetched via public YouTube oEmbed (no API key required). Use YouTube Studio to download your own uploaded videos, or upload an authorized video file below for FFmpeg conversion.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function fetchFromDataApi(string $videoId, string $apiKey): array
    {
        $response = Http::timeout(10)->get('https://www.googleapis.com/youtube/v3/videos', [
            'part' => 'snippet,contentDetails,statistics',
            'id' => $videoId,
            'key' => $apiKey,
        ]);

        if (! $response->successful()) {
            return $this->fetchFromOEmbed($videoId);
        }

        $item = $response->json('items.0');
        if (! is_array($item)) {
            throw new RuntimeException('No public YouTube video was found for ID: ' . $videoId);
        }

        $snippet = $item['snippet'] ?? [];
        $content = $item['contentDetails'] ?? [];
        $stats = $item['statistics'] ?? [];
        $thumbs = $snippet['thumbnails'] ?? [];
        $thumbnail = $thumbs['maxres']['url']
            ?? $thumbs['high']['url']
            ?? $thumbs['medium']['url']
            ?? $thumbs['default']['url']
            ?? null;

        return [
            'video_id' => $videoId,
            'title' => $snippet['title'] ?? 'Untitled Video',
            'channel' => $snippet['channelTitle'] ?? 'Unknown Channel',
            'channel_id' => $snippet['channelId'] ?? null,
            'published_at' => $snippet['publishedAt'] ?? null,
            'thumbnail' => $thumbnail,
            'duration_iso' => $content['duration'] ?? null,
            'duration_formatted' => $this->formatIsoDuration($content['duration'] ?? ''),
            'view_count' => isset($stats['viewCount']) ? (int) $stats['viewCount'] : null,
            'like_count' => isset($stats['likeCount']) ? (int) $stats['likeCount'] : null,
            'studio_download_url' => "https://studio.youtube.com/video/{$videoId}/edit",
            'watch_url' => "https://www.youtube.com/watch?v={$videoId}",
            'api_notice' => 'YouTube Data API v3 returns official video metadata only. Use YouTube Studio to download your own uploaded videos, or upload an authorized video file below for MP4/MP3 conversion.',
        ];
    }

    private function getApiKey(): ?string
    {
        $dbKey = SystemSetting::getValue('youtube_api_key');

        return is_string($dbKey) && trim($dbKey) !== ''
            ? trim($dbKey)
            : config('services.youtube.api_key');
    }

    private function formatIsoDuration(string $iso): string
    {
        if (! preg_match('/^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$/', $iso, $m)) {
            return '0:00';
        }

        $h = (int) ($m[1] ?? 0);
        $min = (int) ($m[2] ?? 0);
        $sec = (int) ($m[3] ?? 0);

        if ($h > 0) {
            return sprintf('%d:%02d:%02d', $h, $min, $sec);
        }

        return sprintf('%d:%02d', $min, $sec);
    }
}

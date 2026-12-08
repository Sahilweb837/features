<?php

namespace App\Services\Video;

use App\Models\PlatformOAuthToken;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class InstagramGraphService
{
    private const ALLOWED_MEDIA_CDN_SUFFIXES = [
        '.cdninstagram.com',
        '.fbcdn.net',
        '.instagram.com',
    ];

    public function isConfigured(): bool
    {
        return ! empty($this->appId()) && ! empty($this->appSecret());
    }

    public function getAuthorizationUrl(string $state, string $redirectUri): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Meta Graph API App ID and App Secret are not configured.');
        }

        $version = config('services.instagram.graph_version', 'v21.0');
        $query = http_build_query([
            'client_id' => $this->appId(),
            'redirect_uri' => $redirectUri,
            'state' => $state,
            'scope' => 'instagram_basic,pages_show_list',
            'response_type' => 'code',
        ]);

        return "https://www.facebook.com/{$version}/dialog/oauth?{$query}";
    }

    /**
     * Exchange OAuth authorization code for a Meta Graph access token and resolve IG Professional account.
     *
     * @return array{access_token: string, expires_in: int|null, account_id: string|null, username: string|null, scopes: string}
     */
    public function exchangeCodeForToken(string $code, string $redirectUri): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Meta Graph API credentials are not configured.');
        }

        $version = config('services.instagram.graph_version', 'v21.0');
        $tokenRes = Http::timeout(10)->get("https://graph.facebook.com/{$version}/oauth/access_token", [
            'client_id' => $this->appId(),
            'redirect_uri' => $redirectUri,
            'client_secret' => $this->appSecret(),
            'code' => $code,
        ]);

        if (! $tokenRes->successful() || empty($tokenRes->json('access_token'))) {
            throw new RuntimeException('Meta OAuth token exchange failed.');
        }

        $accessToken = (string) $tokenRes->json('access_token');
        $expiresIn = $tokenRes->json('expires_in');

        // Resolve linked Instagram Professional / Business account
        $pagesRes = Http::timeout(10)->get("https://graph.facebook.com/{$version}/me/accounts", [
            'fields' => 'id,name,instagram_business_account{id,username}',
            'access_token' => $accessToken,
        ]);

        $accountId = null;
        $username = null;
        if ($pagesRes->successful()) {
            foreach ($pagesRes->json('data', []) as $page) {
                if (! empty($page['instagram_business_account']['id'])) {
                    $accountId = (string) $page['instagram_business_account']['id'];
                    $username = $page['instagram_business_account']['username'] ?? null;
                    break;
                }
            }
        }

        return [
            'access_token' => $accessToken,
            'expires_in' => is_numeric($expiresIn) ? (int) $expiresIn : null,
            'account_id' => $accountId,
            'username' => $username,
            'scopes' => 'instagram_basic,pages_show_list',
        ];
    }

    /**
     * Access authorized professional-account media matching the given Instagram shortcode.
     * Returns metadata and ONLY marks download as authorized if Meta Graph API explicitly provides media_url.
     *
     * @return array<string, mixed>
     */
    public function fetchAuthorizedMediaByShortcode(PlatformOAuthToken $token, string $shortcode): array
    {
        if ($token->isExpired()) {
            throw new RuntimeException('Your Meta Graph OAuth session has expired. Please reconnect your Instagram Professional account.');
        }

        if (empty($token->account_id)) {
            throw new RuntimeException('No Instagram Professional/Business account is linked to this Meta login.');
        }

        $version = config('services.instagram.graph_version', 'v21.0');
        $response = Http::timeout(10)->get("https://graph.facebook.com/{$version}/{$token->account_id}/media", [
            'fields' => 'id,caption,media_type,media_product_type,media_url,thumbnail_url,permalink,timestamp',
            'limit' => 50,
            'access_token' => $token->access_token,
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('Meta Graph API media lookup failed (HTTP ' . $response->status() . ').');
        }

        $items = $response->json('data', []);
        $matched = null;
        foreach ($items as $item) {
            $permalink = (string) ($item['permalink'] ?? '');
            if ($permalink !== '' && str_contains($permalink, $shortcode)) {
                $matched = $item;
                break;
            }
        }

        if (! $matched) {
            throw new RuntimeException('This URL does not belong to the connected Instagram Professional account, or is outside the recent authorized media feed.');
        }

        $mediaUrl = $matched['media_url'] ?? null;
        $authorizedDownload = is_string($mediaUrl)
            && $mediaUrl !== ''
            && $this->isAllowedMediaCdnUrl($mediaUrl);

        return [
            'media_id' => $matched['id'] ?? null,
            'shortcode' => $shortcode,
            'username' => $token->username,
            'media_type' => $matched['media_type'] ?? 'VIDEO',
            'media_product_type' => $matched['media_product_type'] ?? null,
            'caption' => $matched['caption'] ?? '',
            'thumbnail_url' => $matched['thumbnail_url'] ?? null,
            'permalink' => $matched['permalink'] ?? null,
            'timestamp' => $matched['timestamp'] ?? null,
            'authorized_download_available' => $authorizedDownload,
            'authorized_media_url' => $authorizedDownload ? $mediaUrl : null,
        ];
    }

    public function isAllowedMediaCdnUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);
        foreach (self::ALLOWED_MEDIA_CDN_SUFFIXES as $suffix) {
            if (str_ends_with($host, $suffix)) {
                return true;
            }
        }

        return false;
    }

    private function appId(): ?string
    {
        $val = SystemSetting::getValue('meta_app_id');

        return is_string($val) && trim($val) !== '' ? trim($val) : config('services.instagram.app_id');
    }

    private function appSecret(): ?string
    {
        $val = SystemSetting::getValue('meta_app_secret');

        return is_string($val) && trim($val) !== '' ? trim($val) : config('services.instagram.app_secret');
    }
}

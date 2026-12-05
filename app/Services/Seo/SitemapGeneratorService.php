<?php

namespace App\Services\Seo;

use App\Services\Security\SsrfGuardService;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;

class SitemapGeneratorService
{
    public function __construct(private readonly SsrfGuardService $ssrfGuard)
    {
    }

    public function generate(string $rawUrl, int $maxPages = 25, string $changeFreq = 'weekly'): array
    {
        $seedUrl = $this->ssrfGuard->validateAndNormalizeUrl($rawUrl);
        $maxPages = max(1, min(50, $maxPages));

        $parsedSeed = parse_url($seedUrl);
        $baseHost = strtolower($parsedSeed['host'] ?? '');
        $baseScheme = strtolower($parsedSeed['scheme'] ?? 'https');

        $queue = [$this->normalizeUrl($seedUrl)];
        $visited = [];
        $urls = [];

        while (! empty($queue) && count($urls) < $maxPages) {
            $current = array_shift($queue);
            if (isset($visited[$current])) {
                continue;
            }
            $visited[$current] = true;

            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'ToolsWallet-Sitemap-Bot/1.0',
                ])->withOptions([
                    'allow_redirects' => ['max' => 2],
                    'timeout' => 6,
                    'connect_timeout' => 4,
                    'verify' => $this->ssrfGuard->caVerifyOption(),
                ])->get($current);

                if (! $response->successful()) {
                    continue;
                }

                $contentType = strtolower($response->header('Content-Type') ?? '');
                if ($contentType !== '' && ! str_contains($contentType, 'text/html')) {
                    continue;
                }

                $urls[] = [
                    'loc' => $current,
                    'lastmod' => now()->toDateString(),
                    'changefreq' => $changeFreq,
                    'priority' => $current === $this->normalizeUrl($seedUrl) ? '1.0' : '0.8',
                ];

                if (count($urls) >= $maxPages) {
                    break;
                }

                $html = $response->body();
                if (strlen($html) > 2 * 1024 * 1024) {
                    continue;
                }

                libxml_use_internal_errors(true);
                $dom = new DOMDocument();
                @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
                libxml_clear_errors();
                $xpath = new DOMXPath($dom);

                $links = $xpath->query('//a[@href]');
                if ($links) {
                    foreach ($links as $node) {
                        $href = trim($node->getAttribute('href'));
                        $resolved = $this->resolveUrl($href, $baseScheme, $baseHost, $current);
                        if ($resolved && ! isset($visited[$resolved]) && count($visited) + count($queue) < $maxPages * 3) {
                            $queue[] = $resolved;
                        }
                    }
                }
            } catch (\Throwable) {
                continue;
            }
        }

        $xml = $this->buildXml($urls);

        return [
            'seed_url' => $seedUrl,
            'count' => count($urls),
            'urls' => $urls,
            'xml' => $xml,
        ];
    }

    private function resolveUrl(string $href, string $scheme, string $host, string $current): ?string
    {
        if ($href === '' || str_starts_with($href, '#') || preg_match('#^(mailto|tel|javascript):#i', $href)) {
            return null;
        }

        if (str_starts_with($href, '//')) {
            $href = $scheme . ':' . $href;
        } elseif (str_starts_with($href, '/')) {
            $href = $scheme . '://' . $host . $href;
        } elseif (! preg_match('#^https?://#i', $href)) {
            $baseDir = rtrim(dirname(parse_url($current, PHP_URL_PATH) ?: '/'), '/');
            $href = $scheme . '://' . $host . $baseDir . '/' . ltrim($href, './');
        }

        $parts = parse_url($href);
        if (! $parts || empty($parts['host']) || strcasecmp($parts['host'], $host) !== 0) {
            return null;
        }

        $path = $parts['path'] ?? '/';
        if (preg_match('#\.(jpg|jpeg|png|gif|webp|svg|pdf|zip|css|js|ico|woff2?)$#i', $path)) {
            return null;
        }

        return $this->normalizeUrl($href);
    }

    private function normalizeUrl(string $url): string
    {
        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? 'https');
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '/';
        $path = $path === '' ? '/' : $path;

        return "{$scheme}://{$host}{$path}";
    }

    private function buildXml(array $urls): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
            $lines[] = "    <lastmod>{$item['lastmod']}</lastmod>";
            $lines[] = "    <changefreq>{$item['changefreq']}</changefreq>";
            $lines[] = "    <priority>{$item['priority']}</priority>";
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines);
    }
}

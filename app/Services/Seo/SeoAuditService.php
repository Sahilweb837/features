<?php

namespace App\Services\Seo;

use App\Services\Security\SsrfGuardService;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SeoAuditService
{
    public function __construct(private readonly SsrfGuardService $ssrfGuard)
    {
    }

    public function audit(string $rawUrl): array
    {
        $url = $this->ssrfGuard->validateAndNormalizeUrl($rawUrl);
        $start = microtime(true);

        $response = Http::withHeaders([
            'User-Agent' => 'ToolsWallet-SEO-Auditor/1.0 (+https://toolswallet.local)',
            'Accept' => 'text/html,application/xhtml+xml',
        ])->withOptions([
            'allow_redirects' => ['max' => 3, 'strict' => true],
            'timeout' => 12,
            'connect_timeout' => 5,
            'verify' => $this->ssrfGuard->caVerifyOption(),
        ])->get($url);

        $elapsedMs = (int) round((microtime(true) - $start) * 1000);
        $body = $response->body();

        if (strlen($body) > 5 * 1024 * 1024) {
            throw new RuntimeException('Page exceeds the 5MB analysis limit.');
        }

        $statusCode = $response->status();
        $sizeKb = round(strlen($body) / 1024, 2);
        $parsedUrl = parse_url($url);
        $host = $parsedUrl['host'] ?? '';
        $isHttps = strtolower($parsedUrl['scheme'] ?? '') === 'https';

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $body);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        $title = trim($xpath->query('//title')->item(0)?->textContent ?? '');
        $metaDesc = trim($xpath->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="description"]/@content')->item(0)?->nodeValue ?? '');
        $canonical = trim($xpath->query('//link[translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="canonical"]/@href')->item(0)?->nodeValue ?? '');
        $viewport = trim($xpath->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="viewport"]/@content')->item(0)?->nodeValue ?? '');
        $robots = strtolower(trim($xpath->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="robots"]/@content')->item(0)?->nodeValue ?? ''));

        $ogTitle = trim($xpath->query('//meta[@property="og:title"]/@content')->item(0)?->nodeValue ?? '');
        $ogDesc = trim($xpath->query('//meta[@property="og:description"]/@content')->item(0)?->nodeValue ?? '');
        $ogImage = trim($xpath->query('//meta[@property="og:image"]/@content')->item(0)?->nodeValue ?? '');

        $h1Nodes = $xpath->query('//h1');
        $h1Count = $h1Nodes ? $h1Nodes->length : 0;
        $h1Text = $h1Count > 0 ? trim($h1Nodes->item(0)->textContent) : '';
        $h2Count = $xpath->query('//h2')?->length ?? 0;

        $imgNodes = $xpath->query('//img');
        $imagesTotal = $imgNodes ? $imgNodes->length : 0;
        $imagesMissingAlt = 0;
        if ($imgNodes) {
            foreach ($imgNodes as $img) {
                $alt = trim($img->getAttribute('alt'));
                if ($alt === '') {
                    $imagesMissingAlt++;
                }
            }
        }

        $linkNodes = $xpath->query('//a[@href]');
        $internalLinks = 0;
        $externalLinks = 0;
        if ($linkNodes) {
            foreach ($linkNodes as $link) {
                $href = trim($link->getAttribute('href'));
                if ($href === '' || str_starts_with($href, '#') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:')) {
                    continue;
                }
                $linkHost = parse_url($href, PHP_URL_HOST);
                if (! $linkHost || strcasecmp($linkHost, $host) === 0) {
                    $internalLinks++;
                } else {
                    $externalLinks++;
                }
            }
        }

        $schemaCount = $xpath->query('//script[@type="application/ld+json"]')?->length ?? 0;
        $bodyText = trim(preg_replace('/\s+/', ' ', strip_tags($xpath->query('//body')->item(0)?->textContent ?? '')));
        $wordCount = $bodyText === '' ? 0 : count(explode(' ', $bodyText));

        $issues = [];
        $warnings = [];
        $passed = [];

        // Evaluate checks
        if ($isHttps) {
            $passed[] = ['check' => 'HTTPS Encryption', 'detail' => 'Site is served securely over HTTPS.'];
        } else {
            $issues[] = ['check' => 'Missing HTTPS', 'detail' => 'Site is not using HTTPS. Enable SSL/TLS immediately for rankings and user trust.'];
        }

        if ($statusCode >= 200 && $statusCode < 300) {
            $passed[] = ['check' => 'HTTP Status', 'detail' => "Returned healthy HTTP {$statusCode} status."];
        } else {
            $issues[] = ['check' => 'HTTP Status Error', 'detail' => "Page returned HTTP {$statusCode}."];
        }

        if ($title === '') {
            $issues[] = ['check' => 'Missing Title Tag', 'detail' => 'No <title> tag found. Add a unique 50-60 character title.'];
        } elseif (mb_strlen($title) < 25 || mb_strlen($title) > 65) {
            $warnings[] = ['check' => 'Title Length', 'detail' => 'Title is ' . mb_strlen($title) . ' chars. Aim for 30-65 characters for optimal SERP display.'];
        } else {
            $passed[] = ['check' => 'Title Tag', 'detail' => 'Optimal length (' . mb_strlen($title) . ' chars).'];
        }

        if ($metaDesc === '') {
            $issues[] = ['check' => 'Missing Meta Description', 'detail' => 'Add a compelling 120-155 character meta description to improve CTR.'];
        } elseif (mb_strlen($metaDesc) < 70 || mb_strlen($metaDesc) > 165) {
            $warnings[] = ['check' => 'Meta Description Length', 'detail' => 'Meta description is ' . mb_strlen($metaDesc) . ' chars (recommended: 70-160).'];
        } else {
            $passed[] = ['check' => 'Meta Description', 'detail' => 'Well-sized (' . mb_strlen($metaDesc) . ' chars).'];
        }

        if ($h1Count === 0) {
            $issues[] = ['check' => 'Missing H1 Heading', 'detail' => 'Every page should have exactly one primary <h1> heading.'];
        } elseif ($h1Count > 1) {
            $warnings[] = ['check' => 'Multiple H1 Tags', 'detail' => "Found {$h1Count} <h1> tags. Prefer a single H1 for clear hierarchy."];
        } else {
            $passed[] = ['check' => 'H1 Structure', 'detail' => 'Single primary H1 heading detected.'];
        }

        if ($canonical !== '') {
            $passed[] = ['check' => 'Canonical URL', 'detail' => "Canonical tag points to {$canonical}."];
        } else {
            $warnings[] = ['check' => 'Missing Canonical Tag', 'detail' => 'Add <link rel="canonical"> to prevent duplicate content issues.'];
        }

        if ($viewport !== '') {
            $passed[] = ['check' => 'Mobile Viewport', 'detail' => 'Responsive viewport meta tag is configured.'];
        } else {
            $issues[] = ['check' => 'Missing Viewport Tag', 'detail' => 'Add <meta name="viewport" content="width=device-width, initial-scale=1"> for mobile SEO.'];
        }

        if (str_contains($robots, 'noindex')) {
            $issues[] = ['check' => 'Noindex Detected', 'detail' => 'Meta robots contains "noindex" — search engines will not index this page.'];
        } else {
            $passed[] = ['check' => 'Indexability', 'detail' => 'No blocking noindex directive found.'];
        }

        if ($imagesTotal > 0 && $imagesMissingAlt > 0) {
            $warnings[] = ['check' => 'Images Missing Alt Text', 'detail' => "{$imagesMissingAlt} of {$imagesTotal} images are missing alt attributes."];
        } elseif ($imagesTotal > 0) {
            $passed[] = ['check' => 'Image Alt Attributes', 'detail' => "All {$imagesTotal} images have alt text."];
        }

        if ($ogTitle !== '' && $ogImage !== '') {
            $passed[] = ['check' => 'Open Graph Tags', 'detail' => 'og:title and og:image are present for social sharing.'];
        } else {
            $warnings[] = ['check' => 'Incomplete Open Graph', 'detail' => 'Add og:title, og:description, and og:image for rich social previews.'];
        }

        if ($schemaCount > 0) {
            $passed[] = ['check' => 'Structured Data (JSON-LD)', 'detail' => "Detected {$schemaCount} JSON-LD schema block(s)."];
        } else {
            $warnings[] = ['check' => 'No JSON-LD Schema', 'detail' => 'Consider adding Schema.org JSON-LD for rich snippets.'];
        }

        if ($elapsedMs > 1800) {
            $warnings[] = ['check' => 'Slow Server Response', 'detail' => "TTFB/fetch took {$elapsedMs}ms. Optimize caching and server speed."];
        } else {
            $passed[] = ['check' => 'Response Speed', 'detail' => "Fetched in {$elapsedMs}ms."];
        }

        $score = max(0, min(100, 100 - (count($issues) * 14) - (count($warnings) * 5)));

        return [
            'url' => $url,
            'domain' => $host,
            'score' => $score,
            'issues' => $issues,
            'warnings' => $warnings,
            'passed' => $passed,
            'meta' => [
                'status_code' => $statusCode,
                'response_ms' => $elapsedMs,
                'size_kb' => $sizeKb,
                'title' => $title,
                'description' => $metaDesc,
                'canonical' => $canonical,
                'h1_count' => $h1Count,
                'h1_text' => $h1Text,
                'h2_count' => $h2Count,
                'word_count' => $wordCount,
                'images_total' => $imagesTotal,
                'images_missing_alt' => $imagesMissingAlt,
                'internal_links' => $internalLinks,
                'external_links' => $externalLinks,
                'schema_blocks' => $schemaCount,
                'og_title' => $ogTitle,
                'og_description' => $ogDesc,
            ],
        ];
    }
}

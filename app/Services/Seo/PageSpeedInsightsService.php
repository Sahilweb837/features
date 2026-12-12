<?php

namespace App\Services\Seo;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PageSpeedInsightsService
{
    private const ENDPOINT = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed';

    public function analyze(string $url, string $strategy = 'mobile'): array
    {
        $reportKey = 'pagespeed:report:' . hash('sha256', $strategy . '|' . $url);
        $quotaKey = 'pagespeed:quota:' . hash('sha256', (string) config('services.pagespeed.api_key'));
        $cached = Cache::get($reportKey);
        if ($cached && $cached['checked_at'] > now()->subHours(6)->timestamp) {
            return $cached['report'] + ['cached_at' => $cached['checked_at']];
        }

        $notice = Cache::get($quotaKey);
        if (! $notice) {
            $lock = Cache::lock($reportKey . ':running', 120);
            if ($lock->get()) {
                try {
                    $report = $this->fetchReport($url, $strategy, $quotaKey);
                    Cache::put($reportKey, ['report' => $report, 'checked_at' => now()->timestamp], now()->addDays(7));
                    return $report;
                } catch (ConnectionException) {
                    $notice = 'Google PageSpeed could not be reached. Try again later.';
                } catch (RuntimeException $error) {
                    $notice = $error->getMessage();
                } finally {
                    $lock->release();
                }
            } else {
                $notice = 'A PageSpeed test for this page and device is already running. Check again shortly.';
            }
        }

        if ($cached) {
            return $cached['report'] + ['cached_at' => $cached['checked_at'], 'notice' => $notice];
        }
        throw new RuntimeException($notice);
    }

    private function fetchReport(string $url, string $strategy, string $quotaKey): array
    {
        $query = [
            'url=' . rawurlencode($url),
            'strategy=' . rawurlencode($strategy),
            'locale=en',
        ];

        foreach (['performance', 'accessibility', 'best-practices', 'seo'] as $category) {
            $query[] = 'category=' . rawurlencode($category);
        }

        $apiKey = config('services.pagespeed.api_key');
        if (is_string($apiKey) && $apiKey !== '') {
            $query[] = 'key=' . rawurlencode($apiKey);
        }

        $response = Http::acceptJson()
            ->timeout(90)
            ->connectTimeout(10)
            ->get(self::ENDPOINT . '?' . implode('&', $query));

        if (! $response->successful()) {
            $error = strtolower((string) $response->json('error.message'));
            $daily = str_contains($error, 'queries per day') || $response->json('error.errors.0.reason') === 'dailyLimitExceeded';
            if ($daily || $response->status() === 429) {
                $message = $daily
                    ? 'Google PageSpeed has reached its daily query limit. Fresh Lighthouse results will be available after quota is restored.'
                    : 'Google PageSpeed is rate-limiting requests. Try again later.';
                $delay = (int) $response->header('Retry-After');
                Cache::put($quotaKey, $message, $delay > 0 ? $delay : ($daily ? 3600 : 60));
                throw new RuntimeException($message);
            }

            throw new RuntimeException('Google PageSpeed could not complete this test.');
        }

        $lighthouse = $response->json('lighthouseResult');
        if (! is_array($lighthouse) || ! isset($lighthouse['categories'])) {
            throw new RuntimeException('PageSpeed Insights returned an incomplete report. Try again in a moment.');
        }

        $audits = $lighthouse['audits'] ?? [];
        $categories = [];
        foreach (['performance', 'accessibility', 'best-practices', 'seo'] as $id) {
            $category = $lighthouse['categories'][$id] ?? null;
            if (! is_array($category)) {
                continue;
            }
            $categories[$id] = [
                'title' => $category['title'] ?? ucfirst($id),
                'score' => isset($category['score']) && is_numeric($category['score'])
                    ? (int) round($category['score'] * 100)
                    : null,
            ];
        }

        $metrics = [];
        foreach ([
            'first-contentful-paint' => 'First Contentful Paint',
            'largest-contentful-paint' => 'Largest Contentful Paint',
            'speed-index' => 'Speed Index',
            'total-blocking-time' => 'Total Blocking Time',
            'cumulative-layout-shift' => 'Cumulative Layout Shift',
            'interactive' => 'Time to Interactive',
        ] as $id => $label) {
            if (isset($audits[$id])) {
                $metrics[] = [
                    'id' => $id,
                    'label' => $label,
                    'value' => $audits[$id]['displayValue'] ?? 'Not available',
                    'score' => $audits[$id]['score'] ?? null,
                ];
            }
        }

        $opportunities = [];
        foreach ($audits as $audit) {
            if (! is_array($audit)
                || ($audit['scoreDisplayMode'] ?? '') !== 'numeric'
                || ! isset($audit['score'])
                || $audit['score'] >= 0.9
                || ! in_array($audit['details']['type'] ?? '', ['opportunity', 'table'], true)) {
                continue;
            }

            $opportunities[] = [
                'title' => $audit['title'] ?? 'Review this audit',
                'detail' => trim(implode(' ', array_filter([
                    $audit['displayValue'] ?? null,
                    strip_tags($audit['description'] ?? ''),
                ]))),
                'savings' => $audit['details']['overallSavingsMs'] ?? null,
            ];
        }

        usort($opportunities, fn (array $a, array $b): int => ($b['savings'] ?? 0) <=> ($a['savings'] ?? 0));

        $screenshot = data_get($lighthouse, 'fullPageScreenshot.screenshot.data')
            ?? data_get($audits, 'final-screenshot.details.data');

        if (! is_string($screenshot)
            || strlen($screenshot) > 3 * 1024 * 1024
            || ! preg_match('/^data:image\/(?:jpeg|png);base64,/', $screenshot)) {
            $screenshot = null;
        }

        $fieldMetrics = [];
        foreach ([
            'LARGEST_CONTENTFUL_PAINT_MS' => 'Largest Contentful Paint',
            'CUMULATIVE_LAYOUT_SHIFT_SCORE' => 'Cumulative Layout Shift',
            'INTERACTION_TO_NEXT_PAINT' => 'Interaction to Next Paint',
            'FIRST_CONTENTFUL_PAINT_MS' => 'First Contentful Paint',
            'EXPERIMENTAL_TIME_TO_FIRST_BYTE' => 'Time to First Byte',
        ] as $id => $label) {
            $metric = data_get($response->json(), "loadingExperience.metrics.{$id}");
            if (is_array($metric)) {
                $fieldMetrics[] = [
                    'label' => $label,
                    'value' => $id === 'CUMULATIVE_LAYOUT_SHIFT_SCORE'
                        ? number_format(((float) ($metric['percentile'] ?? 0)) / 1000, 3)
                        : ($metric['percentile'] ?? null),
                    'unit' => $id === 'CUMULATIVE_LAYOUT_SHIFT_SCORE' ? '' : 'ms',
                    'category' => $metric['category'] ?? null,
                ];
            }
        }

        return [
            'strategy' => $strategy,
            'final_url' => $lighthouse['finalDisplayedUrl'] ?? $lighthouse['finalUrl'] ?? $url,
            'fetch_time' => $lighthouse['fetchTime'] ?? null,
            'lighthouse_version' => $lighthouse['lighthouseVersion'] ?? null,
            'categories' => $categories,
            'metrics' => $metrics,
            'field_data' => [
                'category' => data_get($response->json(), 'loadingExperience.overall_category'),
                'metrics' => $fieldMetrics,
            ],
            'opportunities' => array_slice($opportunities, 0, 8),
            'screenshot' => $screenshot,
        ];
    }
}

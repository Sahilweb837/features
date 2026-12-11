<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Models\SeoAudit;
use App\Services\Security\SsrfGuardService;
use App\Services\Seo\RobotsTxtService;
use App\Services\Seo\SeoAuditService;
use App\Services\Seo\PageSpeedInsightsService;
use App\Services\Seo\SitemapGeneratorService;
use App\Services\ToolTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class SeoToolController extends Controller
{
    public function showAudit(Request $request): View
    {
        $recentAudits = SeoAudit::query()
            ->when($request->user(), fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest('created_at')
            ->limit(6)
            ->get();

        return view('tools.seo.audit', compact('recentAudits'));
    }

    public function runAudit(
        Request $request,
        SeoAuditService $auditService,
        PageSpeedInsightsService $pageSpeed,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
            'strategy' => ['nullable', 'in:mobile,desktop'],
        ]);

        $start = microtime(true);

        try {
            $report = $auditService->audit($data['url']);
            try {
                $report['pagespeed'] = $pageSpeed->analyze($report['url'], $data['strategy'] ?? 'mobile');
            } catch (\Throwable $pageSpeedError) {
                $report['pagespeed'] = [
                    'error' => $pageSpeedError->getMessage(),
                    'strategy' => $data['strategy'] ?? 'mobile',
                ];
            }
            $elapsedMs = (int) round((microtime(true) - $start) * 1000);

            $storedReport = $report;
            unset($storedReport['pagespeed']['screenshot']);

            SeoAudit::create([
                'user_id' => $request->user()?->id,
                'url' => $report['url'],
                'domain' => $report['domain'],
                'score' => $report['score'],
                'issues_count' => count($report['issues']),
                'warnings_count' => count($report['warnings']),
                'passed_count' => count($report['passed']),
                'report_json' => $storedReport,
                'created_at' => now(),
            ]);

            $telemetry->record($request, 'seo-audit', $elapsedMs, 'success', ['domain' => $report['domain']]);

            return response()->json(['ok' => true, 'report' => $report]);
        } catch (\Throwable $e) {
            $telemetry->record($request, 'seo-audit', 0, 'failed', ['error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function showSitemap(): View
    {
        return view('tools.seo.sitemap');
    }

    public function runSitemap(
        Request $request,
        SitemapGeneratorService $sitemapService,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
            'max_pages' => ['nullable', 'integer', 'min:1', 'max:50'],
            'changefreq' => ['nullable', 'in:daily,weekly,monthly,yearly'],
        ]);

        $start = microtime(true);

        try {
            $result = $sitemapService->generate(
                $data['url'],
                (int) ($data['max_pages'] ?? 20),
                $data['changefreq'] ?? 'weekly'
            );

            $elapsedMs = (int) round((microtime(true) - $start) * 1000);
            $telemetry->record($request, 'sitemap-generator', $elapsedMs, 'success', ['urls' => $result['count']]);

            return response()->json(['ok' => true, 'result' => $result]);
        } catch (\Throwable $e) {
            $telemetry->record($request, 'sitemap-generator', 0, 'failed', ['error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function showRobots(): View
    {
        return view('tools.seo.robots');
    }

    public function runRobots(
        Request $request,
        RobotsTxtService $robotsService,
        ToolTelemetryService $telemetry
    ): JsonResponse|Response {
        $data = $request->validate([
            'default_policy' => ['required', 'in:allow,disallow'],
            'crawl_delay' => ['nullable', 'integer', 'min:0', 'max:120'],
            'disallow_paths' => ['nullable', 'string', 'max:3000'],
            'allow_paths' => ['nullable', 'string', 'max:3000'],
            'blocked_bots' => ['nullable', 'array'],
            'blocked_bots.*' => ['string', 'max:60'],
            'sitemap_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $content = $robotsService->build($data);
        $telemetry->record($request, 'robots-txt', 5, 'success');

        return response()->json(['ok' => true, 'content' => $content]);
    }

    public function showMetaTags(): View
    {
        return view('tools.seo.meta-tags');
    }

    public function showInspector(): View
    {
        return view('tools.seo.inspector');
    }

    public function runInspector(
        Request $request,
        SsrfGuardService $ssrfGuard,
        ToolTelemetryService $telemetry
    ): JsonResponse {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
        ]);

        $start = microtime(true);
        try {
            $safeUrl = $ssrfGuard->validateAndNormalizeUrl($data['url']);
            $response = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'ToolsWallet-Inspector/1.0'])
                ->withOptions([
                    'allow_redirects' => ['max' => 5, 'track_redirects' => true],
                    'verify' => $ssrfGuard->caVerifyOption(),
                ])
                ->get($safeUrl);

            $elapsedMs = (int) round((microtime(true) - $start) * 1000);
            $redirects = $response->handlerStats()['redirect_count'] ?? 0;

            $headers = [];
            foreach ($response->headers() as $k => $vals) {
                $headers[$k] = implode(', ', $vals);
            }

            $telemetry->record($request, 'http-inspector', $elapsedMs, 'success');

            return response()->json([
                'ok' => true,
                'result' => [
                    'url' => $safeUrl,
                    'status' => $response->status(),
                    'response_ms' => $elapsedMs,
                    'redirects' => $redirects,
                    'size_kb' => round(strlen($response->body()) / 1024, 2),
                    'headers' => $headers,
                ],
            ]);
        } catch (\Throwable $e) {
            $telemetry->record($request, 'http-inspector', 0, 'failed', ['error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }
}

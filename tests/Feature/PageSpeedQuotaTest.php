<?php

namespace Tests\Feature;

use App\Services\Seo\PageSpeedInsightsService;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class PageSpeedQuotaTest extends TestCase
{
    public function test_a_daily_limit_reuses_a_previous_report_and_pauses_other_requests(): void
    {
        Http::fakeSequence()
            ->push(['lighthouseResult' => ['categories' => ['performance' => ['score' => 0.91]]]])
            ->push(['error' => ['message' => "Quota exceeded for limit 'Queries per day'"]], 429);

        $service = app(PageSpeedInsightsService::class);
        $url = 'https://example.org/';
        $first = $service->analyze($url);
        $saved = $service->analyze($url);
        $this->assertSame($first['categories'], $saved['categories']);
        Http::assertSentCount(1);

        $this->travel(7)->hours();
        $fallback = $service->analyze($url);
        $this->assertSame($saved['cached_at'], $fallback['cached_at']);
        $this->assertStringContainsString('daily query limit', $fallback['notice']);
        try {
            $service->analyze($url, 'desktop');
            $this->fail('Desktop should have no cached report.');
        } catch (RuntimeException $error) {
            $this->assertSame($fallback['notice'], $error->getMessage());
        }
        Http::assertSentCount(2);
    }
}

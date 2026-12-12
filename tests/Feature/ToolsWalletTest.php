<?php

namespace Tests\Feature;

use App\Models\Tool;
use App\Models\User;
use App\Services\Security\SsrfGuardService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Tests\TestCase;

class ToolsWalletTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_sitemap_uses_the_public_origin_and_lists_homepage_images(): void
    {
        config(['app.url' => 'https://toolswallet.example', 'app.asset_url' => null]);

        $index = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $index->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $locations = array_map('strval', $index->xpath('/s:sitemapindex/s:sitemap/s:loc'));
        $this->assertContains('https://toolswallet.example/sitemap-core.xml', $locations);

        foreach (['tools', 'categories'] as $section) {
            $path = '/sitemap-'.$section.'.xml';
            $this->assertContains('https://toolswallet.example'.$path, $locations);
            $sectionXml = simplexml_load_string($this->get($path)->assertOk()->getContent());
            $sectionXml->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            $this->assertNotEmpty($sectionXml->xpath('/s:urlset/s:url/s:loc'));
            $this->get('/sitemap')->assertOk()->assertSee($path);
        }

        $core = simplexml_load_string($this->get('/sitemap-core.xml')->assertOk()->getContent());
        $core->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $core->registerXPathNamespace('i', 'http://www.google.com/schemas/sitemap-image/1.1');
        $images = $core->xpath('/s:urlset/s:url[s:loc="https://toolswallet.example/"]/i:image/i:loc');
        $this->assertCount(4, $images);
        foreach ($images as $image) {
            $this->assertSame('toolswallet.example', parse_url((string) $image, PHP_URL_HOST));
            $this->assertFileExists(public_path(ltrim(parse_url((string) $image, PHP_URL_PATH), '/')));
        }

        $this->get('/robots.txt')->assertSee('Sitemap: https://toolswallet.example/sitemap.xml');
        $this->get('/sitemap-guides-0.xml')->assertNotFound();
    }

    public function test_all_public_pages_and_tools_render(): void
    {
        $routes = [
            'home',
            'login',
            'register',
            'tools.seo.audit',
            'tools.seo.sitemap',
            'tools.seo.robots',
            'tools.seo.meta',
            'tools.seo.inspector',
            'tools.typing.english',
            'tools.typing.hindi',
            'tools.typing.game',
            'tools.utility.alarm',
            'tools.image.batch',
            'tools.image.compress',
            'tools.image.reduce',
            'tools.image.convert',
            'tools.pdf.images',
            'tools.pdf.text',
            'tools.data.csv',
            'tools.calc.age',
            'tools.calc.emi',
            'tools.calc.gst',
            'tools.calc.sip',
            'tools.calc.bmi',
            'tools.calc.percentage',
            'tools.calc.units',
            'tools.calc.suite',
            'tools.utility.qr',
            'tools.utility.json',
            'tools.utility.password',
            'tools.utility.words',
            'tools.utility.base64',
            'tools.utility.lorem',
            'tools.utility.case',
            'pages.privacy',
            'pages.terms',
            'pages.about',
            'pages.contact',
            'sitemap.xml',
            'robots.txt',
        ];

        foreach ($routes as $name) {
            $this->get(route($name))->assertStatus(200);
        }

        // Verify all 100+ studio tools in the catalog render cleanly
        $studioTools = \App\Services\ToolCatalogService::all();
        $this->assertGreaterThanOrEqual(100, count($studioTools));

        foreach ($studioTools as $tool) {
            if ($tool['route_name'] === 'tools.studio') {
                $this->get(route('tools.studio', ['slug' => $tool['slug']]))->assertStatus(200);
            }
        }
    }

    public function test_ssrf_guard_blocks_internal_and_metadata_targets(): void
    {
        $guard = new SsrfGuardService();

        $blocked = [
            'http://127.0.0.1/admin',
            'http://localhost/secret',
            'http://169.254.169.254/latest/meta-data/',
            'http://192.168.1.1',
            'http://10.0.0.1',
        ];

        foreach ($blocked as $url) {
            try {
                $guard->validateAndNormalizeUrl($url);
                $this->fail("Expected SSRF guard to block {$url}");
            } catch (InvalidArgumentException) {
                $this->assertTrue(true);
            }
        }
    }

    public function test_robots_txt_generator_and_telemetry_logging(): void
    {
        $res = $this->postJson(route('tools.seo.robots.run'), [
            'default_policy' => 'allow',
            'disallow_paths' => "/admin\n/private",
            'blocked_bots' => ['GPTBot'],
            'sitemap_url' => 'https://example.com/sitemap.xml',
        ]);

        $res->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertStringContainsString('Disallow: /admin', $res->json('content'));
        $this->assertStringContainsString('User-agent: GPTBot', $res->json('content'));
        $this->assertDatabaseHas('tool_usage_logs', ['status' => 'success']);
    }

    public function test_hindi_and_english_typing_results_save_to_sql(): void
    {
        $this->postJson(route('tools.typing.store'), [
            'language' => 'hi',
            'mode' => '60s',
            'wpm' => 45,
            'raw_wpm' => 48,
            'accuracy' => 96.5,
            'duration_sec' => 60,
            'errors_count' => 3,
            'guest_name' => 'Aarav',
        ])->assertStatus(200)->assertJson(['ok' => true]);

        $this->assertDatabaseHas('typing_results', [
            'language' => 'hi',
            'wpm' => 45,
            'guest_name' => 'Aarav',
        ]);
    }

    public function test_image_compression_reduction_and_conversion(): void
    {
        $file = UploadedFile::fake()->image('sample.png', 400, 400);

        $compressRes = $this->postJson(route('tools.image.compress.run'), [
            'image' => $file,
            'quality' => 70,
        ]);
        $compressRes->assertStatus(200)->assertJson(['ok' => true]);

        $convertRes = $this->postJson(route('tools.image.convert.run'), [
            'image' => UploadedFile::fake()->image('photo.jpg', 300, 300),
            'format' => 'webp',
            'quality' => 80,
        ]);
        $convertRes->assertStatus(200)->assertJsonPath('result.ext', 'webp');
    }

    public function test_admin_rbac_and_tool_toggle_enforcement(): void
    {
        $user = User::where('email', 'user@toolswallet.local')->firstOrFail();
        $admin = User::where('email', 'admin@toolswallet.local')->firstOrFail();
        $tool = Tool::where('slug', 'qr-generator')->firstOrFail();

        // Regular user cannot access admin routes
        $this->actingAs($user)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('admin.telemetry'))->assertStatus(403);

        // Admin can access dashboard, telemetry, and toggle a tool
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->getJson(route('admin.telemetry'))->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.tools.toggle', $tool))->assertRedirect();

        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'tool.toggled']);

        // Disabled tool blocks regular users
        $this->actingAs($user)->get(route('tools.utility.qr'))->assertStatus(403);
    }

    public function test_admin_telemetry_includes_recent_public_page_visits(): void
    {
        $this->get('/login')->assertOk();
        $admin = User::where('email', config('auth.admin_email'))->firstOrFail();
        $this->actingAs($admin)->getJson(route('admin.telemetry'))
            ->assertOk()
            ->assertJsonPath('recent_visits.0.path', '/login')
            ->assertJsonPath('realtime_visitors_5m', 1)
            ->assertJsonCount(1, 'recent_visits')
            ->assertJsonMissingPath('recent_visits.0.session_id');
    }

    public function test_admin_username_login_and_robots_ai_blocks(): void
    {
        $robots = $this->get(route('robots.txt'));
        $robots->assertStatus(200);
        $robots->assertSee('User-agent: GPTBot');
        $robots->assertSee('User-agent: ClaudeBot');
        $robots->assertSee('Disallow: /admin');

        $response = $this->post(route('login.post'), [
            'email' => 'admin',
            'password' => 'admin123',
        ]);
        $response->assertRedirect(route('admin.dashboard'));

        $adminPage = $this->get(route('admin.dashboard'));
        $adminPage->assertStatus(200);
        $adminPage->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }
}

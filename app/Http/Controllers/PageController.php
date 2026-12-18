<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Services\CanonicalUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PageController extends Controller
{
    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function about(): View
    {
        $toolCount = Tool::where('is_active', true)->count();
        return view('pages.about', compact('toolCount'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Log::info('ToolsWallet contact submission', [
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
        ]);

        return back()->with('status', 'Thank you, ' . $data['name'] . '. Your message has been received.');
    }

    private function sitemapSections(): array
    {
        $sitemaps = [
            ['label' => 'Main pages', 'loc' => route('sitemap.core')],
            ['label' => 'Tool categories', 'loc' => route('sitemap.categories')],
            ['label' => 'Active tools', 'loc' => route('sitemap.tools')],
            ['label' => 'How-to guides', 'loc' => route('sitemap.howto')],
        ];

        $totalPages = \App\Services\ProgrammaticSeoService::totalSitemapPages(500);
        for ($i = 1; $i <= $totalPages; $i++) {
            $sitemaps[] = [
                'label' => 'Tool guides, part '.$i,
                'loc' => route('sitemap.guides', ['page' => $i]),
            ];
        }

        return $sitemaps;
    }

    public function sitemapDirectory(): View
    {
        return view('pages.sitemap', ['sections' => $this->sitemapSections()]);
    }

    public function sitemap(): Response
    {
        $xml = view('pages.sitemap-index', ['sitemaps' => $this->sitemapSections()])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function sitemapCore(): Response
    {

        $urls = [
            [
                'loc' => route('home'),
                'priority' => '1.0',
                'changefreq' => 'daily',
                'images' => array_map(
                    fn (string $name) => config('app.asset_url')
                        ? asset('images/'.$name)
                        : CanonicalUrl::for(url('images/'.$name)),
                    ['studio-desktop.jpg', 'studio-swatches.jpg', 'task-photos.jpg', 'task-documents.jpg', 'task-data.jpg']
                ),
            ],
            ['loc' => route('pages.all_tools'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('pages.sitemap'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => route('pages.directory'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('pages.about'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('pages.contact'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('pages.privacy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['loc' => route('pages.terms'), 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['loc' => route('pages.semrush_alternative'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        return $this->urlSet($urls);
    }

    public function sitemapCategories(): Response
    {
        $urls = [];
        $categories = \App\Services\ToolCatalogService::categories();
        $activeCategories = Tool::where('is_active', true)->distinct()->pluck('category')->all();
        $catalogCategories = collect(\App\Services\ToolCatalogService::all())->pluck('category')->unique()->all();
        $mergedCategories = array_unique(array_merge($activeCategories, $catalogCategories));

        foreach ($categories as $catKey => $catLabel) {
            if (! in_array($catKey, $mergedCategories, true)) {
                continue;
            }
            $urls[] = [
                'loc' => \App\Services\CanonicalUrl::for(route('tools.category', ['category' => $catKey])),
                'priority' => '0.85',
                'changefreq' => 'daily',
            ];
        }

        return $this->urlSet($urls);
    }

    public function sitemapTools(): Response
    {
        $urls = [];
        $dbTools = Tool::orderBy('sort_order')->orderBy('slug')->get()->keyBy('slug');
        $catalogTools = collect(\App\Services\ToolCatalogService::all());

        foreach ($catalogTools as $item) {
            $dbTool = $dbTools->get($item['slug']);
            if ($dbTool && ! $dbTool->is_active) {
                continue;
            }

            $loc = $item['route_name'] === 'tools.studio'
                ? route('tools.studio', ['slug' => $item['slug']])
                : route($item['route_name']);

            $urls[] = [
                'loc' => \App\Services\CanonicalUrl::for($loc),
                'priority' => ($dbTool?->is_featured ?? $item['is_featured']) ? '0.9' : '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $dbTool?->updated_at?->toDateString() ?? now()->toDateString(),
            ];
        }

        return $this->urlSet($urls);
    }

    public function sitemapHowTo(): Response
    {
        $urls = array_map(fn ($guide) => [
            'loc' => route('seo.howto', ['slug' => $guide['slug']]),
            'priority' => '0.8',
            'changefreq' => 'weekly',
        ], array_values(\App\Services\HowToGuideService::all()));

        return $this->urlSet($urls);
    }

    public function sitemapGuides(int $page): Response
    {
        abort_if($page < 1, 404);
        $items = \App\Services\ProgrammaticSeoService::paginate($page, 500);
        abort_if(empty($items), 404);

        $urls = array_map(fn ($item) => [
            'loc' => route('seo.landing', ['slug' => $item['slug']]),
            'priority' => '0.75',
            'changefreq' => 'weekly',
        ], $items);

        return $this->urlSet($urls);
    }

    private function urlSet(array $urls): Response
    {
        return response()->view('pages.sitemap-xml', compact('urls'), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $sitemapUrl = CanonicalUrl::for(route('sitemap.xml'));
        $content = <<<TXT
# ToolsWallet Robots Policy
User-agent: GPTBot
Disallow: /

User-agent: OAI-SearchBot
Allow: /

User-agent: ChatGPT-User
Allow: /

User-agent: CCBot
Disallow: /

User-agent: Google-Extended
Disallow: /

User-agent: anthropic-ai
Disallow: /

User-agent: ClaudeBot
Disallow: /

User-agent: Claude-SearchBot
Allow: /

User-agent: Claude-User
Allow: /

User-agent: Bytespider
Disallow: /

User-agent: PerplexityBot
Allow: /

User-agent: Perplexity-User
Allow: /

User-agent: *
Allow: /
Disallow: /admin
Disallow: /dashboard
Disallow: /login
Disallow: /register
Disallow: /tools/image/download/

Sitemap: {$sitemapUrl}

TXT;

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llms(): Response
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get(['name', 'slug', 'route_name']);
        $toolLines = $tools->map(function (Tool $tool) {
            $url = $tool->route_name === 'tools.studio'
                ? route('tools.studio', ['slug' => $tool->slug])
                : route($tool->route_name);
            return '- [' . $tool->name . '](' . $url . ')';
        })->implode("\n");

        $content = "# ToolsWallet\n\n"
            . "ToolsWallet provides browser-based calculators, developer utilities, data tools, and SEO and webmaster checks. Tool behavior and data handling vary by tool; read each page before submitting sensitive information.\n\n"
            . "## Main pages\n\n"
            . '- [All tools](' . route('pages.all_tools') . ")\n"
            . '- [SEO and webmaster tools](' . route('tools.category', ['category' => 'seo']) . ")\n"
            . '- [CSV and data tools](' . route('tools.category', ['category' => 'data']) . ")\n"
            . '- [Website SEO audit](' . route('tools.seo.audit') . ")\n"
            . '- [CSV and TSV viewer](' . route('tools.data.csv') . ")\n"
            . '- [Free SEO tools overview](' . route('pages.semrush_alternative') . ")\n"
            . '- [Privacy policy](' . route('pages.privacy') . ")\n"
            . '- [XML sitemap](' . route('sitemap.xml') . ")\n\n"
            . "## Active tools\n\n{$toolLines}\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}

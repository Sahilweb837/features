<?php

namespace App\Http\Controllers;

use App\Models\Tool;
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

    public function sitemap(): Response
    {
        $today = now()->toDateString();
        $sitemaps = [
            ['loc' => route('sitemap.core'), 'lastmod' => $today],
            ['loc' => route('sitemap.howto'), 'lastmod' => $today],
        ];

        $totalPages = \App\Services\ProgrammaticSeoService::totalSitemapPages(500);
        for ($i = 1; $i <= $totalPages; $i++) {
            $sitemaps[] = [
                'loc' => route('sitemap.guides', ['page' => $i]),
                'lastmod' => $today,
            ];
        }

        $xml = view('pages.sitemap-index', compact('sitemaps'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function sitemapCore(): Response
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();
        $today = now()->toDateString();

        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => $today],
            ['loc' => route('pages.all_tools'), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => $today],
            ['loc' => route('pages.directory'), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => $today],
            ['loc' => route('pages.about'), 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $today],
            ['loc' => route('pages.contact'), 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $today],
            ['loc' => route('pages.privacy'), 'priority' => '0.4', 'changefreq' => 'yearly', 'lastmod' => $today],
            ['loc' => route('pages.terms'), 'priority' => '0.4', 'changefreq' => 'yearly', 'lastmod' => $today],
        ];

        foreach (\App\Services\ToolCatalogService::categories() as $catKey => $catLabel) {
            $urls[] = [
                'loc' => route('tools.category', ['category' => $catKey]),
                'priority' => '0.85',
                'changefreq' => 'daily',
                'lastmod' => $today,
            ];
        }

        foreach ($tools as $tool) {
            $loc = $tool->route_name === 'tools.studio'
                ? route('tools.studio', ['slug' => $tool->slug])
                : route($tool->route_name);

            $urls[] = [
                'loc' => $loc,
                'priority' => $tool->is_featured ? '0.9' : '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $tool->updated_at?->toDateString() ?? $today,
            ];
        }

        $xml = view('pages.sitemap-xml', compact('urls', 'today'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function sitemapHowTo(): Response
    {
        $today = now()->toDateString();
        $urls = array_map(fn ($guide) => [
            'loc' => route('seo.howto', ['slug' => $guide['slug']]),
            'priority' => '0.8',
            'changefreq' => 'weekly',
            'lastmod' => $today,
        ], array_values(\App\Services\HowToGuideService::all()));

        $xml = view('pages.sitemap-xml', compact('urls', 'today'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function sitemapGuides(int $page): Response
    {
        $items = \App\Services\ProgrammaticSeoService::paginate($page, 500);
        abort_if(empty($items), 404);

        $today = now()->toDateString();
        $urls = array_map(fn ($item) => [
            'loc' => route('seo.landing', ['slug' => $item['slug']]),
            'priority' => '0.75',
            'changefreq' => 'weekly',
            'lastmod' => $today,
        ], $items);

        $xml = view('pages.sitemap-xml', compact('urls', 'today'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $sitemapUrl = route('sitemap.xml');
        $content = <<<TXT
# ToolsWallet Robots Policy
User-agent: GPTBot
Disallow: /

User-agent: ChatGPT-User
Disallow: /

User-agent: CCBot
Disallow: /

User-agent: Google-Extended
Disallow: /

User-agent: anthropic-ai
Disallow: /

User-agent: ClaudeBot
Disallow: /

User-agent: Bytespider
Disallow: /

User-agent: PerplexityBot
Disallow: /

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
}

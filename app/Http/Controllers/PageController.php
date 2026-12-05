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
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();
        $today = now()->toDateString();

        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('pages.about'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('pages.contact'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('pages.privacy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['loc' => route('pages.terms'), 'priority' => '0.4', 'changefreq' => 'yearly'],
        ];

        foreach ($tools as $tool) {
            $loc = $tool->route_name === 'tools.studio'
                ? route('tools.studio', ['slug' => $tool->slug])
                : route($tool->route_name);

            $urls[] = [
                'loc' => $loc,
                'priority' => $tool->is_featured ? '0.9' : '0.8',
                'changefreq' => 'weekly',
            ];
        }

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

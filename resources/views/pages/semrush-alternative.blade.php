@extends('layouts.app')

@section('title', 'Free SEO Tools: A Practical Semrush Alternative | ToolsWallet')
@section('meta_description', 'Use no-cost website SEO checks for titles, metadata, canonicals, robots.txt, sitemaps, schema, HTTP status, and PageSpeed. See what these tools can and cannot replace.')
@section('meta_keywords', 'free seo tools, semrush alternative, website seo checker, webmaster tools, technical seo audit, sitemap generator')
@section('breadcrumb', 'SEO tools overview')

@push('head')
    @php
        $__faqItems = [
            ['q' => 'Is ToolsWallet a complete Semrush replacement?', 'a' => "No. It offers selected no-cost checks for page-level SEO and webmaster tasks, not Semrush's broad keyword, backlink, competitor, and rank-tracking datasets."],
            ['q' => 'Can these tools guarantee search traffic or rankings?', 'a' => 'No. They report or help prepare technical elements. Search engines use many signals, and no audit can promise a ranking or traffic result.'],
            ['q' => 'Does llms.txt or schema guarantee AI search citations?', 'a' => 'No. Clear content, accessible pages, and accurate structured data can help describe a site, but neither llms.txt nor schema guarantees search visibility or citations.'],
            ['q' => 'Can I use the toolkit worldwide?', 'a' => 'The web pages are intended for use in supported browsers wherever the service is reachable. Some checks depend on external services, regional connectivity, or their usage limits.'],
        ];
        $__pageSchema = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Free SEO tools overview', 'url' => route('pages.semrush_alternative'), 'description' => 'An overview of free on-page SEO and webmaster checks and their limits.'];
        $__faqPageSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]], $__faqItems)];
    @endphp
    <script type="application/ld+json">{!! json_encode($__pageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($__faqPageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<main class="max-w-5xl mx-auto px-4 sm:px-8 py-10 sm:py-16">
    <header class="max-w-3xl mb-10 sm:mb-14">
        <p class="font-mono text-xs uppercase tracking-[.18em] text-coco-500">SEO &amp; webmaster toolkit</p>
        <h1 class="font-serif text-4xl sm:text-6xl text-obsidian dark:text-alabaster mt-3">Free SEO checks for everyday site work</h1>
        <p class="text-lg sm:text-xl leading-relaxed text-coco-700 dark:text-coco-200 mt-5">ToolsWallet brings common on-page and technical checks into one place. Use it as a no-cost starting point for individual pages; it is not a full replacement for Semrush or another enterprise SEO platform.</p>
    </header>

    <section class="grid md:grid-cols-2 gap-4 mb-12" aria-label="Available SEO checks">
        <a href="{{ route('tools.seo.audit') }}" class="studio-card rounded-2xl p-6 block hover:-translate-y-0.5 transition">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">On-page website audit</h2>
            <p class="mt-2 text-coco-700 dark:text-coco-300">Review detectable page titles, descriptions, headings, canonicals, robots rules, links, and images.</p>
            <span class="inline-block mt-4 font-mono text-sm text-coco-600 dark:text-coco-200">Open SEO audit →</span>
        </a>
        <a href="{{ route('tools.seo.sitemap') }}" class="studio-card rounded-2xl p-6 block hover:-translate-y-0.5 transition">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Sitemap and crawler files</h2>
            <p class="mt-2 text-coco-700 dark:text-coco-300">Create an XML sitemap draft or review crawler directives before publishing them on your domain.</p>
            <span class="inline-block mt-4 font-mono text-sm text-coco-600 dark:text-coco-200">Explore sitemap tools →</span>
        </a>
        <a href="{{ route('tools.seo.robots') }}" class="studio-card rounded-2xl p-6 block hover:-translate-y-0.5 transition">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Robots.txt and metadata</h2>
            <p class="mt-2 text-coco-700 dark:text-coco-300">Draft crawler rules, title and description tags, Open Graph tags, and social previews.</p>
            <span class="inline-block mt-4 font-mono text-sm text-coco-600 dark:text-coco-200">Review SEO tools →</span>
        </a>
        <a href="{{ route('tools.seo.inspector') }}" class="studio-card rounded-2xl p-6 block hover:-translate-y-0.5 transition">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">HTTP and link checks</h2>
            <p class="mt-2 text-coco-700 dark:text-coco-300">Inspect public response status and related technical signals from the available webmaster utilities.</p>
            <span class="inline-block mt-4 font-mono text-sm text-coco-600 dark:text-coco-200">Open HTTP inspector →</span>
        </a>
    </section>

    <section class="studio-card rounded-2xl p-6 sm:p-8 mb-12">
        <h2 class="font-serif text-3xl text-obsidian dark:text-alabaster">What a free SEO toolkit can cover</h2>
        <p class="mt-3 leading-relaxed text-coco-700 dark:text-coco-300">For a small site or a focused page review, these tools can help check technical basics and prepare markup. Pair them with Google Search Console, analytics you control, and real browser testing. Search systems decide crawling, indexing, and ranking independently.</p>
        <div class="overflow-x-auto mt-6">
            <table class="w-full min-w-[38rem] text-left text-sm">
                <thead><tr class="border-b border-coco-200 dark:border-obsidian-border"><th class="py-3 pr-4">Task</th><th class="py-3 pr-4">ToolsWallet fit</th><th class="py-3">What needs another source</th></tr></thead>
                <tbody class="divide-y divide-coco-100 dark:divide-obsidian-border">
                    <tr><td class="py-3 pr-4">Page-level technical checks</td><td class="py-3 pr-4">Audit a public URL and review detected elements</td><td class="py-3">Confirm important results in the page source and Search Console</td></tr>
                    <tr><td class="py-3 pr-4">Sitemaps and crawler rules</td><td class="py-3 pr-4">Generate drafts and inspect common directives</td><td class="py-3">Publish on your site, then check server responses and search console reports</td></tr>
                    <tr><td class="py-3 pr-4">Performance</td><td class="py-3 pr-4">Use the PageSpeed check where available</td><td class="py-3">Lab results vary; compare with field data and real devices</td></tr>
                    <tr><td class="py-3 pr-4">Keyword research and competition</td><td class="py-3 pr-4">Basic text phrase inspection tools</td><td class="py-3">No keyword-volume database, competitor gap report, rank tracker, or backlink index</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="max-w-3xl space-y-5 mb-12">
        <h2 class="font-serif text-3xl text-obsidian dark:text-alabaster">Questions and answers</h2>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Is ToolsWallet a complete Semrush replacement?</summary><p class="mt-3 text-coco-700 dark:text-coco-300">No. It offers selected no-cost checks for page-level SEO and webmaster tasks, not Semrush's broad keyword, backlink, competitor, and rank-tracking datasets.</p></details>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Can these tools guarantee search traffic or rankings?</summary><p class="mt-3 text-coco-700 dark:text-coco-300">No. They report or help prepare technical elements. Search engines use many signals, and no audit can promise a ranking or traffic result.</p></details>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Does llms.txt or schema guarantee AI search citations?</summary><p class="mt-3 text-coco-700 dark:text-coco-300">No. Clear content, accessible pages, and accurate structured data can help describe a site, but neither llms.txt nor schema guarantees search visibility or citations.</p></details>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Can I use the toolkit worldwide?</summary><p class="mt-3 text-coco-700 dark:text-coco-300">The web pages are intended for use in supported browsers wherever the service is reachable. Some checks depend on external services, regional connectivity, or their usage limits.</p></details>
    </section>

    <a href="{{ route('pages.all_tools') }}" class="studio-btn-primary inline-flex rounded-xl px-5 py-3 font-semibold">Browse all tools</a>
</main>
@endsection

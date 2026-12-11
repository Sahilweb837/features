@extends('layouts.app')

@section('title', 'Free Online SEO, Image, PDF & Calculation Tools | ToolsWallet')
@section('meta_description', 'Use practical free tools for SEO audits, image conversion, PDFs, calculations, and everyday tasks. Clear steps, browser-friendly workflows, and no account required for most tools.')
@section('canonical', route('home'))
@section('breadcrumb', request('category') ? ucfirst(request('category')) : 'All tools')

@push('head')
@php
    $siteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'ToolsWallet',
        'url' => route('home'),
        'description' => 'Free online SEO, Image, PDF, USA Tax & India Utility Tools.',
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('home') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'ToolsWallet',
        'url' => route('home'),
    ];
    $catListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'ToolsWallet Categories',
        'itemListElement' => collect(\App\Services\ToolCatalogService::categories())->values()->map(fn ($label, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $label,
        ])->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($siteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($catListSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $initialCategory = request('category', 'all');
    $categoryMeta = \App\Services\ToolCatalogService::categories();
    $grouped = $tools->groupBy('category');
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10" x-data="{ category: '{{ $initialCategory }}', search: '', ready: false }" x-init="requestAnimationFrame(() => ready = true)">
    <!-- Fast SaaS Skeleton Loader (resolves immediately on mount) -->
    <div x-show="!ready" class="space-y-6 mb-8">
        <div class="h-44 rounded-2xl tw-skeleton border border-coco-200/60 dark:border-obsidian-border"></div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="h-24 rounded-xl tw-skeleton"></div>
            <div class="h-24 rounded-xl tw-skeleton"></div>
            <div class="h-24 rounded-xl tw-skeleton"></div>
        </div>
    </div>

    <div x-show="ready" x-transition.opacity.duration.150ms>
    <!-- Hero Header -->
    <section class="studio-card p-6 sm:p-10 mb-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-coco-100/80 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border font-mono text-[10px] uppercase tracking-[0.16em] text-coco-700 dark:text-coco-300 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-coco-600 dark:bg-coco-300"></span>
                    <span>COCO &amp; WHITE STUDIO &middot; {{ $tools->count() }}+ FREE TOOLS</span>
                </div>
                <h1 class="font-serif text-5xl sm:text-6xl font-bold tracking-tight text-obsidian dark:text-alabaster leading-[1.08]">
                    Useful tools. Clear results.
                </h1>
                <p class="mt-3 text-base sm:text-lg text-coco-600 dark:text-coco-300 max-w-2xl leading-relaxed">
                    {{ $tagline }} Find an SEO checker, image or PDF utility, calculator, or writing tool and get straight to the task.
                </p>
            </div>

            <div class="w-full lg:w-80 relative">
                <svg class="w-4 h-4 text-coco-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <label class="sr-only" for="tool-search">Search tools</label>
                <input id="tool-search" x-model="search" type="search" placeholder="Search {{ $tools->count() }} tools..." class="studio-input !pl-10 !py-3 text-sm">
            </div>
        </div>

        <!-- Filter Pills + Count (Horizontal scroll on mobile, wrap on desktop) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-7">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-2 sm:pb-0 sm:flex-wrap no-scrollbar">
                <button @click="category = 'all'"
                        :class="category === 'all' ? 'bg-[#4A3525] text-alabaster-pure dark:bg-coco-300 dark:text-obsidian' : 'text-coco-700 dark:text-coco-200 hover:bg-coco-100/70 dark:hover:bg-obsidian-soft'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition whitespace-nowrap shrink-0">
                    All tools
                </button>
                @foreach($categoryMeta as $key => $label)
                    <button @click="category = '{{ $key }}'"
                            :class="category === '{{ $key }}' ? 'bg-[#4A3525] text-alabaster-pure dark:bg-coco-300 dark:text-obsidian' : 'text-coco-700 dark:text-coco-200 hover:bg-coco-100/70 dark:hover:bg-obsidian-soft'"
                            class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition whitespace-nowrap shrink-0">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <span class="font-mono text-xs text-coco-400 tabular-nums shrink-0">{{ $tools->count() }} tools</span>
        </div>
    </section>

    <!-- Popular Today Strip -->
    @php $featuredTools = $tools->where('is_featured', true)->take(6); @endphp
    @if($featuredTools->isNotEmpty())
        <section x-show="category === 'all' && search === ''" class="mb-10">
            <div class="flex items-baseline justify-between mb-4">
                <h2 class="font-serif text-2xl font-semibold text-obsidian dark:text-alabaster">Popular today</h2>
                <span class="font-mono text-[11px] uppercase tracking-wider text-coco-400">Most used</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($featuredTools as $ft)
                    <a href="{{ $ft->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $ft->slug]) : route($ft->route_name) }}"
                       class="bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/80 dark:border-obsidian-border rounded-xl p-4 flex items-center justify-between gap-3 hover:border-coco-500 transition">
                        <div class="min-w-0">
                            <div class="font-mono text-[10px] uppercase tracking-wider text-coco-500">{{ $categoryMeta[$ft->category] ?? $ft->category }}</div>
                            <div class="text-sm font-semibold text-obsidian dark:text-alabaster truncate mt-0.5">{{ $ft->name }}</div>
                        </div>
                        <span class="text-coco-400 text-sm shrink-0">&#8599;</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="grid gap-5 lg:grid-cols-[1.15fr_.85fr] mb-10" aria-labelledby="seo-workbench-title">
        <div class="studio-card p-6 sm:p-8">
            <h2 id="seo-workbench-title" class="font-serif text-2xl sm:text-3xl font-semibold text-obsidian dark:text-alabaster">A practical SEO workbench</h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-coco-600 dark:text-coco-300">Check the page you control, inspect its crawl and index signals, then make a focused update. These tools report observable page evidence; they do not promise rankings.</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('tools.seo.audit') }}" class="studio-btn-primary">Run a page audit</a>
                <a href="{{ route('tools.seo.sitemap') }}" class="studio-btn-secondary">Build a sitemap</a>
                <a href="{{ route('pages.directory') }}" class="studio-btn-secondary">Browse all tools</a>
            </div>
        </div>
        <div class="bg-[#F5F1EA] dark:bg-obsidian-soft rounded-2xl border border-coco-200/70 dark:border-obsidian-border p-6 sm:p-8">
            <h2 class="font-serif text-xl font-semibold text-obsidian dark:text-alabaster">A useful first pass</h2>
            <ol class="mt-3 space-y-2 text-sm leading-6 text-coco-600 dark:text-coco-300 list-decimal list-inside">
                <li>Confirm the page returns the intended status and can be crawled.</li>
                <li>Review its title, description, canonical, headings, and image text.</li>
                <li>Fix the highest-impact issue, then check the rendered page again.</li>
            </ol>
            <a href="{{ route('seo.howto', ['slug' => 'how-to-seo-audit']) }}" class="inline-block mt-4 text-sm font-semibold text-coco-700 dark:text-coco-300 hover:underline">Read the SEO audit guide &rarr;</a>
        </div>
    </section>

    <section class="mb-10" aria-labelledby="seo-next-steps-title">
        <div class="flex flex-wrap items-baseline justify-between gap-3 mb-4">
            <div>
                <h2 id="seo-next-steps-title" class="font-serif text-2xl font-semibold text-obsidian dark:text-alabaster">Continue with the page details</h2>
                <p class="mt-1 text-sm text-coco-600 dark:text-coco-300">Use the tool that matches the change you need to make.</p>
            </div>
            <a href="{{ route('tools.category', ['category' => 'seo']) }}" class="text-sm font-medium text-coco-700 dark:text-coco-300 hover:underline">All SEO tools &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
            @foreach([
                ['robots-txt', 'Set crawler rules', 'Draft allow and disallow directives for pages you manage.'],
                ['meta-tags', 'Write page metadata', 'Prepare a title and description, then review social sharing tags.'],
                ['schema-jsonld', 'Describe page content', 'Generate structured data from facts visible on the page.'],
                ['hreflang-generator', 'Connect language versions', 'Draft locale annotations for equivalent translated pages.'],
            ] as [$slug, $label, $description])
                @php $seoTool = $tools->firstWhere('slug', $slug); @endphp
                @if($seoTool)
                    <a href="{{ $seoTool->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $seoTool->slug]) : route($seoTool->route_name) }}" class="bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border rounded-xl p-4 hover:border-coco-400 dark:hover:border-coco-300 transition">
                        <h3 class="font-semibold text-sm text-obsidian dark:text-alabaster">{{ $label }} <span aria-hidden="true">&rarr;</span></h3>
                        <p class="mt-1.5 text-sm leading-5 text-coco-600 dark:text-coco-300">{{ $description }}</p>
                    </a>
                @endif
            @endforeach
        </div>
    </section>

    <!-- Grouped Category Sections (2-column clean horizontal cards) -->
    <div class="space-y-10">
        @foreach($categoryMeta as $catKey => $catLabel)
            @php $items = $grouped->get($catKey, collect()); @endphp
            @if($items->isNotEmpty())
                <section x-show="category === 'all' || category === '{{ $catKey }}'">
                    <div class="flex items-baseline justify-between mb-4">
                        <h2 class="font-serif text-2xl font-semibold text-obsidian dark:text-alabaster">
                            <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="hover:underline">{{ $catLabel }}</a>
                        </h2>
                        <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="font-mono text-xs text-coco-500 hover:underline tabular-nums">
                            {{ str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT) }} tools &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($items as $tool)
                            <a href="{{ $tool->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $tool->slug]) : route($tool->route_name) }}"
                               x-show="search === '' || '{{ strtolower($tool->name . ' ' . $tool->description . ' ' . $tool->category) }}'.includes(search.toLowerCase())"
                               class="bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border rounded-xl p-5 flex items-start justify-between gap-4 group hover:border-coco-400 dark:hover:border-coco-300 transition">
                                <div class="flex items-start gap-4 min-w-0">
                                    <span class="w-11 h-11 rounded-xl bg-[#F5F1EA] dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border flex items-center justify-center shrink-0 text-coco-700 dark:text-coco-300 group-hover:bg-obsidian group-hover:text-alabaster dark:group-hover:bg-coco-300 dark:group-hover:text-obsidian transition">
                                        @if($catKey === 'seo')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                                        @elseif($catKey === 'video')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="3"/><polygon points="10 9 16 12 10 15 10 9" fill="currentColor"/></svg>
                                        @elseif($catKey === 'typing')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 7V4h16v3M9 20h6M12 4v16"/></svg>
                                        @elseif($catKey === 'image')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                        @elseif($catKey === 'calculator')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h2M14 10h2M8 14h2M14 14h2M8 18h2M14 18h2"/></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3"/></svg>
                                        @endif
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="text-base font-semibold text-obsidian dark:text-alabaster group-hover:text-coco-700 dark:group-hover:text-coco-300 transition">
                                            {{ $tool->name }}
                                        </h3>
                                        <p class="mt-1.5 text-sm text-coco-500 dark:text-coco-300/85 leading-relaxed line-clamp-2">
                                            {{ $tool->description }}
                                        </p>
                                    </div>
                                </div>

                                <span class="text-coco-400 group-hover:text-obsidian dark:group-hover:text-alabaster group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform text-sm shrink-0">
                                    &#8599;
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    </div>

    <!-- Category Hub Directory Links (Crawlable Internal Links for All Categories) -->
    <section class="mt-12 pt-8 border-t border-coco-200/70 dark:border-obsidian-border">
        <h2 class="font-serif text-xl font-semibold text-obsidian dark:text-alabaster mb-3">All Tool Categories</h2>
        <div class="flex flex-wrap gap-2">
            @foreach($categoryMeta as $catKey => $catLabel)
                <a href="{{ route('tools.category', ['category' => $catKey]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs border border-coco-200/70 dark:border-obsidian-border bg-alabaster-pure dark:bg-obsidian-soft hover:border-coco-400 transition">
                    {{ $catLabel }} ({{ $grouped->get($catKey, collect())->count() }})
                </a>
            @endforeach
        </div>
    </section>

    <!-- Bottom Status Footer + Site Links -->
    <div class="mt-14 pt-6 border-t border-coco-200/70 dark:border-obsidian-border flex flex-wrap items-center justify-between gap-3 text-xs text-coco-500 dark:text-coco-300">
        <div class="flex items-center gap-2">
            <span>A directory of SEO, media, writing, and calculation tools</span>
        </div>
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('pages.about') }}" class="hover:underline">About</a>
            <a href="{{ route('pages.contact') }}" class="hover:underline">Contact</a>
            <a href="{{ route('pages.privacy') }}" class="hover:underline">Privacy</a>
            <a href="{{ route('pages.terms') }}" class="hover:underline">Terms</a>
            <a href="{{ route('sitemap.xml') }}" class="hover:underline">Sitemap</a>
            <span class="font-mono text-[11px] tabular-nums">{{ number_format($totalRuns) }} executions logged</span>
        </div>
    </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Free Online SEO, Image, PDF & Calculation Tools | ToolsWallet')
@section('meta_description', 'Use free online tools for SEO audits, image and PDF conversion, calculations, writing, and more. Browse by task, follow clear steps, and use most tools without an account.')
@section('canonical', route('home'))
@section('breadcrumb', 'Tools for everyday work')

@php
    $homepageFaqs = [
        [
            'question' => 'What is ToolsWallet?',
            'answer' => 'ToolsWallet is a collection of practical online utilities for SEO, images, PDFs, calculations, writing, and other everyday tasks. Open a tool to see what it does and how to use it.',
        ],
        [
            'question' => 'Are the tools free to use?',
            'answer' => 'The ToolsWallet catalog is offered as a free online toolkit. Some services depend on server configuration or platform credentials; each tool page shows its available features and limits.',
        ],
        [
            'question' => 'Do I need to create an account?',
            'answer' => 'Most utilities can be opened without an account. Sign in for account features such as your saved activity and personal workspace.',
        ],
        [
            'question' => 'How are uploaded files handled?',
            'answer' => 'Handling depends on the tool. Some utilities work in your browser, while video and other server-side jobs upload the selected file for processing. Check the individual tool page for its limits and workflow.',
        ],
        [
            'question' => 'Will an SEO audit improve my search rankings?',
            'answer' => 'An audit reports checks it can observe on a fetched page and suggests fixes. It cannot guarantee ranking changes; search performance also depends on factors outside a page audit.',
        ],
    ];
@endphp

@push('head')
    @php
        $categorySchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'ToolsWallet tool categories',
            'itemListElement' => collect(\App\Services\ToolCatalogService::categories())
                ->map(fn ($label, $key) => [
                    '@type' => 'ListItem',
                    'position' => array_search($key, array_keys(\App\Services\ToolCatalogService::categories()), true) + 1,
                    'name' => $label,
                    'url' => route('tools.category', ['category' => $key]),
                ])->values()->all(),
        ];
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($homepageFaqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ])->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($categorySchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $categoryMeta = \App\Services\ToolCatalogService::categories();
    $requestedCategory = (string) request('category', 'all');
    $initialCategory = $requestedCategory === 'all' || array_key_exists($requestedCategory, $categoryMeta)
        ? $requestedCategory
        : 'all';
    $grouped = $tools->groupBy('category');
    $featuredTools = $tools->where('is_featured', true)->take(6);
@endphp

<div class="landing-page" x-data="{
    category: '{{ $initialCategory }}',
    search: '',
    get matchingToolCount() {
        const term = this.search.trim().toLowerCase();
        return Array.from(document.querySelectorAll('#tool-listings [data-search-content]')).filter((tool) => {
            const categoryMatches = this.category === 'all' || tool.dataset.toolCategory === this.category;
            return categoryMatches && tool.dataset.searchContent.includes(term);
        }).length;
    },
    get noToolMatches() { return this.search.trim() !== '' && this.matchingToolCount === 0; }
}">
    <section class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 pt-8 sm:pt-12 lg:pt-16 pb-10 sm:pb-14" aria-labelledby="landing-title">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 xl:gap-16 items-center">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 text-sm font-semibold text-coco-700 dark:text-coco-300">
                    <span class="w-8 h-px bg-coco-500" aria-hidden="true"></span>
                    A useful collection for everyday work
                </p>
                <h1 id="landing-title" class="mt-5 font-serif text-5xl sm:text-6xl xl:text-7xl font-semibold tracking-tight leading-[1.02] text-obsidian dark:text-alabaster">
                    The right tool for the task at hand.
                </h1>
                <p class="mt-5 max-w-xl text-lg sm:text-xl leading-8 text-coco-700 dark:text-coco-200">
                    {{ $tagline }} Find a focused utility for SEO, files, numbers, writing, and more—then get back to what you were doing.
                </p>

                <div class="mt-7 flex flex-col sm:flex-row gap-3">
                    <a href="#tools" class="studio-btn-primary min-h-12 px-6 text-base">Explore the tools <span aria-hidden="true">&darr;</span></a>
                    <a href="{{ route('tools.seo.audit') }}" class="studio-btn-secondary min-h-12 px-6 text-base">Start with an SEO audit</a>
                </div>

                <form action="{{ route('home') }}#tools" method="GET" class="mt-8 max-w-xl" @submit.prevent="document.getElementById('tools').scrollIntoView({ behavior: 'smooth' })">
                    <label for="tool-search" class="block mb-2 text-sm font-semibold text-obsidian dark:text-alabaster">Find a tool by name or task</label>
                    <div class="relative">
                        <svg class="w-5 h-5 text-coco-500 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                        <input id="tool-search" x-model="search" type="search" name="q" placeholder="Try “image compressor” or “GST”" class="studio-input !pl-12 !pr-28 !min-h-14 !text-base sm:!text-lg" autocomplete="off">
                        <button type="submit" class="absolute right-1.5 top-1.5 min-h-11 px-4 rounded-lg bg-[#4A3525] text-white dark:bg-coco-300 dark:text-obsidian font-semibold text-sm hover:opacity-90">Search</button>
                    </div>
                </form>
                <p class="mt-3 text-sm text-coco-600 dark:text-coco-300">{{ number_format($tools->count()) }} tools across {{ count($categoryMeta) }} useful categories.</p>
            </div>

            <figure class="relative overflow-hidden rounded-[1.75rem] border border-coco-200/80 dark:border-obsidian-border bg-[#F2ECE4] dark:bg-obsidian-soft aspect-[4/3] lg:aspect-[5/4] shadow-[0_18px_50px_-30px_rgba(74,53,37,.4)]">
                <img src="{{ asset('images/toolswallet-workspace-hero.png') }}" alt="A warm, bright workspace with a laptop displaying a collection of practical tools and a phone calculator" width="1536" height="1024" fetchpriority="high" decoding="async" class="w-full h-full object-cover">
                <figcaption class="absolute bottom-4 left-4 right-4 sm:left-5 sm:right-5 rounded-2xl border border-white/80 bg-white/95 px-4 py-3 sm:px-5 sm:py-4 shadow-lg">
                    <p class="text-xs font-semibold uppercase tracking-wide text-coco-600">Tools for the work in front of you</p>
                    <p class="mt-1 font-serif text-xl sm:text-2xl text-obsidian">One calm place to get started.</p>
                </figcaption>
            </figure>
        </div>
    </section>

    <section class="border-y border-coco-200/80 dark:border-obsidian-border bg-white/70 dark:bg-obsidian-soft/50" aria-label="Popular categories">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-4 flex flex-wrap items-center gap-x-3 gap-y-2">
            <span class="mr-1 text-sm font-semibold text-coco-600 dark:text-coco-300">Browse by task</span>
            @foreach(['seo' => 'SEO & Webmaster', 'image' => 'Images & PDFs', 'calculator' => 'Calculators', 'text' => 'Text & Writing'] as $categoryKey => $categoryLabel)
                <a href="{{ route('tools.category', ['category' => $categoryKey]) }}" class="min-h-11 inline-flex items-center rounded-full border border-coco-200 dark:border-obsidian-border px-4 text-sm font-medium text-coco-800 dark:text-coco-100 hover:border-coco-500 hover:bg-coco-50 dark:hover:bg-obsidian-elevated">{{ $categoryLabel }} <span class="ml-2 text-coco-500" aria-hidden="true">&rarr;</span></a>
            @endforeach
        </div>
    </section>

    <section id="tools" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-20" aria-labelledby="tools-title">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold text-coco-700 dark:text-coco-300">Browse the collection</p>
            <h2 id="tools-title" class="mt-2 font-serif text-4xl sm:text-5xl font-semibold tracking-tight text-obsidian dark:text-alabaster">Start with what you need.</h2>
            <p class="mt-4 text-lg leading-7 text-coco-600 dark:text-coco-300">Choose a category or search the catalog. Each card opens the actual tool and its instructions.</p>
        </div>

        <div class="mt-7 flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar sm:flex-wrap" role="group" aria-label="Filter tools by category">
            <button type="button" @click="category = 'all'" :aria-pressed="category === 'all'" :class="category === 'all' ? 'bg-[#4A3525] text-white dark:bg-coco-300 dark:text-obsidian' : 'bg-white dark:bg-obsidian-soft text-coco-800 dark:text-coco-100 border border-coco-200 dark:border-obsidian-border hover:border-coco-500'" class="min-h-11 shrink-0 rounded-full px-5 text-sm font-semibold transition">All tools</button>
            @foreach($categoryMeta as $key => $label)
                <button type="button" @click="category = '{{ $key }}'" :aria-pressed="category === '{{ $key }}'" :class="category === '{{ $key }}' ? 'bg-[#4A3525] text-white dark:bg-coco-300 dark:text-obsidian' : 'bg-white dark:bg-obsidian-soft text-coco-800 dark:text-coco-100 border border-coco-200 dark:border-obsidian-border hover:border-coco-500'" class="min-h-11 shrink-0 rounded-full px-5 text-sm font-semibold transition">{{ $label }}</button>
            @endforeach
        </div>

        @if($featuredTools->isNotEmpty())
            <div x-show="category === 'all' && search === ''" class="mt-9">
                <div class="flex items-baseline justify-between gap-4 mb-4">
                    <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-obsidian dark:text-alabaster">A few good places to start</h3>
                    <span class="hidden sm:inline text-sm text-coco-500 dark:text-coco-300">Featured tools</span>
                </div>
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($featuredTools as $tool)
                        <a href="{{ $tool->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $tool->slug]) : route($tool->route_name) }}" class="studio-card group min-h-28 p-5 flex items-center gap-4 hover:border-coco-400 dark:hover:border-coco-300">
                            <span class="w-12 h-12 rounded-2xl bg-[#F2ECE4] dark:bg-obsidian flex items-center justify-center text-coco-800 dark:text-coco-200 text-lg font-serif" aria-hidden="true">{{ mb_substr($tool->name, 0, 1) }}</span>
                            <span class="min-w-0 flex-1"><span class="block text-xs font-semibold text-coco-600 dark:text-coco-300">{{ $categoryMeta[$tool->category] ?? $tool->category }}</span><span class="mt-1 block text-lg font-semibold text-obsidian dark:text-alabaster group-hover:text-coco-700 dark:group-hover:text-coco-300">{{ $tool->name }}</span></span>
                            <span class="text-coco-500 text-lg" aria-hidden="true">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div id="tool-listings" class="mt-12 space-y-12">
            @foreach($categoryMeta as $catKey => $catLabel)
                @php $items = $grouped->get($catKey, collect()); @endphp
                @if($items->isNotEmpty())
                    <section x-show="category === 'all' || category === '{{ $catKey }}'" aria-label="{{ $catLabel }} tools">
                        <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
                            <div><p class="text-sm font-semibold text-coco-600 dark:text-coco-300">{{ str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT) }} tools</p><h3 class="mt-1 font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster">{{ $catLabel }}</h3></div>
                            <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="min-h-11 inline-flex items-center text-sm font-semibold text-coco-800 dark:text-coco-200 hover:underline">Open category &rarr;</a>
                        </div>
                        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">
                            @foreach($items as $tool)
                                <a href="{{ $tool->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $tool->slug]) : route($tool->route_name) }}" data-tool-category="{{ $catKey }}" data-search-content="{{ strtolower($tool->name . ' ' . $tool->description . ' ' . $tool->category) }}" x-show="search.trim() === '' || $el.dataset.searchContent.includes(search.toLowerCase().trim())" class="bg-white dark:bg-obsidian-soft rounded-2xl border border-coco-200/80 dark:border-obsidian-border p-5 sm:p-6 min-h-36 flex flex-col justify-between gap-5 group hover:border-coco-400 dark:hover:border-coco-300 transition">
                                    <span class="flex items-start justify-between gap-3"><span class="min-w-0"><span class="block text-xl font-semibold leading-snug text-obsidian dark:text-alabaster group-hover:text-coco-700 dark:group-hover:text-coco-300">{{ $tool->name }}</span><span class="mt-2 block text-base leading-6 text-coco-600 dark:text-coco-300">{{ $tool->description }}</span></span><span class="w-10 h-10 rounded-xl bg-[#F2ECE4] dark:bg-obsidian flex items-center justify-center text-coco-800 dark:text-coco-200 shrink-0" aria-hidden="true"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg></span></span>
                                    <span class="text-sm font-semibold text-coco-700 dark:text-coco-300">Open {{ $tool->name }} <span aria-hidden="true">&rarr;</span></span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
            <p x-show="noToolMatches" x-cloak role="status" class="rounded-2xl border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian-soft p-6 text-base text-coco-700 dark:text-coco-200">
                No tools match “<span class="font-semibold" x-text="search"></span>” in this category. Try a shorter search or choose another category.
            </p>
        </div>
    </section>

    <section id="how-it-works" class="scroll-mt-24 bg-[#F2ECE4] dark:bg-obsidian-soft border-y border-coco-200/70 dark:border-obsidian-border" aria-labelledby="how-title">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-20">
            <div class="max-w-2xl"><p class="text-sm font-semibold text-coco-700 dark:text-coco-300">Simple by design</p><h2 id="how-title" class="mt-2 font-serif text-4xl sm:text-5xl font-semibold tracking-tight text-obsidian dark:text-alabaster">From question to done.</h2><p class="mt-4 text-lg leading-7 text-coco-700 dark:text-coco-200">No long setup. Pick the job, follow the tool’s steps, and review your result before using it.</p></div>
            <ol class="mt-9 grid md:grid-cols-3 gap-5">
                <li class="rounded-2xl bg-white dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border p-6"><span class="font-serif text-4xl text-coco-500">01</span><h3 class="mt-4 text-xl font-semibold text-obsidian dark:text-alabaster">Choose a task</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Browse a category or search by the thing you need to finish.</p></li>
                <li class="rounded-2xl bg-white dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border p-6"><span class="font-serif text-4xl text-coco-500">02</span><h3 class="mt-4 text-xl font-semibold text-obsidian dark:text-alabaster">Use the focused tool</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Enter the details the tool asks for and follow its on-page instructions.</p></li>
                <li class="rounded-2xl bg-white dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border p-6"><span class="font-serif text-4xl text-coco-500">03</span><h3 class="mt-4 text-xl font-semibold text-obsidian dark:text-alabaster">Review your result</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Check the output and any limits before you download or apply it.</p></li>
            </ol>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-20" aria-labelledby="seo-section-title">
        <div class="grid lg:grid-cols-[.9fr_1.1fr] gap-8 lg:gap-14 items-center">
            <div class="rounded-[1.75rem] bg-[#4A3525] dark:bg-[#2A211A] text-white p-7 sm:p-10 min-h-72 flex flex-col justify-between">
                <svg class="w-12 h-12 text-[#E8D8C5]" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 48 48" aria-hidden="true"><circle cx="21" cy="21" r="13"/><path d="m31 31 10 10M15 21h12M21 15v12"/></svg>
                <div><p class="text-sm font-semibold text-[#E8D8C5]">For site owners and makers</p><p class="mt-3 font-serif text-3xl sm:text-4xl leading-tight">Check the details that help a page make sense.</p></div>
            </div>
            <div>
                <p class="text-sm font-semibold text-coco-700 dark:text-coco-300">SEO &amp; webmaster tools</p>
                <h2 id="seo-section-title" class="mt-2 font-serif text-4xl sm:text-5xl font-semibold tracking-tight text-obsidian dark:text-alabaster">A clearer way to work through SEO basics.</h2>
                <p class="mt-4 text-lg leading-8 text-coco-600 dark:text-coco-300">Inspect a page, review the evidence, and choose one practical next step. The tools cover technical checks and page details without promising search positions.</p>
                <div class="mt-6 grid sm:grid-cols-2 gap-3">
                    <a href="{{ route('tools.seo.audit') }}" class="studio-card p-4 hover:border-coco-400 dark:hover:border-coco-300"><span class="block text-lg font-semibold text-obsidian dark:text-alabaster">Audit a page</span><span class="mt-1 block text-sm text-coco-600 dark:text-coco-300">Review metadata, headings, links, and more.</span></a>
                    <a href="{{ route('tools.seo.sitemap') }}" class="studio-card p-4 hover:border-coco-400 dark:hover:border-coco-300"><span class="block text-lg font-semibold text-obsidian dark:text-alabaster">Build a sitemap</span><span class="mt-1 block text-sm text-coco-600 dark:text-coco-300">Create an XML list from crawlable pages.</span></a>
                    <a href="{{ route('tools.seo.robots') }}" class="studio-card p-4 hover:border-coco-400 dark:hover:border-coco-300"><span class="block text-lg font-semibold text-obsidian dark:text-alabaster">Write crawler rules</span><span class="mt-1 block text-sm text-coco-600 dark:text-coco-300">Draft a robots.txt file for your site.</span></a>
                    <a href="{{ route('tools.seo.meta') }}" class="studio-card p-4 hover:border-coco-400 dark:hover:border-coco-300"><span class="block text-lg font-semibold text-obsidian dark:text-alabaster">Prepare page metadata</span><span class="mt-1 block text-sm text-coco-600 dark:text-coco-300">Review titles and social preview details.</span></a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white dark:bg-obsidian-soft border-y border-coco-200/70 dark:border-obsidian-border" aria-labelledby="faq-title">
        <div id="faq" class="scroll-mt-24 max-w-4xl mx-auto px-4 sm:px-6 py-14 sm:py-20">
            <p class="text-sm font-semibold text-coco-700 dark:text-coco-300">A few useful details</p>
            <h2 id="faq-title" class="mt-2 font-serif text-4xl sm:text-5xl font-semibold tracking-tight text-obsidian dark:text-alabaster">Frequently asked questions</h2>
            <div class="mt-8 divide-y divide-coco-200 dark:divide-obsidian-border border-y border-coco-200 dark:border-obsidian-border">
                @foreach($homepageFaqs as $faq)
                    <details class="group py-5">
                        <summary class="min-h-11 cursor-pointer list-none flex items-center justify-between gap-4 text-lg sm:text-xl font-semibold text-obsidian dark:text-alabaster [&::-webkit-details-marker]:hidden">
                            {{ $faq['question'] }}
                            <span class="w-8 h-8 shrink-0 rounded-full border border-coco-300 dark:border-obsidian-border flex items-center justify-center text-coco-700 dark:text-coco-200 group-open:rotate-45 transition-transform" aria-hidden="true">+</span>
                        </summary>
                        <p class="pt-2 pr-10 text-base sm:text-lg leading-7 text-coco-600 dark:text-coco-300">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-12 sm:py-16">
        <div class="rounded-[1.75rem] bg-[#4A3525] dark:bg-[#2A211A] px-6 py-9 sm:px-10 sm:py-12 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div><h2 class="font-serif text-3xl sm:text-4xl">Ready to get started?</h2><p class="mt-2 text-base sm:text-lg text-[#F1E7DC]">Choose a task and open the tool that fits.</p></div>
            <a href="#tools" class="min-h-12 inline-flex items-center justify-center gap-2 px-6 rounded-xl bg-white text-[#3D2B1F] text-base font-semibold hover:bg-[#F2ECE4] transition">Browse all tools <span aria-hidden="true">&uarr;</span></a>
        </div>
    </section>
</div>
@endsection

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

@endphp

<div class="landing-page" x-data="{
    category: '{{ $initialCategory }}',
    search: '',
    onlyBest: false,
    perPage: 24,
    currentPage: 1,
    isFiltering: false,
    filterTimer: null,
    selectCategory(next) {
        if (this.category === next) return;
        this.isFiltering = true;
        clearTimeout(this.filterTimer);
        this.filterTimer = setTimeout(() => {
            this.category = next;
            this.currentPage = 1;
            this.isFiltering = false;
        }, 140);
    },
    get filteredToolList() {
        const term = this.search.trim().toLowerCase();
        return Array.from(document.querySelectorAll('#tool-listings [data-search-content]')).filter((tool) => {
            const categoryMatches = this.category === 'all' || tool.dataset.toolCategory === this.category;
            const bestMatches = !this.onlyBest || tool.dataset.toolFeatured === '1';
            const searchMatches = !term || tool.dataset.searchContent.includes(term);
            return categoryMatches && bestMatches && searchMatches;
        });
    },
    get matchingToolCount() {
        return this.filteredToolList.length;
    },
    get totalPages() {
        return Math.max(1, Math.ceil(this.matchingToolCount / this.perPage));
    },
    isToolOnPage(el) {
        const list = this.filteredToolList;
        const idx = list.indexOf(el);
        if (idx === -1) return false;
        const start = (this.currentPage - 1) * this.perPage;
        return idx >= start && idx < start + this.perPage;
    },
    sectionHasVisibleTools(sectionEl) {
        return Array.from(sectionEl.querySelectorAll('[data-search-content]')).some((el) => this.isToolOnPage(el));
    },
    get noToolMatches() { return !this.isFiltering && this.matchingToolCount === 0; }
}">
    @php
        $heroOrbitTools = [
            ['pos' => 'left-1', 'name' => 'SEO Audit', 'img' => asset('images/tools/icon-seo.jpg'), 'url' => route('tools.seo.audit')],
            ['pos' => 'left-2', 'name' => 'Image Compressor', 'img' => asset('images/tools/icon-image.jpg'), 'url' => route('tools.image.compress')],
            ['pos' => 'left-3', 'name' => 'Images to PDF', 'img' => asset('images/tools/icon-pdf.jpg'), 'url' => route('tools.pdf.images')],
            ['pos' => 'left-4', 'name' => 'JSON Formatter', 'img' => asset('images/tools/icon-code.jpg'), 'url' => route('tools.utility.json')],
            ['pos' => 'left-5', 'name' => 'Word Counter', 'img' => asset('images/tools/icon-text.svg'), 'url' => route('tools.utility.words')],
            ['pos' => 'right-1', 'name' => 'Color Studio', 'img' => asset('images/tools/icon-palette.jpg'), 'url' => route('tools.studio', ['slug' => 'color-picker'])],
            ['pos' => 'right-2', 'name' => 'EMI Calculator', 'img' => asset('images/tools/icon-calc.jpg'), 'url' => route('tools.calc.emi')],
            ['pos' => 'right-3', 'name' => 'QR Generator', 'img' => asset('images/tools/icon-qr.svg'), 'url' => route('tools.utility.qr')],
            ['pos' => 'right-4', 'name' => 'YouTube Tools', 'img' => asset('images/tools/icon-video.svg'), 'url' => route('tools.video.youtube')],
            ['pos' => 'right-5', 'name' => 'Password Generator', 'img' => asset('images/tools/icon-security.svg'), 'url' => route('tools.utility.password')],
        ];
    @endphp
    <section class="orbit-hero" aria-labelledby="landing-title">
        {{-- Lightweight WebGL ColorBends background (green, pale mint & white) --}}
        <div class="color-bends-container color-bends-hero"
             aria-hidden="true"
             data-color-bends
             data-colors="#126f47,#34c27f,#9be8c0"
             data-rotation="90"
             data-speed="0.22"
             data-scale="1.0"
             data-frequency="1.1"
             data-warp-strength="1.1"
             data-mouse-influence="1.0"
             data-parallax="0.5"
             data-noise="0.05"
             data-iterations="2"
             data-intensity="1.25"
             data-band-width="3.2"
             data-transparent="false"></div>
        <div class="orbit-stage">
            {{-- Concentric orbital rings & glowing dots --}}
            <div class="orbit-ring orbit-ring--outer" aria-hidden="true">
                <span class="orbit-dot orbit-dot--1"></span>
                <span class="orbit-dot orbit-dot--2"></span>
            </div>
            <div class="orbit-ring orbit-ring--inner" aria-hidden="true">
                <span class="orbit-dot orbit-dot--3"></span>
                <span class="orbit-dot orbit-dot--4"></span>
            </div>

            {{-- Floating rounded tool icon badges on desktop --}}
            @foreach($heroOrbitTools as $item)
                <a href="{{ $item['url'] }}"
                   class="orbit-badge orbit-badge--{{ $item['pos'] }}"
                   title="{{ $item['name'] }}"
                   aria-label="Open {{ $item['name'] }}">
                    <img src="{{ $item['img'] }}" width="64" height="64" alt="{{ $item['name'] }}" loading="eager" decoding="async">
                </a>
            @endforeach

            {{-- Center Hero Copy --}}
            <div class="orbit-center">
                <h1 id="landing-title" class="orbit-title">
                    <span class="orbit-accent">Smart online</span> tools to<br>stay organized
                </h1>

                <p class="orbit-subtitle">
                    From quick calculations to image compression, SEO audits, and PDF workflows—manage everything in one place and keep your work moving forward.
                </p>

                <div class="orbit-actions">
                    <a href="#tools" class="orbit-btn-primary">Get started free</a>
                    @guest
                        <a href="{{ route('login') }}" class="orbit-btn-secondary">Sign in for unlimited</a>
                    @else
                        <a href="#quick-counter" class="orbit-btn-secondary">Try quick tool</a>
                    @endguest
                </div>
                @guest
                    <p class="mt-3 text-xs text-coco-600 dark:text-coco-300">
                        Use tools right away with <strong>5 free guest runs/day</strong> without login &middot; <a href="{{ route('register') }}" class="underline font-semibold text-[#126f47] dark:text-emerald-300">Create a free account</a> for unlimited access.
                    </p>
                @endguest

                {{-- Mobile compact icon row (shown below md breakpoint) --}}
                <div class="orbit-mobile-icons" aria-label="Featured tools">
                    @foreach(array_slice($heroOrbitTools, 0, 6) as $item)
                        <a href="{{ $item['url'] }}" class="orbit-mobile-badge" title="{{ $item['name'] }}" aria-label="Open {{ $item['name'] }}">
                            <img src="{{ $item['img'] }}" width="44" height="44" alt="{{ $item['name'] }}">
                        </a>
                    @endforeach
                </div>

                {{-- Stacked activity cards over pastel blob --}}
                <div class="orbit-showcase">
                    <div class="orbit-blob" aria-hidden="true"></div>
                    <div class="orbit-dots-grid" aria-hidden="true"></div>

                    <div class="orbit-cards">
                        <a href="{{ route('tools.image.compress') }}" class="orbit-card orbit-card--top">
                            <span class="orbit-card-icon">
                                <img src="{{ asset('images/tools/icon-image.jpg') }}" width="40" height="40" alt="">
                            </span>
                            <span class="orbit-card-body">
                                <span class="orbit-card-title"><strong>Image Compressor</strong> reduced 12 photos</span>
                                <span class="orbit-card-meta">78% smaller &middot; Ready in seconds</span>
                            </span>
                            <span class="orbit-card-badge" aria-hidden="true">&#10003;</span>
                        </a>

                        <a href="{{ route('tools.seo.audit') }}" class="orbit-card orbit-card--mid">
                            <span class="orbit-card-icon">
                                <img src="{{ asset('images/tools/icon-seo.jpg') }}" width="40" height="40" alt="">
                            </span>
                            <span class="orbit-card-body">
                                <span class="orbit-card-title"><strong>Website SEO Audit</strong></span>
                                <span class="orbit-card-meta">Score 98/100 &middot; Metadata &amp; links valid</span>
                            </span>
                            <span class="orbit-card-more" aria-hidden="true">&#8942;</span>
                        </a>

                        <a href="{{ route('tools.pdf.images') }}" class="orbit-card orbit-card--bot">
                            <span class="orbit-card-icon">
                                <img src="{{ asset('images/tools/icon-pdf.jpg') }}" width="40" height="40" alt="">
                            </span>
                            <span class="orbit-card-body">
                                <span class="orbit-card-title"><strong>Images to PDF</strong></span>
                                <span class="orbit-card-meta">Combined 4 pages into portfolio.pdf</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom rounded trust / category bar --}}
        <div class="orbit-trust-wrap">
            <div class="orbit-trust-bar">
                <p class="orbit-trust-label">Trusted by creators, developers &amp; teams worldwide</p>
                <div class="orbit-trust-logos">
                    <a href="{{ route('tools.seo.audit') }}">SEO Audit</a>
                    <a href="{{ route('tools.image.compress') }}">Image Studio</a>
                    <a href="{{ route('tools.pdf.images') }}">PDF Tools</a>
                    <a href="{{ route('tools.utility.json') }}">JSON Formatter</a>
                    <a href="{{ route('tools.calc.emi') }}">Calculators</a>
                    <a href="{{ route('tools.studio', ['slug' => 'color-picker']) }}">Color Studio</a>
                    <a href="{{ route('tools.utility.qr') }}">QR Generator</a>
                    <a href="{{ route('tools.typing.english') }}">Typing Test</a>
                    <a href="{{ route('tools.video.youtube') }}">Video Tools</a>
                </div>
            </div>
        </div>
    </section>
    <section class="lab-launch" aria-labelledby="launch-title">
        <div class="launch-heading">
            <h2 id="launch-title">Tool highlights</h2>
            <a href="#tools">Explore all tools <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="feature-grid">
            <a class="feature-tile feature-audit" href="{{ route('tools.seo.audit') }}">
                <img src="{{ asset('images/workspace-activity.svg') }}" width="420" height="300" alt="">
                <h3>Website SEO audit <span aria-hidden="true">&nearr;</span></h3>
                <p>Check a page’s headings, metadata, and links.</p>
            </a>
            <a class="feature-tile feature-code" href="{{ route('tools.utility.json') }}">
                <div><h3>JSON formatter <span aria-hidden="true">&nearr;</span></h3>
                <p>Turn a compact payload into readable code.</p></div>
                <pre aria-hidden="true">{
  "format": "json",
  "indent": 2
}</pre>
            </a>
            <a class="feature-tile feature-image" href="{{ route('tools.image.compress') }}">
                <div><h3>Image compressor <span aria-hidden="true">&nearr;</span></h3>
                <p>Make an image smaller before sharing it.</p></div>
                <img src="{{ asset('images/toolkit-studio.jpg') }}" width="112" height="82" loading="lazy" alt="">
            </a>
        </div>
    </section>

    <section class="why-strip" aria-labelledby="why-title">
        <div class="why-strip-inner">
            <div class="why-strip-head">
                <span class="section-kicker">Built for everyday speed</span>
                <h2 id="why-title">Everything you need, zero clutter.</h2>
            </div>
            <div class="why-grid">
                <article class="why-card">
                    <span class="why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/></svg>
                    </span>
                    <h3>Instant in-browser</h3>
                    <p>Most image, text, JSON, and calculator tools run directly on your device with zero wait.</p>
                </article>
                <article class="why-card">
                    <span class="why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 3 4 6.5v5.2c0 4.8 3.4 9.2 8 10.3 4.6-1.1 8-5.5 8-10.3V6.5L12 3Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <h3>Privacy-first</h3>
                    <p>No forced signups or paywalls. Open any utility, finish your task, and keep moving.</p>
                </article>
                <article class="why-card">
                    <span class="why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    </span>
                    <h3>{{ number_format($tools->count()) }}+ focused tools</h3>
                    <p>Organized across {{ $grouped->count() }} clear categories from SEO audits to PDFs and finance.</p>
                </article>
                <article class="why-card">
                    <span class="why-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5 11 15l4.5-5.5"/></svg>
                    </span>
                    <h3>Free forever</h3>
                    <p>Every core utility in the ToolsWallet catalog is free for creators, students, and teams.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="color-studio" aria-labelledby="workflow-title">
        <img src="{{ asset('images/workflow-showcase.svg') }}" width="640" height="420" loading="lazy" alt="Connected workflow illustration for SEO, image, and developer tools." class="rounded-2xl border border-coco-200/70 dark:border-obsidian-border">
        <div>
            <span class="section-kicker">Connected workflows</span>
            <h2 id="workflow-title">Move from one tool to the next</h2>
            <p>Combine utilities in sequence—audit your page, compress your hero images, generate clean metadata, and export a shareable PDF in minutes.</p>
            <ul>
                <li><a href="{{ route('tools.seo.audit') }}">1. Run an SEO Audit <span aria-hidden="true">&nearr;</span></a></li>
                <li><a href="{{ route('tools.image.compress') }}">2. Compress page images <span aria-hidden="true">&nearr;</span></a></li>
                <li><a href="{{ route('tools.seo.meta') }}">3. Generate Meta &amp; OG tags <span aria-hidden="true">&nearr;</span></a></li>
            </ul>
        </div>
    </section>

    <section class="color-studio" aria-labelledby="color-title">
        <img src="{{ asset('images/studio-swatches.jpg') }}" width="1536" height="1024" loading="lazy" alt="Emerald, seafoam, and amber swatches beside a paper color wheel.">
        <div>
            <h2 id="color-title">The color studio</h2>
            <p>Start with a shade you like. Find its color values, mix a second shade, or build a palette for your next design.</p>
            <ul>
                @foreach(['color-picker' => 'Pick a color', 'color-mixer' => 'Mix two colors', 'color-palette-generator' => 'Generate a palette'] as $slug => $label)
                    <li><a href="{{ route('tools.studio', ['slug' => $slug]) }}">{{ $label }} <span aria-hidden="true">&nearr;</span></a></li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="task-paths" aria-labelledby="paths-title">
        <h2 id="paths-title">What are you working on?</h2>
        <div class="task-path-grid">
            <x-task-card image="photos" title="Prepare a photo set" description="Change the file format, then shrink a batch of images for upload.">
                <a href="{{ route('tools.image.convert') }}">Convert an image &rarr;</a>
                <a href="{{ route('tools.image.batch') }}">Compress a batch &rarr;</a>
            </x-task-card>
            <x-task-card image="documents" title="Publish a document" description="Package scanned pages or a plain-text draft into a shareable PDF.">
                <a href="{{ route('tools.pdf.images') }}">Combine images into a PDF &rarr;</a>
                <a href="{{ route('tools.pdf.text') }}">Turn text into a PDF &rarr;</a>
            </x-task-card>
            <x-task-card image="data" title="Inspect a data file" description="Read a CSV as a table or expand a compact JSON response.">
                <a href="{{ route('tools.data.csv') }}">View a CSV &rarr;</a>
                <a href="{{ route('tools.utility.json') }}">Format JSON &rarr;</a>
            </x-task-card>
        </div>
    </section>
    <section id="quick-counter" class="quick-counter" aria-labelledby="counter-title" x-data="{ draft: '' }">
        <div>
            <h2 id="counter-title">Count as you write.</h2>
            <p>Paste a headline or a paragraph for a live word and character count.</p>
            <a href="{{ route('tools.utility.words') }}">Open the full text analyzer &rarr;</a>
        </div>
        <div class="counter-editor">
            <label for="quick-draft">Your text</label>
            <textarea id="quick-draft" rows="3" x-model="draft" placeholder="Start typing here…"></textarea>
            <output for="quick-draft" aria-live="off"><span><b x-text="draft.trim() ? draft.trim().split(/\s+/).length : 0">0</b> words</span><span><b x-text="draft.length">0</b> characters</span></output>
        </div>
    </section>
    <section id="tools" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-20" aria-labelledby="tools-title">
        <div class="directory-heading">
            <div>
                <h2 id="tools-title">Tool directory</h2>
                <p class="text-sm text-coco-600 dark:text-coco-300 mt-1">Showing <strong x-text="matchingToolCount"></strong> tools &middot; Page <strong x-text="currentPage"></strong> of <strong x-text="totalPages"></strong></p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button"
                        @click="onlyBest = !onlyBest; currentPage = 1"
                        :aria-pressed="onlyBest"
                        :class="onlyBest ? 'bg-[#126f47] text-white border-[#126f47]' : 'bg-white dark:bg-obsidian-soft text-obsidian dark:text-alabaster border-coco-200 dark:border-obsidian-border'"
                        class="min-h-11 px-3.5 rounded-xl border text-xs font-semibold transition">
                    &#9733; Best tools
                </button>
                <label class="inline-flex items-center gap-2 text-xs text-coco-600 dark:text-coco-300">
                    <span>Per page</span>
                    <select x-model.number="perPage" @change="currentPage = 1" class="min-h-11 rounded-xl border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian-soft px-2.5 text-xs font-semibold text-obsidian dark:text-alabaster">
                        <option value="12">12</option>
                        <option value="24">24</option>
                        <option value="48">48</option>
                        <option value="999">All</option>
                    </select>
                </label>
                <form action="#tools" class="lab-search" @submit.prevent="currentPage = 1; document.getElementById('tools').scrollIntoView()">
                    <label for="tool-search" class="sr-only">Search tools by name or task</label>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/></svg>
                    <input id="tool-search" type="search" x-model="search" @input="currentPage = 1" placeholder="Search tools (e.g. SEO, YouTube, PDF)">
                    <button type="submit" aria-label="Show matching tools">&rarr;</button>
                </form>
            </div>
        </div>
        <div class="directory-layout">
            <aside class="directory-sidebar" aria-label="Filter tools by category">
                <h3>Categories</h3>
                <div class="directory-filters">
                    <button type="button" @click="selectCategory('all')" :aria-pressed="category === 'all'">All tools <span>{{ $tools->count() }}</span></button>
                    @foreach($categoryMeta as $key => $label)
                        @if($grouped->has($key))
                            <button type="button" @click="selectCategory('{{ $key }}')" :aria-pressed="category === '{{ $key }}'">{{ $label }} <span>{{ $grouped[$key]->count() }}</span></button>
                        @endif
                    @endforeach
                </div>
            </aside>
            <div id="tool-listings" class="space-y-12">
                {{-- Lightweight Skeleton Loading Grid --}}
                <div x-show="isFiltering" x-cloak class="tw-skeleton-grid" aria-hidden="true">
                    @for($s = 0; $s < 6; $s++)
                        <div class="tw-skeleton-card">
                            <div class="tw-skeleton-top">
                                <span class="tw-skeleton-line tw-skeleton-line--title"></span>
                                <span class="tw-skeleton-box"></span>
                            </div>
                            <span class="tw-skeleton-line tw-skeleton-line--body"></span>
                            <span class="tw-skeleton-line tw-skeleton-line--short"></span>
                        </div>
                    @endfor
                </div>
            @foreach($categoryMeta as $catKey => $catLabel)
                @php $items = $grouped->get($catKey, collect()); @endphp
                @if($items->isNotEmpty())
                    <section x-show="!isFiltering && sectionHasVisibleTools($el)" aria-label="{{ $catLabel }} tools">
                        <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
                            <div><p class="text-sm font-semibold text-coco-600 dark:text-coco-300">{{ str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT) }} tools</p><h3 class="mt-1 font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster">{{ $catLabel }}</h3></div>
                            <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="min-h-11 inline-flex items-center text-sm font-semibold text-coco-800 dark:text-coco-200 hover:underline">Open category &rarr;</a>
                        </div>
                        <div class="tool-card-grid">
                            @foreach($items as $tool)
                                <a href="{{ \App\Services\ToolCatalogService::urlForSlug($tool->slug) }}" data-tool-category="{{ $catKey }}" data-tool-featured="{{ $tool->is_featured ? '1' : '0' }}" data-search-content="{{ strtolower($tool->name . ' ' . $tool->description . ' ' . $tool->category) }}" x-show="isToolOnPage($el)" class="bg-white dark:bg-obsidian-soft rounded-2xl border border-coco-200/80 dark:border-obsidian-border p-5 sm:p-6 min-h-36 flex flex-col justify-between gap-5 group hover:border-coco-400 dark:hover:border-coco-300 transition">
                                    <span class="flex items-start justify-between gap-3"><span class="min-w-0"><span class="block text-xl font-semibold leading-snug text-obsidian dark:text-alabaster group-hover:text-coco-700 dark:group-hover:text-coco-300">{{ $tool->name }}</span><span class="mt-2 block text-base leading-6 text-coco-600 dark:text-coco-300">{{ $tool->description }}</span></span><span class="w-10 h-10 rounded-xl bg-[#e3f4e9] dark:bg-obsidian flex items-center justify-center text-coco-800 dark:text-coco-200 shrink-0" aria-hidden="true"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg></span></span>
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
            <div x-show="totalPages > 1" x-cloak class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-coco-200/70 dark:border-obsidian-border">
                <span class="text-xs text-coco-600 dark:text-coco-300">
                    Page <strong x-text="currentPage"></strong> of <strong x-text="totalPages"></strong> (<span x-text="matchingToolCount"></span> tools)
                </span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="currentPage = Math.max(1, currentPage - 1); document.getElementById('tools').scrollIntoView()" :disabled="currentPage <= 1" class="min-h-10 px-4 rounded-xl border border-coco-200 dark:border-obsidian-border text-xs font-semibold disabled:opacity-40 hover:border-[#126f47] transition">&larr; Previous</button>
                    <button type="button" @click="currentPage = Math.min(totalPages, currentPage + 1); document.getElementById('tools').scrollIntoView()" :disabled="currentPage >= totalPages" class="min-h-10 px-4 rounded-xl border border-coco-200 dark:border-obsidian-border text-xs font-semibold disabled:opacity-40 hover:border-[#126f47] transition">Next &rarr;</button>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section class="task-paths photo-guides" aria-labelledby="photo-guides-title">
        <div class="section-head-row">
            <div>
                <span class="section-kicker">Step-by-step guides</span>
                <h2 id="photo-guides-title">Photo editing guides</h2>
            </div>
            <a href="{{ route('tools.category', ['category' => 'image']) }}" class="section-head-link">View image tools &rarr;</a>
        </div>
        <div class="task-path-grid guide-card-grid">
            @foreach([
                ['how-to-compress-jpg-without-losing-quality', 'Compression', 'Compress a JPG', 'Choose a quality setting that keeps fine details readable while shrinking file size.'],
                ['how-to-reduce-image-size-in-kb-for-exams', 'Forms & Uploads', 'Meet an upload limit', 'Resize an application photo to fit a strict form KB limit without blur.'],
                ['how-to-convert-images-to-webp-for-seo', 'Web Performance', 'Convert photos to WebP', 'Prepare lighter images for a faster website and verify the visual result.'],
            ] as [$slug, $tag, $title, $description])
                <article class="guide-card">
                    <span class="guide-tag">{{ $tag }}</span>
                    <h3><a href="{{ route('seo.howto', ['slug' => $slug]) }}">{{ $title }} <span aria-hidden="true">&rarr;</span></a></h3>
                    <p>{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </section>
    <section id="how-it-works" class="scroll-mt-24 bg-[#eef9f2] dark:bg-obsidian-soft border-y border-coco-200/70 dark:border-obsidian-border" aria-labelledby="how-title">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-20">
            <div class="max-w-2xl">
                <span class="section-kicker">Simple workflow</span>
                <h2 id="how-title" class="mt-2 font-serif text-4xl sm:text-5xl font-semibold tracking-tight text-obsidian dark:text-alabaster">How it works</h2>
                <p class="mt-4 text-lg leading-7 text-coco-700 dark:text-coco-200">Each tool page explains what to enter and how to use the result.</p>
            </div>
            <ol class="mt-10 grid sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <li class="how-card"><span class="how-step">01 &middot; FIND</span><h3 class="mt-4 text-xl font-semibold text-obsidian dark:text-alabaster">Start with the task</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Search by a goal like “check a website” or browse categories.</p></li>
                <li class="how-card"><span class="how-step">02 &middot; ENTER</span><h3 class="mt-4 text-xl font-semibold text-obsidian dark:text-alabaster">Add the needed details</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Paste text or a public URL, enter figures, or choose a file when requested.</p></li>
                <li class="how-card"><span class="how-step">03 &middot; RUN</span><h3 class="mt-4 text-xl font-semibold text-obsidian dark:text-alabaster">Let the tool process it</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Some jobs run in your browser; others need server or external service processing.</p></li>
                <li class="how-card"><span class="how-step">04 &middot; REVIEW</span><h3 class="mt-4 text-xl font-semibold text-obsidian dark:text-alabaster">Choose what to do next</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Check the output and tool limits before copying, downloading, or applying it.</p></li>
            </ol>
            <div class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold text-coco-800 dark:text-coco-200">
                <a href="{{ route('tools.seo.audit') }}" class="min-h-11 inline-flex items-center underline underline-offset-4">Try a live page audit</a>
                <a href="{{ route('tools.studio', ['slug' => 'sql-create-table']) }}" class="min-h-11 inline-flex items-center underline underline-offset-4">Build a SQL table</a>
                <a href="{{ route('tools.calc.emi') }}" class="min-h-11 inline-flex items-center underline underline-offset-4">Calculate a loan payment</a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-20" aria-labelledby="seo-section-title">
        <div class="grid lg:grid-cols-[.9fr_1.1fr] gap-8 lg:gap-14 items-center">
            <div class="rounded-[1.75rem] bg-[#126f47] dark:bg-[#10231c] text-white p-7 sm:p-10 min-h-72 flex flex-col justify-between">
                <svg class="w-12 h-12 text-[#d0f0dc]" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 48 48" aria-hidden="true"><circle cx="21" cy="21" r="13"/><path d="m31 31 10 10M15 21h12M21 15v12"/></svg>
                <div><p class="text-sm font-semibold text-[#d0f0dc]">For site owners and makers</p><p class="mt-3 font-serif text-3xl sm:text-4xl leading-tight">Check the details that help a page make sense.</p></div>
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

    <section class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-16 border-t border-coco-200/70 dark:border-obsidian-border" aria-labelledby="aeo-geo-title">
        <div class="max-w-2xl mb-8">
            <span class="section-kicker">SEO &middot; AEO &middot; GEO</span>
            <h2 id="aeo-geo-title" class="mt-2 font-serif text-3xl sm:text-4xl font-semibold tracking-tight text-obsidian dark:text-alabaster">Built for Search, Answer &amp; Generative Engines</h2>
            <p class="mt-3 text-base text-coco-600 dark:text-coco-300">Modern visibility goes beyond classic keywords. Prepare your pages for Google Search (SEO), direct answer boxes (AEO), and AI search citations (GEO).</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <article class="studio-card p-6 space-y-3">
                <span class="font-mono text-[11px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">SEO &middot; Search Engines</span>
                <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">Technical &amp; On-Page SEO</h3>
                <p class="text-sm text-coco-600 dark:text-coco-300 leading-relaxed">Audit Lighthouse performance, validate XML sitemaps, build clean URL slugs, and configure <code>robots.txt</code> &amp; canonical tags.</p>
                <a href="{{ route('tools.seo.audit') }}" class="inline-flex items-center text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">Open SEO Audit &rarr;</a>
            </article>
            <article class="studio-card p-6 space-y-3">
                <span class="font-mono text-[11px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">AEO &middot; Answer Engines</span>
                <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">Featured Snippets &amp; Q&amp;A</h3>
                <p class="text-sm text-coco-600 dark:text-coco-300 leading-relaxed">Structure direct question-and-answer blocks with <code>FAQPage</code> JSON-LD, clean H1–H6 headings, and high readability scores.</p>
                <a href="{{ route('tools.studio', ['slug' => 'faq-schema-generator']) }}" class="inline-flex items-center text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">Generate FAQ Schema &rarr;</a>
            </article>
            <article class="studio-card p-6 space-y-3">
                <span class="font-mono text-[11px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">GEO &middot; Generative AI</span>
                <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">Entity &amp; Citation Readiness</h3>
                <p class="text-sm text-coco-600 dark:text-coco-300 leading-relaxed">Publish machine-readable <code>Schema.org</code> JSON-LD, Open Graph metadata, and clear entity facts that AI engines can cite accurately.</p>
                <a href="{{ route('tools.studio', ['slug' => 'schema-jsonld']) }}" class="inline-flex items-center text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">Build JSON-LD Schema &rarr;</a>
            </article>
        </div>
    </section>

    <section class="bg-white dark:bg-obsidian-soft border-y border-coco-200/70 dark:border-obsidian-border" aria-labelledby="faq-title">
        <div id="faq" class="scroll-mt-24 max-w-4xl mx-auto px-4 sm:px-6 py-14 sm:py-20">
            <p class="text-sm font-semibold text-coco-700 dark:text-coco-300">A few useful details</p>
            <h2 id="faq-title" class="mt-2 font-serif text-4xl sm:text-5xl font-semibold tracking-tight text-obsidian dark:text-alabaster">Frequently asked questions</h2>
            <div class="mt-8 faq-accordion">
                @foreach($homepageFaqs as $faq)
                    <details class="group faq-item">
                        <summary class="faq-summary">
                            <span>{{ $faq['question'] }}</span>
                            <span class="faq-toggle" aria-hidden="true">+</span>
                        </summary>
                        <p class="faq-answer">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-12 sm:py-16">
        <div class="rounded-[1.75rem] bg-[#126f47] dark:bg-[#10231c] px-6 py-9 sm:px-10 sm:py-12 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div><h2 class="font-serif text-3xl sm:text-4xl">Ready to get started?</h2><p class="mt-2 text-base sm:text-lg text-[#e8f6ed]">Choose a task and open the tool that fits.</p></div>
            <a href="#tools" class="min-h-12 inline-flex items-center justify-center gap-2 px-6 rounded-xl bg-white text-[#203b30] text-base font-semibold hover:bg-[#e3f4e9] transition">Browse all tools <span aria-hidden="true">&uarr;</span></a>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/color-bends-bg.js') }}" defer></script>
@endpush

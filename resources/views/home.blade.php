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
    get matchingToolCount() {
        const term = this.search.trim().toLowerCase();
        return Array.from(document.querySelectorAll('#tool-listings [data-search-content]')).filter((tool) => {
            const categoryMatches = this.category === 'all' || tool.dataset.toolCategory === this.category;
            return categoryMatches && tool.dataset.searchContent.includes(term);
        }).length;
    },
    get noToolMatches() { return this.search.trim() !== '' && this.matchingToolCount === 0; }
}">
    <section class="lab-hero" aria-labelledby="landing-title">
        <div class="lab-intro">
            <h1 id="landing-title">Your everyday <em>toolkit.</em></h1>
            <p>Polish a photo, format a file, or check a website. Pick a tool and get straight to work.</p>
            <div class="hero-actions">
                <a href="#tools" class="hero-primary">Browse tools <span aria-hidden="true">&rarr;</span></a>
                <a href="#quick-counter">Try a tool <span aria-hidden="true">&darr;</span></a>
            </div>
            <div class="hero-totals"><strong>{{ number_format($tools->count()) }}</strong> tools <span aria-hidden="true">&middot;</span> <strong>{{ $grouped->count() }}</strong> categories</div>
        </div>
        <img class="organizer-art" src="{{ asset('images/studio-desktop.jpg') }}" width="2172" height="724" fetchpriority="high" alt="Mint desktop computer and translucent green swatches on a studio desk.">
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
            <h2 id="tools-title">Tool directory</h2>
            <form action="#tools" class="lab-search" @submit.prevent="document.getElementById('tools').scrollIntoView()">
                <label for="tool-search" class="sr-only">Search tools by name or task</label>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/></svg>
                <input id="tool-search" type="search" x-model="search" placeholder="Search tools by name or task">
                <button type="submit" aria-label="Show matching tools">&rarr;</button>
            </form>
        </div>
        <div class="directory-layout">
            <aside class="directory-sidebar" aria-label="Filter tools by category">
                <h3>Categories</h3>
                <div class="directory-filters">
                    <button type="button" @click="category = 'all'" :aria-pressed="category === 'all'">All tools <span>{{ $tools->count() }}</span></button>
                    @foreach($categoryMeta as $key => $label)
                        @if($grouped->has($key))
                            <button type="button" @click="category = '{{ $key }}'" :aria-pressed="category === '{{ $key }}'">{{ $label }} <span>{{ $grouped[$key]->count() }}</span></button>
                        @endif
                    @endforeach
                </div>
            </aside>
            <div id="tool-listings" class="space-y-12">
            @foreach($categoryMeta as $catKey => $catLabel)
                @php $items = $grouped->get($catKey, collect()); @endphp
                @if($items->isNotEmpty())
                    <section x-show="(category === 'all' || category === '{{ $catKey }}') && (!search.trim() || Array.from($el.querySelectorAll('[data-search-content]')).some(tool => tool.dataset.searchContent.includes(search.trim().toLowerCase())))" aria-label="{{ $catLabel }} tools">
                        <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
                            <div><p class="text-sm font-semibold text-coco-600 dark:text-coco-300">{{ str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT) }} tools</p><h3 class="mt-1 font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster">{{ $catLabel }}</h3></div>
                            <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="min-h-11 inline-flex items-center text-sm font-semibold text-coco-800 dark:text-coco-200 hover:underline">Open category &rarr;</a>
                        </div>
                        <div class="tool-card-grid">
                            @foreach($items as $tool)
                                <a href="{{ \App\Services\ToolCatalogService::urlForSlug($tool->slug) }}" data-tool-category="{{ $catKey }}" data-search-content="{{ strtolower($tool->name . ' ' . $tool->description . ' ' . $tool->category) }}" x-show="search.trim() === '' || $el.dataset.searchContent.includes(search.toLowerCase().trim())" class="bg-white dark:bg-obsidian-soft rounded-2xl border border-coco-200/80 dark:border-obsidian-border p-5 sm:p-6 min-h-36 flex flex-col justify-between gap-5 group hover:border-coco-400 dark:hover:border-coco-300 transition">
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
        </div>
        </div>
    </section>

    <section class="task-paths photo-guides" aria-labelledby="photo-guides-title">
        <h2 id="photo-guides-title">Photo editing guides</h2>
        <div class="task-path-grid">
            @foreach([
                ['how-to-compress-jpg-without-losing-quality', 'Compress a JPG', 'Choose a quality setting that keeps fine details readable.'],
                ['how-to-reduce-image-size-in-kb-for-exams', 'Meet an upload limit', 'Resize an application photo to fit a form’s file size limit.'],
                ['how-to-convert-images-to-webp-for-seo', 'Convert photos to WebP', 'Prepare lighter images for a website and check the result.'],
            ] as [$slug, $title, $description])
                <article>
                    <h3><a href="{{ route('seo.howto', ['slug' => $slug]) }}">{{ $title }} <span aria-hidden="true">&rarr;</span></a></h3>
                    <p>{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </section>
    <section id="how-it-works" class="scroll-mt-24 bg-[#e3f4e9] dark:bg-obsidian-soft border-y border-coco-200/70 dark:border-obsidian-border" aria-labelledby="how-title">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-14 sm:py-20">
            <div class="max-w-2xl"><h2 id="how-title" class="font-serif text-4xl sm:text-5xl font-semibold tracking-tight text-obsidian dark:text-alabaster">How it works</h2><p class="mt-4 text-lg leading-7 text-coco-700 dark:text-coco-200">Each tool page explains what to enter and how to use the result.</p></div>
            <ol class="mt-9 grid sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                <li class="border-t-2 border-coco-400 pt-4"><span class="font-mono text-xs font-semibold tracking-widest text-coco-600 dark:text-coco-300">FIND</span><h3 class="mt-3 text-xl font-semibold text-obsidian dark:text-alabaster">Start with the task</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Search by a goal like “check a website” or browse categories.</p></li>
                <li class="border-t-2 border-coco-300 pt-4"><span class="font-mono text-xs font-semibold tracking-widest text-coco-600 dark:text-coco-300">ENTER</span><h3 class="mt-3 text-xl font-semibold text-obsidian dark:text-alabaster">Add the needed details</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Paste text or a public URL, enter figures, or choose a file when requested.</p></li>
                <li class="border-t-2 border-coco-500 pt-4"><span class="font-mono text-xs font-semibold tracking-widest text-coco-600 dark:text-coco-300">RUN</span><h3 class="mt-3 text-xl font-semibold text-obsidian dark:text-alabaster">Let the tool process it</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Some jobs run in your browser; others need server or external service processing.</p></li>
                <li class="border-t-2 border-[#126f47] dark:border-coco-300 pt-4"><span class="font-mono text-xs font-semibold tracking-widest text-coco-600 dark:text-coco-300">REVIEW</span><h3 class="mt-3 text-xl font-semibold text-obsidian dark:text-alabaster">Choose what to do next</h3><p class="mt-2 text-base leading-6 text-coco-600 dark:text-coco-300">Check the output and tool limits before copying, downloading, or applying it.</p></li>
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
        <div class="rounded-[1.75rem] bg-[#126f47] dark:bg-[#10231c] px-6 py-9 sm:px-10 sm:py-12 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div><h2 class="font-serif text-3xl sm:text-4xl">Ready to get started?</h2><p class="mt-2 text-base sm:text-lg text-[#e8f6ed]">Choose a task and open the tool that fits.</p></div>
            <a href="#tools" class="min-h-12 inline-flex items-center justify-center gap-2 px-6 rounded-xl bg-white text-[#203b30] text-base font-semibold hover:bg-[#e3f4e9] transition">Browse all tools <span aria-hidden="true">&uarr;</span></a>
        </div>
    </section>
</div>
@endsection

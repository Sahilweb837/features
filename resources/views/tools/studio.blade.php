@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])
@section('meta_keywords', $seo['keywords'])
@section('canonical', route('tools.studio', ['slug' => $meta['slug']]))
@section('breadcrumb', $categoryLabel . ' › ' . $meta['name'])

@push('head')
@php
    $appSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $meta['name'],
        'applicationCategory' => 'UtilitiesApplication',
        'operatingSystem' => 'Web',
        'url' => route('tools.studio', ['slug' => $meta['slug']]),
        'description' => $seo['description'],
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $categoryLabel, 'item' => route('tools.category', ['category' => $meta['category']])],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $meta['name'], 'item' => route('tools.studio', ['slug' => $meta['slug']])],
        ],
    ];
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($seo['faqs'])->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($appSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $catImageMap = [
        'seo' => 'images/tools/icon-seo.jpg',
        'image' => 'images/tools/icon-image.jpg',
        'video' => 'images/tools/icon-video.svg',
        'developer' => 'images/tools/icon-code.jpg',
        'security' => 'images/tools/icon-security.svg',
        'calculator' => 'images/tools/icon-calc.jpg',
        'maths' => 'images/tools/icon-calc.jpg',
        'india' => 'images/tools/icon-calc.jpg',
        'usa' => 'images/tools/icon-calc.jpg',
        'text' => 'images/tools/icon-text.svg',
        'documents' => 'images/tools/icon-pdf.jpg',
        'student' => 'images/tools/icon-text.svg',
    ];
    $toolHeaderImg = asset($catImageMap[$meta['category']] ?? 'images/inner-tools-hero.svg');
    $requiresLoginForSeo = ($meta['category'] === 'seo') && auth()->guest();
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10"
     x-data="toolStudioEngine('{{ $meta['slug'] }}', '{{ $meta['engine'] }}', '{{ $meta['engine_mode'] }}', '{{ route('tools.studio.log', ['slug' => $meta['slug']]) }}')">

    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="flex items-start gap-4">
            <img src="{{ $toolHeaderImg }}" width="64" height="64" alt="{{ $meta['name'] }}" class="w-16 h-16 rounded-2xl object-cover border border-coco-200/80 dark:border-obsidian-border shadow-xs shrink-0">
            <div>
                <nav aria-label="Breadcrumb" class="font-mono text-[11px] uppercase tracking-widest text-coco-500 flex items-center gap-2">
                    <a href="{{ route('home') }}" class="hover:underline">Home</a>
                    <span>/</span>
                    <a href="{{ route('tools.category', ['category' => $meta['category']]) }}" class="hover:underline">{{ $categoryLabel }}</a>
                </nav>
                <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">{{ $meta['name'] }}</h1>
                <p class="text-sm text-coco-600 dark:text-coco-300 mt-2 max-w-2xl">{{ $meta['description'] }}</p>
            </div>
        </div>
        @if($tool)
            <span class="font-mono text-xs text-coco-400 tabular-nums shrink-0">{{ number_format($tool->usage_count) }} runs</span>
        @endif
    </div>

    @if($requiresLoginForSeo)
        <div class="studio-card p-7 sm:p-10 text-center space-y-4">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#e8f6ed] dark:bg-obsidian text-[#126f47] dark:text-emerald-300 font-mono text-xs font-semibold">
                Account Required for SEO Tools
            </span>
            <h2 class="font-serif text-2xl sm:text-3xl text-obsidian dark:text-alabaster">Sign in to use {{ $meta['name'] }}</h2>
            <p class="text-sm text-coco-600 dark:text-coco-300 max-w-xl mx-auto">
                SEO &amp; Webmaster tools require a free ToolsWallet account. All image, PDF, calculator, and utility tools remain available without login.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('login') }}" class="studio-btn-primary">Sign in to continue</a>
                <a href="{{ route('register') }}" class="studio-btn-secondary">Create free account</a>
            </div>
        </div>
    @else
    <!-- Interactive Studio Canvas -->
    <div class="studio-card p-6 space-y-5">
        <!-- File Upload (for media/data tools when applicable) -->
        <template x-if="needsFile()">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="fileLabel()"></label>
                <input type="file" :accept="fileAccept()" @change="onFile($event)" class="studio-input text-xs">
            </div>
        </template>

        <!-- Dynamic Parameters / Controls -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4" x-show="controls().length > 0">
            <template x-for="ctrl in controls()" :key="ctrl.key">
                <div :class="ctrl.type === 'textarea' ? 'md:col-span-3' : ''">
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="ctrl.label"></label>
                    <template x-if="ctrl.type === 'textarea'">
                        <textarea x-model="params[ctrl.key]" @input="run()" rows="5" :placeholder="ctrl.placeholder || ''" class="studio-input text-sm font-mono leading-relaxed"></textarea>
                    </template>
                    <template x-if="ctrl.type === 'select'">
                        <select x-model="params[ctrl.key]" @change="run()" class="studio-input text-xs font-mono">
                            <template x-for="opt in ctrl.options" :key="opt">
                                <option :value="opt" x-text="opt"></option>
                            </template>
                        </select>
                    </template>
                    <template x-if="ctrl.type !== 'select' && ctrl.type !== 'textarea'">
                        <input x-model="params[ctrl.key]" @input="run()" :type="ctrl.type" :placeholder="ctrl.placeholder || ''" class="studio-input text-xs font-mono">
                    </template>
                </div>
            </template>
        </div>
        <p x-show="mode === 'sql_create'" class="text-sm text-coco-600 dark:text-coco-300">One column per line. Supported types include INT, BIGINT, VARCHAR(n), DECIMAL(p,s), TEXT, BOOLEAN, DATE, TIMESTAMP, JSON, and UUID. This creates SQL text only; it does not connect to a database.</p>

        <!-- Primary Input / Secondary Input (for diff, find/replace, hmac, contrast, etc.) -->
        <template x-if="needsTextInput()">
            <div :class="needsSecondInput() ? 'grid grid-cols-1 md:grid-cols-2 gap-4' : ''">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="inputLabel()"></label>
                    <textarea x-model="input" @input="run()" rows="7" class="studio-input font-mono text-xs leading-relaxed" :placeholder="inputPlaceholder()"></textarea>
                </div>
                <template x-if="needsSecondInput()">
                    <div>
                        <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5" x-text="secondLabel()"></label>
                        <textarea x-model="input2" @input="run()" rows="7" class="studio-input font-mono text-xs leading-relaxed" :placeholder="secondPlaceholder()"></textarea>
                    </div>
                </template>
            </div>
        </template>

        <section x-show="['pomodoro', 'countdown', 'stopwatch'].includes(mode)" x-cloak aria-label="Timer controls" class="rounded-2xl border border-coco-200 dark:border-obsidian-border bg-coco-50 dark:bg-obsidian p-5 sm:p-7">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
                <div>
                    <p class="font-mono text-xs uppercase tracking-wider text-coco-500" x-text="mode === 'pomodoro' ? 'Focus session' : (mode === 'countdown' ? 'Countdown' : 'Stopwatch')"></p>
                    <p class="mt-2 font-mono text-5xl sm:text-6xl font-semibold tabular-nums text-obsidian dark:text-alabaster" role="timer" aria-live="off" x-text="formatTimer()"></p>
                    <p class="mt-2 text-sm text-coco-600 dark:text-coco-300" x-show="mode === 'pomodoro'" x-text="completedSessions + ' completed focus sessions'"></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" x-show="!timerRunning" @click="startTimer()" class="studio-btn-primary">Start</button>
                    <button type="button" x-show="timerRunning" @click="pauseTimer()" class="studio-btn-secondary">Pause</button>
                    <button type="button" @click="resetTimer()" class="studio-btn-secondary">Reset</button>
                </div>
            </div>
        </section>

        <!-- Action Bar -->
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" x-show="!['pomodoro', 'countdown', 'stopwatch'].includes(mode)" @click="run(true)" class="studio-btn-primary text-xs">Run / Refresh</button>
            <button type="button" x-show="output !== ''" @click="copyOutput()" class="studio-btn-secondary text-xs" x-text="copied ? 'Copied!' : 'Copy Output'"></button>
            <button type="button" x-show="downloadUrl !== '' || output !== ''" @click="downloadResult()" class="studio-btn-secondary text-xs">Download</button>
            <span x-show="statusText" x-text="statusText" class="ml-auto font-mono text-xs text-coco-500"></span>
        </div>

        <!-- Live Preview (Color Swatch / Image / Markdown / SERP) -->
        <template x-if="previewHtml !== ''">
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border" x-html="previewHtml"></div>
        </template>

        <template x-if="downloadUrl !== ''">
            <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border text-center">
                <img :src="downloadUrl" class="max-h-64 mx-auto rounded-lg">
            </div>
        </template>

        <!-- Primary Output -->
        <template x-if="output !== ''">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Result</label>
                <textarea x-model="output" rows="9" readonly class="studio-input font-mono text-xs bg-obsidian text-alabaster leading-relaxed"></textarea>
            </div>
        </template>

        <p x-show="error" x-text="error" class="text-xs font-mono text-terracotta"></p>
    </div>
    @endif

    <!-- Related Tools in Same Category -->
    @if($related->isNotEmpty())
        <section class="mt-12 pt-8 border-t border-coco-200/70 dark:border-obsidian-border">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-4">More in {{ $categoryLabel }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($related as $rel)
                    <a href="{{ $rel['route_name'] === 'tools.studio' ? route('tools.studio', ['slug' => $rel['slug']]) : route($rel['route_name']) }}"
                       class="bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border rounded-xl p-4 flex items-center justify-between gap-3 hover:border-coco-400 transition">
                        <div>
                            <div class="text-sm font-semibold">{{ $rel['name'] }}</div>
                            <div class="text-xs text-coco-500 line-clamp-1 mt-0.5">{{ $rel['description'] }}</div>
                        </div>
                        <span class="text-coco-400 text-sm">&#8599;</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- SEO & Editorial Guide -->
    @include('components.tool-seo-guide')
</div>

@push('scripts')
<script src="{{ asset('js/tool-engines.js') }}"></script>
@endpush
@endsection

@extends('layouts.app')

@section('title', $guide['title'])
@section('meta_description', $guide['meta_description'])
@section('meta_keywords', $guide['keywords'])
@section('canonical', route('seo.howto', ['slug' => $guide['slug']]))
@section('og_type', 'article')
@section('breadcrumb', $guide['category_label'] . ' › ' . $guide['h1'])

@push('head')
@php
    $pageUrl = route('seo.howto', ['slug' => $guide['slug']]);
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $guide['h1'],
        'description' => $guide['meta_description'],
        'mainEntityOfPage' => $pageUrl,
        'author' => ['@type' => 'Organization', 'name' => 'ToolsWallet'],
        'publisher' => ['@type' => 'Organization', 'name' => 'ToolsWallet'],
    ];
    $howToSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'HowTo',
        'name' => $guide['h1'],
        'description' => $guide['intro'],
        'step' => collect($guide['steps'])->values()->map(fn ($s, $i) => [
            '@type' => 'HowToStep',
            'position' => $i + 1,
            'name' => 'Step ' . ($i + 1),
            'text' => $s,
        ])->all(),
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $guide['category_label'], 'item' => route('tools.category', ['category' => $guide['category']])],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $guide['h1'], 'item' => $pageUrl],
        ],
    ];
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($guide['faqs'])->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10 space-y-10">
    <!-- Hero -->
    <div>
        <nav aria-label="Breadcrumb" class="font-mono text-[11px] uppercase tracking-widest text-coco-500 flex flex-wrap items-center gap-2">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            <span>/</span>
            <a href="{{ route('tools.category', ['category' => $guide['category']]) }}" class="hover:underline">{{ $guide['category_label'] }}</a>
            <span>/</span>
            <a href="{{ $guide['tool_url'] }}" class="hover:underline">{{ $guide['tool_name'] }}</a>
        </nav>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-2">{{ $guide['h1'] }}</h1>
        <p class="text-sm sm:text-base text-coco-600 dark:text-coco-300 mt-3 max-w-3xl leading-relaxed">{{ $guide['intro'] }}</p>
    </div>

    <!-- Live Interactive Widget (for Image Tools) or Direct Tool Launcher -->
    @if($guide['widget'] === 'image_compress')
        <div class="studio-card p-6 sm:p-8 space-y-5"
             x-data="howToImageTool('{{ route('tools.image.compress.run') }}', { quality: 78 })">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Try {{ $guide['tool_name'] }} Now</h2>
                    <p class="text-xs text-coco-500">Compress JPG, PNG, or WebP up to {{ $maxMb }}MB. EXIF stripped automatically.</p>
                </div>
                <a href="{{ $guide['tool_url'] }}" class="studio-btn-secondary text-xs">Open Dedicated Tool &#8599;</a>
            </div>
            <form @submit.prevent="submit" class="space-y-4">
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="file = $event.target.files[0]" required class="studio-input">
                <div>
                    <div class="flex justify-between text-xs font-mono mb-1.5">
                        <span class="uppercase text-coco-500">Compression Quality</span>
                        <span class="font-bold" x-text="options.quality + '%'"></span>
                    </div>
                    <input type="range" min="10" max="100" x-model="options.quality" class="w-full accent-coco-600">
                </div>
                <button type="submit" :disabled="loading" class="studio-btn-primary">
                    <span x-show="!loading">Compress Image Now</span>
                    <span x-show="loading">Compressing...</span>
                </button>
            </form>
            <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>
            <template x-if="result">
                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="font-mono text-xs space-y-1">
                        <div>Original: <strong x-text="result.original_kb + ' KB'"></strong> &rarr; Compressed: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong></div>
                        <div class="text-coco-500">Saved <strong x-text="result.saved_percent + '%'"></strong></div>
                    </div>
                    <a :href="result.download_url" class="studio-btn-primary shrink-0">Download Compressed Image</a>
                </div>
            </template>
        </div>
    @elseif($guide['widget'] === 'image_reduce')
        <div class="studio-card p-6 sm:p-8 space-y-5"
             x-data="howToImageTool('{{ route('tools.image.reduce.run') }}', { target_kb: 50 })">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Try {{ $guide['tool_name'] }} Now</h2>
                    <p class="text-xs text-coco-500">Hit an exact KB size (20KB, 50KB, 100KB) up to {{ $maxMb }}MB.</p>
                </div>
                <a href="{{ $guide['tool_url'] }}" class="studio-btn-secondary text-xs">Open Dedicated Tool &#8599;</a>
            </div>
            <form @submit.prevent="submit" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="file" accept="image/jpeg,image/png,image/webp" @change="file = $event.target.files[0]" required class="studio-input">
                    <input type="number" min="5" max="10240" x-model.number="options.target_kb" required class="studio-input font-mono" placeholder="Target KB (e.g. 50)">
                </div>
                <button type="submit" :disabled="loading" class="studio-btn-primary">
                    <span x-show="!loading">Reduce to &le; <span x-text="options.target_kb"></span> KB</span>
                    <span x-show="loading">Optimizing...</span>
                </button>
            </form>
            <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>
            <template x-if="result">
                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="font-mono text-xs space-y-1">
                        <div>Original: <strong x-text="result.original_kb + ' KB'"></strong> &rarr; Final: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong></div>
                    </div>
                    <a :href="result.download_url" class="studio-btn-primary shrink-0">Download File</a>
                </div>
            </template>
        </div>
    @elseif($guide['widget'] === 'image_convert')
        <div class="studio-card p-6 sm:p-8 space-y-5"
             x-data="howToImageTool('{{ route('tools.image.convert.run') }}', { format: 'webp', quality: 88 })">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Try {{ $guide['tool_name'] }} Now</h2>
                    <p class="text-xs text-coco-500">Convert JPG, PNG, and WebP cleanly with EXIF stripped.</p>
                </div>
                <a href="{{ $guide['tool_url'] }}" class="studio-btn-secondary text-xs">Open Dedicated Tool &#8599;</a>
            </div>
            <form @submit.prevent="submit" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="file" accept="image/*" @change="file = $event.target.files[0]" required class="studio-input">
                    <select x-model="options.format" class="studio-input font-mono">
                        <option value="webp">WebP (Best for SEO)</option>
                        <option value="jpg">JPG / JPEG</option>
                        <option value="png">PNG</option>
                    </select>
                </div>
                <button type="submit" :disabled="loading" class="studio-btn-primary">
                    <span x-show="!loading">Convert Image</span>
                    <span x-show="loading">Converting...</span>
                </button>
            </form>
            <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>
            <template x-if="result">
                <div class="p-4 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="font-mono text-xs">Size: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong></div>
                    <a :href="result.download_url" class="studio-btn-primary shrink-0">Download Converted Image</a>
                </div>
            </template>
        </div>
    @else
        <div class="studio-card p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">{{ $guide['category_label'] }}</span>
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mt-0.5">Launch {{ $guide['tool_name'] }}</h2>
                <p class="text-xs sm:text-sm text-coco-600 dark:text-coco-300 mt-1">100% free online utility — instant results, zero signup, zero watermarks.</p>
            </div>
            <a href="{{ $guide['tool_url'] }}" class="studio-btn-primary shrink-0">Open {{ $guide['tool_name'] }} &rarr;</a>
        </div>
    @endif

    <!-- Step-by-Step Guide & Why It Matters -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Step-by-Step Instructions</h2>
            <ol class="space-y-3 text-xs sm:text-sm text-coco-700 dark:text-coco-200">
                @foreach($guide['steps'] as $i => $step)
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian font-mono text-xs flex items-center justify-center shrink-0 mt-0.5">{{ $i + 1 }}</span>
                        <span class="leading-relaxed">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Why Use {{ $guide['tool_name'] }}?</h2>
            <p class="text-xs sm:text-sm text-coco-600 dark:text-coco-300 leading-relaxed">{{ $guide['why_it_matters'] }}</p>

            <h3 class="font-semibold text-sm text-obsidian dark:text-alabaster pt-2">Pro Tips for Best Results</h3>
            <ul class="space-y-2 text-xs text-coco-600 dark:text-coco-300 list-disc pl-5">
                @foreach($guide['pro_tips'] as $tip)
                    <li>{{ $tip }}</li>
                @endforeach
            </ul>

            <h3 class="font-semibold text-sm text-obsidian dark:text-alabaster pt-2">Common Mistakes to Avoid</h3>
            <ul class="space-y-2 text-xs text-coco-600 dark:text-coco-300 list-disc pl-5">
                @foreach($guide['mistakes'] as $mistake)
                    <li>{{ $mistake }}</li>
                @endforeach
            </ul>
        </section>
    </div>

    <!-- Visible FAQs -->
    <section class="studio-card p-6 sm:p-8 space-y-4">
        <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Frequently Asked Questions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($guide['faqs'] as $faq)
                <div class="p-4 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border">
                    <h3 class="text-sm font-semibold text-obsidian dark:text-alabaster">{{ $faq['q'] }}</h3>
                    <p class="text-xs text-coco-600 dark:text-coco-300 mt-1.5 leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Related How-To .html Guides & Presets -->
    @if(!empty($related))
        <section class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">More {{ $guide['category_label'] }} How-To Guides</h2>
                <a href="{{ route('pages.all_tools') }}" class="font-mono text-xs text-coco-500 hover:underline">All Tools List &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($related as $rel)
                    <a href="{{ route('seo.howto', ['slug' => $rel['slug']]) }}"
                       class="p-3.5 rounded-xl bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border hover:border-coco-400 transition">
                        <div class="text-xs font-semibold text-obsidian dark:text-alabaster">{{ $rel['h1'] }}</div>
                        <div class="text-[11px] font-mono text-coco-500 mt-1">Read Guide &#8599;</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if($presetGuides->isNotEmpty())
        <section class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border space-y-3">
            <h2 class="font-serif text-xl text-obsidian dark:text-alabaster">Popular {{ $guide['category_label'] }} Presets</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                @foreach($presetGuides as $pg)
                    <a href="{{ route('seo.landing', ['slug' => $pg['slug']]) }}"
                       class="p-2.5 rounded-lg bg-coco-50/60 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 text-xs font-medium text-obsidian dark:text-alabaster truncate transition">
                        {{ $pg['h1'] }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>

@if(in_array($guide['widget'], ['image_compress', 'image_reduce', 'image_convert'], true))
@push('scripts')
<script>
function howToImageTool(endpoint, defaultOptions) {
    return {
        file: null,
        options: defaultOptions,
        loading: false,
        error: '',
        result: null,
        async submit() {
            if (!this.file) return;
            this.loading = true;
            this.error = '';
            const fd = new FormData();
            fd.append('image', this.file);
            Object.entries(this.options).forEach(([k, v]) => fd.append(k, v));
            try {
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: fd
                });
                const data = await res.json();
                if (!res.ok || !data.ok) this.error = data.message || 'Processing failed.';
                else this.result = data.result;
            } catch (e) {
                this.error = 'Upload failed.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
@endif
@endsection

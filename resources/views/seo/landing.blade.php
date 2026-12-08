@extends('layouts.app')

@section('title', $page['title'])
@section('meta_description', $page['meta_description'])
@section('meta_keywords', strtolower($page['h1']) . ', ' . strtolower($page['tool_name']) . ', free online tool, toolswallet')
@section('canonical', route('seo.landing', ['slug' => $page['slug']]))
@section('breadcrumb', $categoryLabel . ' › ' . $page['h1'])

@push('head')
@php
    $appSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $page['h1'],
        'applicationCategory' => 'UtilitiesApplication',
        'operatingSystem' => 'Web',
        'url' => route('seo.landing', ['slug' => $page['slug']]),
        'description' => $page['meta_description'],
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $categoryLabel, 'item' => route('tools.category', ['category' => $page['category']])],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $page['h1'], 'item' => route('seo.landing', ['slug' => $page['slug']])],
        ],
    ];
    $howToSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'HowTo',
        'name' => 'How to ' . $page['h1'],
        'description' => $page['intro'],
        'step' => collect($page['steps'])->values()->map(fn ($step, $i) => [
            '@type' => 'HowToStep',
            'position' => $i + 1,
            'name' => 'Step ' . ($i + 1),
            'text' => $step,
        ])->all(),
    ];
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($page['faqs'])->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($appSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10 space-y-10">
    <!-- Hero & Breadcrumb -->
    <div>
        <nav aria-label="Breadcrumb" class="font-mono text-[11px] uppercase tracking-widest text-coco-500 flex flex-wrap items-center gap-2">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            <span>/</span>
            <a href="{{ route('tools.category', ['category' => $page['category']]) }}" class="hover:underline">{{ $categoryLabel }}</a>
            <span>/</span>
            <a href="{{ $toolUrl }}" class="hover:underline">{{ $page['tool_name'] }}</a>
        </nav>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-2">{{ $page['h1'] }}</h1>
        <p class="text-sm sm:text-base text-coco-600 dark:text-coco-300 mt-3 max-w-3xl leading-relaxed">{{ $page['intro'] }}</p>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs font-mono text-coco-500">
            <span class="px-2.5 py-1 rounded-full bg-coco-100 dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border">100% Free</span>
            <span class="px-2.5 py-1 rounded-full bg-coco-100 dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border">No Watermark</span>
            <span class="px-2.5 py-1 rounded-full bg-coco-100 dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border">No Signup</span>
            <span class="px-2.5 py-1 rounded-full bg-coco-100 dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border">Privacy-First</span>
        </div>
    </div>

    <!-- Interactive Tool Workspace or Direct Launcher -->
    @if($page['widget'] === 'image_reduce')
        <div class="studio-card p-6 sm:p-8 space-y-6"
             x-data="landingImageTool('{{ route('tools.image.reduce.run') }}', { target_kb: {{ (int) ($page['preset_kb'] ?? 50) }} })">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Instant {{ $page['h1'] }}</h2>
                    <p class="text-xs text-coco-500 mt-0.5">Upload JPG, PNG, or WebP up to {{ $maxMb }}MB. EXIF metadata is stripped automatically.</p>
                </div>
                <a href="{{ $toolUrl }}" class="studio-btn-secondary text-xs">Open Full Studio &#8599;</a>
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Select Image (JPG / PNG / WebP)</label>
                        <input type="file" accept="image/jpeg,image/png,image/webp" @change="file = $event.target.files[0]" required class="studio-input">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Target Size (KB)</label>
                        <input type="number" min="5" max="10240" x-model.number="options.target_kb" required class="studio-input font-mono">
                    </div>
                </div>
                <button type="submit" :disabled="loading" class="studio-btn-primary">
                    <span x-show="!loading">Compress to &le; <span x-text="options.target_kb"></span> KB</span>
                    <span x-show="loading">Optimizing Image...</span>
                </button>
            </form>

            <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>

            <template x-if="result">
                <div class="p-5 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1 font-mono text-xs">
                        <div class="text-sm font-sans font-semibold text-obsidian dark:text-alabaster">Optimization Complete</div>
                        <div>Original: <strong x-text="result.original_kb + ' KB'"></strong> &rarr; New: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong></div>
                        <div class="text-coco-600 dark:text-coco-300">Saved <strong x-text="result.saved_percent + '%'"></strong> &middot; <span x-text="result.width + '×' + result.height + ' px'"></span></div>
                    </div>
                    <a :href="result.download_url" class="studio-btn-primary shrink-0">Download Compressed Image</a>
                </div>
            </template>
        </div>
    @elseif($page['widget'] === 'image_compress')
        <div class="studio-card p-6 sm:p-8 space-y-6"
             x-data="landingImageTool('{{ route('tools.image.compress.run') }}', { quality: 78 })">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Instant {{ $page['h1'] }}</h2>
                    <p class="text-xs text-coco-500 mt-0.5">Compress JPG, PNG, or WebP up to {{ $maxMb }}MB with zero watermarks.</p>
                </div>
                <a href="{{ $toolUrl }}" class="studio-btn-secondary text-xs">Open Full Studio &#8599;</a>
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Select Image (JPG / PNG / WebP)</label>
                    <input type="file" accept="image/jpeg,image/png,image/webp" @change="file = $event.target.files[0]" required class="studio-input">
                </div>
                <div>
                    <div class="flex justify-between text-xs font-mono mb-2">
                        <span class="uppercase text-coco-500">Compression Quality</span>
                        <span class="font-bold text-coco-600 dark:text-coco-300" x-text="options.quality + '%'"></span>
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
                <div class="p-5 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1 font-mono text-xs">
                        <div class="text-sm font-sans font-semibold text-obsidian dark:text-alabaster">Compression Complete</div>
                        <div>Original: <strong x-text="result.original_kb + ' KB'"></strong> &rarr; Compressed: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong></div>
                        <div class="text-coco-600 dark:text-coco-300">Saved <strong x-text="result.saved_percent + '%'"></strong> &middot; <span x-text="result.width + '×' + result.height + ' px'"></span></div>
                    </div>
                    <a :href="result.download_url" class="studio-btn-primary shrink-0">Download Image</a>
                </div>
            </template>
        </div>
    @elseif($page['widget'] === 'image_convert')
        <div class="studio-card p-6 sm:p-8 space-y-6"
             x-data="landingImageTool('{{ route('tools.image.convert.run') }}', { format: '{{ in_array($page['preset_format'] ?? 'png', ['jpg', 'png', 'webp']) ? $page['preset_format'] : 'png' }}', quality: 90 })">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Instant {{ $page['h1'] }}</h2>
                    <p class="text-xs text-coco-500 mt-0.5">Convert images cleanly up to {{ $maxMb }}MB with EXIF stripped.</p>
                </div>
                <a href="{{ $toolUrl }}" class="studio-btn-secondary text-xs">Open Full Studio &#8599;</a>
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Select Image</label>
                        <input type="file" accept="image/*" @change="file = $event.target.files[0]" required class="studio-input">
                    </div>
                    <div>
                        <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Output Format</label>
                        <select x-model="options.format" class="studio-input font-mono">
                            <option value="jpg">JPG / JPEG</option>
                            <option value="png">PNG</option>
                            <option value="webp">WebP</option>
                        </select>
                    </div>
                </div>
                <button type="submit" :disabled="loading" class="studio-btn-primary">
                    <span x-show="!loading">Convert Image</span>
                    <span x-show="loading">Converting...</span>
                </button>
            </form>

            <p x-show="error" x-text="error" class="text-sm text-terracotta"></p>

            <template x-if="result">
                <div class="p-5 rounded-xl bg-coco-50 dark:bg-obsidian border border-coco-200 dark:border-obsidian-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1 font-mono text-xs">
                        <div class="text-sm font-sans font-semibold text-obsidian dark:text-alabaster">Conversion Complete</div>
                        <div>Size: <strong class="text-sage" x-text="result.new_kb + ' KB'"></strong> &middot; <span x-text="result.width + '×' + result.height + ' px'"></span></div>
                    </div>
                    <a :href="result.download_url" class="studio-btn-primary shrink-0">Download Converted File</a>
                </div>
            </template>
        </div>
    @else
        <div class="studio-card p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">{{ $page['cluster'] }}</span>
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Launch {{ $page['tool_name'] }}</h2>
                <p class="text-xs sm:text-sm text-coco-600 dark:text-coco-300 max-w-xl">Run this utility directly inside the ToolsWallet studio with instant output, copy/export actions, and zero signup.</p>
            </div>
            <a href="{{ $toolUrl }}" class="studio-btn-primary shrink-0">Open {{ $page['tool_name'] }} &rarr;</a>
        </div>
    @endif

    <!-- Quick Reference Specifications & How-To Guide -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Quick Reference Specs</h2>
            <div class="overflow-hidden rounded-xl border border-coco-200/70 dark:border-obsidian-border">
                <table class="w-full text-left text-xs">
                    <tbody class="divide-y divide-coco-200/60 dark:divide-obsidian-border">
                        @foreach($page['specs'] as [$label, $value])
                            <tr class="bg-alabaster-pure dark:bg-obsidian-soft">
                                <th class="py-2.5 px-3.5 font-mono uppercase text-coco-500 w-2/5">{{ $label }}</th>
                                <td class="py-2.5 px-3.5 text-obsidian dark:text-alabaster font-medium">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="studio-card p-6 space-y-4">
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">How to Use This Tool</h2>
            <ol class="space-y-3 text-xs sm:text-sm text-coco-700 dark:text-coco-200">
                @foreach($page['steps'] as $i => $step)
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian font-mono text-xs flex items-center justify-center shrink-0 mt-0.5">{{ $i + 1 }}</span>
                        <span class="leading-relaxed">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>

    <!-- Visible FAQs (Matches FAQPage Schema) -->
    <section class="studio-card p-6 sm:p-8 space-y-5">
        <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Frequently Asked Questions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($page['faqs'] as $faq)
                <div class="p-4 rounded-xl bg-coco-50/70 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border">
                    <h3 class="text-sm font-semibold text-obsidian dark:text-alabaster">{{ $faq['q'] }}</h3>
                    <p class="text-xs text-coco-600 dark:text-coco-300 mt-1.5 leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Related Guides & Internal Linking -->
    @if(!empty($related))
        <section class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Related {{ $page['cluster'] }} Guides</h2>
                <a href="{{ route('pages.directory') }}" class="font-mono text-xs text-coco-500 hover:underline">All 1,000+ Guides &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($related as $rel)
                    <a href="{{ route('seo.landing', ['slug' => $rel['slug']]) }}"
                       class="p-3.5 rounded-xl bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border hover:border-coco-400 transition">
                        <div class="text-xs font-semibold text-obsidian dark:text-alabaster line-clamp-2">{{ $rel['h1'] }}</div>
                        <div class="text-[11px] font-mono text-coco-500 mt-1">Open Guide &#8599;</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>

@if(in_array($page['widget'], ['image_reduce', 'image_compress', 'image_convert'], true))
@push('scripts')
<script>
function landingImageTool(endpoint, defaultOptions) {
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
                if (!res.ok || !data.ok) {
                    this.error = data.message || 'Image processing failed.';
                } else {
                    this.result = data.result;
                }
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

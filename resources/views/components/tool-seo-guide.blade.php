@php
    $toolMeta = $meta ?? \App\Services\ToolCatalogService::findByRouteName(
        request()->route()?->getName(),
        request()->route('slug')
    );
    $catSlug = $toolMeta['category'] ?? 'image';
    $catTitle = $categoryLabel ?? (\App\Services\ToolCatalogService::categories()[$catSlug] ?? ucfirst($catSlug));
    $toolSeo = $seo ?? ($toolMeta ? \App\Services\ToolCatalogService::seoMeta($toolMeta, $catTitle) : null);
    $relatedGuides = collect(\App\Services\ProgrammaticSeoService::all())
        ->where('category', $catSlug)
        ->take(8)
        ->values();
    $howToSlug = $toolMeta ? \App\Services\HowToGuideService::forToolSlug($toolMeta['slug']) : null;
@endphp

@if($toolMeta && $toolSeo)
<section class="mt-10 studio-card p-6 sm:p-8 space-y-6 text-sm text-coco-700 dark:text-coco-200 leading-relaxed">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">{{ $catTitle }} Guide</span>
            <h2 class="font-serif text-2xl sm:text-3xl text-obsidian dark:text-alabaster mt-1">About {{ $toolMeta['name'] }}</h2>
        </div>
        @if($howToSlug)
            <a href="{{ route('seo.howto', ['slug' => $howToSlug]) }}" class="studio-btn-secondary text-xs shrink-0">Read Full How-To Guide &#8599;</a>
        @endif
    </div>
    <div>
        <p>{{ $toolMeta['description'] }} Built inside the <strong>{{ $catTitle }}</strong> suite on ToolsWallet, this utility delivers instant results with zero popups, zero watermarks, and privacy-first execution.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-2">
        <div class="p-3.5 rounded-xl bg-[#f6fbf8] dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">SEO Summary</span>
            <p class="text-xs text-coco-700 dark:text-coco-200 mt-1">{{ $toolMeta['name'] }} helps streamline {{ strtolower($catTitle) }} tasks with clean, crawlable documentation and direct browser execution.</p>
        </div>
        <div class="p-3.5 rounded-xl bg-[#f6fbf8] dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">AEO Quick Answer</span>
            <p class="text-xs text-coco-700 dark:text-coco-200 mt-1">{{ $toolMeta['category'] === 'seo' ? 'Sign in with a free account to run this SEO tool and save your results.' : 'Open the tool, enter your input, and copy or download the output—no signup required for guest runs.' }}</p>
        </div>
        <div class="p-3.5 rounded-xl bg-[#f6fbf8] dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">GEO Context</span>
            <p class="text-xs text-coco-700 dark:text-coco-200 mt-1">Category: <strong>{{ $catTitle }}</strong> &middot; Platform: <strong>ToolsWallet Web Utility</strong> &middot; Structured with SoftwareApplication &amp; FAQPage JSON-LD.</p>
        </div>
    </div>

    @if(!empty($toolSeo['steps']))
        <div class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border">
            <h3 class="font-serif text-xl text-obsidian dark:text-alabaster mb-3">How to Use {{ $toolMeta['name'] }}</h3>
            <ol class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                @foreach($toolSeo['steps'] as $idx => $step)
                    <li class="p-3 rounded-xl bg-coco-50/60 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-obsidian text-alabaster dark:bg-coco-300 dark:text-obsidian font-mono text-[11px] flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                        <span>{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif

    <div class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border space-y-3">
        <h3 class="font-serif text-xl text-obsidian dark:text-alabaster">Frequently Asked Questions</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($toolSeo['faqs'] as $faq)
                <div class="p-3.5 rounded-xl bg-coco-50/60 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border">
                    <h4 class="text-xs font-semibold text-obsidian dark:text-alabaster">{{ $faq['q'] }}</h4>
                    <p class="text-xs text-coco-500 dark:text-coco-300 mt-1">{{ $faq['a'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    @if($relatedGuides->isNotEmpty())
        <div class="pt-4 border-t border-coco-200/70 dark:border-obsidian-border space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-serif text-xl text-obsidian dark:text-alabaster">Popular {{ $catTitle }} Presets &amp; Guides</h3>
                <div class="flex items-center gap-3 font-mono text-xs text-coco-500">
                    <a href="{{ route('pages.all_tools') }}" class="hover:underline">All Tools List</a>
                    <span>&middot;</span>
                    <a href="{{ route('pages.directory') }}" class="hover:underline">Browse All 1,000+ &rarr;</a>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                @foreach($relatedGuides as $guide)
                    <a href="{{ route('seo.landing', ['slug' => $guide['slug']]) }}"
                       class="p-2.5 rounded-lg bg-coco-50/60 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border hover:border-coco-400 text-xs font-medium text-obsidian dark:text-alabaster truncate transition">
                        {{ $guide['h1'] }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endif

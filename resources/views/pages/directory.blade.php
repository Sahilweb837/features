@extends('layouts.app')

@section('title', 'All Tools & 1,000+ Online Guides Directory | ToolsWallet')
@section('meta_description', 'Browse all 1,200+ free online tools and step-by-step guides on ToolsWallet: image compression, PDF tools, EMI & tax calculators, SEO audits, QR & dev utilities.')
@section('canonical', route('pages.directory'))
@section('breadcrumb', 'Tools & Guides Directory')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10 space-y-10">
    <div>
        <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Complete Index</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">All Tools &amp; {{ number_format($totalGuides) }}+ Guides</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2 max-w-2xl">Explore every specialized utility, format converter, image size preset, calculator, and SEO guide available on ToolsWallet.</p>
    </div>

    <!-- Category Pills -->
    <section class="space-y-3">
        <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">Core Tool Categories</h2>
        <div class="flex flex-wrap gap-2">
            @foreach($categories as $key => $label)
                <a href="{{ route('tools.category', ['category' => $key]) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-medium bg-alabaster-pure dark:bg-obsidian-soft border border-coco-200/70 dark:border-obsidian-border hover:border-coco-400 transition">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </section>

    <!-- Programmatic Clusters -->
    @foreach($clusters as $clusterName => $items)
        <section class="studio-card p-6 space-y-4">
            <div class="flex items-center justify-between gap-3 border-b border-coco-200/60 dark:border-obsidian-border pb-3">
                <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">{{ $clusterName }}</h2>
                <span class="font-mono text-xs text-coco-500">{{ count($items) }} guides</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-xs">
                @foreach($items as $item)
                    <a href="{{ route('seo.landing', ['slug' => $item['slug']]) }}"
                       class="px-3 py-2 rounded-lg bg-coco-50/60 dark:bg-obsidian border border-coco-200/50 dark:border-obsidian-border hover:border-coco-400 text-obsidian dark:text-alabaster truncate transition">
                        {{ $item['h1'] }}
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection

@extends('layouts.app')

@php
    $pageTitle = "{$categoryLabel} — Free Online Tools | ToolsWallet";
    $pageDesc = "Explore {$tools->count()} free {$categoryLabel} tools on ToolsWallet. Fast, privacy-first online utilities for USA, India, and global workflows.";
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDesc)
@section('meta_keywords', strtolower($categoryLabel) . ', free online ' . strtolower($category) . ' tools, toolswallet')
@section('canonical', route('tools.category', ['category' => $category]))
@section('breadcrumb', $categoryLabel)

@push('head')
@php
    $listSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $categoryLabel,
        'description' => $pageDesc,
        'url' => route('tools.category', ['category' => $category]),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $tools->values()->map(fn ($t, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $t->name,
                'url' => $t->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $t->slug]) : route($t->route_name),
            ])->all(),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($listSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10 space-y-10">
    <div class="category-intro">
        <div>
            <nav aria-label="Breadcrumb" class="font-mono text-[11px] uppercase tracking-widest text-coco-500 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:underline">Home</a>
                <span>/</span>
                <span>{{ $categoryLabel }}</span>
            </nav>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-2">{{ $categoryLabel }}</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2 max-w-2xl">{{ $pageDesc }}</p>
        </div>
        <img src="{{ asset('images/toolkit-layers.svg') }}" width="420" height="340" alt="">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($tools as $tool)
            <a href="{{ $tool->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $tool->slug]) : route($tool->route_name) }}"
               class="studio-card p-5 flex flex-col justify-between hover:border-coco-400 transition group">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-[10px] uppercase tracking-widest text-coco-400">{{ $categoryLabel }}</span>
                        @if($tool->is_featured)
                            <span class="font-mono text-[10px] px-2 py-0.5 rounded-full bg-coco-100 dark:bg-obsidian text-coco-700 dark:text-coco-200">Popular</span>
                        @endif
                    </div>
                    <h2 class="text-base font-semibold text-obsidian dark:text-alabaster mt-2 group-hover:underline">{{ $tool->name }}</h2>
                    <p class="text-xs text-coco-500 dark:text-coco-300 mt-1.5 leading-relaxed">{{ $tool->description }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-coco-200/60 dark:border-obsidian-border flex items-center justify-between text-xs font-mono text-coco-500">
                    <span>Open Tool</span>
                    <span>&#8599;</span>
                </div>
            </a>
        @endforeach
    </div>

    <section class="pt-6 border-t border-coco-200/70 dark:border-obsidian-border">
        <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-4">Browse All Tool Categories</h2>
        <div class="flex flex-wrap gap-2">
            @foreach($categories as $key => $label)
                <a href="{{ route('tools.category', ['category' => $key]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs border transition {{ $key === $category ? 'bg-obsidian text-alabaster border-obsidian dark:bg-coco-300 dark:text-obsidian' : 'bg-alabaster-pure dark:bg-obsidian-soft border-coco-200/70 dark:border-obsidian-border hover:border-coco-400' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </section>
</div>
@endsection

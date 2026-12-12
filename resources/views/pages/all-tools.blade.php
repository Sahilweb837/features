@extends('layouts.app')

@section('title', 'All {{ $totalTools }}+ Free Online Tools & How-To Guides (2026) | ToolsWallet')
@section('meta_description', '✓ Complete list of {{ $totalTools }}+ free online tools and {{ $totalHowTo }}+ step-by-step HTML guides on ToolsWallet: Image compression, PDF, SEO, Finance EMI/GST & Dev tools.')
@section('meta_keywords', 'all online tools list, free image compressor, how to compress image online, seo tools list, calculator tools list, toolswallet')
@section('canonical', route('pages.all_tools'))
@section('breadcrumb', 'All Tools List')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-8 py-10 space-y-10">
    <div class="category-intro">
        <div>
            <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Complete Tools Index</span>
            <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">All {{ $totalTools }}+ Free Online Tools</h1>
            <p class="text-sm text-coco-600 dark:text-coco-300 mt-2 max-w-2xl">
                Direct access to every utility and its dedicated step-by-step HTML How-To guide. Also browse
                <a href="{{ route('pages.directory') }}" class="underline font-medium">{{ number_format($totalPresets) }}+ preset guides</a>.
            </p>
            <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('tools.image.compress') }}" class="studio-btn-primary text-xs">Image Compressor</a>
            <a href="{{ route('seo.howto', ['slug' => 'how-to-compress-image-online']) }}" class="studio-btn-secondary text-xs">How to Compress Image</a>
            </div>
        </div>
        <img src="{{ asset('images/tools-index.svg') }}" width="420" height="300" alt="">
    </div>

    @foreach($categories as $catKey => $catLabel)
        @php $tools = $groupedTools->get($catKey, collect()); @endphp
        @if($tools->isNotEmpty())
            <section class="studio-card p-6 space-y-4">
                <div class="flex items-center justify-between gap-3 border-b border-coco-200/60 dark:border-obsidian-border pb-3">
                    <div>
                        <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster">{{ $catLabel }}</h2>
                        <p class="text-xs text-coco-500">{{ $tools->count() }} tools in this category</p>
                    </div>
                    <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="font-mono text-xs text-coco-500 hover:underline">Category Page &#8599;</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($tools as $tool)
                        @php
                            $toolUrl = $tool['route_name'] === 'tools.studio'
                                ? route('tools.studio', ['slug' => $tool['slug']])
                                : route($tool['route_name']);
                            $howToSlug = 'how-to-' . $tool['slug'];
                        @endphp
                        <div class="p-4 rounded-xl bg-coco-50/60 dark:bg-obsidian border border-coco-200/60 dark:border-obsidian-border flex flex-col justify-between gap-3">
                            <div>
                                <a href="{{ $toolUrl }}" class="text-sm font-semibold text-obsidian dark:text-alabaster hover:underline">{{ $tool['name'] }}</a>
                                <p class="text-xs text-coco-500 dark:text-coco-300 mt-1 line-clamp-2">{{ $tool['description'] }}</p>
                            </div>
                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-coco-200/50 dark:border-obsidian-border text-[11px] font-mono">
                                <a href="{{ $toolUrl }}" class="text-obsidian dark:text-alabaster hover:underline">Open Tool &rarr;</a>
                                @if(isset($howToGuides[$howToSlug]))
                                    <a href="{{ route('seo.howto', ['slug' => $howToSlug]) }}" class="text-coco-500 hover:underline">How-To Guide &#8599;</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
</div>
@endsection

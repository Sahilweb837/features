@props([
    'currentSlug' => null,
    'category' => null,
    'title' => 'Recommended tools',
    'subtitle' => 'Popular utilities to help you finish your next task faster.',
])

@php
    $catalog = collect(\App\Services\ToolCatalogService::all());
    $categories = \App\Services\ToolCatalogService::categories();

    $sameCategory = $category
        ? $catalog->where('category', $category)->where('slug', '!=', $currentSlug)->take(3)
        : collect();

    $featuredPool = $catalog->where('is_featured', true)
        ->where('slug', '!=', $currentSlug)
        ->whereNotIn('slug', $sameCategory->pluck('slug')->all());

    $recommended = $sameCategory->concat($featuredPool)->take(6)->values();
@endphp

@if($recommended->isNotEmpty())
<section class="border-t border-coco-200/70 dark:border-obsidian-border bg-[#f7fbf8] dark:bg-obsidian-soft/60" aria-labelledby="recommended-tools-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-12 sm:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <span class="font-mono text-[11px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Keep exploring</span>
                <h2 id="recommended-tools-title" class="font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster mt-1">{{ $title }}</h2>
                <p class="text-sm text-coco-600 dark:text-coco-300 mt-1">{{ $subtitle }}</p>
            </div>
            <a href="{{ route('pages.all_tools') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">
                Browse all {{ $catalog->count() }}+ tools <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($recommended as $rec)
                <a href="{{ \App\Services\ToolCatalogService::urlForSlug($rec['slug']) }}"
                   class="group rounded-2xl border border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian p-5 flex flex-col justify-between gap-4 hover:border-[#126f47] dark:hover:border-emerald-400/60 transition shadow-xs">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[10px] uppercase tracking-widest px-2 py-0.5 rounded-full bg-[#e8f6ed] dark:bg-obsidian-elevated text-[#126f47] dark:text-emerald-300">
                                {{ $categories[$rec['category']] ?? ucfirst($rec['category']) }}
                            </span>
                            <span class="text-xs text-coco-400 group-hover:text-[#126f47] dark:group-hover:text-emerald-300 transition" aria-hidden="true">&nearr;</span>
                        </div>
                        <h3 class="mt-3 text-base font-semibold text-obsidian dark:text-alabaster group-hover:text-[#126f47] dark:group-hover:text-emerald-300 transition">{{ $rec['name'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-coco-600 dark:text-coco-300 line-clamp-2">{{ $rec['description'] }}</p>
                    </div>
                    <span class="text-xs font-semibold text-[#126f47] dark:text-emerald-300">Open tool &rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

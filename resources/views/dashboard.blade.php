@extends('layouts.app')

@section('title', 'My dashboard — ToolsWallet')
@section('breadcrumb', 'My dashboard')

@section('content')
@php
    $flatTools = $toolGroups->flatten(1)->values();
    $catNames = \App\Services\ToolCatalogService::categories();
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col lg:flex-row gap-7 items-start"
     x-data="{
         toolQuery: '',
         activeCat: 'all',
         maxShow: 10
     }">
    <x-dashboard-sidebar :recent-logs="$recentLogs" />

    <div class="flex-1 min-w-0 space-y-6">
        {{-- Slim Workspace Top Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-coco-200/70 dark:border-obsidian-border">
            <div class="flex items-center gap-2 text-xs text-coco-500">
                <a href="{{ route('home') }}" class="font-semibold text-obsidian dark:text-alabaster hover:text-[#126f47] dark:hover:text-emerald-300 transition">ToolsWallet</a>
                <span>/</span>
                <span>Dashboard Overview</span>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" @click="paletteOpen = true" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian-soft text-xs text-coco-600 dark:text-coco-300 hover:border-[#126f47] transition">Quick jump <kbd class="ml-1 font-mono text-[10px]">Ctrl K</kbd></button>
                <button type="button" @click="$store.theme.toggle()" aria-label="Toggle theme" class="w-9 h-9 rounded-lg border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian-soft flex items-center justify-center text-obsidian dark:text-alabaster">
                    <svg x-show="!$store.theme.dark" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.5 14A8.8 8.8 0 0 1 10 3.5 9 9 0 1 0 20.5 14Z"/></svg>
                    <svg x-show="$store.theme.dark" x-cloak width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </button>
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian-soft text-xs font-semibold text-obsidian dark:text-alabaster hover:border-[#126f47] transition">Public Site &nearr;</a>
            </div>
        </div>

        {{-- Main Clean Greeting (Matches Reference Workspace Style) --}}
        <section class="pt-2 pb-1">
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-obsidian dark:text-alabaster">
                <span class="inline-block px-2.5 py-0.5 rounded-xl bg-[#dff5e7] dark:bg-obsidian-elevated text-[#126f47] dark:text-emerald-300">Welcome, {{ explode(' ', trim($user->name))[0] }}!</span>
            </h1>
            <p class="mt-2 text-2xl sm:text-3xl font-medium text-coco-500 dark:text-coco-300">How can we help you today?</p>
        </section>

        {{-- 2x2 Top Workspace Cards --}}
        <section class="grid grid-cols-1 md:grid-cols-2 gap-4" aria-label="Workspace quick overview">
            {{-- Card 1: Hosted Websites (Warm Highlight Card) --}}
            <div class="rounded-2xl border border-[#e7d8a8] dark:border-obsidian-border bg-[#fdf7e2] dark:bg-obsidian-soft p-5 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-obsidian dark:text-alabaster">Previously hosted &amp; active sites</span>
                    <a href="{{ route('host.index') }}" class="text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">+ New site</a>
                </div>
                @if($hostedSites->isNotEmpty())
                    <ul class="space-y-2 text-xs">
                        @foreach($hostedSites->take(3) as $site)
                            <li class="flex items-center justify-between gap-2">
                                <a href="{{ $site->liveUrl() }}" target="_blank" rel="noopener" class="font-medium text-obsidian dark:text-alabaster hover:underline truncate">
                                    {{ $site->name }} <span class="font-mono text-[11px] text-[#126f47] dark:text-emerald-300">({{ $site->displayDomain() }})</span>
                                </a>
                                <a href="{{ $site->liveUrl() }}" target="_blank" rel="noopener" class="shrink-0 text-[11px] font-mono text-coco-600 dark:text-coco-300 hover:underline">Open &nearr;</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-xs text-coco-700 dark:text-coco-300 leading-relaxed">No hosted sites yet. Deploy your own HTML, CSS, JS, or ZIP project to <code class="font-mono">xyz.tools.wallet</code>.</p>
                    <a href="{{ route('host.index') }}" class="inline-flex items-center text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">Host your first website &rarr;</a>
                @endif
            </div>

            {{-- Card 2: Recent SEO Audits --}}
            <div class="rounded-2xl border border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian-soft p-5 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-mono uppercase tracking-wider text-coco-500">Recent SEO Audits</span>
                    <a href="{{ route('tools.seo.audit') }}" class="text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">Run audit &rarr;</a>
                </div>
                @if($recentAudits->isNotEmpty())
                    @php $latestAudit = $recentAudits->first(); @endphp
                    <div class="flex items-center justify-between gap-3 pt-1">
                        <div class="min-w-0">
                            <div class="text-base font-semibold text-obsidian dark:text-alabaster truncate">{{ $latestAudit->domain }}</div>
                            <div class="text-xs text-coco-500 truncate">{{ $latestAudit->created_at?->diffForHumans() }} &middot; {{ $latestAudit->issues_count }} issues</div>
                        </div>
                        <span class="font-mono text-lg font-bold px-3 py-1 rounded-xl bg-[#e8f6ed] dark:bg-obsidian text-[#126f47] dark:text-emerald-300 shrink-0">{{ $latestAudit->score }}/100</span>
                    </div>
                @else
                    <div class="pt-1">
                        <div class="text-base font-semibold text-obsidian dark:text-alabaster">Website SEO Audit Ready</div>
                        <p class="text-xs text-coco-500 mt-1">Run Lighthouse &amp; on-page checks on any URL and save reports here.</p>
                    </div>
                @endif
            </div>

            {{-- Card 3: Suggested Tool 1 --}}
            <a href="{{ route('tools.seo.audit') }}" class="rounded-2xl border border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian-soft p-5 hover:border-[#126f47] transition group">
                <span class="text-xs text-coco-500">Suggested Tool</span>
                <div class="mt-1.5 text-lg font-semibold text-obsidian dark:text-alabaster group-hover:text-[#126f47] dark:group-hover:text-emerald-300 transition">Run Website SEO Audit &rarr;</div>
            </a>

            {{-- Card 4: Suggested Tool 2 --}}
            <a href="{{ route('host.index') }}" class="rounded-2xl border border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian-soft p-5 hover:border-[#126f47] transition group">
                <span class="text-xs text-coco-500">Suggested Action</span>
                <div class="mt-1.5 text-lg font-semibold text-obsidian dark:text-alabaster group-hover:text-[#126f47] dark:group-hover:text-emerald-300 transition">Host HTML / CSS / JS Project &rarr;</div>
            </a>
        </section>

        {{-- Single-Page Interactive All Tools Search & Quick-Launch Table --}}
        <section id="dashboard-tools" class="rounded-2xl border border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian-soft p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3 flex-1 min-w-[220px]">
                    <h2 class="text-base font-semibold text-obsidian dark:text-alabaster shrink-0">All Tools <span class="font-mono text-xs text-coco-500">({{ $flatTools->count() }})</span></h2>
                    <div class="relative flex-1 max-w-sm">
                        <input type="search"
                               x-model="toolQuery"
                               @input="maxShow = 24"
                               placeholder="Search for tool name..."
                               class="w-full rounded-full border border-coco-200 dark:border-obsidian-border bg-[#f8faf9] dark:bg-obsidian px-4 py-1.5 text-xs text-obsidian dark:text-alabaster focus:outline-none focus:border-[#126f47]">
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <select x-model="activeCat" @change="maxShow = 24" class="rounded-full border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian px-3 py-1.5 text-xs font-medium text-obsidian dark:text-alabaster">
                        <option value="all">All categories</option>
                        @foreach($catNames as $cKey => $cLabel)
                            <option value="{{ $cKey }}">{{ $cLabel }}</option>
                        @endforeach
                    </select>
                    <button type="button" @click="maxShow = (maxShow === 10 ? 200 : 10)" class="px-3 py-1.5 rounded-full border border-[#126f47]/30 bg-[#eef9f2] dark:bg-obsidian text-xs font-semibold text-[#126f47] dark:text-emerald-300" x-text="maxShow <= 10 ? 'Show all' : 'Show compact'"></button>
                </div>
            </div>

            <div class="divide-y divide-coco-100 dark:divide-obsidian-border">
                @foreach($flatTools as $idx => $tool)
                    @php
                        $toolUrl = \App\Services\ToolCatalogService::urlForSlug($tool->slug);
                        $catLabel = $catNames[$tool->category] ?? ucfirst($tool->category);
                        $searchBlob = strtolower($tool->name . ' ' . $tool->description . ' ' . $catLabel);
                    @endphp
                    <div x-show="(activeCat === 'all' || activeCat === '{{ $tool->category }}') && (toolQuery.trim() === '' || '{{ addslashes($searchBlob) }}'.includes(toolQuery.trim().toLowerCase())) && (toolQuery.trim() !== '' || activeCat !== 'all' || {{ $idx }} < maxShow)"
                         class="py-3 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <span class="w-2 h-2 rounded-full {{ $tool->category === 'seo' ? 'bg-[#126f47]' : ($tool->is_featured ? 'bg-amberwarm' : 'bg-coco-300') }} shrink-0"></span>
                            <a href="{{ $toolUrl }}" class="text-sm font-medium text-obsidian dark:text-alabaster hover:text-[#126f47] dark:hover:text-emerald-300 truncate">{{ $tool->name }}</a>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#f3f6f4] dark:bg-obsidian text-coco-600 dark:text-coco-300">{{ $catLabel }}</span>
                            @if($tool->is_featured)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#dff5e7] text-[#126f47] dark:bg-obsidian dark:text-emerald-300">Popular</span>
                            @endif
                            <a href="{{ $toolUrl }}" class="px-3 py-1 rounded-full bg-[#126f47] text-white text-xs font-semibold hover:opacity-95 transition">Open &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Bottom Floating Search Bar (Matches Reference UI) --}}
        <div class="sticky bottom-4 z-20">
            <form @submit.prevent="document.getElementById('dashboard-tools').scrollIntoView({ behavior: 'smooth' })"
                  class="rounded-2xl border border-coco-200 dark:border-obsidian-border bg-white/95 dark:bg-obsidian-soft/95 backdrop-blur-md shadow-lg px-4 py-3 flex items-center gap-3">
                <span class="text-[#126f47] dark:text-emerald-300 font-bold text-base" aria-hidden="true">&#10022;</span>
                <input type="text"
                       x-model="toolQuery"
                       @input="maxShow = 50"
                       placeholder="Search any tool (e.g. SEO Audit, YouTube Thumbnail, Image Compress, EMI)..."
                       class="flex-1 bg-transparent text-sm text-obsidian dark:text-alabaster focus:outline-none">
                <button type="submit" class="w-8 h-8 rounded-full bg-[#126f47] text-white flex items-center justify-center text-sm hover:opacity-95 transition" aria-label="Search tools">&rarr;</button>
            </form>
        </div>
    </div>
</div>
@endsection

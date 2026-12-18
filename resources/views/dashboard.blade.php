@extends('layouts.app')

@section('title', 'My dashboard — ToolsWallet')
@section('breadcrumb', 'My dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 flex flex-col lg:flex-row gap-8 items-start">
    <x-dashboard-sidebar />

    <div class="flex-1 min-w-0 space-y-8">
    <section class="category-intro">
        <div class="relative max-w-3xl">
            <p class="font-mono text-xs uppercase tracking-[0.18em] text-coco-600 dark:text-coco-300">Your workspace</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl lg:text-6xl leading-tight text-obsidian dark:text-alabaster">Welcome back, {{ $user->name }}</h1>
            <p class="mt-4 max-w-2xl text-base sm:text-lg leading-relaxed text-coco-700 dark:text-coco-200">Pick up where you left off, run SEO tools, or host your own HTML/CSS/JS website.</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('host.index') }}" class="studio-btn-primary">Host Your Website &rarr;</a>
                <a href="{{ route('tools.seo.audit') }}" class="studio-btn-secondary">Start an SEO audit</a>
            </div>
        </div>
        <img src="{{ asset('images/workspace-activity.svg') }}" width="420" height="300" alt="">
    </section>

    {{-- Quick Overview Stats --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4" aria-label="Workspace summary">
        <a href="{{ route('host.index') }}" class="studio-card p-5 hover:border-[#126f47] transition">
            <span class="font-mono text-[10px] uppercase tracking-widest text-coco-500">Hosted Sites</span>
            <p class="mt-2 font-mono text-3xl font-bold text-obsidian dark:text-alabaster tabular-nums">{{ $hostedSites->count() }}</p>
            <span class="mt-1 inline-block text-xs font-semibold text-[#126f47] dark:text-emerald-300">Manage sites &rarr;</span>
        </a>
        <a href="{{ route('tools.seo.audit') }}" class="studio-card p-5 hover:border-[#126f47] transition">
            <span class="font-mono text-[10px] uppercase tracking-widest text-coco-500">SEO Audits</span>
            <p class="mt-2 font-mono text-3xl font-bold text-obsidian dark:text-alabaster tabular-nums">{{ $recentAudits->count() }}</p>
            <span class="mt-1 inline-block text-xs font-semibold text-[#126f47] dark:text-emerald-300">Run audit &rarr;</span>
        </a>
        <div class="studio-card p-5">
            <span class="font-mono text-[10px] uppercase tracking-widest text-coco-500">Tool Runs</span>
            <p class="mt-2 font-mono text-3xl font-bold text-obsidian dark:text-alabaster tabular-nums">{{ $recentLogs->count() }}</p>
            <span class="mt-1 inline-block text-xs text-coco-500">Unlimited access</span>
        </div>
        <a href="{{ route('tools.typing.english') }}" class="studio-card p-5 hover:border-[#126f47] transition">
            <span class="font-mono text-[10px] uppercase tracking-widest text-coco-500">Typing Tests</span>
            <p class="mt-2 font-mono text-3xl font-bold text-obsidian dark:text-alabaster tabular-nums">{{ $recentTyping->count() }}</p>
            <span class="mt-1 inline-block text-xs font-semibold text-[#126f47] dark:text-emerald-300">Practice &rarr;</span>
        </a>
    </section>

    {{-- Hosted Websites Quick List --}}
    <section class="studio-card p-6 space-y-4" aria-labelledby="dash-hosted-title">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Static Hosting</span>
                <h2 id="dash-hosted-title" class="font-serif text-2xl text-obsidian dark:text-alabaster">Your Hosted Websites</h2>
            </div>
            <a href="{{ route('host.index') }}" class="studio-btn-primary text-xs">+ Host New Site</a>
        </div>
        @if($hostedSites->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($hostedSites as $site)
                    <div class="p-4 rounded-xl bg-[#f6fbf8] dark:bg-obsidian border border-coco-200/70 dark:border-obsidian-border flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-obsidian dark:text-alabaster truncate">{{ $site->name }}</div>
                            <div class="text-xs font-mono text-[#126f47] dark:text-emerald-300 truncate">{{ $site->displayDomain() }}</div>
                        </div>
                        <a href="{{ $site->liveUrl() }}" target="_blank" rel="noopener" class="studio-btn-secondary text-xs shrink-0">Open &nearr;</a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-coco-600 dark:text-coco-300">No websites hosted yet. Publish your HTML, CSS, JS, or ZIP project in seconds.</p>
        @endif
    </section>

    <section id="dashboard-tools" class="scroll-mt-24 space-y-4" aria-labelledby="dashboard-tools-title">
        <h2 id="dashboard-tools-title" class="font-serif text-3xl">All tools</h2>
        <div class="grid gap-3 sm:grid-cols-2 items-start">
            @forelse($toolGroups as $category => $items)
                <details class="studio-card px-5">
                    <summary class="cursor-pointer py-4 font-semibold">{{ \App\Services\ToolCatalogService::categories()[$category] ?? ucfirst($category) }} ({{ $items->count() }})</summary>
                    <ul class="border-t pb-3">
                        @foreach($items as $item)
                            <li><a class="inline-flex min-h-11 items-center hover:underline" href="{{ \App\Services\ToolCatalogService::urlForSlug($item->slug) }}">{{ $item->name }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @empty
                <p>No tools are available yet.</p>
            @endforelse
        </div>
    </section>

    <section aria-labelledby="activity-heading" class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.15em] text-coco-500">Saved to your account</p>
                <h2 id="activity-heading" class="mt-1 font-serif text-3xl sm:text-4xl text-obsidian dark:text-alabaster">Your recent work</h2>
            </div>
            <span class="text-sm text-coco-600 dark:text-coco-300">{{ ucfirst($user->status) }} account</span>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-5">
            <article class="studio-card rounded-2xl border border-coco-200/70 dark:border-obsidian-border p-5 sm:p-6 min-w-0">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">Tool activity</h3>
                    <span class="rounded-full bg-coco-100 dark:bg-obsidian-elevated px-2.5 py-1 font-mono text-xs text-coco-700 dark:text-coco-200">{{ $recentLogs->count() }}</span>
                </div>
                @forelse($recentLogs as $log)
                    <div class="py-3 border-t border-coco-100 dark:border-obsidian-border first:border-0 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-obsidian dark:text-alabaster truncate">{{ $log->tool?->name ?? 'Tool run' }}</p>
                            <p class="mt-1 text-xs text-coco-500 dark:text-coco-300">{{ ucfirst($log->status) }}@if($log->execution_ms) · {{ number_format($log->execution_ms) }} ms @endif</p>
                        </div>
                        <time class="shrink-0 text-xs text-coco-500 dark:text-coco-300" datetime="{{ $log->created_at?->toIso8601String() }}">{{ $log->created_at?->diffForHumans() }}</time>
                    </div>
                @empty
                    <div class="rounded-xl bg-coco-50 dark:bg-obsidian-elevated/70 p-4 text-sm leading-relaxed text-coco-700 dark:text-coco-200">Your tool runs will show up here when you use an account-enabled tool.</div>
                @endforelse
            </article>

            <article class="studio-card rounded-2xl border border-coco-200/70 dark:border-obsidian-border p-5 sm:p-6 min-w-0">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">SEO audits</h3>
                    <span class="rounded-full bg-coco-100 dark:bg-obsidian-elevated px-2.5 py-1 font-mono text-xs text-coco-700 dark:text-coco-200">{{ $recentAudits->count() }}</span>
                </div>
                @forelse($recentAudits as $audit)
                    <div class="py-3 border-t border-coco-100 dark:border-obsidian-border first:border-0 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-obsidian dark:text-alabaster truncate">{{ $audit->domain }}</p>
                            <p class="mt-1 text-xs text-coco-500 dark:text-coco-300 truncate">{{ $audit->url }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="font-mono text-sm font-bold {{ $audit->score >= 80 ? 'text-sage' : ($audit->score >= 50 ? 'text-amberwarm' : 'text-terracotta') }}">{{ $audit->score }}/100</span>
                            <time class="block mt-1 text-xs text-coco-500 dark:text-coco-300" datetime="{{ $audit->created_at?->toIso8601String() }}">{{ $audit->created_at?->diffForHumans() }}</time>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl bg-coco-50 dark:bg-obsidian-elevated/70 p-4 text-sm leading-relaxed text-coco-700 dark:text-coco-200">Run an audit to review page titles, crawl signals, and other SEO findings.</div>
                @endforelse
                <a href="{{ route('tools.seo.audit') }}" class="mt-4 min-h-11 inline-flex items-center text-sm font-semibold text-coco-800 dark:text-coco-200 hover:underline">Run an SEO audit →</a>
            </article>

            <article class="studio-card rounded-2xl border border-coco-200/70 dark:border-obsidian-border p-5 sm:p-6 min-w-0">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">Typing practice</h3>
                    <span class="rounded-full bg-coco-100 dark:bg-obsidian-elevated px-2.5 py-1 font-mono text-xs text-coco-700 dark:text-coco-200">{{ $recentTyping->count() }}</span>
                </div>
                @forelse($recentTyping as $result)
                    <div class="py-3 border-t border-coco-100 dark:border-obsidian-border first:border-0 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-obsidian dark:text-alabaster">{{ $result->language === 'hi' ? 'Hindi' : 'English' }} · {{ ucfirst($result->mode) }}</p>
                            <time class="mt-1 block text-xs text-coco-500 dark:text-coco-300" datetime="{{ $result->created_at?->toIso8601String() }}">{{ $result->created_at?->diffForHumans() }}</time>
                        </div>
                        <p class="shrink-0 text-right font-mono text-sm"><strong>{{ $result->wpm }} WPM</strong><span class="block text-xs text-coco-500 dark:text-coco-300">{{ $result->accuracy }}% accuracy</span></p>
                    </div>
                @empty
                    <div class="rounded-xl bg-coco-50 dark:bg-obsidian-elevated/70 p-4 text-sm leading-relaxed text-coco-700 dark:text-coco-200">Complete a typing test to see your saved results here.</div>
                @endforelse
                <a href="{{ route('tools.typing.english') }}" class="mt-4 min-h-11 inline-flex items-center text-sm font-semibold text-coco-800 dark:text-coco-200 hover:underline">Practice typing →</a>
            </article>
        </div>
    </section>
    </div>
</div>
@endsection

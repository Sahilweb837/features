@extends('layouts.app')

@section('title', 'My dashboard — ToolsWallet')
@section('breadcrumb', 'My dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
    <section class="relative overflow-hidden rounded-3xl border border-coco-200/80 dark:border-obsidian-border bg-gradient-to-br from-[#EEDCC6] via-[#F5E9D8] to-[#FFF9F1] dark:from-obsidian-soft dark:via-obsidian dark:to-obsidian-elevated p-6 sm:p-9 lg:p-11">
        <div aria-hidden="true" class="absolute -right-12 -top-16 h-64 w-64 rounded-full bg-brandblue-light/20"></div>
        <div class="relative max-w-3xl">
            <p class="font-mono text-xs uppercase tracking-[0.18em] text-coco-600 dark:text-coco-300">Your workspace</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl lg:text-6xl leading-tight text-obsidian dark:text-alabaster">Welcome back, {{ $user->name }}</h1>
            <p class="mt-4 max-w-2xl text-base sm:text-lg leading-relaxed text-coco-700 dark:text-coco-200">Pick up where you left off, or choose a tool to get something done.</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('home') }}#tools" class="studio-btn-primary">Explore all tools <span aria-hidden="true">→</span></a>
                <a href="{{ route('tools.seo.audit') }}" class="studio-btn-secondary">Start an SEO audit</a>
            </div>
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
                    <div class="rounded-xl bg-[#F7F3ED] dark:bg-obsidian-elevated/70 p-4 text-sm leading-relaxed text-coco-700 dark:text-coco-200">Your tool runs will show up here when you use an account-enabled tool.</div>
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
                    <div class="rounded-xl bg-[#F7F3ED] dark:bg-obsidian-elevated/70 p-4 text-sm leading-relaxed text-coco-700 dark:text-coco-200">Run an audit to review page titles, crawl signals, and other SEO findings.</div>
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
                    <div class="rounded-xl bg-[#F7F3ED] dark:bg-obsidian-elevated/70 p-4 text-sm leading-relaxed text-coco-700 dark:text-coco-200">Complete a typing test to see your saved results here.</div>
                @endforelse
                <a href="{{ route('tools.typing.english') }}" class="mt-4 min-h-11 inline-flex items-center text-sm font-semibold text-coco-800 dark:text-coco-200 hover:underline">Practice typing →</a>
            </article>
        </div>
    </section>
</div>
@endsection

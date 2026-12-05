@extends('layouts.app')

@section('title', 'My Workspace — ToolsWallet')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-coco-200 dark:border-obsidian-border pb-6">
        <div>
            <p class="text-xs font-mono uppercase text-coco-500">Personal Workspace</p>
            <h1 class="font-serif text-4xl text-obsidian dark:text-alabaster">{{ $user->name }}</h1>
        </div>
        <div class="flex items-center gap-3">
            <span class="studio-badge bg-coco-100 dark:bg-obsidian-elevated text-coco-700 dark:text-coco-200 font-mono">Role: {{ strtoupper($user->role) }}</span>
            <span class="studio-badge bg-sage/15 text-sage font-mono">Status: {{ strtoupper($user->status) }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="studio-card p-6">
            <h2 class="font-serif text-2xl mb-4">Recent SEO Audits</h2>
            @forelse($recentAudits as $audit)
                <div class="py-3 border-b border-coco-100 dark:border-obsidian-border last:border-0 flex items-center justify-between gap-4">
                    <div class="truncate">
                        <div class="text-sm font-medium truncate">{{ $audit->domain }}</div>
                        <div class="text-xs text-coco-500 truncate">{{ $audit->url }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="font-mono text-sm font-bold {{ $audit->score >= 80 ? 'text-sage' : ($audit->score >= 50 ? 'text-amberwarm' : 'text-terracotta') }}">
                            {{ $audit->score }}/100
                        </span>
                        <div class="text-[11px] text-coco-400">{{ $audit->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-coco-500">No SEO audits run yet. <a href="{{ route('tools.seo.audit') }}" class="underline">Run your first audit</a>.</p>
            @endforelse
        </div>

        <div class="studio-card p-6">
            <h2 class="font-serif text-2xl mb-4">Typing Speed History</h2>
            @forelse($recentTyping as $res)
                <div class="py-3 border-b border-coco-100 dark:border-obsidian-border last:border-0 flex items-center justify-between">
                    <div>
                        <span class="font-mono text-xs uppercase px-2 py-0.5 rounded bg-coco-100 dark:bg-obsidian-elevated">{{ $res->language === 'hi' ? 'Hindi' : 'English' }}</span>
                        <span class="text-xs text-coco-500 ml-2">{{ $res->mode }}</span>
                    </div>
                    <div class="font-mono text-sm tabular-nums">
                        <strong>{{ $res->wpm }} WPM</strong>
                        <span class="text-coco-500 text-xs ml-2">{{ $res->accuracy }}%</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-coco-500">No typing tests completed yet. <a href="{{ route('tools.typing.english') }}" class="underline">Start a test</a>.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

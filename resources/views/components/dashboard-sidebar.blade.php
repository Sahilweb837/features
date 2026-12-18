@php
    $u = auth()->user();
    $sidebarLogs = $recentLogs ?? collect();
@endphp
<aside class="w-full lg:w-64 shrink-0">
    <div class="rounded-2xl border border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian-soft p-4 space-y-5 lg:sticky lg:top-20 shadow-xs">
        {{-- User Profile Header --}}
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-coco-200/60 dark:border-obsidian-border">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-8 h-8 rounded-full bg-[#126f47] text-white flex items-center justify-center font-semibold text-xs shrink-0">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-obsidian dark:text-alabaster truncate">{{ $u->name }}</div>
                    <div class="text-[11px] text-coco-500 truncate">{{ ucfirst($u->role) }} workspace</div>
                </div>
            </div>
        </div>

        {{-- Primary Navigation --}}
        <nav aria-label="Dashboard navigation" class="space-y-1 text-sm">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-[#f2f6f3] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#f6fbf8] dark:hover:bg-obsidian' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg>
                <span>Home</span>
            </a>

            <a href="{{ route('host.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('host.*') ? 'bg-[#f2f6f3] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#f6fbf8] dark:hover:bg-obsidian' }}">
                <span class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8"/></svg>
                    <span class="truncate">Host Website</span>
                </span>
                <span class="font-mono text-[10px] px-1.5 py-0.5 rounded-full bg-[#dff5e7] text-[#126f47] dark:bg-obsidian dark:text-emerald-300">Live</span>
            </a>

            <a href="{{ route('tools.seo.audit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#f6fbf8] dark:hover:bg-obsidian transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span>SEO Audit</span>
            </a>

            <a href="{{ route('tools.seo.sitemap') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#f6fbf8] dark:hover:bg-obsidian transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                <span>XML Sitemap</span>
            </a>

            <a href="{{ route('tools.seo.meta') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#f6fbf8] dark:hover:bg-obsidian transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M7 8h10M7 12h6M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>
                <span>Meta &amp; OG Studio</span>
            </a>

            <a href="{{ route('pages.all_tools') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#f6fbf8] dark:hover:bg-obsidian transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>All Tools</span>
            </a>
        </nav>

        {{-- Recent Activity --}}
        @if($sidebarLogs->isNotEmpty())
            <div class="pt-3 border-t border-coco-200/60 dark:border-obsidian-border space-y-1.5">
                <div class="px-2 text-[11px] font-medium text-coco-400">Recent</div>
                @foreach($sidebarLogs->take(4) as $sLog)
                    <div class="px-2 py-1 text-xs text-coco-600 dark:text-coco-300 truncate">
                        {{ $sLog->tool?->name ?? 'Tool run' }}
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Status Card + Sign Out --}}
        <div class="rounded-xl border border-coco-200/70 dark:border-obsidian-border bg-[#f6fbf8] dark:bg-obsidian p-3.5 space-y-2.5">
            <div class="text-xs font-semibold text-obsidian dark:text-alabaster">Unlimited Access Active</div>
            <p class="text-[11px] text-coco-600 dark:text-coco-300 leading-relaxed">All SEO tools, static site hosting, and 170+ utilities unlocked.</p>
            <a href="{{ route('host.index') }}" class="block text-center py-2 rounded-lg bg-[#126f47] text-white text-xs font-semibold hover:opacity-95 transition">
                Host a Website
            </a>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="pt-1">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-1.5 rounded-lg text-xs font-medium text-coco-500 hover:text-terracotta transition">
                Sign out &rarr;
            </button>
        </form>
    </div>
</aside>

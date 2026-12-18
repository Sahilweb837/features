@php
    $u = auth()->user();
    $sidebarLogs = $recentLogs ?? collect();
    $dashCategories = \App\Services\ToolCatalogService::categories();
    $dashToolsByCat = collect(\App\Services\ToolCatalogService::all())->groupBy('category');
@endphp
<aside class="w-full lg:w-64 shrink-0 border-b lg:border-b-0 lg:border-r border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian-soft flex flex-col justify-between lg:min-h-screen"
       x-data="{ openDashCat: '', showAllCats: false }">
    <div class="p-4 space-y-5">
        {{-- User Profile Header --}}
        <div class="flex items-center justify-between gap-2 px-1 pt-1">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-8 h-8 rounded-full bg-[#126f47] text-white flex items-center justify-center font-semibold text-xs shrink-0">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-obsidian dark:text-alabaster truncate">{{ $u->name }}</div>
                </div>
            </div>
            <a href="{{ route('home') }}" title="Visit public website" class="text-coco-400 hover:text-obsidian dark:hover:text-alabaster text-xs font-mono">&laquo;</a>
        </div>

        {{-- Primary Navigation --}}
        <nav aria-label="Dashboard navigation" class="space-y-0.5 text-[13px]">
            <a href="{{ route('dashboard') }}"
               class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-[#f2f4f3] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-600 dark:text-coco-300 hover:bg-[#f6f8f7] dark:hover:bg-obsidian' }}">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg>
                    <span>Home</span>
                </span>
            </a>

            <a href="{{ route('host.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('host.*') ? 'bg-[#f2f4f3] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-600 dark:text-coco-300 hover:bg-[#f6f8f7] dark:hover:bg-obsidian' }}">
                <span class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8"/></svg>
                    <span class="truncate">Host Website</span>
                </span>
                <span class="font-mono text-[10px] px-1.5 py-0.5 rounded-full bg-[#dff5e7] text-[#126f47] dark:bg-obsidian dark:text-emerald-300">Live</span>
            </a>

            <a href="{{ route('tools.seo.audit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-600 dark:text-coco-300 hover:bg-[#f6f8f7] dark:hover:bg-obsidian transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span>SEO Audit</span>
            </a>

            <a href="{{ route('pages.all_tools') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-coco-600 dark:text-coco-300 hover:bg-[#f6f8f7] dark:hover:bg-obsidian transition">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>All Tools</span>
                </span>
                <span class="font-mono text-[10px] text-coco-400">{{ $dashToolsByCat->flatten(1)->count() }}</span>
            </a>

            <a href="{{ route('dashboard.settings') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('dashboard.settings*') ? 'bg-[#f2f4f3] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-600 dark:text-coco-300 hover:bg-[#f6f8f7] dark:hover:bg-obsidian' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>
                <span>Settings</span>
            </a>
        </nav>

        {{-- Expandable Tool Categories in Sidebar --}}
        <div class="pt-3 border-t border-coco-200/60 dark:border-obsidian-border space-y-1">
            <div class="px-3 pb-1 flex items-center justify-between">
                <span class="text-[11px] font-medium text-coco-400">Tools by Category</span>
                <button type="button" @click="showAllCats = !showAllCats" class="text-[10px] font-mono text-[#126f47] dark:text-emerald-300 hover:underline" x-text="showAllCats ? 'Less' : 'All {{ count($dashCategories) }}'"></button>
            </div>
            <div class="space-y-0.5 max-h-64 overflow-y-auto pr-1">
                @foreach($dashCategories as $cKey => $cLabel)
                    @php $cTools = $dashToolsByCat->get($cKey, collect()); @endphp
                    <div x-show="showAllCats || {{ $loop->index }} < 6">
                        <button type="button"
                                @click="openDashCat = (openDashCat === '{{ $cKey }}' ? '' : '{{ $cKey }}')"
                                class="w-full flex items-center justify-between px-3 py-1.5 rounded-lg text-xs text-coco-700 dark:text-coco-200 hover:bg-[#f6f8f7] dark:hover:bg-obsidian transition">
                            <span class="truncate">{{ $cLabel }}</span>
                            <span class="font-mono text-[10px] text-coco-400">{{ $cTools->count() }}</span>
                        </button>
                        <div x-show="openDashCat === '{{ $cKey }}'" x-cloak class="ml-3 pl-2 border-l border-coco-200/70 dark:border-obsidian-border space-y-0.5 py-1">
                            @foreach($cTools->take(6) as $ct)
                                <a href="{{ \App\Services\ToolCatalogService::urlForSlug($ct['slug']) }}" class="block px-2 py-1 rounded text-[11px] text-coco-600 dark:text-coco-300 hover:text-[#126f47] dark:hover:text-emerald-300 truncate">{{ $ct['name'] }}</a>
                            @endforeach
                            <a href="{{ route('tools.category', ['category' => $cKey]) }}" class="block px-2 py-1 text-[10px] font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">View all {{ $cTools->count() }} &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Today / Recent Activity --}}
        <div class="pt-3 border-t border-coco-200/60 dark:border-obsidian-border space-y-1">
            <div class="px-3 pb-1 text-[11px] font-medium text-coco-400">Today</div>
            @forelse($sidebarLogs->take(3) as $sLog)
                <div class="px-3 py-1 text-xs font-medium text-coco-700 dark:text-coco-200 truncate">
                    {{ $sLog->tool?->name ?? 'Tool run' }}
                </div>
            @empty
                <a href="{{ route('tools.seo.audit') }}" class="block px-3 py-1 text-xs text-coco-500 hover:text-obsidian dark:hover:text-alabaster truncate">Website SEO Audit</a>
                <a href="{{ route('host.index') }}" class="block px-3 py-1 text-xs text-coco-500 hover:text-obsidian dark:hover:text-alabaster truncate">Host HTML/CSS/JS Site</a>
            @endforelse
        </div>
    </div>

    {{-- Bottom Workspace Card + Sign Out --}}
    <div class="p-4 space-y-3 border-t border-coco-200/60 dark:border-obsidian-border">
        <div class="rounded-2xl border border-coco-200/70 dark:border-obsidian-border bg-[#f7faf8] dark:bg-obsidian p-3.5 space-y-2">
            <div class="text-xs font-semibold text-obsidian dark:text-alabaster">Unlimited Plan Active</div>
            <p class="text-[11px] text-coco-500 dark:text-coco-300 leading-snug">Full SEO tools, static hosting &amp; 170+ utilities unlocked.</p>
            <a href="{{ route('host.index') }}" class="block text-center py-2 rounded-xl bg-[#126f47] text-white text-xs font-semibold hover:opacity-95 transition">
                Host Website
            </a>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="flex items-center justify-between px-1">
            @csrf
            <span class="text-xs text-coco-500">Account</span>
            <button type="submit" class="text-xs font-semibold text-coco-600 dark:text-coco-300 hover:text-terracotta transition">Sign out &rarr;</button>
        </form>
    </div>
</aside>

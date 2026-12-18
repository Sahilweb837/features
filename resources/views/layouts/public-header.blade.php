@php
    $headerCategories = $navCategories ?? \App\Services\ToolCatalogService::categories();
    $headerToolsByCat = $sidebarTools ?? collect(\App\Services\ToolCatalogService::all())->groupBy('category');
    $firstCatKey = array_key_first($headerCategories) ?? 'seo';
@endphp

<header class="public-header sticky top-0 z-40 border-b border-coco-200/80 bg-white/95 dark:bg-obsidian/95 dark:border-obsidian-border backdrop-blur-md"
        x-data="{
            toolsMenuOpen: false,
            mobileMenuOpen: false,
            activeDropCat: '{{ $firstCatKey }}',
            mobileDropCat: ''
        }"
        @keydown.escape.window="toolsMenuOpen = false; mobileMenuOpen = false">
    <div class="public-header-inner">
        <a href="{{ route('home') }}" class="public-brand shrink-0">
            <img src="{{ asset('images/toolswallet-emerald.png') }}" width="629" height="163" alt="ToolsWallet home">
        </a>

        <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-1">
            {{-- Proper Tools Mega-Dropdown --}}
            <div class="relative" @click.away="toolsMenuOpen = false">
                <button type="button"
                        @click="toolsMenuOpen = !toolsMenuOpen"
                        :aria-expanded="toolsMenuOpen"
                        class="inline-flex items-center gap-1.5 min-h-11 px-3.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('tools.*') ? 'bg-[#dff5e7] dark:bg-obsidian-elevated text-[#126f47] dark:text-emerald-300' : 'text-obsidian dark:text-alabaster hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft' }}">
                    <span>Tools</span>
                    <svg class="w-4 h-4 transition-transform duration-150" :class="toolsMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div x-show="toolsMenuOpen"
                     x-transition.opacity.duration.150ms
                     x-cloak
                     class="tw-mega-menu absolute left-0 top-full mt-2 rounded-2xl border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian-soft shadow-2xl overflow-hidden z-50">
                    <div class="flex items-center justify-between px-5 py-3 border-b border-coco-200/70 dark:border-obsidian-border bg-[#f6fbf8] dark:bg-obsidian">
                        <div class="flex items-center gap-2 text-xs font-semibold text-obsidian dark:text-alabaster">
                            <span class="w-2 h-2 rounded-full bg-[#126f47]"></span>
                            <span>Browse {{ $headerToolsByCat->flatten()->count() }}+ Free Tools by Category</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="toolsMenuOpen = false; paletteOpen = true" class="inline-flex items-center gap-1.5 text-xs font-medium text-coco-600 dark:text-coco-300 hover:text-obsidian dark:hover:text-alabaster">
                                <span>Search tools</span>
                                <kbd class="px-1.5 py-0.5 rounded bg-coco-100 dark:bg-obsidian-elevated font-mono text-[10px]">Ctrl K</kbd>
                            </button>
                            <a href="{{ route('pages.all_tools') }}" class="text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">
                                View all tools &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="tw-mega-grid">
                        {{-- Category Tabs --}}
                        <div class="border-r border-coco-200/70 dark:border-obsidian-border bg-alabaster-pure/70 dark:bg-obsidian/60 p-2.5 overflow-y-auto space-y-0.5">
                            @foreach($headerCategories as $catKey => $catLabel)
                                @php $catCount = ($headerToolsByCat->get($catKey) ?? collect())->count(); @endphp
                                <button type="button"
                                        @mouseenter="activeDropCat = '{{ $catKey }}'"
                                        @click="activeDropCat = '{{ $catKey }}'"
                                        :class="activeDropCat === '{{ $catKey }}' ? 'bg-[#dff5e7] dark:bg-obsidian-elevated text-[#126f47] dark:text-emerald-300 font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-elevated/60'"
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-left text-xs transition">
                                    <span class="truncate">{{ $catLabel }}</span>
                                    <span class="font-mono text-[10px] opacity-70">{{ $catCount }}</span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Category Tools Panel --}}
                        <div class="p-4 overflow-y-auto">
                            @foreach($headerCategories as $catKey => $catLabel)
                                @php $catTools = $headerToolsByCat->get($catKey) ?? collect(); @endphp
                                <div x-show="activeDropCat === '{{ $catKey }}'" class="space-y-3">
                                    <div class="flex items-center justify-between pb-2 border-b border-coco-200/60 dark:border-obsidian-border">
                                        <h3 class="font-serif text-xl text-obsidian dark:text-alabaster">{{ $catLabel }}</h3>
                                        <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">
                                            Open {{ $catLabel }} ({{ $catTools->count() }}) &rarr;
                                        </a>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach($catTools->take(10) as $dt)
                                            @php
                                                $dtSlug = is_array($dt) ? $dt['slug'] : $dt->slug;
                                                $dtName = is_array($dt) ? $dt['name'] : $dt->name;
                                                $dtDesc = is_array($dt) ? $dt['description'] : $dt->description;
                                            @endphp
                                            <a href="{{ \App\Services\ToolCatalogService::urlForSlug($dtSlug) }}"
                                               class="p-2.5 rounded-xl border border-transparent hover:border-coco-200 dark:hover:border-obsidian-border hover:bg-[#f6fbf8] dark:hover:bg-obsidian transition group">
                                                <div class="text-xs font-semibold text-obsidian dark:text-alabaster group-hover:text-[#126f47] dark:group-hover:text-emerald-300 truncate">{{ $dtName }}</div>
                                                <div class="text-[11px] text-coco-500 dark:text-coco-300 truncate mt-0.5">{{ $dtDesc }}</div>
                                            </a>
                                        @endforeach
                                    </div>
                                    @if($catTools->count() > 10)
                                        <div class="pt-1">
                                            <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="inline-flex items-center text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">
                                                +{{ $catTools->count() - 10 }} more tools in {{ $catLabel }} &rarr;
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('pages.all_tools') }}" class="inline-flex items-center min-h-11 px-3 rounded-xl text-sm font-semibold text-obsidian dark:text-alabaster hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition" @if(request()->routeIs('pages.all_tools')) aria-current="page" @endif>All tools</a>
            <a href="{{ route('home') }}#how-it-works" class="inline-flex items-center min-h-11 px-3 rounded-xl text-sm font-semibold text-obsidian dark:text-alabaster hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">How it works</a>
            <a href="{{ route('pages.directory') }}" class="inline-flex items-center min-h-11 px-3 rounded-xl text-sm font-semibold text-obsidian dark:text-alabaster hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition" @if(request()->routeIs('pages.directory')) aria-current="page" @endif>Guides</a>
            <a href="{{ route('pages.about') }}" class="inline-flex items-center min-h-11 px-3 rounded-xl text-sm font-semibold text-obsidian dark:text-alabaster hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition" @if(request()->routeIs('pages.about')) aria-current="page" @endif>About</a>
            <a href="{{ route('pages.contact') }}" class="inline-flex items-center min-h-11 px-3 rounded-xl text-sm font-semibold text-obsidian dark:text-alabaster hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition" @if(request()->routeIs('pages.contact')) aria-current="page" @endif>Contact</a>
        </nav>

        <div class="public-actions">
            <button type="button" @click="paletteOpen = true" aria-label="Search tools (Ctrl+K)" class="hidden sm:inline-flex items-center gap-2 min-h-10 px-3 rounded-xl border border-coco-200/80 dark:border-obsidian-border bg-alabaster-pure dark:bg-obsidian-soft text-xs font-medium text-coco-600 dark:text-coco-300 hover:border-coco-400 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span class="hidden xl:inline">Quick jump</span>
                <kbd class="px-1.5 py-0.5 rounded bg-coco-100 dark:bg-obsidian-elevated font-mono text-[10px]">Ctrl K</kbd>
            </button>

            <button type="button" @click="$store.theme.toggle()" aria-label="Toggle dark theme" :aria-pressed="$store.theme.dark" class="public-theme rounded-xl hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">
                <svg x-show="!$store.theme.dark" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20.5 14A8.8 8.8 0 0 1 10 3.5 9 9 0 1 0 20.5 14Z"/></svg>
                <svg x-show="$store.theme.dark" x-cloak width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
            </button>

            @guest
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center min-h-10 px-3 rounded-xl text-sm font-semibold text-obsidian dark:text-alabaster hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">Sign in</a>
                <a href="{{ request()->routeIs('home') ? '#tools' : route('pages.all_tools') }}" class="studio-btn-primary text-xs sm:text-sm">Get started</a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="studio-btn-primary text-xs sm:text-sm">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline-flex">
                    @csrf
                    <button type="submit" class="inline-flex items-center min-h-10 px-3 rounded-xl text-xs font-semibold text-coco-600 dark:text-coco-300 hover:text-terracotta transition">Sign out</button>
                </form>
            @endguest

            <button type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Toggle menu"
                    class="lg:hidden min-h-10 min-w-10 flex items-center justify-center rounded-xl border border-coco-200 dark:border-obsidian-border text-obsidian dark:text-alabaster">
                <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Navigation --}}
    <div x-show="mobileMenuOpen" x-transition x-cloak class="lg:hidden border-t border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian px-4 py-4 space-y-3 max-h-[80vh] overflow-y-auto">
        <div class="flex items-center justify-between gap-2">
            <button type="button" @click="mobileMenuOpen = false; paletteOpen = true" class="flex-1 flex items-center gap-2 px-3 py-2.5 rounded-xl border border-coco-200 dark:border-obsidian-border text-xs text-coco-600 dark:text-coco-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span>Search 165+ tools...</span>
            </button>
            @guest
                <a href="{{ route('login') }}" class="px-3.5 py-2.5 rounded-xl border border-coco-200 dark:border-obsidian-border text-xs font-semibold text-obsidian dark:text-alabaster">Sign in</a>
            @endguest
        </div>

        <div class="space-y-1">
            <div class="px-2 pt-1 font-mono text-[10px] uppercase tracking-widest text-coco-500">Tool Categories</div>
            @foreach($headerCategories as $catKey => $catLabel)
                @php $catTools = $headerToolsByCat->get($catKey) ?? collect(); @endphp
                <div class="rounded-xl border border-coco-200/60 dark:border-obsidian-border overflow-hidden">
                    <div class="flex items-center justify-between px-3 py-2 bg-[#f8fcfa] dark:bg-obsidian-soft">
                        <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="text-xs font-semibold text-obsidian dark:text-alabaster">{{ $catLabel }}</a>
                        <button type="button" @click="mobileDropCat = (mobileDropCat === '{{ $catKey }}' ? '' : '{{ $catKey }}')" class="p-1 text-coco-500" aria-label="Toggle {{ $catLabel }}">
                            <svg class="w-4 h-4 transition-transform" :class="mobileDropCat === '{{ $catKey }}' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    </div>
                    <div x-show="mobileDropCat === '{{ $catKey }}'" x-cloak class="px-3 py-2 space-y-1 bg-white dark:bg-obsidian">
                        @foreach($catTools->take(6) as $mt)
                            @php
                                $mtSlug = is_array($mt) ? $mt['slug'] : $mt->slug;
                                $mtName = is_array($mt) ? $mt['name'] : $mt->name;
                            @endphp
                            <a href="{{ \App\Services\ToolCatalogService::urlForSlug($mtSlug) }}" class="block py-1 text-xs text-coco-600 dark:text-coco-300 hover:underline">{{ $mtName }}</a>
                        @endforeach
                        <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="block pt-1 text-[11px] font-semibold text-[#126f47] dark:text-emerald-300">View all {{ $catTools->count() }} &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-coco-200/70 dark:border-obsidian-border text-xs font-semibold">
            <a href="{{ route('pages.all_tools') }}" class="px-3 py-2 rounded-lg bg-[#f6fbf8] dark:bg-obsidian-soft text-obsidian dark:text-alabaster">All tools</a>
            <a href="{{ route('pages.directory') }}" class="px-3 py-2 rounded-lg bg-[#f6fbf8] dark:bg-obsidian-soft text-obsidian dark:text-alabaster">Guides</a>
            <a href="{{ route('pages.about') }}" class="px-3 py-2 rounded-lg bg-[#f6fbf8] dark:bg-obsidian-soft text-obsidian dark:text-alabaster">About</a>
            <a href="{{ route('pages.contact') }}" class="px-3 py-2 rounded-lg bg-[#f6fbf8] dark:bg-obsidian-soft text-obsidian dark:text-alabaster">Contact</a>
        </div>
    </div>
</header>

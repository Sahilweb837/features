<!DOCTYPE html>
<html lang="en" data-default-theme="{{ request()->routeIs('home') ? 'light' : 'dark' }}" x-data x-init="$store.theme.init()">
<head>
    @php
        $__routeTool = \App\Services\ToolCatalogService::findByRouteName(
            request()->route()?->getName(),
            request()->route('slug')
        );
        $__catLabel = $__routeTool ? (\App\Services\ToolCatalogService::categories()[$__routeTool['category']] ?? ucfirst($__routeTool['category'])) : '';
        $__routeSeo = $__routeTool ? \App\Services\ToolCatalogService::seoMeta($__routeTool, $__catLabel) : null;
        $__defaultTitle = $__routeSeo['title'] ?? 'ToolsWallet (2026) — Free Online SEO, Image, PDF, USA & India Tools';
        $__defaultDesc = $__routeSeo['description'] ?? 'Access 165+ free online SEO audit, image & PDF converters, USA tax & mortgage calculators, and India GST, income tax & UPI tools. Instant, privacy-first, no signup.';
        $__defaultKeys = $__routeSeo['keywords'] ?? 'seo tools, image compressor, pdf tools, usa tax calculator, india income tax calculator, toolswallet';
        $__resolvedTitle = $__routeSeo ? $__routeSeo['title'] : trim($__env->yieldContent('title', $__defaultTitle));
        $__appUrl = rtrim((string) config('app.url'), '/');
        $__rawCanonical = trim($__env->yieldContent('canonical', url()->current()));
        if ($__appUrl !== '' && ! str_contains($__appUrl, 'localhost') && ! str_contains($__appUrl, '127.0.0.1')) {
            $__parsedCan = parse_url($__rawCanonical);
            $__canPath = ($__parsedCan['path'] ?? '/');
            $__rawCanonical = $__appUrl . ($__canPath === '/' ? '' : rtrim($__canPath, '/'));
            if ($__rawCanonical === $__appUrl) {
                $__rawCanonical = $__appUrl . '/';
            }
        }
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <meta name="theme-color" content="{{ request()->routeIs('home') ? '#F5E9D8' : '#241A14' }}">
    <script>
        try {
            const savedTheme = localStorage.getItem('tw_theme');
            const useDarkTheme = savedTheme ? savedTheme === 'dark' : document.documentElement.dataset.defaultTheme === 'dark';
            document.documentElement.classList.toggle('dark', useDarkTheme);
            document.documentElement.style.colorScheme = useDarkTheme ? 'dark' : 'light';
        } catch {
            const useDarkTheme = document.documentElement.dataset.defaultTheme === 'dark';
            document.documentElement.classList.toggle('dark', useDarkTheme);
            document.documentElement.style.colorScheme = useDarkTheme ? 'dark' : 'light';
        }
    </script>
    <title>{{ $__resolvedTitle }}</title>
    <meta name="description" content="@yield('meta_description', $__defaultDesc)">
    <meta name="keywords" content="@yield('meta_keywords', $__defaultKeys)">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <link rel="canonical" href="{{ $__rawCanonical }}">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="ToolsWallet">
    <meta property="og:title" content="{{ $__resolvedTitle }}">
    <meta property="og:description" content="@yield('meta_description', $__defaultDesc)">
    <meta property="og:url" content="{{ $__rawCanonical }}">

    @if(request()->routeIs('home'))
        <meta property="og:image" content="{{ asset('images/toolswallet-workspace-hero.png') }}">
        <meta property="og:image:width" content="1536">
        <meta property="og:image:height" content="1024">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $__resolvedTitle }}">
    <meta name="twitter:description" content="@yield('meta_description', $__defaultDesc)">
    @if(request()->routeIs('home'))
        <meta name="twitter:image" content="{{ asset('images/toolswallet-workspace-hero.png') }}">
    @endif

    @if(request()->routeIs('home'))
        @php
            $__orgSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'ToolsWallet',
                'url' => route('home'),
                'description' => $__defaultDesc,
            ];
            $__siteSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => 'ToolsWallet',
                'url' => route('home'),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($__orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($__siteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @if($__routeTool && $__routeTool['route_name'] !== 'tools.studio')
        @php
            $__appSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => $__routeTool['name'],
                'applicationCategory' => 'UtilitiesApplication',
                'operatingSystem' => 'Web',
                'url' => url()->current(),
                'description' => $__defaultDesc,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
            ];
            $__bcSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $__catLabel, 'item' => route('tools.category', ['category' => $__routeTool['category']])],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $__routeTool['name'], 'item' => url()->current()],
                ],
            ];
            $__faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($__routeSeo['faqs'] ?? [])->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                ])->values()->all(),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($__appSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($__bcSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($__faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @stack('head')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .tw-grid-bg {
            background-image:
                linear-gradient(to right, rgba(111, 78, 55, 0.055) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(111, 78, 55, 0.055) 1px, transparent 1px);
            background-size: 36px 36px;
            mask-image: radial-gradient(ellipse 85% 75% at 50% 25%, #000 45%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 25%, #000 45%, transparent 100%);
        }
        html.dark .tw-grid-bg {
            background-image:
                linear-gradient(to right, rgba(200, 169, 142, 0.065) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(200, 169, 142, 0.065) 1px, transparent 1px);
        }
        @keyframes tw-shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        .tw-skeleton {
            background: linear-gradient(110deg, #E9D7C1 20%, #FCF7EF 42%, #F5E9D8 64%, #EEDCC6 82%);
            background-size: 200% 100%;
            animation: tw-shimmer 1.4s infinite linear;
        }
        html.dark .tw-skeleton {
            background: linear-gradient(110deg, #241A14 20%, #3E2C23 42%, #30231C 64%, #594236 82%);
            background-size: 200% 100%;
        }
        @media (prefers-reduced-motion: reduce) {
            .tw-skeleton { animation: none; }
        }
        .studio-card {
            background-color: rgba(255, 255, 255, 0.94);
            box-shadow: 0 1px 12px -4px rgba(62, 44, 35, 0.08);
        }
        html.dark .studio-card {
            background-color: rgba(24, 22, 20, 0.94);
            box-shadow: none;
        }
        .studio-btn-primary {
            background-color: #217EAA;
            color: #FFFFFF;
        }
        .studio-btn-primary:hover {
            background-color: #2FA4D7;
        }
        html.dark .studio-btn-primary {
            background-color: #A9DDF1;
            color: #241A14;
        }
        html.dark .studio-btn-primary:hover {
            background-color: #2FA4D7;
        }
    </style>

    <!-- Google AdSense -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8277380491109901"
         crossorigin="anonymous"></script>

    <!-- Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WN69N52H"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
</head>
<body class="min-h-screen flex bg-alabaster-pure dark:bg-obsidian font-sans text-obsidian dark:text-alabaster overflow-x-hidden"
      x-data="{
          paletteOpen: false,
          paletteQuery: '',
          mobileNav: false,
          landingMenuOpen: false,
          sidebarOpen: true,
          openCat: '{{ in_array((string) request('category', ''), array_keys(\App\Services\ToolCatalogService::categories()), true) ? request('category') : '' }}',
          toggleSidebar() {
              if (window.innerWidth < 1024) {
                  this.mobileNav = !this.mobileNav;
              } else {
                  this.sidebarOpen = !this.sidebarOpen;
              }
          }
      }"
      @keydown.window.ctrl.k.prevent="paletteOpen = !paletteOpen"
      @keydown.window.meta.k.prevent="paletteOpen = !paletteOpen"
      @keydown.window.escape="paletteOpen = false; mobileNav = false; landingMenuOpen = false">

    @php
        $allActiveTools = collect(\App\Services\ToolCatalogService::all())
            ->values()
            ->map(fn ($item, $index) => new \App\Models\Tool([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'category' => $item['category'],
                'description' => $item['description'],
                'route_name' => $item['route_name'],
                'is_active' => true,
                'is_featured' => $item['is_featured'],
                'usage_count' => 0,
                'sort_order' => $index + 1,
            ]));
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('tools')) {
                $allActiveTools = \App\Models\Tool::where('is_active', true)->orderBy('sort_order')->get();
            }
        } catch (\Throwable $error) {
            report($error);
        }
    @endphp

    @if(request()->routeIs('home'))
        <div class="w-full min-h-screen flex flex-col bg-alabaster dark:bg-obsidian">
            <header class="sticky top-0 z-40 border-b border-coco-200/80 dark:border-obsidian-border bg-alabaster/95 dark:bg-obsidian/95 backdrop-blur-sm">
                <div class="max-w-7xl mx-auto min-h-16 px-4 sm:px-6 xl:px-10 flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 shrink-0" aria-label="ToolsWallet home">
                        <span class="w-10 h-10 rounded-xl bg-brandblue-dark text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        </span>
                        <span class="font-serif text-2xl font-semibold tracking-tight text-obsidian dark:text-alabaster">ToolsWallet</span>
                    </a>

                    <nav class="hidden lg:flex items-center gap-1" aria-label="Main navigation">
                        <a href="#tools" class="min-h-11 inline-flex items-center px-4 rounded-lg text-sm font-medium text-coco-700 dark:text-coco-200 hover:bg-coco-100 dark:hover:bg-obsidian-elevated">Explore tools</a>
                        <a href="#how-it-works" class="min-h-11 inline-flex items-center px-4 rounded-lg text-sm font-medium text-coco-700 dark:text-coco-200 hover:bg-coco-100 dark:hover:bg-obsidian-elevated">How it works</a>
                        <a href="#faq" class="min-h-11 inline-flex items-center px-4 rounded-lg text-sm font-medium text-coco-700 dark:text-coco-200 hover:bg-coco-100 dark:hover:bg-obsidian-elevated">FAQ</a>
                    </nav>

                    <div class="hidden lg:flex items-center gap-2">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="studio-btn-secondary">Workspace</a>
                        @else
                            <a href="{{ route('login') }}" class="min-h-11 inline-flex items-center px-4 text-sm font-semibold text-coco-800 dark:text-coco-200 hover:underline">Sign in</a>
                            <a href="{{ route('register') }}" class="studio-btn-primary">Create an account</a>
                        @endauth
                    </div>

                    <button @click="$store.theme.toggle()" type="button" aria-label="Toggle dark or light theme" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-xl border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian-soft text-coco-800 dark:text-coco-100 hover:bg-coco-100 dark:hover:bg-obsidian-elevated">
                        <svg x-show="!$store.theme.dark" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                        <svg x-show="$store.theme.dark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                    </button>

                    <button type="button" @click="landingMenuOpen = !landingMenuOpen" :aria-expanded="landingMenuOpen" aria-controls="landing-mobile-menu" aria-label="Toggle main menu" class="lg:hidden min-h-11 min-w-11 inline-flex items-center justify-center rounded-xl border border-coco-200 dark:border-obsidian-border text-coco-800 dark:text-coco-100">
                        <svg x-show="!landingMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg x-show="landingMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <nav id="landing-mobile-menu" x-show="landingMenuOpen" x-cloak class="lg:hidden border-t border-coco-200/80 dark:border-obsidian-border px-4 py-3" aria-label="Mobile navigation">
                    <div class="max-w-7xl mx-auto flex flex-col">
                        <a @click="landingMenuOpen = false" href="#tools" class="min-h-12 inline-flex items-center px-3 text-base font-medium">Explore tools</a>
                        <a @click="landingMenuOpen = false" href="#how-it-works" class="min-h-12 inline-flex items-center px-3 text-base font-medium">How it works</a>
                        <a @click="landingMenuOpen = false" href="#faq" class="min-h-12 inline-flex items-center px-3 text-base font-medium">FAQ</a>
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="min-h-12 inline-flex items-center px-3 text-base font-semibold">Open workspace</a>
                        @else
                            <div class="grid grid-cols-2 gap-2 pt-2">
                                <a href="{{ route('login') }}" class="studio-btn-secondary">Sign in</a>
                                <a href="{{ route('register') }}" class="studio-btn-primary">Join free</a>
                            </div>
                        @endauth
                    </div>
                </nav>
            </header>

            <main class="flex-1">
                @if(session('status'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 pt-5"><div class="rounded-xl border border-sage/30 bg-sage/10 px-4 py-3 text-base text-sage dark:text-emerald-300">{{ session('status') }}</div></div>
                @endif
                @if($errors->any())
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 pt-5"><div class="rounded-xl border border-terracotta/30 bg-terracotta/10 px-4 py-3 text-base text-terracotta dark:text-red-300">{{ $errors->first() }}</div></div>
                @endif
                @yield('content')
            </main>

            <footer class="mt-auto border-t border-coco-200/80 dark:border-obsidian-border px-4 sm:px-6 xl:px-10 py-6">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm text-coco-600 dark:text-coco-300">
                    <p>ToolsWallet · {{ $allActiveTools->count() }}+ online tools for useful everyday work</p>
                    <nav class="flex flex-wrap gap-x-4 gap-y-1" aria-label="Footer navigation">
                        <a class="min-h-11 inline-flex items-center hover:underline" href="{{ route('pages.about') }}">About</a>
                        <a class="min-h-11 inline-flex items-center hover:underline" href="{{ route('pages.contact') }}">Contact</a>
                        <a class="min-h-11 inline-flex items-center hover:underline" href="{{ route('pages.privacy') }}">Privacy</a>
                        <a class="min-h-11 inline-flex items-center hover:underline" href="{{ route('pages.terms') }}">Terms</a>
                        <a class="min-h-11 inline-flex items-center hover:underline" href="{{ route('sitemap.xml') }}">Sitemap</a>
                    </nav>
                </div>
            </footer>
        </div>
    @else

    @php
        $activeCat = request('category', 'all');
        $navCategories = \App\Services\ToolCatalogService::categories();
        $sidebarTools = $allActiveTools->groupBy('category');
    @endphp

    <!-- Modern Subtle SaaS Gridline Background -->
    <div aria-hidden="true" class="tw-grid-bg fixed inset-0 z-0 pointer-events-none"></div>

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileNav" @click="mobileNav = false" x-transition.opacity class="fixed inset-0 z-40 bg-obsidian/40 backdrop-blur-xs lg:hidden" style="display:none;"></div>

    <!-- Left Workspace Sidebar (Collapsible + Category Dropdowns) -->
    <aside id="workspace-sidebar" :class="[
                mobileNav ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
                sidebarOpen ? 'lg:w-64' : 'lg:w-0 lg:overflow-hidden lg:border-r-0'
           ]"
           class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-coco-50/95 dark:bg-obsidian-soft/95 backdrop-blur-sm border-r border-coco-200/70 dark:border-obsidian-border flex flex-col justify-between transition-all duration-200">
        <div class="flex-1 min-h-0 flex flex-col">
            <!-- Brand Header -->
            <div class="h-14 px-5 flex items-center justify-between shrink-0 border-b border-coco-200/50 dark:border-obsidian-border">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <span class="w-8 h-8 rounded-lg bg-brandblue-dark dark:bg-brandblue-light text-alabaster-pure dark:text-obsidian flex items-center justify-center shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        </svg>
                    </span>
                    <span class="font-serif text-xl font-semibold tracking-tight text-obsidian dark:text-alabaster">ToolsWallet</span>
                </a>
                <button @click="mobileNav = false" type="button" aria-label="Close navigation" class="lg:hidden min-h-11 min-w-11 flex items-center justify-center rounded-lg text-coco-600 hover:bg-coco-100 dark:text-coco-300 dark:hover:bg-obsidian-elevated">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Scrollable Workspace Dropdown Navigation -->
            <div class="px-3 pt-4 pb-4 overflow-y-auto flex-1">
                <div class="px-3 mb-2 font-mono text-[10px] uppercase tracking-[0.14em] text-coco-400 dark:text-coco-300/60">Workspace</div>
                <nav class="space-y-1">
                    <a href="{{ route('home') }}"
                       class="flex min-h-11 items-center gap-2.5 px-3 py-1.5 rounded-lg text-sm transition {{ request()->routeIs('home') ? 'bg-[#EFEAE2] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#F3EFE8] dark:hover:bg-obsidian-elevated/60' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('pages.all_tools') }}"
                       class="flex min-h-11 items-center justify-between px-3 py-1.5 rounded-lg text-sm transition text-coco-700 dark:text-coco-200 hover:bg-[#F3EFE8] dark:hover:bg-obsidian-elevated/60">
                        <span class="flex items-center gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('home') && $activeCat === 'all' ? 'bg-[#4A3525]' : 'bg-coco-300' }}"></span>
                            <span>All tools</span>
                        </span>
                        <span class="font-mono text-[10px] text-coco-400">{{ $sidebarTools->flatten()->count() }}</span>
                    </a>
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                           class="flex min-h-11 items-center gap-2.5 px-3 py-1.5 rounded-lg text-sm transition {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'bg-[#EFEAE2] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#F3EFE8] dark:hover:bg-obsidian-elevated/60' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg>
                            <span>{{ auth()->user()->isAdmin() ? 'Admin dashboard' : 'My dashboard' }}</span>
                        </a>
                    @endauth

                    @foreach($navCategories as $catKey => $catLabel)
                        @php
                            $catTools = $sidebarTools->get($catKey, collect());
                            $isCatActive = request()->routeIs('home') && $activeCat === $catKey;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between rounded-lg transition {{ $isCatActive ? 'bg-[#EFEAE2] dark:bg-obsidian-elevated text-obsidian dark:text-alabaster font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#F3EFE8] dark:hover:bg-obsidian-elevated/60' }}">
                                <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="flex min-h-11 flex-1 items-center gap-2.5 px-3 py-1.5 text-sm min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $isCatActive ? 'bg-[#4A3525]' : 'bg-coco-300' }}"></span>
                                    <span class="truncate">{{ $catLabel }}</span>
                                </a>
                                <button type="button"
                                        @click="openCat = (openCat === '{{ $catKey }}' ? '' : '{{ $catKey }}')"
                                        aria-label="Toggle {{ $catLabel }} dropdown"
                                        class="min-h-11 min-w-11 flex items-center justify-center text-coco-500 hover:text-obsidian dark:hover:text-alabaster">
                                    <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="openCat === '{{ $catKey }}' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="m6 9 6 6 6-6"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Dropdown Tool List -->
                            <div x-show="openCat === '{{ $catKey }}'" x-transition class="mt-1 ml-4 pl-2.5 border-l border-coco-200/80 dark:border-obsidian-border space-y-0.5" style="display:none;">
                                @foreach($catTools->take(8) as $st)
                                    <a href="{{ $st->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $st->slug]) : route($st->route_name) }}"
                                       class="flex min-h-10 items-center px-2 py-1 rounded-md text-sm text-coco-600 dark:text-coco-300 hover:text-obsidian dark:hover:text-alabaster hover:bg-[#F3EFE8] dark:hover:bg-obsidian-elevated/50 truncate">
                                        {{ $st->name }}
                                    </a>
                                @endforeach
                                @if($catTools->count() > 8)
                                    <a href="{{ route('tools.category', ['category' => $catKey]) }}" class="block px-2 py-1 font-mono text-[10px] text-coco-500 hover:underline">
                                        +{{ $catTools->count() - 8 }} more &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Sidebar Footer Workspace Card -->
        <div class="p-4 border-t border-coco-200/70 dark:border-obsidian-border">
            @auth
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-[#4A3525] text-alabaster-pure flex items-center justify-center text-xs font-semibold shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[11px] text-coco-500 truncate">{{ ucfirst(auth()->user()->role) }} workspace</div>
                        </div>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Sign out" class="min-h-11 min-w-11 font-mono text-xs text-coco-600 hover:text-terracotta transition">Exit</button>
                    </form>
                </div>
            @else
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('login') }}" class="flex min-h-11 items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-[#4A3525] text-alabaster-pure flex items-center justify-center text-xs font-semibold shrink-0">T</span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-obsidian dark:text-alabaster">ToolsWallet</div>
                            <div class="text-[11px] text-coco-500">Personal workspace</div>
                        </div>
                    </a>
                    <a href="{{ route('login') }}" class="min-h-11 inline-flex items-center px-2 text-xs text-coco-700 dark:text-coco-300 hover:underline">Sign in</a>
                </div>
            @endauth
        </div>
    </aside>

    <!-- Main Workspace Column -->
    <div class="relative z-10 flex-1 min-w-0 flex flex-col">
        <!-- Top Breadcrumb Header -->
        <header class="sticky top-0 z-30 h-14 border-b border-coco-200/70 dark:border-obsidian-border bg-alabaster/90 dark:bg-obsidian/90 backdrop-blur-md px-4 sm:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 text-xs text-coco-500 dark:text-coco-300">
                <button @click="toggleSidebar()" type="button" aria-label="Toggle navigation" aria-controls="workspace-sidebar" :aria-expanded="mobileNav || sidebarOpen" class="min-h-11 min-w-11 flex items-center justify-center rounded-lg border border-coco-200/80 dark:border-obsidian-border text-obsidian dark:text-alabaster hover:bg-coco-50 dark:hover:bg-obsidian-soft transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/></svg>
                </button>
                <a href="{{ route('home') }}" class="hover:text-obsidian dark:hover:text-alabaster transition">Workspace</a>
                <span class="text-coco-300">&rsaquo;</span>
                <span class="text-obsidian dark:text-alabaster font-medium truncate">@yield('breadcrumb', 'All tools')</span>
            </div>

            <div class="flex items-center gap-2.5">
                <button @click="paletteOpen = true" type="button" class="hidden sm:flex min-h-11 items-center gap-2 px-3 rounded-lg border border-coco-200/80 dark:border-obsidian-border bg-alabaster-pure dark:bg-obsidian-soft text-xs text-coco-600 dark:text-coco-300 hover:border-coco-400 transition">
                    <span>Quick jump</span>
                    <kbd class="px-1.5 py-0.5 rounded bg-coco-100 dark:bg-obsidian-elevated font-mono text-[10px]">Ctrl K</kbd>
                </button>

                @guest
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex min-h-11 items-center text-sm font-medium text-coco-700 dark:text-coco-300 hover:text-obsidian dark:hover:text-alabaster px-3">Join</a>
                @endguest

                <button @click="$store.theme.toggle()" type="button" aria-label="Toggle dark/light theme"
                        class="min-h-11 min-w-11 rounded-lg bg-brandblue-dark dark:bg-brandblue-light text-alabaster-pure dark:text-obsidian flex items-center justify-center hover:bg-brandblue dark:hover:bg-brandblue transition">
                    <svg x-show="!$store.theme.dark" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg x-show="$store.theme.dark" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                </button>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="flex-1">
            @if(session('status'))
                <div class="max-w-6xl mx-auto px-4 sm:px-8 pt-5">
                    <div class="rounded-xl border border-sage/30 bg-sage/10 px-4 py-3 text-sm text-sage dark:text-emerald-300">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="max-w-6xl mx-auto px-4 sm:px-8 pt-5">
                    <div class="rounded-xl border border-terracotta/30 bg-terracotta/10 px-4 py-3 text-sm text-terracotta dark:text-red-300">
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-coco-200/70 dark:border-obsidian-border px-4 sm:px-8 py-5 text-sm text-coco-600 dark:text-coco-300 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-sage"></span>
                <span>ToolsWallet &middot; {{ $allActiveTools->count() }}+ Free Online Utilities</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                <a href="{{ route('pages.all_tools') }}" class="min-h-11 inline-flex items-center hover:text-obsidian dark:hover:text-alabaster">All Tools</a>
                <a href="{{ route('pages.directory') }}" class="min-h-11 inline-flex items-center hover:text-obsidian dark:hover:text-alabaster">Directory (1,000+ Guides)</a>
                <a href="{{ route('pages.about') }}" class="min-h-11 inline-flex items-center hover:text-obsidian dark:hover:text-alabaster">About</a>
                <a href="{{ route('pages.privacy') }}" class="min-h-11 inline-flex items-center hover:text-obsidian dark:hover:text-alabaster">Privacy Policy</a>
                <a href="{{ route('pages.terms') }}" class="min-h-11 inline-flex items-center hover:text-obsidian dark:hover:text-alabaster">Terms</a>
                <a href="{{ route('pages.contact') }}" class="min-h-11 inline-flex items-center hover:text-obsidian dark:hover:text-alabaster">Contact</a>
                <a href="{{ route('sitemap.xml') }}" class="min-h-11 inline-flex items-center hover:text-obsidian dark:hover:text-alabaster">Sitemap.xml</a>
            </div>
        </footer>
    </div>

    <!-- Ctrl+K Command Palette -->
    <div x-show="paletteOpen" x-transition.opacity class="fixed inset-0 z-50 bg-obsidian/60 backdrop-blur-sm flex items-start justify-center pt-24 px-4" style="display: none;">
        <div @click.away="paletteOpen = false" class="w-full max-w-lg studio-card p-4 shadow-2xl">
            <input x-model="paletteQuery" type="text" placeholder="Type a tool name (e.g. SEO, Hindi, Compress, EMI, QR)..." class="studio-input mb-3" autofocus>
            <div class="max-h-72 overflow-y-auto divide-y divide-coco-100 dark:divide-obsidian-border text-sm">
                @foreach($allActiveTools as $t)
                    <a x-show="paletteQuery === '' || '{{ strtolower($t->name . ' ' . $t->category) }}'.includes(paletteQuery.toLowerCase())"
                       href="{{ $t->route_name === 'tools.studio' ? route('tools.studio', ['slug' => $t->slug]) : route($t->route_name) }}"
                       class="flex items-center justify-between py-2.5 px-3 rounded-lg hover:bg-coco-50 dark:hover:bg-obsidian-elevated transition">
                        <div>
                            <div class="font-medium text-obsidian dark:text-alabaster">{{ $t->name }}</div>
                            <div class="text-xs text-coco-500 dark:text-coco-300">{{ Str::limit($t->description, 60) }}</div>
                        </div>
                        <span class="font-mono text-[10px] uppercase px-2 py-0.5 rounded bg-coco-100 dark:bg-obsidian-border text-coco-700 dark:text-coco-200">{{ $t->category }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    @stack('scripts')
</body>
</html>

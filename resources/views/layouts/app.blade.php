<!DOCTYPE html>
<html lang="en" data-default-theme="light" x-data x-init="$store.theme.init()">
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
        $__rawCanonical = \App\Services\CanonicalUrl::for(trim($__env->yieldContent('canonical', url()->current())));
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <meta name="theme-color" content="#ffffff">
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
        <meta property="og:image" content="{{ asset('images/tool-organizer.jpg') }}">
        <meta property="og:image:width" content="1536">
        <meta property="og:image:height" content="1024">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $__resolvedTitle }}">
    <meta name="twitter:description" content="@yield('meta_description', $__defaultDesc)">
    @if(request()->routeIs('home'))
        <meta name="twitter:image" content="{{ asset('images/tool-organizer.jpg') }}">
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
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])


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
          paletteQuery: ''
      }"
      @keydown.window.ctrl.k.prevent="paletteOpen = !paletteOpen"
      @keydown.window.meta.k.prevent="paletteOpen = !paletteOpen"
      @keydown.window.escape="paletteOpen = false">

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
            $dbActiveTools = \Illuminate\Support\Facades\Cache::remember('tw_layout_active_tools_v1', 300, function () {
                if (\Illuminate\Support\Facades\Schema::hasTable('tools')) {
                    return \App\Models\Tool::where('is_active', true)->orderBy('sort_order')->get();
                }
                return collect();
            });
            if ($dbActiveTools->count() >= $allActiveTools->count()) {
                $allActiveTools = $dbActiveTools;
            } elseif ($dbActiveTools->isNotEmpty()) {
                $allActiveTools = $allActiveTools->map(fn ($item) => $dbActiveTools->firstWhere('slug', $item->slug) ?? $item);
            }
        } catch (\Throwable $error) {
            report($error);
        }

        $navCategories = \App\Services\ToolCatalogService::categories();
        $sidebarTools = $allActiveTools->groupBy('category');
        $guestAccess = app(\App\Services\GuestAccessService::class);
        $guestRemaining = auth()->guest() ? $guestAccess->remaining(request()) : null;
        $guestLimit = $guestAccess->limit();
        $isWorkspaceApp = auth()->check() && request()->routeIs('dashboard', 'dashboard.*', 'host.*');
    @endphp

    <!-- Modern Subtle SaaS Gridline Background -->
    <div aria-hidden="true" class="tw-grid-bg fixed inset-0 z-0 pointer-events-none"></div>

    <!-- Main Page Column (No Sidebar on Public Site; Clean Dedicated Workspace on Dashboard) -->
    <div class="relative z-10 flex-1 min-w-0 flex flex-col">
        @unless($isWorkspaceApp)
            @include('layouts.public-header')
        @endunless

        <!-- Main Page Content -->
        <main class="workspace-content flex-1">
            @if(session('status'))
                <div class="max-w-6xl mx-auto px-4 sm:px-8 pt-5">
                    <div class="rounded-xl border border-sage/30 bg-sage/10 px-4 py-3 text-sm text-sage dark:text-emerald-300">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="max-w-6xl mx-auto px-4 sm:px-8 pt-5">
                    <div class="rounded-xl border border-terracotta/30 bg-terracotta/10 px-4 py-3 text-sm text-terracotta dark:text-red-300 flex flex-wrap items-center justify-between gap-3">
                        <span>{{ $errors->first() }}</span>
                        @if($errors->has('guest_limit') || $errors->has('seo_login'))
                            <span class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('login') }}" class="studio-btn-primary text-xs">Sign in</a>
                                <a href="{{ route('register') }}" class="studio-btn-secondary text-xs">Create free account</a>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            @if($__routeTool && auth()->guest())
                @php $isSeoRouteTool = ($__routeTool['category'] ?? '') === 'seo'; @endphp
                <div class="max-w-6xl mx-auto px-4 sm:px-8 pt-4">
                    <div class="rounded-xl border {{ $isSeoRouteTool ? 'border-[#126f47]/40 bg-[#eef9f2] dark:bg-obsidian-soft' : 'border-coco-200/80 dark:border-obsidian-border bg-[#f6fbf8] dark:bg-obsidian-soft' }} px-4 py-2.5 text-xs flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-coco-700 dark:text-coco-200">
                            <span class="w-2 h-2 rounded-full {{ $isSeoRouteTool ? 'bg-amberwarm' : ($guestRemaining > 0 ? 'bg-[#126f47]' : 'bg-terracotta') }}"></span>
                            @if($isSeoRouteTool)
                                <span><strong>Login required for SEO tools:</strong> Sign in to run {{ $__routeTool['name'] }}. All non-SEO tools work without login.</span>
                            @elseif($guestRemaining > 0)
                                <span><strong>Guest access:</strong> {{ $guestRemaining }} of {{ $guestLimit }} free runs left today without login.</span>
                            @else
                                <span><strong>Free guest limit reached ({{ $guestLimit }}/{{ $guestLimit }}).</strong> Sign in for unlimited tool runs.</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">Sign in</a>
                            <a href="{{ route('register') }}" class="font-semibold text-obsidian dark:text-alabaster hover:underline">Create free account &rarr;</a>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        @unless($isWorkspaceApp || request()->routeIs('login', 'register', 'admin.*'))
            <x-recommended-tools :current-slug="$__routeTool['slug'] ?? null" :category="$__routeTool['category'] ?? null" />
        @endunless

        @unless($isWorkspaceApp)
        <footer class="border-t border-coco-200/80 dark:border-obsidian-border bg-white dark:bg-obsidian text-sm text-coco-600 dark:text-coco-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Brand Column --}}
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <img src="{{ asset('images/toolswallet-emerald.png') }}" width="629" height="163" alt="ToolsWallet" class="h-8 w-auto dark:brightness-0 dark:invert">
                    </a>
                    <p class="text-xs leading-relaxed text-coco-600 dark:text-coco-300">
                        {{ $allActiveTools->count() }}+ free online SEO, image, PDF, YouTube, developer, and finance utilities. Fast, privacy-first, and ready in your browser.
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        @guest
                            <a href="{{ route('register') }}" class="studio-btn-primary text-xs">Get started free</a>
                            <a href="{{ route('login') }}" class="studio-btn-secondary text-xs">Sign in</a>
                        @else
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="studio-btn-primary text-xs">Open Dashboard</a>
                        @endguest
                    </div>
                </div>

                {{-- Popular Tools Column --}}
                <div class="space-y-3">
                    <h3 class="font-mono text-[11px] uppercase tracking-widest text-obsidian dark:text-alabaster font-semibold">Popular Tools</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('tools.seo.audit') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">Website SEO Audit</a></li>
                        <li><a href="{{ route('tools.image.compress') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">Image Compressor</a></li>
                        <li><a href="{{ route('tools.pdf.images') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">Images to PDF</a></li>
                        <li><a href="{{ route('tools.video.youtube') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">YouTube Video Tool</a></li>
                        <li><a href="{{ route('tools.studio', ['slug' => 'youtube-thumbnail-downloader']) }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">YouTube Thumbnail Downloader</a></li>
                        <li><a href="{{ route('tools.utility.json') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">JSON Formatter</a></li>
                        <li><a href="{{ route('tools.calc.emi') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">EMI Calculator</a></li>
                    </ul>
                </div>

                {{-- Top Categories Column --}}
                <div class="space-y-3">
                    <h3 class="font-mono text-[11px] uppercase tracking-widest text-obsidian dark:text-alabaster font-semibold">Top Categories</h3>
                    <ul class="space-y-2 text-xs">
                        @foreach(array_slice($navCategories, 0, 7, true) as $fCatKey => $fCatLabel)
                            <li><a href="{{ route('tools.category', ['category' => $fCatKey]) }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">{{ $fCatLabel }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Resources & Legal Column --}}
                <div class="space-y-3">
                    <h3 class="font-mono text-[11px] uppercase tracking-widest text-obsidian dark:text-alabaster font-semibold">Resources &amp; Legal</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('pages.all_tools') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">All Tools Index</a></li>
                        <li><a href="{{ route('pages.directory') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">1,000+ Preset Guides</a></li>
                        <li><a href="{{ route('pages.about') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">About ToolsWallet</a></li>
                        <li><a href="{{ route('pages.contact') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">Contact Support</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">Terms of Service</a></li>
                        <li><a href="{{ route('pages.sitemap') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">HTML Sitemap</a> &middot; <a href="{{ route('sitemap.xml') }}" class="hover:text-[#126f47] dark:hover:text-emerald-300 transition">XML</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-coco-200/70 dark:border-obsidian-border">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-10 py-4 flex flex-wrap items-center justify-between gap-3 text-xs text-coco-500 dark:text-coco-300">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#126f47]"></span>
                        <span>&copy; {{ date('Y') }} ToolsWallet &middot; {{ $allActiveTools->count() }}+ Free Online Utilities</span>
                    </div>
                    <span>Privacy-first &middot; 5 free guest runs/day without login</span>
                </div>
            </div>
        </footer>
        @endunless
    </div>

    <!-- Ctrl+K Command Palette -->
    <div x-show="paletteOpen" x-transition.opacity class="fixed inset-0 z-50 bg-obsidian/60 backdrop-blur-sm flex items-start justify-center pt-24 px-4" style="display: none;">
        <div @click.away="paletteOpen = false" class="w-full max-w-lg studio-card p-4 shadow-2xl">
            <input x-model="paletteQuery" type="text" placeholder="Type a tool name (e.g. SEO, Hindi, Compress, EMI, QR)..." class="studio-input mb-3" autofocus>
            <div class="max-h-72 overflow-y-auto divide-y divide-coco-100 dark:divide-obsidian-border text-sm">
                @foreach($allActiveTools as $t)
                    <a x-show="paletteQuery === '' || '{{ strtolower($t->name . ' ' . $t->category) }}'.includes(paletteQuery.toLowerCase())"
                       href="{{ \App\Services\ToolCatalogService::urlForSlug($t->slug) }}"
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


    @stack('scripts')
</body>
</html>

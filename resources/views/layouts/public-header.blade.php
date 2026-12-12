<header class="public-header border-b border-coco-200 bg-white dark:bg-obsidian dark:border-obsidian-border">
    <div class="public-header-inner">
        <a href="{{ route('home') }}" class="public-brand">
            <img src="{{ asset('images/toolswallet-emerald.png') }}" width="629" height="163" alt="ToolsWallet home">
        </a>
        <nav aria-label="Main navigation" class="public-menu">
            <a href="{{ route('pages.all_tools') }}" @if(request()->routeIs('pages.all_tools')) aria-current="page" @endif>Free tools</a>
            <a href="{{ route('home') }}#how-it-works">How it works</a>
            <a href="{{ route('pages.about') }}" @if(request()->routeIs('pages.about')) aria-current="page" @endif>About</a>
            <a href="{{ route('pages.contact') }}" @if(request()->routeIs('pages.contact')) aria-current="page" @endif>Contact</a>
        </nav>
        <div class="public-actions">
            <button type="button" @click="$store.theme.toggle()" aria-label="Toggle dark theme" :aria-pressed="$store.theme.dark" class="public-theme">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20.5 14A8.8 8.8 0 0 1 10 3.5 9 9 0 1 0 20.5 14Z"/></svg>
            </button>
            @guest
                <a href="{{ route('login') }}" class="studio-btn-primary">Sign in</a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="studio-btn-primary">Dashboard</a>
            @endguest
        </div>
    </div>
</header>

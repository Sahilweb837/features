@php
    $u = auth()->user();
@endphp
<aside class="w-full lg:w-64 shrink-0">
    <div class="studio-card p-4 space-y-5 lg:sticky lg:top-20">
        <div class="flex items-center gap-3 pb-3 border-b border-coco-200/70 dark:border-obsidian-border">
            <span class="w-10 h-10 rounded-full bg-[#126f47] text-white flex items-center justify-center font-semibold text-sm shrink-0">
                {{ strtoupper(substr($u->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <div class="text-sm font-semibold text-obsidian dark:text-alabaster truncate">{{ $u->name }}</div>
                <div class="text-[11px] font-mono text-coco-500 truncate">{{ ucfirst($u->role) }} workspace</div>
            </div>
        </div>

        <nav aria-label="Dashboard navigation" class="space-y-1 text-sm">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-[#dff5e7] dark:bg-obsidian-elevated text-[#126f47] dark:text-emerald-300 font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Dashboard Overview</span>
            </a>

            <a href="{{ route('host.index') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('host.*') ? 'bg-[#dff5e7] dark:bg-obsidian-elevated text-[#126f47] dark:text-emerald-300 font-semibold' : 'text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft' }}">
                <span class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                    <span class="truncate">Host Your Website</span>
                </span>
                <span class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-[#126f47] text-white">New</span>
            </a>

            <div class="pt-3 pb-1 px-3 font-mono text-[10px] uppercase tracking-widest text-coco-500">SEO Suite (Logged In)</div>
            <a href="{{ route('tools.seo.audit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">
                <span>Website SEO Audit</span>
            </a>
            <a href="{{ route('tools.seo.sitemap') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">
                <span>XML Sitemap Generator</span>
            </a>
            <a href="{{ route('tools.seo.meta') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">
                <span>Meta &amp; OG Studio</span>
            </a>
            <a href="{{ route('tools.seo.robots') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">
                <span>Robots.txt Generator</span>
            </a>

            <div class="pt-3 pb-1 px-3 font-mono text-[10px] uppercase tracking-widest text-coco-500">Workspace</div>
            <a href="{{ route('pages.all_tools') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">
                <span>Browse All Tools</span>
            </a>
            @if($u->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-coco-700 dark:text-coco-200 hover:bg-[#eef9f2] dark:hover:bg-obsidian-soft transition">
                    <span>Admin Control Panel</span>
                </a>
            @endif
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="pt-3 border-t border-coco-200/70 dark:border-obsidian-border">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-terracotta hover:bg-terracotta/10 transition">
                Sign out &rarr;
            </button>
        </form>
    </div>
</aside>

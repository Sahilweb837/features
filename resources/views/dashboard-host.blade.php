@extends('layouts.app')

@section('title', 'Host Your Website — ToolsWallet')
@section('breadcrumb', 'Host Your Website')

@section('content')
@php
    $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
    $displayHostSuffix = (!$appHost || in_array($appHost, ['localhost', '127.0.0.1', '[::1]'], true)) ? 'tools.wallet' : $appHost;
@endphp
<div class="min-h-screen flex flex-col lg:flex-row bg-[#fbfcfb] dark:bg-obsidian">
    <x-dashboard-sidebar />

    <div class="flex-1 min-w-0">
        {{-- Slim Workspace Top Bar --}}
        <div class="px-5 sm:px-8 py-3.5 flex items-center justify-between gap-3 border-b border-coco-200/60 dark:border-obsidian-border bg-white/80 dark:bg-obsidian-soft/80 backdrop-blur-xs">
            <div class="flex items-center gap-2 text-xs text-coco-500">
                <a href="{{ route('dashboard') }}" class="font-semibold text-obsidian dark:text-alabaster hover:text-[#126f47] dark:hover:text-emerald-300 transition">Dashboard</a>
                <span>/</span>
                <span>Host Website</span>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" @click="$store.theme.toggle()" aria-label="Toggle theme" class="w-8 h-8 rounded-lg border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian flex items-center justify-center text-obsidian dark:text-alabaster">
                    <svg x-show="!$store.theme.dark" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.5 14A8.8 8.8 0 0 1 10 3.5 9 9 0 1 0 20.5 14Z"/></svg>
                    <svg x-show="$store.theme.dark" x-cloak width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </button>
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian text-xs font-semibold text-obsidian dark:text-alabaster hover:border-[#126f47] transition">Visit Tools &nearr;</a>
            </div>
        </div>

    <div class="w-full max-w-4xl mx-auto px-5 sm:px-8 py-8 space-y-8"
         x-data="{
             mode: 'editor',
             projectName: '{{ old('name', '') }}',
             slug: '{{ old('slug', '') }}',
             slugEdited: {{ old('slug') ? 'true' : 'false' }},
             copiedId: null,
             autoSlug() {
                 if (!this.slugEdited) {
                     this.slug = (this.projectName || '')
                         .toLowerCase()
                         .replace(/[^a-z0-9]+/g, '-')
                         .replace(/^-+|-+$/g, '')
                         .slice(0, 40);
                 }
             },
             cleanSlug() {
                 return (this.slug || 'my-site').toLowerCase().replace(/[^a-z0-9-]+/g, '-').replace(/^-+|-+$/g, '') || 'my-site';
             },
             copyUrl(id, url) {
                 navigator.clipboard?.writeText(url);
                 this.copiedId = id;
                 setTimeout(() => { if (this.copiedId === id) this.copiedId = null; }, 1800);
             }
         }">

        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="font-mono text-xs uppercase tracking-widest text-[#126f47] dark:text-emerald-300">Static Site Hosting</span>
                <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Host Your Website</h1>
                <p class="text-sm sm:text-base text-coco-600 dark:text-coco-300 mt-2 max-w-2xl">
                    Type a project name to automatically generate a live URL at <code class="font-mono text-xs bg-[#e8f6ed] dark:bg-obsidian-soft px-1.5 py-0.5 rounded">{{ url('/sites') }}/your-name</code>, then write HTML/CSS/JS or upload a ZIP.
                </p>
            </div>
        </div>

        {{-- Deploy New Project Card --}}
        <form method="POST" action="{{ route('host.store') }}" enctype="multipart/form-data" class="studio-card p-6 sm:p-8 space-y-6">
            @csrf
            <input type="hidden" name="mode" :value="mode">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="site-name" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300 mb-1.5">Project Name</label>
                    <input id="site-name" type="text" name="name" x-model="projectName" @input="autoSlug()" required placeholder="My Portfolio Website" class="studio-input">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="site-slug" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300">Auto-Generated Live Path</label>
                        <button type="button" @click="slugEdited = true; slug = 'site-' + Math.random().toString(36).slice(2, 7)" class="text-[11px] font-mono text-[#126f47] dark:text-emerald-300 hover:underline">Randomize</button>
                    </div>
                    <div class="flex items-center rounded-xl border border-coco-200 dark:border-obsidian-border bg-white dark:bg-obsidian overflow-hidden">
                        <span class="px-3 py-2.5 text-xs font-mono bg-[#f6fbf8] dark:bg-obsidian-soft text-coco-500 border-r border-coco-200/70 dark:border-obsidian-border">/sites/</span>
                        <input id="site-slug" type="text" name="slug" x-model="slug" @input="slugEdited = true" placeholder="auto-generated-from-name" class="flex-1 px-3 py-2.5 text-sm font-mono bg-transparent focus:outline-none text-obsidian dark:text-alabaster">
                    </div>
                    <p class="mt-1.5 text-[11px] font-mono text-coco-500">
                        Live URL: <strong x-text="'{{ url('/sites') }}/' + cleanSlug()"></strong>
                    </p>
                </div>
            </div>

            {{-- Deployment Mode Switcher --}}
            <div class="flex flex-wrap gap-2 border-b border-coco-200/70 dark:border-obsidian-border pb-4">
                <button type="button" @click="mode = 'editor'"
                        :class="mode === 'editor' ? 'bg-[#126f47] text-white border-[#126f47]' : 'bg-white dark:bg-obsidian text-obsidian dark:text-alabaster border-coco-200 dark:border-obsidian-border'"
                        class="px-4 py-2 rounded-xl border text-xs font-semibold transition">
                    HTML / CSS / JS Editor
                </button>
                <button type="button" @click="mode = 'zip'"
                        :class="mode === 'zip' ? 'bg-[#126f47] text-white border-[#126f47]' : 'bg-white dark:bg-obsidian text-obsidian dark:text-alabaster border-coco-200 dark:border-obsidian-border'"
                        class="px-4 py-2 rounded-xl border text-xs font-semibold transition">
                    Upload Project (.zip)
                </button>
                <button type="button" @click="mode = 'files'"
                        :class="mode === 'files' ? 'bg-[#126f47] text-white border-[#126f47]' : 'bg-white dark:bg-obsidian text-obsidian dark:text-alabaster border-coco-200 dark:border-obsidian-border'"
                        class="px-4 py-2 rounded-xl border text-xs font-semibold transition">
                    Upload Individual Files
                </button>
            </div>

            {{-- Mode 1: Inline HTML / CSS / JS Editor --}}
            <div x-show="mode === 'editor'" class="space-y-4">
                <div>
                    <label for="html-code" class="block text-xs font-mono uppercase text-coco-500 mb-1.5">index.html</label>
                    <textarea id="html-code" name="html_code" rows="9" class="studio-input font-mono text-xs leading-relaxed">{{ old('html_code', "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"UTF-8\">\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n  <title>My Hosted Site</title>\n  <link rel=\"stylesheet\" href=\"styles.css\">\n</head>\n<body>\n  <main class=\"card\">\n    <h1>Hello from ToolsWallet Hosting!</h1>\n    <p>Hosted with HTML, CSS &amp; JS.</p>\n    <button id=\"btn\">Click me</button>\n  </main>\n  <script src=\"script.js\"></script>\n</body>\n</html>") }}</textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="css-code" class="block text-xs font-mono uppercase text-coco-500 mb-1.5">styles.css</label>
                        <textarea id="css-code" name="css_code" rows="7" class="studio-input font-mono text-xs leading-relaxed">{{ old('css_code', "body { font-family: system-ui, sans-serif; background: #f4fbf6; color: #143528; display: grid; place-items: center; min-height: 100vh; margin: 0; }\n.card { background: #fff; padding: 2.5rem; border-radius: 1rem; border: 1px solid #d5e5da; text-align: center; max-width: 480px; }\nbutton { background: #126f47; color: #fff; border: 0; padding: 0.7rem 1.4rem; border-radius: 0.6rem; font-weight: 600; cursor: pointer; }") }}</textarea>
                    </div>
                    <div>
                        <label for="js-code" class="block text-xs font-mono uppercase text-coco-500 mb-1.5">script.js</label>
                        <textarea id="js-code" name="js_code" rows="7" class="studio-input font-mono text-xs leading-relaxed">{{ old('js_code', "document.getElementById('btn')?.addEventListener('click', () => {\n  alert('Your hosted site is live!');\n});") }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Mode 2: ZIP Upload --}}
            <div x-show="mode === 'zip'" x-cloak class="p-5 rounded-2xl border border-dashed border-[#126f47]/40 bg-[#f6fbf8] dark:bg-obsidian space-y-2">
                <label for="project-zip" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300">Upload Project ZIP Archive (Max 10MB)</label>
                <input id="project-zip" type="file" name="project_zip" accept=".zip,application/zip" class="studio-input text-xs">
                <p class="text-xs text-coco-500">Include <code>index.html</code>, CSS, JS, and images (<code>.png</code>, <code>.jpg</code>, <code>.svg</code>, <code>.webp</code>). Server-side scripts like PHP are blocked for security.</p>
            </div>

            {{-- Mode 3: Multi-file Upload --}}
            <div x-show="mode === 'files'" x-cloak class="p-5 rounded-2xl border border-dashed border-[#126f47]/40 bg-[#f6fbf8] dark:bg-obsidian space-y-2">
                <label for="project-files" class="block text-xs font-mono uppercase text-coco-600 dark:text-coco-300">Select HTML, CSS, JS &amp; Image Files</label>
                <input id="project-files" type="file" name="project_files[]" multiple accept=".html,.htm,.css,.js,.json,.svg,.png,.jpg,.jpeg,.webp,.gif" class="studio-input text-xs">
                <p class="text-xs text-coco-500">Select your <code>index.html</code> along with your <code>.css</code>, <code>.js</code>, and image files together.</p>
            </div>

            <button type="submit" class="studio-btn-primary">Deploy &amp; Publish Site &rarr;</button>
        </form>

        {{-- Hosted Sites List --}}
        <section class="space-y-4">
            <h2 class="font-serif text-3xl text-obsidian dark:text-alabaster">Your Hosted Websites ({{ $sites->count() }})</h2>
            @forelse($sites as $site)
                <div class="studio-card p-5 flex flex-wrap items-center justify-between gap-4">
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-semibold text-obsidian dark:text-alabaster">{{ $site->name }}</h3>
                            <span class="font-mono text-xs px-2.5 py-0.5 rounded-full bg-[#e8f6ed] dark:bg-obsidian text-[#126f47] dark:text-emerald-300">{{ $site->displayDomain() }}</span>
                        </div>
                        <p class="text-xs font-mono text-coco-500">
                            {{ $site->file_count }} files &middot; {{ number_format($site->total_bytes / 1024, 1) }} KB &middot; {{ number_format($site->views_count) }} views &middot; Entry: {{ $site->entry_file }}
                        </p>
                        <a href="{{ $site->liveUrl() }}" target="_blank" rel="noopener" class="inline-block text-xs font-semibold text-[#126f47] dark:text-emerald-300 hover:underline">
                            {{ $site->liveUrl() }} &nearr;
                        </a>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" @click="copyUrl({{ $site->id }}, '{{ $site->liveUrl() }}')" class="studio-btn-secondary text-xs" x-text="copiedId === {{ $site->id }} ? 'Copied!' : 'Copy URL'"></button>
                        <a href="{{ $site->liveUrl() }}" target="_blank" rel="noopener" class="studio-btn-primary text-xs">Open Live Site &nearr;</a>
                        <form method="POST" action="{{ route('host.destroy', $site) }}" onsubmit="return confirm('Delete {{ $site->displayDomain() }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-xl border border-terracotta/40 text-xs font-semibold text-terracotta hover:bg-terracotta/10 transition">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="studio-card p-6 text-sm text-coco-600 dark:text-coco-300">
                    You haven't deployed a website yet. Use the form above to publish your first HTML/CSS/JS or ZIP project.
                </div>
            @endforelse
        </section>
    </div>
    </div>
</div>
@endsection

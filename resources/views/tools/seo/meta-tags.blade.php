@extends('layouts.app')

@section('title', 'Meta & Open Graph Studio — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="metaStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">SEO &amp; Webmaster Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Meta &amp; Open Graph Studio</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Craft search-ready meta tags, Open Graph tags, and Twitter Cards with a live Google SERP preview.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="studio-card p-6 lg:col-span-6 space-y-4">
            <div>
                <div class="flex justify-between text-xs font-mono text-coco-500 mb-1">
                    <span>PAGE TITLE</span>
                    <span x-text="title.length + '/60'"></span>
                </div>
                <input x-model="title" type="text" class="studio-input" placeholder="ToolsWallet — Precision Utility Studio">
            </div>
            <div>
                <div class="flex justify-between text-xs font-mono text-coco-500 mb-1">
                    <span>META DESCRIPTION</span>
                    <span x-text="description.length + '/160'"></span>
                </div>
                <textarea x-model="description" rows="3" class="studio-input" placeholder="Audit websites, test typing speed, compress images..."></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Canonical URL</label>
                    <input x-model="url" type="url" class="studio-input font-mono text-xs" placeholder="https://example.com">
                </div>
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1">OG Image URL</label>
                    <input x-model="image" type="url" class="studio-input font-mono text-xs" placeholder="https://example.com/og.png">
                </div>
            </div>
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1">Robots Directive</label>
                <select x-model="robots" class="studio-input font-mono text-xs">
                    <option value="index, follow">index, follow</option>
                    <option value="noindex, follow">noindex, follow</option>
                    <option value="noindex, nofollow">noindex, nofollow</option>
                </select>
            </div>
        </div>

        <div class="lg:col-span-6 space-y-5">
            <!-- Live SERP Preview -->
            <div class="studio-card p-6">
                <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Google SERP Preview</span>
                <div class="mt-3 p-4 rounded-xl bg-alabaster-pure dark:bg-obsidian border border-coco-100 dark:border-obsidian-border">
                    <div class="text-xs font-mono text-coco-500 truncate" x-text="url || 'https://toolswallet.local'"></div>
                    <div class="text-lg font-semibold text-[#1a0dab] dark:text-coco-300 mt-0.5 truncate" x-text="title || 'Your Page Title Appears Here'"></div>
                    <div class="text-xs text-coco-700 dark:text-coco-200 mt-1 line-clamp-2" x-text="description || 'Your meta description will appear here in search engine results.'"></div>
                </div>
            </div>

            <!-- Generated Code -->
            <div class="studio-card p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-mono text-xs uppercase text-coco-500">Generated HTML Tags</span>
                    <button type="button" @click="copy()" class="studio-btn-primary !py-1.5 text-xs" x-text="copied ? 'Copied!' : 'Copy HTML'"></button>
                </div>
                <pre class="p-4 rounded-xl bg-obsidian text-alabaster font-mono text-xs overflow-x-auto leading-relaxed" x-text="output()"></pre>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function metaStudio() {
    return {
        title: 'ToolsWallet — Precision Digital Utility Studio',
        description: 'Audit websites for SEO flaws, generate sitemaps, test English & Hindi typing speed, compress images, and run financial calculations.',
        url: 'https://toolswallet.local',
        image: 'https://toolswallet.local/og-cover.png',
        robots: 'index, follow',
        copied: false,
        output() {
            const esc = (s) => (s || '').replace(/"/g, '&quot;');
            return `<title>${esc(this.title)}</title>
<meta name="description" content="${esc(this.description)}">
<meta name="robots" content="${this.robots}">
<link rel="canonical" href="${esc(this.url)}">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="${esc(this.title)}">
<meta property="og:description" content="${esc(this.description)}">
<meta property="og:url" content="${esc(this.url)}">
<meta property="og:image" content="${esc(this.image)}">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="${esc(this.title)}">
<meta name="twitter:description" content="${esc(this.description)}">`;
        },
        copy() {
            navigator.clipboard.writeText(this.output());
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    };
}
</script>
@endpush
@endsection

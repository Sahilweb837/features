@extends('layouts.app')

@section('title', 'XML Sitemap Generator — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="sitemapStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">SEO &amp; Webmaster Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">XML Sitemap Generator</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Safely crawl same-origin links and export a clean <code class="font-mono">sitemap.xml</code> ready for Google Search Console.</p>
    </div>

    <div class="studio-card p-6 mb-8">
        <form @submit.prevent="generate" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input x-model="url" type="text" placeholder="https://example.com" required class="studio-input md:col-span-2 font-mono text-sm">
            <select x-model="maxPages" class="studio-input">
                <option value="10">Max 10 pages</option>
                <option value="20">Max 20 pages</option>
                <option value="35">Max 35 pages</option>
                <option value="50">Max 50 pages</option>
            </select>
            <button type="submit" :disabled="loading" class="studio-btn-primary">
                <span x-show="!loading">Crawl &amp; Generate</span>
                <span x-show="loading">Crawling...</span>
            </button>
        </form>
        <p x-show="error" x-text="error" class="mt-3 text-sm text-terracotta"></p>
    </div>

    <template x-if="result">
        <div class="studio-card p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="font-mono text-xs text-coco-600 dark:text-coco-300">
                    Discovered <strong class="text-obsidian dark:text-alabaster" x-text="result.count"></strong> URLs from <span x-text="result.seed_url"></span>
                </div>
                <div class="flex gap-2">
                    <button @click="copyXml" type="button" class="studio-btn-secondary !py-1.5 text-xs" x-text="copied ? 'Copied!' : 'Copy XML'"></button>
                    <button @click="downloadXml" type="button" class="studio-btn-primary !py-1.5 text-xs">Download sitemap.xml</button>
                </div>
            </div>
            <pre class="p-4 rounded-xl bg-obsidian text-alabaster font-mono text-xs overflow-x-auto max-h-96 leading-relaxed" x-text="result.xml"></pre>
        </div>
    </template>
</div>

@push('scripts')
<script>
function sitemapStudio() {
    return {
        url: '',
        maxPages: 20,
        loading: false,
        error: '',
        result: null,
        copied: false,
        async generate() {
            this.loading = true;
            this.error = '';
            try {
                const res = await fetch('{{ route("tools.seo.sitemap.run") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ url: this.url, max_pages: this.maxPages })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.error = data.message || 'Sitemap generation failed.';
                } else {
                    this.result = data.result;
                }
            } catch (e) {
                this.error = 'Network error while generating sitemap.';
            } finally {
                this.loading = false;
            }
        },
        copyXml() {
            navigator.clipboard.writeText(this.result.xml);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        },
        downloadXml() {
            const blob = new Blob([this.result.xml], { type: 'application/xml' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'sitemap.xml';
            a.click();
        }
    };
}
</script>
@endpush
@endsection

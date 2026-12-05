@extends('layouts.app')

@section('title', 'Robots.txt Generator — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="robotsStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">SEO &amp; Webmaster Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Robots.txt Generator</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Configure crawler directives, block AI scrapers if desired, and export a clean <code class="font-mono">robots.txt</code>.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="studio-card p-6 space-y-4">
            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Default Policy (*)</label>
                <select x-model="form.default_policy" class="studio-input">
                    <option value="allow">Allow All Crawlers</option>
                    <option value="disallow">Disallow All Crawlers</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Disallow Paths (one per line)</label>
                <textarea x-model="form.disallow_paths" rows="3" placeholder="/admin&#10;/private/" class="studio-input font-mono text-xs"></textarea>
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Allow Paths (one per line)</label>
                <textarea x-model="form.allow_paths" rows="2" placeholder="/public/" class="studio-input font-mono text-xs"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Crawl Delay (sec)</label>
                    <input x-model="form.crawl_delay" type="number" min="0" max="120" placeholder="Optional" class="studio-input font-mono">
                </div>
                <div>
                    <label class="block text-xs font-mono uppercase text-coco-500 mb-1.5">Sitemap URL</label>
                    <input x-model="form.sitemap_url" type="url" placeholder="https://example.com/sitemap.xml" class="studio-input font-mono text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-mono uppercase text-coco-500 mb-2">Block Specific Bots</label>
                <div class="flex flex-wrap gap-2">
                    <template x-for="bot in ['GPTBot', 'CCBot', 'AhrefsBot', 'SemrushBot']" :key="bot">
                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-coco-200 dark:border-obsidian-border text-xs font-mono cursor-pointer">
                            <input type="checkbox" :value="bot" x-model="form.blocked_bots" class="rounded">
                            <span x-text="bot"></span>
                        </label>
                    </template>
                </div>
            </div>

            <button @click="generate" type="button" class="studio-btn-primary w-full">Generate robots.txt</button>
        </div>

        <div class="studio-card p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="font-mono text-xs uppercase text-coco-500">Generated Output</span>
                    <div class="flex gap-2">
                        <button @click="copy" type="button" class="studio-btn-secondary !py-1 text-xs" x-text="copied ? 'Copied' : 'Copy'"></button>
                        <button @click="download" type="button" class="studio-btn-primary !py-1 text-xs">Download</button>
                    </div>
                </div>
                <pre class="p-4 rounded-xl bg-obsidian text-alabaster font-mono text-xs min-h-[300px] overflow-x-auto leading-relaxed" x-text="output"></pre>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function robotsStudio() {
    return {
        form: {
            default_policy: 'allow',
            disallow_paths: '/admin\n/storage',
            allow_paths: '',
            crawl_delay: '',
            sitemap_url: '',
            blocked_bots: []
        },
        output: '# Click "Generate robots.txt" to build your rules.',
        copied: false,
        async generate() {
            const res = await fetch('{{ route("tools.seo.robots.run") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(this.form)
            });
            const data = await res.json();
            if (data.ok) this.output = data.content;
        },
        copy() {
            navigator.clipboard.writeText(this.output);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        },
        download() {
            const blob = new Blob([this.output], { type: 'text/plain' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'robots.txt';
            a.click();
        }
    };
}
</script>
@endpush
@endsection

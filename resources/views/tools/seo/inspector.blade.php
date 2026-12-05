@extends('layouts.app')

@section('title', 'HTTP Header & Link Checker — ToolsWallet')
@section('breadcrumb', 'SEO & Webmaster › HTTP Inspector')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10" x-data="httpInspector()">
    <div class="mb-8">
        <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">SEO &amp; Webmaster Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">HTTP Header &amp; Link Checker</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Safely check live HTTP status codes, redirect hops, cache-control, and server response headers.</p>
    </div>

    <div class="studio-card p-6 mb-6">
        <form @submit.prevent="inspect()" class="flex flex-col sm:flex-row gap-3">
            <input x-model="url" type="text" placeholder="https://example.com" required class="studio-input flex-1 font-mono text-sm">
            <button type="submit" :disabled="loading" class="studio-btn-primary text-xs">
                <span x-show="!loading">Inspect Headers</span>
                <span x-show="loading">Checking...</span>
            </button>
        </form>
        <p x-show="error" x-text="error" class="mt-3 text-xs text-terracotta"></p>
    </div>

    <template x-if="result">
        <div class="space-y-5">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="studio-card p-5">
                    <div class="font-mono text-[11px] uppercase text-coco-500">HTTP Status</div>
                    <div class="font-mono text-3xl font-bold mt-1" :class="result.status < 400 ? 'text-sage' : 'text-terracotta'" x-text="result.status"></div>
                </div>
                <div class="studio-card p-5">
                    <div class="font-mono text-[11px] uppercase text-coco-500">Response Time</div>
                    <div class="font-mono text-3xl font-bold mt-1" x-text="result.response_ms + ' ms'"></div>
                </div>
                <div class="studio-card p-5">
                    <div class="font-mono text-[11px] uppercase text-coco-500">Redirects</div>
                    <div class="font-mono text-3xl font-bold mt-1" x-text="result.redirects"></div>
                </div>
                <div class="studio-card p-5">
                    <div class="font-mono text-[11px] uppercase text-coco-500">Payload Size</div>
                    <div class="font-mono text-3xl font-bold mt-1" x-text="result.size_kb + ' KB'"></div>
                </div>
            </div>

            <div class="studio-card overflow-hidden">
                <div class="px-5 py-3 border-b border-coco-200/70 dark:border-obsidian-border font-mono text-xs uppercase text-coco-500">Response Headers</div>
                <div class="divide-y divide-coco-100 dark:divide-obsidian-border">
                    <template x-for="(val, key) in result.headers" :key="key">
                        <div class="px-5 py-2.5 grid grid-cols-1 md:grid-cols-3 gap-2 text-xs font-mono">
                            <span class="font-semibold text-coco-700 dark:text-coco-300" x-text="key"></span>
                            <span class="md:col-span-2 text-obsidian dark:text-alabaster break-all" x-text="val"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>

@push('scripts')
<script>
function httpInspector() {
    return {
        url: '',
        loading: false,
        error: '',
        result: null,
        async inspect() {
            this.loading = true; this.error = '';
            try {
                const res = await fetch('{{ route("tools.seo.inspector.run") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ url: this.url })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) this.error = data.message || 'Inspection failed.';
                else this.result = data.result;
            } catch (e) { this.error = 'Network error.'; }
            finally { this.loading = false; }
        }
    };
}
</script>
@endpush
@endsection

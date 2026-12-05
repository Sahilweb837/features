@extends('layouts.app')

@section('title', 'Website SEO Audit — ToolsWallet')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="seoAuditStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">SEO &amp; Webmaster Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Website SEO Audit</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Inspect any public website for missing meta tags, broken heading hierarchy, missing image alt text, speed bottlenecks, and indexability issues.</p>
    </div>

    <div class="studio-card p-6 mb-8">
        <form @submit.prevent="runAudit" class="flex flex-col sm:flex-row gap-3">
            <input x-model="url" type="text" placeholder="https://example.com" required class="studio-input flex-1 font-mono text-sm">
            <button type="submit" :disabled="loading" class="studio-btn-primary shrink-0">
                <span x-show="!loading">Analyze Website</span>
                <span x-show="loading">Auditing...</span>
            </button>
        </form>
        <p x-show="error" x-text="error" class="mt-3 text-sm text-terracotta"></p>
    </div>

    <template x-if="report">
        <div class="space-y-6">
            <!-- Score & Key Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="studio-card p-6 flex flex-col justify-between">
                    <span class="font-mono text-xs uppercase text-coco-500">Overall Health</span>
                    <div class="mt-2 font-serif text-6xl tabular-nums"
                         :class="report.score >= 80 ? 'text-sage' : (report.score >= 50 ? 'text-amberwarm' : 'text-terracotta')"
                         x-text="report.score + '/100'"></div>
                    <span class="text-xs font-mono text-coco-500 mt-1" x-text="report.domain"></span>
                </div>

                <div class="studio-card p-6">
                    <span class="font-mono text-xs uppercase text-coco-500">Critical Issues</span>
                    <div class="mt-2 font-mono text-4xl font-bold text-terracotta tabular-nums" x-text="report.issues.length"></div>
                    <p class="text-xs text-coco-500 mt-1">Fix immediately</p>
                </div>

                <div class="studio-card p-6">
                    <span class="font-mono text-xs uppercase text-coco-500">Warnings</span>
                    <div class="mt-2 font-mono text-4xl font-bold text-amberwarm tabular-nums" x-text="report.warnings.length"></div>
                    <p class="text-xs text-coco-500 mt-1">Recommended improvements</p>
                </div>

                <div class="studio-card p-6">
                    <span class="font-mono text-xs uppercase text-coco-500">Response &amp; Size</span>
                    <div class="mt-2 font-mono text-2xl font-bold tabular-nums" x-text="report.meta.response_ms + ' ms'"></div>
                    <p class="text-xs font-mono text-coco-500 mt-1" x-text="report.meta.size_kb + ' KB · HTTP ' + report.meta.status_code"></p>
                </div>
            </div>

            <!-- Issues / Warnings / Passed -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="studio-card p-6">
                    <h2 class="font-serif text-2xl text-terracotta mb-4">Issues Found</h2>
                    <template x-if="report.issues.length === 0">
                        <p class="text-sm text-coco-500">Zero critical issues detected.</p>
                    </template>
                    <div class="space-y-3">
                        <template x-for="item in report.issues" :key="item.check">
                            <div class="p-3 rounded-xl bg-terracotta/10 border border-terracotta/20">
                                <div class="text-xs font-bold text-terracotta" x-text="item.check"></div>
                                <div class="text-xs text-obsidian dark:text-alabaster mt-1" x-text="item.detail"></div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="studio-card p-6">
                    <h2 class="font-serif text-2xl text-amberwarm mb-4">Warnings</h2>
                    <template x-if="report.warnings.length === 0">
                        <p class="text-sm text-coco-500">No warnings.</p>
                    </template>
                    <div class="space-y-3">
                        <template x-for="item in report.warnings" :key="item.check">
                            <div class="p-3 rounded-xl bg-amberwarm/10 border border-amberwarm/20">
                                <div class="text-xs font-bold text-amberwarm" x-text="item.check"></div>
                                <div class="text-xs text-obsidian dark:text-alabaster mt-1" x-text="item.detail"></div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="studio-card p-6">
                    <h2 class="font-serif text-2xl text-sage mb-4">Passed Checks</h2>
                    <div class="space-y-2.5">
                        <template x-for="item in report.passed" :key="item.check">
                            <div class="p-3 rounded-xl bg-sage/10 border border-sage/20">
                                <div class="text-xs font-bold text-sage" x-text="item.check"></div>
                                <div class="text-xs text-obsidian dark:text-alabaster mt-0.5" x-text="item.detail"></div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Metadata Snapshot -->
            <div class="studio-card p-6">
                <h2 class="font-serif text-2xl mb-4">On-Page Metadata Snapshot</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian">
                        <span class="font-mono text-[11px] uppercase text-coco-500">Title Tag</span>
                        <p class="font-medium mt-1" x-text="report.meta.title || '— Missing —'"></p>
                    </div>
                    <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian">
                        <span class="font-mono text-[11px] uppercase text-coco-500">Primary H1</span>
                        <p class="font-medium mt-1" x-text="report.meta.h1_text || '— Missing —'"></p>
                    </div>
                    <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian md:col-span-2">
                        <span class="font-mono text-[11px] uppercase text-coco-500">Meta Description</span>
                        <p class="mt-1" x-text="report.meta.description || '— Missing —'"></p>
                    </div>
                    <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian flex justify-between font-mono text-xs">
                        <span>Words: <strong x-text="report.meta.word_count"></strong></span>
                        <span>Images: <strong x-text="report.meta.images_total"></strong> (<span x-text="report.meta.images_missing_alt"></span> no alt)</span>
                    </div>
                    <div class="p-3 rounded-xl bg-coco-50 dark:bg-obsidian flex justify-between font-mono text-xs">
                        <span>Internal Links: <strong x-text="report.meta.internal_links"></strong></span>
                        <span>External Links: <strong x-text="report.meta.external_links"></strong></span>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

@push('scripts')
<script>
function seoAuditStudio() {
    return {
        url: '',
        loading: false,
        error: '',
        report: null,
        async runAudit() {
            this.loading = true;
            this.error = '';
            try {
                const res = await fetch('{{ route("tools.seo.audit.run") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ url: this.url })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.error = data.message || 'Audit failed.';
                } else {
                    this.report = data.report;
                }
            } catch (e) {
                this.error = 'Network error while auditing website.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
@endsection

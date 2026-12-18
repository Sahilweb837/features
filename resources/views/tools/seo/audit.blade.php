@extends('layouts.app')

@section('title', 'Website SEO Audit — ToolsWallet')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="seoAuditStudio()">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="flex items-start gap-4">
            <img src="{{ asset('images/tools/icon-seo.jpg') }}" width="64" height="64" alt="Website SEO Audit" class="w-16 h-16 rounded-2xl object-cover border border-coco-200/80 dark:border-obsidian-border shadow-xs shrink-0">
            <div>
                <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">SEO &amp; Webmaster Studio</span>
                <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Website SEO Audit</h1>
                <p class="text-base text-coco-600 dark:text-coco-300 mt-2 max-w-3xl">Run an on-demand Lighthouse test with Google PageSpeed Insights, then review performance, accessibility, SEO checks, a page capture, and on-page findings.</p>
            </div>
        </div>
        <img src="{{ asset('images/workspace-activity.svg') }}" width="160" height="114" alt="" class="hidden md:block w-40 rounded-xl border border-coco-200/70 dark:border-obsidian-border shrink-0">
    </div>

    @guest
        <div class="studio-card p-7 sm:p-10 mb-8 text-center space-y-4">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#e8f6ed] dark:bg-obsidian text-[#126f47] dark:text-emerald-300 font-mono text-xs font-semibold">
                Sign In Required for SEO Tools
            </span>
            <h2 class="font-serif text-2xl sm:text-3xl text-obsidian dark:text-alabaster">Sign in to run a Website SEO Audit</h2>
            <p class="text-sm text-coco-600 dark:text-coco-300 max-w-xl mx-auto">
                SEO Audit &amp; PageSpeed checks require a free ToolsWallet account so your reports can be saved to your dashboard. Image, PDF, and calculator tools work without login.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('login') }}" class="studio-btn-primary">Sign in to run audit</a>
                <a href="{{ route('register') }}" class="studio-btn-secondary">Create free account</a>
            </div>
        </div>
    @else
    <div class="studio-card p-6 mb-8">
        <form @submit.prevent="runAudit" class="grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_auto_auto] gap-3 items-end">
            <label class="block text-sm font-semibold text-obsidian dark:text-alabaster">Website URL
                <input x-model="url" type="url" placeholder="https://example.com" required class="studio-input mt-2 min-h-12 font-mono text-base" autocomplete="url" inputmode="url">
            </label>
            <label class="block text-sm font-semibold text-obsidian dark:text-alabaster">Test device
                <select x-model="strategy" class="studio-input mt-2 min-h-12 text-base">
                    <option value="mobile">Mobile</option>
                    <option value="desktop">Desktop</option>
                </select>
            </label>
            <button type="submit" :disabled="loading" class="studio-btn-primary shrink-0">
                <span x-show="!loading">Run audit</span>
                <span x-show="loading">Testing in Lighthouse…</span>
            </button>
        </form>
        <p class="mt-3 text-sm text-coco-500 dark:text-coco-300">Google fetches the public URL from its test environment. A run can take up to a minute.</p>
        <p x-show="error" x-text="error" class="mt-3 text-sm text-terracotta"></p>
    </div>
    @endguest

    <template x-if="report">
        <div class="space-y-6" id="audit-report" aria-live="polite">
            <div class="studio-card p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div>
                        <h2 class="mt-1 font-serif text-2xl sm:text-3xl text-obsidian dark:text-alabaster" x-text="report.pagespeed?.error ? 'Page checks completed' : 'PageSpeed results' "></h2>
                        <p class="mt-1 text-sm text-coco-600 dark:text-coco-300 break-all" x-text="report.pagespeed?.final_url || report.url"></p>
                    </div>
                    <a :href="'https://pagespeed.web.dev/analysis?url=' + encodeURIComponent(report.url)" target="_blank" rel="noopener noreferrer" class="studio-btn-secondary shrink-0">Open Google PageSpeed ↗</a>
                </div>
                <template x-if="report.pagespeed?.error">
                    <p class="mt-4 rounded-xl border border-amberwarm/30 bg-amberwarm/10 p-4 text-sm text-coco-800 dark:text-coco-100" x-text="report.pagespeed.error"></p>
                </template>
                <template x-if="report.pagespeed?.cached_at">
                    <p class="mt-4 text-sm" x-text="[report.pagespeed.notice, 'Showing the PageSpeed report saved ' + new Date(report.pagespeed.cached_at * 1000).toLocaleString() + '.'].filter(Boolean).join(' ')"></p>
                </template>
                <template x-if="report.pagespeed && !report.pagespeed.error">
                    <div class="mt-5 space-y-5">
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                            <template x-for="(category, key) in report.pagespeed.categories" :key="key">
                                <div class="rounded-xl bg-coco-50 dark:bg-obsidian p-4">
                                    <p class="text-xs font-semibold text-coco-600 dark:text-coco-300" x-text="category.title"></p>
                                    <p class="mt-1 font-mono text-3xl font-bold tabular-nums" :class="category.score >= 90 ? 'text-sage' : category.score >= 50 ? 'text-amberwarm' : 'text-terracotta'" x-text="category.score === null ? '—' : category.score"></p>
                                    <p class="text-xs text-coco-500 dark:text-coco-300">out of 100</p>
                                </div>
                            </template>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-[1.25fr_1fr] gap-4">
                            <div class="rounded-2xl border border-coco-200 dark:border-obsidian-border overflow-hidden bg-coco-50 dark:bg-obsidian min-h-48">
                                <template x-if="report.pagespeed.screenshot">
                                    <a :href="report.pagespeed.screenshot" target="_blank" rel="noopener noreferrer" class="block" aria-label="Open the Lighthouse page screenshot">
                                        <img :src="report.pagespeed.screenshot" alt="Screenshot captured during the Lighthouse page test" class="w-full max-h-[34rem] object-contain object-top bg-white" loading="lazy">
                                    </a>
                                </template>
                                <template x-if="!report.pagespeed.screenshot">
                                    <div class="p-6 flex flex-col items-start justify-center min-h-48">
                                        <p class="font-semibold text-obsidian dark:text-alabaster">Screenshot not returned</p>
                                        <p class="mt-1 text-sm text-coco-600 dark:text-coco-300">Google did not include a page capture in this run. Open the report link to inspect the tested page.</p>
                                    </div>
                                </template>
                            </div>
                            <div class="space-y-3">
                                <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">Lab metrics</h3>
                                <template x-for="metric in report.pagespeed.metrics" :key="metric.id">
                                    <div class="rounded-xl bg-coco-50 dark:bg-obsidian px-4 py-3 flex items-center justify-between gap-3">
                                        <span class="text-sm text-coco-700 dark:text-coco-200" x-text="metric.label"></span>
                                        <strong class="font-mono text-sm text-obsidian dark:text-alabaster" x-text="metric.value"></strong>
                                    </div>
                                </template>
                                <p class="text-xs text-coco-500 dark:text-coco-300">Lab results vary with test conditions. Field data may be unavailable for low-traffic pages.</p>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-coco-200 dark:border-obsidian-border p-4 sm:p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster">Real-user field data</h3>
                                <span class="rounded-full bg-coco-100 dark:bg-obsidian-elevated px-3 py-1 font-mono text-xs text-coco-700 dark:text-coco-200" x-text="report.pagespeed.field_data.category || 'No page data' "></span>
                            </div>
                            <template x-if="report.pagespeed.field_data.metrics.length">
                                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                                    <template x-for="metric in report.pagespeed.field_data.metrics" :key="metric.label">
                                        <div class="rounded-xl bg-coco-50 dark:bg-obsidian p-3">
                                            <p class="text-xs text-coco-600 dark:text-coco-300" x-text="metric.label"></p>
                                            <p class="mt-1 font-mono text-lg font-semibold text-obsidian dark:text-alabaster" x-text="metric.value + (metric.unit ? ' ' + metric.unit : '')"></p>
                                            <p class="text-xs text-coco-500 dark:text-coco-300" x-text="metric.category || ''"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <p x-show="!report.pagespeed.field_data.metrics.length" class="mt-2 text-sm text-coco-600 dark:text-coco-300">No CrUX data is available for this page yet. The lab metrics above come from this test run.</p>
                        </div>
                        <div>
                            <h3 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-3">Top Lighthouse opportunities</h3>
                            <template x-if="report.pagespeed.opportunities.length === 0"><p class="text-sm text-coco-600 dark:text-coco-300">No scored opportunities were returned for this run.</p></template>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <template x-for="(item, index) in report.pagespeed.opportunities" :key="item.title + index">
                                    <div class="rounded-xl border border-coco-200 dark:border-obsidian-border p-4">
                                        <p class="font-semibold text-obsidian dark:text-alabaster" x-text="item.title"></p>
                                        <p class="mt-1 text-sm text-coco-600 dark:text-coco-300" x-text="item.detail"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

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

<section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" aria-labelledby="audit-faq-title">
    <h2 id="audit-faq-title" class="font-serif text-3xl text-obsidian dark:text-alabaster mb-5">Website SEO audit questions</h2>
    <div class="space-y-3">
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">What does this website SEO audit check?</summary><p class="mt-3 text-sm text-coco-700 dark:text-coco-300">It checks a public page for detectable title and description tags, headings, canonical, robots directives, links, images, and performance data when available. Results depend on what the page exposes to the audit.</p></details>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Does an audit score guarantee better rankings?</summary><p class="mt-3 text-sm text-coco-700 dark:text-coco-300">No. The report helps identify issues to review; it does not predict rankings or guarantee search traffic.</p></details>
        <details class="studio-card rounded-xl p-5"><summary class="font-semibold cursor-pointer">Does it replace Google Search Console or a paid SEO suite?</summary><p class="mt-3 text-sm text-coco-700 dark:text-coco-300">No. Use Google Search Console for site-specific indexing and search performance data. This audit does not include keyword-volume data, rank tracking, or a backlink index.</p></details>
    </div>
</section>

@push('scripts')
<script>
function seoAuditStudio() {
    return {
        url: '',
        strategy: 'mobile',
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
                    body: JSON.stringify({ url: this.url, strategy: this.strategy })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.error = data.message || 'Audit failed.';
                } else {
                    this.report = data.report;
                }
            } catch (e) {
                this.error = 'The audit request failed. Check your connection and try again.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
@endsection

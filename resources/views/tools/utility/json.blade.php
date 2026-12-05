@extends('layouts.app')

@section('title', 'JSON Formatter & Validator — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="jsonStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Developer Utility</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">JSON Formatter &amp; Validator</h1>
    </div>

    <div class="studio-card p-6 space-y-4">
        <div class="flex flex-wrap gap-2">
            <button @click="format(2)" type="button" class="studio-btn-primary !py-1.5 text-xs">Format (2 spaces)</button>
            <button @click="format(4)" type="button" class="studio-btn-secondary !py-1.5 text-xs">Format (4 spaces)</button>
            <button @click="minify()" type="button" class="studio-btn-secondary !py-1.5 text-xs">Minify</button>
            <button @click="copy()" type="button" class="studio-btn-secondary !py-1.5 text-xs" x-text="copied ? 'Copied' : 'Copy'"></button>
        </div>

        <p x-show="error" x-text="error" class="text-xs font-mono text-terracotta"></p>
        <p x-show="valid && !error" class="text-xs font-mono text-sage">Valid JSON</p>

        <textarea x-model="raw" rows="16" placeholder='{"toolswallet": "ready", "theme": "coco"}' class="studio-input font-mono text-xs leading-relaxed"></textarea>
    </div>
</div>

@push('scripts')
<script>
function jsonStudio() {
    return {
        raw: '{"platform": "ToolsWallet", "palette": ["obsidian", "alabaster", "coco"], "secure": true}',
        error: '',
        valid: false,
        copied: false,
        format(spaces) {
            try {
                const parsed = JSON.parse(this.raw);
                this.raw = JSON.stringify(parsed, null, spaces);
                this.error = '';
                this.valid = true;
            } catch (e) {
                this.error = e.message;
                this.valid = false;
            }
        },
        minify() {
            try {
                this.raw = JSON.stringify(JSON.parse(this.raw));
                this.error = '';
                this.valid = true;
            } catch (e) {
                this.error = e.message;
                this.valid = false;
            }
        },
        copy() {
            navigator.clipboard.writeText(this.raw);
            this.copied = true;
            setTimeout(() => this.copied = false, 1500);
        }
    };
}
</script>
@endpush
@endsection

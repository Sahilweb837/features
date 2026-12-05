@extends('layouts.app')

@section('title', 'Case Converter & Text Cleaner — ToolsWallet')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="caseStudio()">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Utility Studio</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Case Converter &amp; Cleaner</h1>
        <p class="text-sm text-coco-600 dark:text-coco-300 mt-2">Transform headings, variable names, or lists and strip duplicate lines or extra whitespace.</p>
    </div>

    <div class="studio-card p-6 space-y-5">
        <textarea x-model="text" rows="8" class="studio-input font-mono text-sm" placeholder="Paste or type your text here..."></textarea>

        <div class="flex flex-wrap gap-2">
            <button type="button" @click="text = text.toUpperCase()" class="studio-btn-secondary text-xs">UPPERCASE</button>
            <button type="button" @click="text = text.toLowerCase()" class="studio-btn-secondary text-xs">lowercase</button>
            <button type="button" @click="toTitle()" class="studio-btn-secondary text-xs">Title Case</button>
            <button type="button" @click="toSnake()" class="studio-btn-secondary text-xs">snake_case</button>
            <button type="button" @click="toKebab()" class="studio-btn-secondary text-xs">kebab-case</button>
            <button type="button" @click="cleanSpaces()" class="studio-btn-secondary text-xs">Clean Spaces</button>
            <button type="button" @click="dedupeLines()" class="studio-btn-secondary text-xs">Dedupe Lines</button>
            <button type="button" @click="copy()" class="studio-btn-primary text-xs ml-auto" x-text="copied ? 'Copied!' : 'Copy Result'"></button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function caseStudio() {
    return {
        text: 'ToolsWallet editorial utility suite',
        copied: false,
        toTitle() { this.text = this.text.toLowerCase().replace(/\b\w/g, c => c.toUpperCase()); },
        toSnake() { this.text = this.text.trim().toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, ''); },
        toKebab() { this.text = this.text.trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); },
        cleanSpaces() { this.text = this.text.replace(/[ \t]+/g, ' ').replace(/\n{3,}/g, '\n\n').trim(); },
        dedupeLines() { this.text = [...new Set(this.text.split(/\r?\n/))].join('\n'); },
        copy() {
            navigator.clipboard.writeText(this.text);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    };
}
</script>
@endpush
@endsection

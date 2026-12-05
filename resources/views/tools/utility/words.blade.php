@extends('layouts.app')

@section('title', 'Word & Text Analyzer — ToolsWallet')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ text: '' }">
    <div class="mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-coco-600 dark:text-coco-300">Writing Utility</span>
        <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1">Word &amp; Text Analyzer</h1>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6 font-mono">
        <div class="studio-card p-4">
            <span class="text-[11px] uppercase text-coco-500">Words</span>
            <div class="text-3xl font-bold mt-1" x-text="text.trim() ? text.trim().split(/\s+/).length : 0"></div>
        </div>
        <div class="studio-card p-4">
            <span class="text-[11px] uppercase text-coco-500">Characters</span>
            <div class="text-3xl font-bold mt-1" x-text="text.length"></div>
        </div>
        <div class="studio-card p-4">
            <span class="text-[11px] uppercase text-coco-500">Sentences</span>
            <div class="text-3xl font-bold mt-1" x-text="text.trim() ? text.split(/[.!?।]+/).filter(s => s.trim()).length : 0"></div>
        </div>
        <div class="studio-card p-4">
            <span class="text-[11px] uppercase text-coco-500">Reading Time</span>
            <div class="text-3xl font-bold mt-1" x-text="Math.max(0, Math.ceil((text.trim() ? text.trim().split(/\s+/).length : 0) / 200)) + ' min'"></div>
        </div>
    </div>

    <div class="studio-card p-6">
        <textarea x-model="text" rows="12" placeholder="Paste or type your article here (English or Hindi)..." class="studio-input text-base leading-relaxed"></textarea>
    </div>
</div>
@endsection

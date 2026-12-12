@extends('layouts.app')

@section('title', 'About ToolsWallet — Online tools for everyday work')
@section('breadcrumb', 'About')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-8 py-10">
    <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">About ToolsWallet</span>
    <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1 mb-6">One workspace for everyday tasks.</h1>

    <div class="studio-card p-6 sm:p-8 space-y-5 text-sm text-coco-700 dark:text-coco-200 leading-relaxed">
        <p><strong>ToolsWallet</strong> brings together <strong>{{ $toolCount }}+ precision utilities</strong> across SEO auditing, batch image compression, PDF conversion, CSV/spreadsheet viewing, developer encoding, security hashing, typing tests (English &amp; Hindi), and financial calculators.</p>
        <p><a class="underline" href="{{ route('home') }}#tools">Browse tools by category</a>, or press <kbd class="px-1.5 py-0.5 rounded bg-coco-100 dark:bg-obsidian font-mono text-xs">Ctrl+K</kbd> to find a tool by name. Each tool has its own page that you can bookmark or share.</p>
    </div>
</div>
@endsection

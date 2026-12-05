@extends('layouts.app')

@section('title', 'About ToolsWallet — The Considered Utility Desk')
@section('breadcrumb', 'About')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-8 py-10">
    <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">About ToolsWallet</span>
    <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1 mb-6">Crafted for speed, clarity, and zero bloat.</h1>

    <div class="studio-card p-6 sm:p-8 space-y-5 text-sm text-coco-700 dark:text-coco-200 leading-relaxed">
        <p><strong>ToolsWallet</strong> brings together <strong>{{ $toolCount }}+ precision utilities</strong> across SEO auditing, batch image compression, PDF conversion, CSV/spreadsheet viewing, developer encoding, security hashing, typing tests (English &amp; Hindi), and financial calculators.</p>
        <p>Built on Laravel 11 with a calm Light-first White &amp; Coco editorial interface, every tool lives on its own clean page with instant keyboard navigation (<kbd class="px-1.5 py-0.5 rounded bg-coco-100 font-mono text-xs">Ctrl+K</kbd>), SSRF-hardened crawlers, and real-time SQL telemetry.</p>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Privacy Policy — ToolsWallet')
@section('breadcrumb', 'Legal › Privacy Policy')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-8 py-10">
    <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Legal &amp; Trust</span>
    <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1 mb-6">Privacy Policy</h1>

    <div class="studio-card p-6 sm:p-8 space-y-6 text-sm text-coco-700 dark:text-coco-200 leading-relaxed">
        <p class="font-mono text-xs text-coco-500">Last updated: {{ date('F Y') }}</p>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">1. Client-Side &amp; Zero-Retention Processing</h2>
            <p>Most ToolsWallet utilities—including our Batch 100-Image Compressor, PDF converters, CSV Viewer, JSON/Code formatters, and calculators—run directly inside your browser. Your files and text never leave your device for client-side tools.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">2. Server-Side Image &amp; SEO Tools</h2>
            <p>When you use server-side image compression, format conversion, or target-KB reduction, uploaded images are stored in isolated temporary storage with randomized filenames, stripped of EXIF metadata, and automatically purged. Website SEO audits and HTTP header checks only fetch publicly reachable URLs.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">3. Telemetry &amp; Account Data</h2>
            <p>We log anonymized tool execution counts and response timings in SQL to maintain platform reliability and enforce rate limits. If you create an account, we store your name, email, and securely hashed password. We never sell personal data to third parties.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">4. Contact</h2>
            <p>For privacy inquiries or data removal requests, reach us via the <a href="{{ route('pages.contact') }}" class="underline text-coco-600 dark:text-coco-300">Contact page</a>.</p>
        </section>
    </div>
</div>
@endsection

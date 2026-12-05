@extends('layouts.app')

@section('title', 'Terms of Service — ToolsWallet')
@section('breadcrumb', 'Legal › Terms of Service')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-8 py-10">
    <span class="font-mono text-[11px] uppercase tracking-widest text-coco-500">Legal &amp; Trust</span>
    <h1 class="font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster mt-1 mb-6">Terms of Service</h1>

    <div class="studio-card p-6 sm:p-8 space-y-6 text-sm text-coco-700 dark:text-coco-200 leading-relaxed">
        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">1. Acceptable Use</h2>
            <p>ToolsWallet provides free SEO, image, PDF, developer, typing, and calculation utilities for lawful personal and commercial use. Automated scraping, abuse of rate limits, or attempting to probe internal/private networks via SEO tools is strictly prohibited.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">2. Disclaimer of Warranties</h2>
            <p>All tools and calculations are provided on an "as-is" basis. While we test every utility rigorously, users should verify critical financial, tax, or legal outputs independently.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">3. Service Availability</h2>
            <p>Administrators may temporarily disable specific tools or adjust per-minute rate limits to protect system stability.</p>
        </section>
    </div>
</div>
@endsection

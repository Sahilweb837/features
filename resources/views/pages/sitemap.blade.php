@extends('layouts.app')

@section('title', 'ToolsWallet Sitemap | Tools, Categories and Guides')
@section('meta_description', 'Browse the ToolsWallet directories and open individual XML sitemaps for public pages, active tools, categories, and guides.')
@section('breadcrumb', 'Sitemap')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-14 space-y-10">
    <h1 class="text-4xl font-semibold">Sitemap</h1>
    <nav aria-label="Browse ToolsWallet" class="flex flex-wrap gap-4">
        <a href="{{ route('pages.all_tools') }}" class="studio-btn-primary">Browse all tools</a>
        <a href="{{ route('pages.directory') }}" class="self-center underline">Browse the guide directory</a>
    </nav>
    <section aria-labelledby="xml-heading">
        <h2 id="xml-heading" class="text-2xl font-semibold">XML sitemaps</h2>
        <p class="my-4">Open the <a class="underline" href="{{ route('sitemap.xml') }}">complete XML index</a> or choose a section.</p>
        <ul class="grid sm:grid-cols-2 gap-3">
            @foreach($sections as $section)
                <li><a class="studio-card block p-4 hover:underline" href="{{ $section['loc'] }}">{{ $section['label'] }}</a></li>
            @endforeach
        </ul>
    </section>
</div>
@endsection
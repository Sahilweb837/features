<?php

namespace App\Http\Controllers;

use App\Services\HowToGuideService;
use App\Services\ProgrammaticSeoService;
use App\Services\ToolCatalogService;
use Illuminate\View\View;

class SeoLandingController extends Controller
{
    public function show(string $slug): View
    {
        $page = ProgrammaticSeoService::find($slug);
        abort_if(! $page, 404);

        $categories = ToolCatalogService::categories();
        $categoryLabel = $categories[$page['category']] ?? ucfirst($page['category']);
        $related = ProgrammaticSeoService::related($page, 8);
        $toolUrl = route($page['tool_route'], $page['tool_params'] ?? []);
        $maxMb = (int) config('toolswallet.max_upload_mb', 15);

        return view('seo.landing', compact(
            'page',
            'categoryLabel',
            'related',
            'toolUrl',
            'maxMb'
        ));
    }

    public function directory(): View
    {
        $clusters = ProgrammaticSeoService::groupedByCluster();
        $totalGuides = ProgrammaticSeoService::count();
        $categories = ToolCatalogService::categories();

        return view('pages.directory', compact('clusters', 'totalGuides', 'categories'));
    }

    public function howTo(string $slug): View
    {
        $guide = HowToGuideService::find($slug);
        abort_if(! $guide, 404);

        $related = HowToGuideService::related($guide, 6);
        $presetGuides = collect(ProgrammaticSeoService::all())
            ->where('category', $guide['category'])
            ->take(8)
            ->values();
        $maxMb = (int) config('toolswallet.max_upload_mb', 15);

        return view('seo.howto', compact('guide', 'related', 'presetGuides', 'maxMb'));
    }

    public function allTools(): View
    {
        $categories = ToolCatalogService::categories();
        $groupedTools = collect(ToolCatalogService::all())->groupBy('category');
        $howToGuides = HowToGuideService::all();
        $totalTools = count(ToolCatalogService::all());
        $totalHowTo = HowToGuideService::count();
        $totalPresets = ProgrammaticSeoService::count();

        return view('pages.all-tools', compact(
            'categories',
            'groupedTools',
            'howToGuides',
            'totalTools',
            'totalHowTo',
            'totalPresets'
        ));
    }
}

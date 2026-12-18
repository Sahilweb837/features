<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\Tool;
use App\Models\ToolUsageLog;
use App\Services\ToolCatalogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $tools = collect();
        $totalRuns = 0;
        $tagline = 'Precision digital utilities crafted in Black, White & Coco.';

        $catalogFallback = collect(ToolCatalogService::all())
            ->values()
            ->map(fn (array $item, int $index) => new Tool([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'category' => $item['category'],
                'description' => $item['description'],
                'route_name' => $item['route_name'],
                'is_active' => true,
                'is_featured' => $item['is_featured'],
                'usage_count' => 0,
                'sort_order' => $index + 1,
            ]));

        try {
            $dbTools = \Illuminate\Support\Facades\Cache::remember(
                $request->user()?->isAdmin() ? 'tw_home_tools_admin_v1' : 'tw_home_tools_v1',
                300,
                function () use ($request) {
                    if (Schema::hasTable('tools')) {
                        return Tool::query()
                            ->when(! $request->user()?->isAdmin(), fn ($q) => $q->where('is_active', true))
                            ->orderBy('sort_order')
                            ->get();
                    }
                    return collect();
                }
            );

            $tools = $dbTools->count() >= $catalogFallback->count()
                ? $dbTools
                : $catalogFallback->map(function (Tool $item) use ($dbTools) {
                    return $dbTools->firstWhere('slug', $item->slug) ?? $item;
                });

            $totalRuns = \Illuminate\Support\Facades\Cache::remember('tw_home_runs_v1', 60, function () {
                return Schema::hasTable('tool_usage_logs') ? ToolUsageLog::count() : 0;
            });
        } catch (\Throwable $error) {
            Log::error('Homepage catalog lookup failed; rendering the static tool catalog.', [
                'exception' => $error::class,
                'message' => $error->getMessage(),
            ]);
            $tools = $catalogFallback;
        }

        try {
            if (Schema::hasTable('system_settings')) {
                $tagline = SystemSetting::getValue('site_tagline', $tagline);
            }
        } catch (\Throwable $error) {
            Log::warning('Homepage is using its default tagline because settings are unavailable.', [
                'exception' => $error::class,
            ]);
        }

        $grouped = $tools->groupBy('category');
        $featured = $tools->where('is_featured', true)->take(6);

        return view('home', compact('tools', 'grouped', 'featured', 'totalRuns', 'tagline'));
    }

    public function category(string $category): View
    {
        $categories = \App\Services\ToolCatalogService::categories();
        abort_if(! isset($categories[$category]), 404);

        $categoryLabel = $categories[$category];
        $tools = collect();

        try {
            if (Schema::hasTable('tools')) {
                $tools = Tool::where('is_active', true)->where('category', $category)->orderBy('sort_order')->get();
            }
        } catch (\Throwable $error) {
            Log::warning('Category lookup fell back to static catalog.', ['category' => $category]);
        }

        if ($tools->isEmpty()) {
            $tools = collect(ToolCatalogService::all())
                ->where('category', $category)
                ->values()
                ->map(fn (array $item, int $index) => new Tool([
                    'slug' => $item['slug'],
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'route_name' => $item['route_name'],
                    'is_active' => true,
                    'is_featured' => $item['is_featured'],
                    'usage_count' => 0,
                    'sort_order' => $index + 1,
                ]));
        }

        return view('tools.category', compact('category', 'categoryLabel', 'tools', 'categories'));
    }
}

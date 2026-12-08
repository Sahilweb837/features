<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\Tool;
use App\Models\ToolUsageLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $tools = collect();
        $totalRuns = 0;
        $tagline = 'Precision digital utilities crafted in Black, White & Coco.';

        if (Schema::hasTable('tools')) {
            $tools = Tool::query()
                ->when(! $request->user()?->isAdmin(), fn ($q) => $q->where('is_active', true))
                ->orderBy('sort_order')
                ->get();
        }

        if (Schema::hasTable('tool_usage_logs')) {
            $totalRuns = ToolUsageLog::count();
        }

        if (Schema::hasTable('system_settings')) {
            $tagline = SystemSetting::getValue('site_tagline', $tagline);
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
        $tools = Schema::hasTable('tools')
            ? Tool::where('is_active', true)->where('category', $category)->orderBy('sort_order')->get()
            : collect();

        return view('tools.category', compact('category', 'categoryLabel', 'tools', 'categories'));
    }
}

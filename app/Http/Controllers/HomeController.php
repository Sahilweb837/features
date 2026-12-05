<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\Tool;
use App\Models\ToolUsageLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $tools = Tool::query()
            ->when(! $request->user()?->isAdmin(), fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->get();

        $grouped = $tools->groupBy('category');
        $featured = $tools->where('is_featured', true)->take(6);
        $totalRuns = ToolUsageLog::count();
        $tagline = SystemSetting::getValue('site_tagline', 'Precision digital utilities crafted in Black, White & Coco.');

        return view('home', compact('tools', 'grouped', 'featured', 'totalRuns', 'tagline'));
    }
}

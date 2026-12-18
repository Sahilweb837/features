<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Services\GuestAccessService;
use App\Services\ToolCatalogService;
use App\Services\ToolTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToolStudioController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        $meta = ToolCatalogService::findBySlug($slug);
        abort_if(!$meta || !$meta['engine'], 404);

        $tool = Tool::where('slug', $slug)->first();
        if ($tool && !$tool->is_active) {
            return redirect()->route('tools.category', ['category' => $meta['category']])
                ->with('status', 'This tool is temporarily unavailable. Browse similar tools below.');
        }

        $related = collect(ToolCatalogService::all())
            ->where('category', $meta['category'])
            ->where('slug', '!=', $slug)
            ->take(4)
            ->values();

        $categoryLabel = ToolCatalogService::categories()[$meta['category']] ?? ucfirst($meta['category']);

        return view('tools.studio', [
            'meta' => $meta,
            'tool' => $tool,
            'categoryLabel' => $categoryLabel,
            'seo' => ToolCatalogService::seoMeta($meta, $categoryLabel),
            'related' => $related,
        ]);
    }

    public function log(Request $request, string $slug, ToolTelemetryService $telemetry, GuestAccessService $guestAccess): JsonResponse
    {
        $meta = ToolCatalogService::findBySlug($slug);
        abort_if(!$meta, 404);

        if ($meta['category'] === 'seo' && ! $request->user()) {
            return response()->json([
                'ok' => false,
                'limit_reached' => true,
                'login_required' => true,
                'message' => 'Sign in is required to run SEO tools. Other tools remain available without login.',
                'login_url' => route('login'),
                'register_url' => route('register'),
            ], 403);
        }

        if (! $request->user() && $guestAccess->hasReachedLimit($request)) {
            $limit = $guestAccess->limit();

            return response()->json([
                'ok' => false,
                'limit_reached' => true,
                'message' => "Free guest limit reached ({$limit}/{$limit} runs today). Sign in for unlimited access.",
                'login_url' => route('login'),
                'register_url' => route('register'),
            ], 403);
        }

        if (! $request->user()) {
            $guestAccess->consume($request);
        }

        $telemetry->record($request, $slug, 2, 'success', ['mode' => $meta['engine_mode']]);

        return response()->json([
            'ok' => true,
            'remaining' => $guestAccess->remaining($request),
        ]);
    }
}

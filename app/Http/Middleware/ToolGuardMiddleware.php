<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use App\Models\Tool;
use App\Services\GuestAccessService;
use App\Services\ToolCatalogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ToolGuardMiddleware
{
    public function __construct(protected GuestAccessService $guestAccess)
    {
    }

    public function handle(Request $request, Closure $next, string $slug): Response
    {
        $isAdmin = $request->user()?->isAdmin() ?? false;

        if (! $isAdmin && SystemSetting::getValue('maintenance_mode', false)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'ToolsWallet is currently in scheduled maintenance.'], 503);
            }
            abort(503, 'ToolsWallet is currently undergoing scheduled maintenance.');
        }

        $tool = Tool::where('slug', $slug)->first();
        $catalogTool = ToolCatalogService::findBySlug($slug);
        $isSeoTool = ($tool?->category ?? $catalogTool['category'] ?? null) === 'seo';

        if ($tool && ! $tool->is_active && ! $isAdmin) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This tool is currently disabled by an administrator.'], 403);
            }
            abort(403, 'This tool is currently disabled by an administrator.');
        }

        if ($isSeoTool && $request->isMethod('post') && ! $request->user()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sign in is required to run SEO tools. All other tools work without login.',
                    'login_required' => true,
                    'login_url' => route('login'),
                    'register_url' => route('register'),
                ], 403);
            }

            return back()->withErrors([
                'seo_login' => 'Sign in is required to run SEO tools. Create a free account or sign in to continue.',
            ]);
        }

        if ($tool && $request->isMethod('post')) {
            if (! $request->user() && $this->guestAccess->hasReachedLimit($request)) {
                $limit = $this->guestAccess->limit();
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => "Free guest limit reached ({$limit}/{$limit} runs today). Sign in or create a free account for unlimited access.",
                        'login_url' => route('login'),
                        'register_url' => route('register'),
                    ], 403);
                }

                return back()->withErrors([
                    'guest_limit' => "You have used all {$limit} free guest runs for today. Sign in or create a free account for unlimited access.",
                ]);
            }

            $limit = max(1, (int) $tool->rate_limit_per_min);
            $key = sprintf('tool:%s:%s', $slug, $request->user()?->id ?? $request->ip());

            if (RateLimiter::tooManyAttempts($key, $limit)) {
                $seconds = RateLimiter::availableIn($key);
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => "Rate limit exceeded. Try again in {$seconds}s.",
                    ], 429);
                }
                return back()->withErrors(['rate_limit' => "Too many requests. Please wait {$seconds} seconds."]);
            }

            RateLimiter::hit($key, 60);

            if (! $request->user()) {
                $this->guestAccess->consume($request);
            }
        }

        $request->attributes->set('current_tool', $tool);

        return $next($request);
    }
}

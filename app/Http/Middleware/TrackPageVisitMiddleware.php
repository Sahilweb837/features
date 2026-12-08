<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackPageVisitMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (
                $request->isMethod('GET')
                && $response->getStatusCode() === 200
                && ! $request->expectsJson()
                && ! $request->is('admin*', 'up', 'sitemap*', 'robots.txt', 'tools/video/jobs/*', 'tools/video/download/*', 'tools/video/thumbnail/*')
                && Schema::hasTable('page_visits')
            ) {
                $ref = (string) $request->headers->get('referer', '');
                $refHost = 'Direct';
                if ($ref !== '') {
                    $parsedHost = strtolower((string) parse_url($ref, PHP_URL_HOST));
                    $appHost = strtolower($request->getHost());
                    if ($parsedHost !== '' && $parsedHost !== $appHost) {
                        $refHost = preg_replace('/^www\./', '', $parsedHost);
                    }
                }

                $ua = (string) $request->userAgent();
                $device = 'Desktop';
                if (preg_match('/ipad|tablet|playbook|silk/i', $ua)) {
                    $device = 'Tablet';
                } elseif (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) {
                    $device = 'Mobile';
                }

                PageVisit::create([
                    'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                    'path' => '/' . ltrim($request->path(), '/'),
                    'referrer_host' => mb_substr($refHost, 0, 120),
                    'referrer_url' => $ref !== '' ? mb_substr($ref, 0, 500) : null,
                    'device_type' => $device,
                    'ip_hash' => hash('sha256', ($request->ip() ?? '0.0.0.0') . config('app.key')),
                    'user_agent' => mb_substr($ua, 0, 255),
                    'created_at' => now(),
                ]);
            }
        } catch (Throwable) {
            // Never block a user request if analytics logging fails
        }

        return $response;
    }
}

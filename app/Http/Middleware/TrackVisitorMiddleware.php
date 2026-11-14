<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SiteVisitor;
use App\Models\DailyVisitorStat;

class TrackVisitorMiddleware
{
    /**
     * Handle an incoming request and track website visitor analytics.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only track successful GET web page requests (skip assets, API, ajax internals, admin routes)
        if ($request->isMethod('GET') && !$request->ajax() && !$request->is('api/*', 'admin/*', 'nickadmin005/*', 'up', '*.css', '*.js', '*.png', '*.jpg', '*.svg', '*.ico')) {
            try {
                $today = now()->toDateString();
                $ip = $request->ip();
                $ipHash = hash('sha256', $ip . config('app.key', 'netcoder'));
                $userAgent = $request->userAgent() ?: '';

                // Device Detection
                $device = 'desktop';
                if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $userAgent)) {
                    $device = 'tablet';
                } elseif (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $userAgent)) {
                    $device = 'mobile';
                }

                // Check if unique visitor today
                $isUniqueToday = !SiteVisitor::where('ip_hash', $ipHash)
                    ->where('visited_at', '>=', now()->startOfDay())
                    ->exists();

                // Log visitor row
                SiteVisitor::create([
                    'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                    'user_id' => $request->user()?->id,
                    'ip_hash' => $ipHash,
                    'page_url' => substr($request->fullUrl(), 0, 255),
                    'route_name' => substr($request->route()?->getName() ?: '', 0, 100),
                    'referer' => substr($request->headers->get('referer', ''), 0, 255),
                    'device_type' => $device,
                    'browser' => substr($userAgent, 0, 100),
                    'visited_at' => now(),
                ]);

                // Increment daily aggregate stats
                $stat = DailyVisitorStat::firstOrCreate(['stat_date' => $today]);
                $stat->increment('total_pageviews');

                if ($isUniqueToday) {
                    $stat->increment('unique_visitors');
                }

                if ($device === 'mobile') {
                    $stat->increment('mobile_views');
                } elseif ($device === 'tablet') {
                    $stat->increment('tablet_views');
                } else {
                    $stat->increment('desktop_views');
                }
            } catch (\Throwable $e) {
                // Silently bypass any logging errors to never block user request
            }
        }

        return $response;
    }
}


<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    private const IDLE_TIMEOUT_SECONDS = 7200; // 2 hours

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('admin_logged_in') !== true) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Administrative session required.',
                ], 401);
            }
            return redirect(admin_url('/login'))->with('error', 'Please sign in to access the Admin Portal.');
        }

        $lastActivity = (int) $request->session()->get('admin_last_activity', 0);
        if ($lastActivity > 0 && (time() - $lastActivity) > self::IDLE_TIMEOUT_SECONDS) {
            $request->session()->forget([
                'admin_logged_in',
                'admin_user_id',
                'admin_username',
                'admin_email',
                'admin_role',
                'admin_auth_method',
                'admin_login_ip',
                'admin_last_activity',
            ]);
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expired due to inactivity. Please log in again.',
                ], 401);
            }
            return redirect(admin_url('/login'))->with('error', 'Your session expired due to inactivity. Please log in again.');
        }

        $request->session()->put('admin_last_activity', time());

        return $next($request);
    }
}

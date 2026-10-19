<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminSessionIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = $request->session()->get('admin.last_activity');
            $timeout = max(1, config('admin.idle_timeout')) * 60;

            // Old sessions and remember-me cookies must not bypass a fresh login.
            if (! is_numeric($lastActivity) || now()->timestamp - $lastActivity >= $timeout || Auth::viaRemember()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $response = $request->expectsJson()
                    ? response()->json(['message' => 'Your admin session has expired. Please sign in again.'], 401)
                    : redirect()->route('login', ['expired' => 1]);

                return $this->uncached($response);
            }

            // Checking status or viewing the login page is not admin activity.
            if (! $request->routeIs('login', 'admin.session.status')) {
                $request->session()->put('admin.last_activity', now()->timestamp);
            }
        }

        return $this->uncached($next($request));
    }

    private function uncached(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'no-store, private');
        return $response;
    }
}

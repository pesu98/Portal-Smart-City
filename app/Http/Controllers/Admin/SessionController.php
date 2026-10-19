<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.home');
        }
        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);
        $identity = Str::lower(trim($validated['email']));
        $field = str_contains($identity, '@') ? 'email' : 'username';
        $credentials = [$field => $identity, 'password' => $validated['password']];
        $key = 'admin-login:'.$identity.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Too many attempts. Please try again in '.RateLimiter::availableIn($key).' seconds.']);
        }
        if (!Auth::attempt($credentials, false)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'The email/username or password is incorrect.']);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');
        $request->session()->put('admin.last_activity', now()->timestamp);
        return $request->expectsJson()
            ? response()->json(['redirect' => route('admin.home')])
            : redirect()->route('admin.home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function status(Request $request): JsonResponse
    {
        return response()->json([
            'remaining_seconds' => max(0, $request->session()->get('admin.last_activity')
                + max(1, config('admin.idle_timeout')) * 60 - now()->timestamp),
        ]);
    }
}

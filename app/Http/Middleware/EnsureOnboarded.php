<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboarded
{
    /**
     * Force any authenticated but un-onboarded user to complete onboarding
     * before they can use the rest of the site. They land on /onboarding
     * automatically — leaving it (back button, manual URL) just sends them
     * right back here.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // not logged in → public traffic, let through
        if (! $user) {
            return $next($request);
        }

        // already onboarded → nothing to do
        if ($user->onboarded) {
            return $next($request);
        }

        // un-onboarded users may only hit the onboarding flow itself,
        // the username availability API (the onboarding form uses it),
        // and auth/logout endpoints
        $allowed = [
            'onboarding',
            'onboarding.store',
            'username.check',
            'logout',
            'auth.google',
            'auth.google.callback',
        ];

        if ($request->routeIs(...$allowed)) {
            return $next($request);
        }

        // JSON / API requests get a 403 instead of a redirect (better for fetch calls)
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Onboarding required.'], 403);
        }

        return redirect()->route('onboarding');
    }
}

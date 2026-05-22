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

        // GET / HEAD requests are always allowed — the onboarding modal overlays
        // the page automatically (via the layout), so the user sees the modal on
        // top of whatever page they land on without needing a redirect.
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return $next($request);
        }

        // Always allow the onboarding submission and supporting endpoints
        $allowed = [
            'onboarding.store',
            'username.check',
            'logout',
            'auth.google',
            'auth.google.callback',
        ];

        if ($request->routeIs(...$allowed)) {
            return $next($request);
        }

        // Block all other write actions (POST / PUT / PATCH / DELETE) from
        // un-onboarded users. JSON / fetch calls get a 403; form submits redirect.
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Please complete onboarding first.'], 403);
        }

        return back()->with('error', 'Please complete your profile setup first.');
    }
}

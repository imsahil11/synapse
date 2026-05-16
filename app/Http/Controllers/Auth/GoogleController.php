<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // kicks off the Google OAuth flow
    public function redirect()
    {
        if (! config('services.google.client_id')) {
            return redirect()->route('home')
                ->with('error', 'Google login is not configured.');
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    // handles the callback after Google authenticates the user
    // tries to find an existing account by google_id first, then by email
    // new users go to onboarding, returning users go to dashboard
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('home')
                ->with('error', 'Google sign-in failed. Please try again.');
        }

        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            // fill in google_id and avatar if this is the first google login for an existing account
            $user->update(array_filter([
                'google_id' => $user->google_id ?? $googleUser->getId(),
                'avatar'    => $user->avatar    ?? $googleUser->getAvatar(),
            ]));
        } else {
            // brand new user — create with a random unusable password since they'll sign in via Google
            $user = User::create([
                'name'      => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'password'  => bcrypt(Str::random(32)),
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
                'username'  => User::generateUsername($googleUser->getName()),
            ]);
        }

        Auth::login($user, remember: true);

        return $user->onboarded
            ? redirect()->intended(route('dashboard'))
            : redirect()->route('onboarding');
    }
}

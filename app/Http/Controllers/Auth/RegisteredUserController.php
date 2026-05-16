<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $reserved = ['admin','synapse','api','login','register','signup','signin','logout','settings','profile','dashboard','search','help','about','onboarding','auth','user','users','people','articles','questions','documents','notifications','bookmarks','tags','subjects','home','feed','explore','support','contact','privacy','terms','www','mail','root'];

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'username' => ['nullable', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9_\.]+$/', 'unique:users,username', \Illuminate\Validation\Rule::notIn($reserved)],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'username.regex'  => 'Username can only contain letters, numbers, underscores, and dots.',
            'username.not_in' => 'That username is reserved.',
        ]);

        // if user picked a username use it, otherwise auto-generate from the name
        $username = $request->filled('username')
            ? strtolower($request->input('username'))
            : User::generateUsername($request->name);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'username' => $username,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // New users always go to onboarding first
        return redirect()->route('onboarding');
    }
}

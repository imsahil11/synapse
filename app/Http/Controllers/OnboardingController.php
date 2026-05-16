<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    // saves the user's username, year, department, and chosen subjects, then marks them as onboarded
    public function store(Request $request)
    {
        $user = Auth::user();

        $reserved = ['admin','synapse','api','login','register','signup','signin','logout','settings','profile','dashboard','search','help','about','onboarding','auth','user','users','people','articles','questions','documents','notifications','bookmarks','tags','subjects','home','feed','explore','support','contact','privacy','terms','www','mail','root'];

        $validated = $request->validate([
            'username'   => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9_\.]+$/', Rule::unique('users', 'username')->ignore($user->id), Rule::notIn($reserved)],
            'year'       => ['required', 'in:1st,2nd,3rd,4th,Faculty,Alumni'],
            'department' => ['required', 'string', 'max:100'],
            'subjects'   => ['required', 'array', 'min:1', 'max:10'],
            'subjects.*' => ['exists:subjects,id'],
        ], [
            'username.regex'  => 'Username can only contain letters, numbers, underscores, and dots.',
            'username.not_in' => 'That username is reserved.',
            'username.unique' => 'That username is already taken.',
        ]);

        $user->update([
            'username'   => strtolower($validated['username']),
            'year'       => $validated['year'],
            'department' => $validated['department'],
            'onboarded'  => true,
        ]);

        $user->bustAuthCache(); // flush cached user so onboarded=true is seen immediately

        $user->subjects()->sync($validated['subjects']);

        return redirect()->route('dashboard');
    }
}

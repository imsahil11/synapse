<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserProfileController extends Controller
{
    // reserved words that cannot be claimed as usernames (collide with routes / system pages)
    private const RESERVED_USERNAMES = [
        'admin','synapse','api','login','register','signup','signin','logout',
        'settings','profile','dashboard','search','help','about','onboarding',
        'auth','user','users','people','articles','questions','documents',
        'notifications','bookmarks','tags','subjects','home','feed','explore',
        'support','contact','privacy','terms','www','mail','root','support',
    ];

    /**
     * Show a user's public profile.
     */
    public function show(string $username)
    {
        $user = User::where('username', $username)
            ->orWhere('id', is_numeric($username) ? $username : null)
            ->with(['subjects', 'badges'])
            ->firstOrFail();

        $articles  = $user->articles()->with('subject')->orderByDesc('published_at')->limit(20)->get();
        $questions = $user->questions()->with('subject')->withCount('answers')->orderByDesc('created_at')->limit(20)->get();
        $answers   = $user->answers()->with('question')->orderByDesc('created_at')->limit(20)->get();
        $documents = $user->documents()->orderByDesc('created_at')->limit(10)->get();

        $isOwner     = Auth::id() === $user->id;
        $isFollowing = Auth::check() && !$isOwner
            ? Auth::user()->isFollowing($user)
            : false;

        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();

        return view('profile.show', compact(
            'user', 'articles', 'questions', 'answers', 'documents',
            'isOwner', 'isFollowing', 'followersCount', 'followingCount'
        ));
    }

    /**
     * Show the edit profile form (auth only, own profile).
     */
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    /**
     * Update profile info — handles avatar upload too.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'username'   => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9_\.]+$/', Rule::unique('users', 'username')->ignore($user->id), Rule::notIn(self::RESERVED_USERNAMES)],
            'email'      => ['nullable', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'bio'        => ['nullable', 'string', 'max:500'],
            'year'       => ['nullable', 'in:1st,2nd,3rd,4th,Faculty,Alumni'],
            'department' => ['nullable', 'string', 'max:100'],
            'avatar'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ], [
            'username.regex'   => 'Username can only contain letters, numbers, underscores, and dots.',
            'username.not_in'  => 'That username is reserved.',
            'username.unique'  => 'That username is already taken.',
        ]);

        // handle profile picture upload — store under public disk, save the resulting URL
        if ($request->hasFile('avatar')) {
            // delete previous uploaded avatar if it lives on local storage (don't delete google avatars)
            if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = '/storage/' . $path;
        } else {
            unset($validated['avatar']);
        }

        // normalize username to lowercase for consistency
        $validated['username'] = strtolower($validated['username']);

        // if email changed, require re-verification
        if (isset($validated['email']) && $validated['email'] !== $user->email) {
            $validated['email_verified_at'] = null;
        } elseif (!isset($validated['email'])) {
            unset($validated['email']); // don't touch email if not sent
        }

        $user->update($validated);


        return back()->with('success', 'Profile updated!');
    }

    /**
     * Remove avatar — sets it back to null so initials show.
     */
    public function removeAvatar()
    {
        $user = Auth::user();

        if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
            $path = str_replace('/storage/', '', $user->avatar);
            Storage::disk('public')->delete($path);
        }

        $user->update(['avatar' => null]);


        return back()->with('success', 'Profile picture removed.');
    }

    /**
     * Live username availability check — Instagram-style.
     * Returns JSON: { available: bool, reason: 'available'|'taken'|'invalid'|'reserved'|'too_short' }
     */
    public function checkUsername(Request $request)
    {
        $username = strtolower(trim((string) $request->input('username', '')));

        if (strlen($username) < 3) {
            return response()->json(['available' => false, 'reason' => 'too_short']);
        }

        if (strlen($username) > 30) {
            return response()->json(['available' => false, 'reason' => 'too_long']);
        }

        if (! preg_match('/^[a-z0-9_\.]+$/', $username)) {
            return response()->json(['available' => false, 'reason' => 'invalid']);
        }

        if (in_array($username, self::RESERVED_USERNAMES, true)) {
            return response()->json(['available' => false, 'reason' => 'reserved']);
        }

        $query = User::where('username', $username);
        if (Auth::check()) {
            $query->where('id', '!=', Auth::id());
        }

        $exists = $query->exists();

        return response()->json([
            'available' => ! $exists,
            'reason'    => $exists ? 'taken' : 'available',
        ]);
    }
}

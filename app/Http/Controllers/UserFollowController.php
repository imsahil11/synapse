<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserFollowController extends Controller
{
    // auth middleware applied in routes/web.php

    // toggles following a user — follow if not already following, unfollow if already following
    public function toggle(User $user)
    {
        abort_if($user->id === Auth::id(), 422);

        $me = Auth::user();

        if ($me->isFollowing($user)) {
            $me->following()->detach($user->id);
            $following = false;
        } else {
            $me->following()->attach($user->id);
            $following = true;

            // notify the person being followed
            Notification::notify($user, 'new_follower', [
                'message' => $me->name . ' started following you',
                'link'    => route('profile.show', $me->username ?? $me->id),
                'actor'   => $me->name,
            ]);
        }

        if (request()->wantsJson()) {
            return response()->json([
                'following'        => $following,
                'followers_count'  => $user->fresh()->followers()->count(),
            ]);
        }

        return back()->with('success', $following ? 'Following.' : 'Unfollowed.');
    }

    // shows a paginated list of all registered users with follow buttons
    public function people()
    {
        $me = Auth::user();

        $users = User::where('id', '!=', $me->id)
            ->orderByDesc('reputation')
            ->paginate(24);

        $followingIds = $me->following()->pluck('following_id')->toArray();

        return view('people.index', compact('users', 'followingIds'));
    }
}

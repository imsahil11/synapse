<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class NotificationController extends Controller
{
    // auth middleware applied in routes/web.php

    // shows the full notifications list page, or JSON for the notification panel
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->limit(request()->expectsJson() ? 25 : 9999)
            ->get();

        // mark all as read when the user opens notifications
        Auth::user()
            ->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        Cache::forget('notif.unread.'.Auth::id());

        if (request()->expectsJson()) {
            $icons = [
                'answer_posted'   => '💬',
                'answer_accepted' => '✅',
                'vote_received'   => '👍',
                'new_follower'    => '👤',
                'badge_earned'    => '🏅',
            ];
            return response()->json([
                'notifications' => $notifications->map(fn ($n) => [
                    'id'      => $n->id,
                    'icon'    => $icons[$n->type] ?? '🔔',
                    'message' => $n->data['message'] ?? 'New notification',
                    'link'    => $n->data['link'] ?? route('dashboard'),
                    'unread'  => is_null($n->read_at),
                    'time'    => $n->created_at->diffForHumans(),
                ]),
            ]);
        }

        $notifications = Auth::user()->notifications()->paginate(30);

        return view('notifications.index', compact('notifications'));
    }

    // marks a single notification as read and redirects to its link
    public function markRead(Notification $notification)
    {
        abort_unless($notification->notifiable_id === Auth::id(), 403);

        $notification->update(['read_at' => now()]);
        Cache::forget('notif.unread.'.$notification->notifiable_id);

        $link = $notification->data['link'] ?? route('dashboard');

        return redirect($link);
    }

    // returns unread count as JSON — called by the bell icon in the navbar via Alpine fetch
    // cached 60 s per user so the bell poll doesn't burn a DB query every minute
    public function unreadCount()
    {
        $count = Cache::remember('notif.unread.'.Auth::id(), 60, function () {
            return Auth::user()->unreadNotificationCount();
        });

        return response()->json(['count' => $count]);
    }
}

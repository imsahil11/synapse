<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class NotificationController extends Controller
{
    // auth middleware applied in routes/web.php

    // shows the full notifications list page
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->paginate(30);

        // mark all as read when the user opens the page
        Auth::user()
            ->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        Cache::forget('notif.unread.'.Auth::id());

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

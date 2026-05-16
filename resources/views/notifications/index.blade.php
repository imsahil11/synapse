<x-layouts.synapse title="Notifications — Synapse">

<div class="max-w-2xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold text-ink-900 dark:text-ink-100">Notifications</h1>
        @if($notifications->isNotEmpty())
        <span class="text-xs text-ink-400">All marked as read when you open this page</span>
        @endif
    </div>

    @if($notifications->isEmpty())
    <div class="card py-16 text-center">
        <div class="text-4xl mb-3">🔔</div>
        <p class="font-medium text-ink-700 dark:text-ink-300">You're all caught up</p>
        <p class="text-sm text-ink-400 mt-1">Notifications appear here when someone answers your question, comments on your content, or upvotes you.</p>
    </div>

    @else
    <div class="card divide-y divide-ink-100 dark:divide-ink-800">
        @foreach($notifications as $notification)
        @php
            $icons = [
                'answer_posted'  => '💬',
                'answer_accepted'=> '✅',
                'vote_received'  => '👍',
                'new_follower'   => '👤',
                'badge_earned'   => '🏅',
            ];
            $icon = $icons[$notification->type] ?? '🔔';
            $link = $notification->data['link'] ?? '#';
            $msg  = $notification->data['message'] ?? 'New notification';
        @endphp
        <a href="{{ route('notifications.read', $notification->id) }}"
           class="flex items-start gap-3 px-5 py-4 hover:bg-ink-50 dark:hover:bg-ink-800/50 transition-colors
                  {{ $notification->isUnread() ? 'bg-navy/3 dark:bg-navy/8' : '' }}">
            <span class="text-xl leading-none mt-0.5 shrink-0">{{ $icon }}</span>
            <div class="flex-1 min-w-0">
                <p class="text-sm text-ink-800 dark:text-ink-200 leading-snug">{{ $msg }}</p>
                <p class="text-xs text-ink-400 mt-0.5">{{ $notification->created_at->diffForHumans() }}</p>
            </div>
            @if($notification->isUnread())
            <span class="w-2 h-2 rounded-full bg-navy shrink-0 mt-1.5"></span>
            @endif
        </a>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
    @endif

</div>

</x-layouts.synapse>

<x-layouts.synapse title="People — Synapse">

<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold text-ink-900 dark:text-ink-100">People</h1>
        <p class="text-sm text-ink-400">{{ $users->total() }} members</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($users as $person)
        @php $isFollowing = in_array($person->id, $followingIds); @endphp
        <div class="card p-5 flex flex-col gap-3">
            <div class="flex items-center gap-3">
                @if($person->avatar)
                    <img src="{{ $person->avatar }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-navy/10 shrink-0" alt="{{ $person->name }}">
                @else
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-lg font-bold shrink-0 select-none">
                        {{ $person->avatar_initials }}
                    </div>
                @endif
                <div class="min-w-0">
                    <a href="{{ route('profile.show', $person->username ?? $person->id) }}" class="block font-semibold text-sm text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 truncate transition-colors">
                        {{ $person->name }}
                    </a>
                    <p class="text-xs text-ink-400">{{ '@' . $person->username }}</p>
                </div>
            </div>

            @if($person->bio)
            <p class="text-xs text-ink-500 dark:text-ink-400 line-clamp-2">{{ $person->bio }}</p>
            @endif

            <div class="flex items-center gap-3 text-xs text-ink-400">
                <span class="font-semibold text-navy">{{ number_format($person->reputation) }}</span> rep
                <span>·</span>
                <span>{{ $person->articles()->published()->count() }} articles</span>
                <span>·</span>
                <span>{{ $person->answers()->count() }} answers</span>
            </div>

            <form method="POST" action="{{ route('users.follow', $person->id) }}" class="mt-auto">
                @csrf
                <button type="submit"
                        class="w-full text-sm font-medium py-1.5 rounded-lg border transition-colors
                               {{ $isFollowing
                                  ? 'border-ink-200 dark:border-ink-700 text-ink-500 dark:text-ink-400 hover:border-rust hover:text-rust'
                                  : 'border-navy text-navy dark:text-sky-400 dark:border-sky-400 hover:bg-navy hover:text-white dark:hover:bg-sky-400 dark:hover:text-ink-950' }}">
                    {{ $isFollowing ? 'Following' : '+ Follow' }}
                </button>
            </form>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>

</div>

</x-layouts.synapse>

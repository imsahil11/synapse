<x-layouts.synapse title="Admin — Analytics — Synapse">

<div class="max-w-6xl mx-auto px-4 py-8">

    {{-- Admin nav --}}
    <div class="flex items-center gap-1 mb-8 border-b border-ink-200 dark:border-ink-800 pb-4">
        <span class="text-sm font-semibold text-ink-400 mr-3">Admin</span>
        @foreach([
            ['Analytics',  route('admin.index')],
            ['Users',      route('admin.users')],
            ['Content',    route('admin.content')],
            ['Subjects',   route('admin.subjects')],
            ['Tags',       route('admin.tags')],
        ] as [$label, $href])
        <a href="{{ $href }}"
           class="px-3 py-1.5 rounded-lg text-sm transition-colors
                  {{ request()->routeIs('admin.index') && $label === 'Analytics'
                     ? 'bg-navy/10 text-navy dark:bg-navy/20 dark:text-sky-400 font-medium'
                     : 'text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-800' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100 mb-6">Analytics Overview</h1>

    {{-- Top-level stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        @php
            $statCards = [
                ['Users',       $stats['users'],                         'from-navy to-teal'],
                ['Articles',    $stats['articles'],                      'from-teal to-emerald-400'],
                ['Questions',   $stats['questions'],                     'from-rust to-orange-400'],
                ['Documents',   $stats['documents'],                     'from-violet-500 to-purple-400'],
                ['Answered',    round($stats['questions'] > 0 ? ($stats['answered'] / $stats['questions'] * 100) : 0) . '%', 'from-amber-400 to-yellow-300'],
            ];
        @endphp
        @foreach($statCards as [$label, $value, $grad])
        <div class="card p-5">
            <p class="text-2xl font-bold bg-gradient-to-r {{ $grad }} bg-clip-text text-transparent">{{ $value }}</p>
            <p class="text-xs text-ink-500 mt-1">{{ $label }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Knowledge gaps — subjects with least content --}}
        <div class="card p-5">
            <h2 class="text-sm font-semibold text-ink-700 dark:text-ink-300 mb-4">Knowledge Gaps</h2>
            <p class="text-xs text-ink-400 mb-3">Subjects with least content — great areas to contribute</p>
            <div class="space-y-3">
                @foreach($gaps as $subject)
                @php $total = $subject->articles_count + $subject->questions_count; @endphp
                <div class="flex items-center gap-2">
                    <span class="text-base">{{ $subject->icon ?? '📚' }}</span>
                    <span class="text-sm text-ink-700 dark:text-ink-300 flex-1 truncate">{{ $subject->name }}</span>
                    <span class="text-xs font-semibold {{ $total === 0 ? 'text-rust' : 'text-ink-400' }}">
                        {{ $total }} items
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Top contributors --}}
        <div class="card p-5">
            <h2 class="text-sm font-semibold text-ink-700 dark:text-ink-300 mb-4">Top Contributors</h2>
            <div class="space-y-3">
                @foreach($topUsers as $i => $person)
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-ink-400 w-5 text-center">{{ $i + 1 }}</span>
                    @if($person->avatar)
                        <img src="{{ $person->avatar }}" class="w-8 h-8 rounded-full object-cover shrink-0" alt="">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-xs font-bold shrink-0 select-none">
                            {{ $person->avatar_initials }}
                        </div>
                    @endif
                    <a href="{{ route('profile.show', $person->username ?? $person->id) }}"
                       class="text-sm text-ink-700 dark:text-ink-300 flex-1 truncate hover:underline">
                        {{ $person->name }}
                    </a>
                    <span class="text-xs font-semibold text-teal">{{ number_format($person->reputation) }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Quick actions --}}
        <div class="card p-5">
            <h2 class="text-sm font-semibold text-ink-700 dark:text-ink-300 mb-4">Quick Actions</h2>
            <div class="space-y-2">
                <a href="{{ route('admin.users') }}" class="flex items-center gap-2 p-2.5 rounded-lg hover:bg-ink-50 dark:hover:bg-ink-800 text-sm text-ink-600 dark:text-ink-400 transition-colors">
                    <span>👤</span> Manage Users
                </a>
                <a href="{{ route('admin.content') }}" class="flex items-center gap-2 p-2.5 rounded-lg hover:bg-ink-50 dark:hover:bg-ink-800 text-sm text-ink-600 dark:text-ink-400 transition-colors">
                    <span>🗂️</span> Moderate Content
                </a>
                <a href="{{ route('admin.subjects') }}" class="flex items-center gap-2 p-2.5 rounded-lg hover:bg-ink-50 dark:hover:bg-ink-800 text-sm text-ink-600 dark:text-ink-400 transition-colors">
                    <span>📚</span> Manage Subjects
                </a>
                <a href="{{ route('admin.tags') }}" class="flex items-center gap-2 p-2.5 rounded-lg hover:bg-ink-50 dark:hover:bg-ink-800 text-sm text-ink-600 dark:text-ink-400 transition-colors">
                    <span>🏷️</span> Manage Tags
                </a>
            </div>
        </div>

    </div>

</div>

</x-layouts.synapse>

<x-layouts.synapse title="Admin — Users — Synapse">

<div class="max-w-6xl mx-auto px-4 py-8">

    {{-- Admin nav --}}
    <div class="flex items-center gap-1 mb-8 border-b border-ink-200 dark:border-ink-800 pb-4">
        <span class="text-sm font-semibold text-ink-400 mr-3">Admin</span>
        @foreach([
            ['Analytics',  route('admin.index'),    'admin.index'],
            ['Users',      route('admin.users'),    'admin.users'],
            ['Content',    route('admin.content'),  'admin.content'],
            ['Subjects',   route('admin.subjects'), 'admin.subjects'],
            ['Tags',       route('admin.tags'),     'admin.tags'],
        ] as [$label, $href, $routeName])
        <a href="{{ $href }}"
           class="px-3 py-1.5 rounded-lg text-sm transition-colors
                  {{ request()->routeIs($routeName)
                     ? 'bg-navy/10 text-navy dark:bg-navy/20 dark:text-sky-400 font-medium'
                     : 'text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-800' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Users</h1>
        <p class="text-sm text-ink-400">{{ $users->total() }} total</p>
    </div>

    {{-- Search/filter --}}
    <form method="GET" action="{{ route('admin.users') }}" class="flex gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search by name or email…"
               class="flex-1 h-9 px-3 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm text-ink-900 dark:text-ink-100 outline-none focus:border-navy/50">
        <select name="role" class="h-9 px-3 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm text-ink-700 dark:text-ink-300 outline-none">
            <option value="">All roles</option>
            <option value="admin"  {{ request('role') === 'admin'  ? 'selected' : '' }}>Admin</option>
            <option value="editor" {{ request('role') === 'editor' ? 'selected' : '' }}>Editor</option>
            <option value="viewer" {{ request('role') === 'viewer' ? 'selected' : '' }}>Viewer</option>
        </select>
        <button type="submit" class="btn-primary px-4 h-9 rounded-lg text-sm">Filter</button>
    </form>

    @if(session('success'))
    <div class="mb-4 px-4 py-2.5 rounded-lg bg-teal/10 text-teal text-sm">{{ session('success') }}</div>
    @endif

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-ink-50 dark:bg-ink-800 text-xs uppercase tracking-wider text-ink-400">
                <tr>
                    <th class="px-4 py-3 text-left">User</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Role</th>
                    <th class="px-4 py-3 text-right">Rep</th>
                    <th class="px-4 py-3 text-right">Joined</th>
                    <th class="px-4 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($users as $person)
                <tr class="hover:bg-ink-50/50 dark:hover:bg-ink-800/30 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            @if($person->avatar)
                                <img src="{{ $person->avatar }}" class="w-7 h-7 rounded-full object-cover" alt="">
                            @else
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-xs font-bold select-none">
                                    {{ $person->avatar_initials }}
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-ink-900 dark:text-ink-100">{{ $person->name }}</p>
                                <p class="text-xs text-ink-400">@{{ $person->username }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-ink-500 dark:text-ink-400">{{ $person->email }}</td>
                    <td class="px-4 py-3">
                        <span class="chip text-xs {{ $person->role === 'admin' ? 'bg-navy/10 text-navy' : ($person->role === 'editor' ? 'bg-teal/10 text-teal' : 'bg-ink-100 dark:bg-ink-700 text-ink-500') }}">
                            {{ $person->role ?? 'viewer' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right font-semibold text-teal">{{ number_format($person->reputation ?? 0) }}</td>
                    <td class="px-4 py-3 text-right text-ink-400">{{ $person->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('admin.users.role', $person->id) }}" class="inline-flex items-center gap-1">
                            @csrf @method('PATCH')
                            <select name="role" class="text-xs h-7 px-1.5 rounded border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-ink-700 dark:text-ink-300 outline-none">
                                <option value="viewer" {{ ($person->role ?? 'viewer') === 'viewer' ? 'selected' : '' }}>viewer</option>
                                <option value="editor" {{ $person->role === 'editor' ? 'selected' : '' }}>editor</option>
                                <option value="admin"  {{ $person->role === 'admin'  ? 'selected' : '' }}>admin</option>
                            </select>
                            <button type="submit" class="text-xs text-navy hover:underline font-medium px-1">Save</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->withQueryString()->links() }}</div>

</div>

</x-layouts.synapse>

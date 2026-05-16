<x-layouts.synapse title="Admin — Tags — Synapse">

<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex items-center gap-1 mb-8 border-b border-ink-200 dark:border-ink-800 pb-4">
        <span class="text-sm font-semibold text-ink-400 mr-3">Admin</span>
        @foreach([
            ['Analytics', route('admin.index'),    'admin.index'],
            ['Users',     route('admin.users'),    'admin.users'],
            ['Content',   route('admin.content'),  'admin.content'],
            ['Subjects',  route('admin.subjects'), 'admin.subjects'],
            ['Tags',      route('admin.tags'),     'admin.tags'],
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
        <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Tags</h1>
        <p class="text-sm text-ink-400">Tags are auto-created when content is posted. Delete unused ones here.</p>
    </div>

    @if(session('success'))
    <div class="mb-4 px-4 py-2.5 rounded-lg bg-teal/10 text-teal text-sm">{{ session('success') }}</div>
    @endif

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-ink-50 dark:bg-ink-800 text-xs uppercase tracking-wider text-ink-400">
                <tr>
                    <th class="px-4 py-3 text-left">Tag</th>
                    <th class="px-4 py-3 text-right">Articles</th>
                    <th class="px-4 py-3 text-right">Questions</th>
                    <th class="px-4 py-3 text-right">Docs</th>
                    <th class="px-4 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($tags as $tag)
                <tr class="hover:bg-ink-50/50 dark:hover:bg-ink-800/30 transition-colors">
                    <td class="px-4 py-3">
                        <span class="chip text-xs">{{ $tag->name }}</span>
                        <span class="text-xs text-ink-400 ml-1">{{ $tag->slug }}</span>
                    </td>
                    <td class="px-4 py-3 text-right text-ink-500">{{ $tag->articles_count }}</td>
                    <td class="px-4 py-3 text-right text-ink-500">{{ $tag->questions_count }}</td>
                    <td class="px-4 py-3 text-right text-ink-500">{{ $tag->documents_count }}</td>
                    <td class="px-4 py-3 text-center">
                        @php $total = $tag->articles_count + $tag->questions_count + $tag->documents_count; @endphp
                        <form method="POST" action="{{ route('admin.tags.delete', $tag->id) }}"
                              onsubmit="return confirm('Delete tag \'{{ $tag->name }}\'? It will be removed from all content.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rust hover:underline {{ $total > 0 ? 'opacity-50' : '' }}">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tags->links() }}</div>

</div>

</x-layouts.synapse>

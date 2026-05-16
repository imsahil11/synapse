<x-layouts.synapse title="Admin — Content — Synapse">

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

    <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100 mb-6">Content Moderation</h1>

    {{-- Type filter tabs --}}
    <div class="flex gap-1 mb-6 border-b border-ink-200 dark:border-ink-800">
        @foreach(['articles', 'questions', 'documents'] as $t)
        <a href="{{ route('admin.content', ['type' => $t]) }}"
           class="px-4 py-2.5 text-sm transition-colors
                  {{ $type === $t
                     ? 'border-b-2 border-navy text-navy dark:text-sky-400 font-medium'
                     : 'text-ink-500 hover:text-ink-800 dark:hover:text-ink-200' }}">
            {{ ucfirst($t) }}
        </a>
        @endforeach
    </div>

    @if(session('success'))
    <div class="mb-4 px-4 py-2.5 rounded-lg bg-teal/10 text-teal text-sm">{{ session('success') }}</div>
    @endif

    @php
        $items = $type === 'articles' ? $articles : ($type === 'questions' ? $questions : $documents);
    @endphp

    <div class="card divide-y divide-ink-100 dark:divide-ink-800">
        @forelse($items as $item)
        <div class="flex items-start justify-between gap-4 p-4">
            <div class="min-w-0 flex-1">
                <p class="font-medium text-ink-900 dark:text-ink-100 truncate">{{ $item->title }}</p>
                <div class="flex items-center gap-2 text-xs text-ink-400 mt-0.5">
                    <span>{{ $item->user->name ?? 'Unknown' }}</span>
                    <span>·</span>
                    <span>{{ $item->created_at->format('d M Y') }}</span>
                    @if($type === 'articles')
                        <span>·</span>
                        <span class="chip text-[10px] {{ $item->status === 'published' ? 'bg-teal/10 text-teal' : 'bg-amber-100 text-amber-700' }}">{{ $item->status }}</span>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @if($type === 'articles')
                    <a href="{{ route('articles.show', $item->slug) }}" target="_blank" class="text-xs text-navy hover:underline">View</a>
                @elseif($type === 'questions')
                    <a href="{{ route('questions.show', $item->id) }}" target="_blank" class="text-xs text-navy hover:underline">View</a>
                @else
                    <a href="{{ route('documents.show', $item->id) }}" target="_blank" class="text-xs text-navy hover:underline">View</a>
                @endif
                <form method="POST" action="{{ route('admin.content.delete') }}" onsubmit="return confirm('Delete this permanently?')">
                    @csrf @method('DELETE')
                    <input type="hidden" name="type" value="{{ rtrim($type, 's') }}">
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <button type="submit" class="text-xs text-rust hover:underline font-medium">Delete</button>
                </form>
            </div>
        </div>
        @empty
        <div class="py-10 text-center text-ink-400 text-sm">No {{ $type }} found.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $items->links() }}</div>

</div>

</x-layouts.synapse>

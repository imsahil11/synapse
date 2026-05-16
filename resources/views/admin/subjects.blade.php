<x-layouts.synapse title="Admin — Subjects — Synapse">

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
        <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Subjects</h1>
    </div>

    @if(session('success'))
    <div class="mb-4 px-4 py-2.5 rounded-lg bg-teal/10 text-teal text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Create new subject --}}
        <div class="card p-5 h-fit">
            <h2 class="text-sm font-semibold text-ink-700 dark:text-ink-300 mb-4">Add Subject</h2>
            <form method="POST" action="{{ route('admin.subjects.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs text-ink-500 mb-1">Name *</label>
                    <input type="text" name="name" required class="w-full h-9 px-3 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm text-ink-900 dark:text-ink-100 outline-none focus:border-navy/50">
                </div>
                <div>
                    <label class="block text-xs text-ink-500 mb-1">Code * (e.g. DSA, WEB)</label>
                    <input type="text" name="code" required class="w-full h-9 px-3 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm text-ink-900 dark:text-ink-100 outline-none focus:border-navy/50" placeholder="DSA">
                </div>
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-xs text-ink-500 mb-1">Icon (emoji)</label>
                        <input type="text" name="icon" maxlength="4" class="w-full h-9 px-3 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm outline-none" placeholder="📚">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs text-ink-500 mb-1">Color</label>
                        <input type="text" name="color" class="w-full h-9 px-3 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm outline-none" placeholder="navy">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-ink-500 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm text-ink-900 dark:text-ink-100 outline-none focus:border-navy/50 resize-none"></textarea>
                </div>
                <button type="submit" class="w-full btn-primary py-2 text-sm rounded-lg">Create Subject</button>
            </form>
        </div>

        {{-- Subject list --}}
        <div class="lg:col-span-2 card divide-y divide-ink-100 dark:divide-ink-800">
            @foreach($subjects as $subject)
            <div class="p-4" x-data="{ editing: false }">
                <div class="flex items-center justify-between gap-3" x-show="!editing">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-2xl leading-none">{{ $subject->icon ?? '📚' }}</span>
                        <div class="min-w-0">
                            <p class="font-medium text-ink-900 dark:text-ink-100">{{ $subject->name }}</p>
                            <p class="text-xs text-ink-400">{{ $subject->code }} · {{ $subject->articles_count }} articles · {{ $subject->questions_count }} questions</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button @click="editing = true" class="text-xs text-navy hover:underline">Edit</button>
                        <form method="POST" action="{{ route('admin.subjects.delete', $subject->id) }}" onsubmit="return confirm('Delete this subject?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rust hover:underline">Delete</button>
                        </form>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.subjects.update', $subject->id) }}" x-show="editing" x-cloak class="space-y-2">
                    @csrf @method('PATCH')
                    <div class="flex gap-2">
                        <input type="text" name="name" value="{{ $subject->name }}" required class="flex-1 h-8 px-2 rounded border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm outline-none">
                        <input type="text" name="icon" value="{{ $subject->icon }}" maxlength="4" class="w-14 h-8 px-2 rounded border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm outline-none">
                        <input type="text" name="color" value="{{ $subject->color }}" class="w-20 h-8 px-2 rounded border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 text-sm outline-none">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="text-xs btn-primary px-3 py-1.5 rounded">Save</button>
                        <button type="button" @click="editing = false" class="text-xs text-ink-500 hover:text-ink-700 px-2">Cancel</button>
                    </div>
                </form>
            </div>
            @endforeach
        </div>

    </div>

</div>

</x-layouts.synapse>

<x-layouts.synapse title="Bookmarks — Synapse">

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-semibold text-ink-900 dark:text-ink-100">Saved Items</h1>
            @php
                $total = $bookmarks->flatten()->count();
            @endphp
            <p class="text-xs text-ink-400 mt-0.5">{{ $total }} {{ Str::plural('item', $total) }} saved</p>
        </div>
    </div>

    @php
        $articleBookmarks  = $bookmarks->get('Article',  collect());
        $questionBookmarks = $bookmarks->get('Question', collect());
        $documentBookmarks = $bookmarks->get('Document', collect());
    @endphp

    @if($total === 0)
    <div class="card py-16 text-center">
        <div class="text-5xl mb-4">🔖</div>
        <p class="font-semibold text-ink-700 dark:text-ink-300 mb-1">Nothing saved yet</p>
        <p class="text-sm text-ink-400">Bookmark articles, questions and documents to find them here quickly.</p>
        <div class="flex items-center justify-center gap-3 mt-5">
            <a href="{{ route('articles.index') }}" class="btn-primary px-4 py-2 text-sm">Browse Articles</a>
            <a href="{{ route('questions.index') }}" class="btn btn-outline px-4 py-2 text-sm">Browse Q&amp;A</a>
        </div>
    </div>

    @else
    <div class="space-y-8">

        {{-- ── Articles ──────────────────────────────────────────────── --}}
        @if($articleBookmarks->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>📝</span> Articles <span class="ml-1 text-ink-300">({{ $articleBookmarks->count() }})</span>
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($articleBookmarks as $bookmark)
                @php $item = $bookmark->bookmarkable; @endphp
                <div class="flex items-start justify-between gap-4 p-4 group"
                     x-data="{ removing: false }"
                     x-show="!removing"
                     x-transition:leave="transition duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('articles.show', $item->slug) }}"
                           class="block font-medium text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 mb-0.5 transition-colors leading-snug">
                            {{ $item->title }}
                        </a>
                        @if($item->excerpt)
                        <p class="text-xs text-ink-500 dark:text-ink-400 line-clamp-1 mt-0.5">{{ $item->excerpt }}</p>
                        @endif
                        <div class="flex items-center gap-2 mt-1.5 text-xs text-ink-400">
                            @if($item->user)
                            <span>{{ $item->user->name }}</span>
                            <span>·</span>
                            @endif
                            @if($item->subject)
                            <span class="chip text-[10px]">{{ $item->subject->icon }} {{ $item->subject->code }}</span>
                            <span>·</span>
                            @endif
                            <span>Saved {{ $bookmark->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <button
                        @click="
                            removing = true;
                            fetch('{{ route('bookmarks.toggle') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ bookmarkable_type: 'article', bookmarkable_id: {{ $item->id }} })
                            }).catch(() => removing = false);
                        "
                        class="shrink-0 text-xs text-ink-300 hover:text-rust transition-colors opacity-0 group-hover:opacity-100 px-2 py-1 rounded hover:bg-rust/5"
                        title="Remove bookmark">
                        Remove
                    </button>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ── Questions ─────────────────────────────────────────────── --}}
        @if($questionBookmarks->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>❓</span> Questions <span class="ml-1 text-ink-300">({{ $questionBookmarks->count() }})</span>
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($questionBookmarks as $bookmark)
                @php $item = $bookmark->bookmarkable; @endphp
                <div class="flex items-start justify-between gap-4 p-4 group"
                     x-data="{ removing: false }"
                     x-show="!removing"
                     x-transition:leave="transition duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('questions.show', $item->id) }}"
                           class="block font-medium text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 mb-0.5 transition-colors leading-snug">
                            {{ $item->title }}
                        </a>
                        <div class="flex items-center gap-2 mt-1.5 text-xs text-ink-400">
                            @if($item->user)
                            <span>{{ $item->user->name }}</span>
                            <span>·</span>
                            @endif
                            @if($item->is_answered)
                            <span class="text-teal font-medium">✓ Answered</span>
                            <span>·</span>
                            @endif
                            @if($item->subject)
                            <span class="chip text-[10px]">{{ $item->subject->icon }} {{ $item->subject->code }}</span>
                            <span>·</span>
                            @endif
                            <span>Saved {{ $bookmark->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <button
                        @click="
                            removing = true;
                            fetch('{{ route('bookmarks.toggle') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ bookmarkable_type: 'question', bookmarkable_id: {{ $item->id }} })
                            }).catch(() => removing = false);
                        "
                        class="shrink-0 text-xs text-ink-300 hover:text-rust transition-colors opacity-0 group-hover:opacity-100 px-2 py-1 rounded hover:bg-rust/5"
                        title="Remove bookmark">
                        Remove
                    </button>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ── Documents ─────────────────────────────────────────────── --}}
        @if($documentBookmarks->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>📄</span> Documents <span class="ml-1 text-ink-300">({{ $documentBookmarks->count() }})</span>
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($documentBookmarks as $bookmark)
                @php
                    $item = $bookmark->bookmarkable;
                    $fileIcons = ['pdf'=>['📄','bg-red-100 dark:bg-red-900/30'],'pptx'=>['📊','bg-orange-100 dark:bg-orange-900/30'],'ppt'=>['📊','bg-orange-100 dark:bg-orange-900/30'],'docx'=>['📝','bg-blue-100 dark:bg-blue-900/30'],'doc'=>['📝','bg-blue-100 dark:bg-blue-900/30'],'xlsx'=>['📈','bg-green-100 dark:bg-green-900/30'],'xls'=>['📈','bg-green-100 dark:bg-green-900/30']];
                    [$fi, $fb] = $fileIcons[$item->file_type] ?? ['📁','bg-ink-100 dark:bg-ink-800'];
                @endphp
                <div class="flex items-start justify-between gap-4 p-4 group"
                     x-data="{ removing: false }"
                     x-show="!removing"
                     x-transition:leave="transition duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="w-9 h-9 rounded-lg {{ $fb }} flex items-center justify-center text-lg shrink-0">{{ $fi }}</div>
                        <div class="min-w-0">
                            <a href="{{ route('documents.show', $item->id) }}"
                               class="block font-medium text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 mb-0.5 transition-colors leading-snug truncate">
                                {{ $item->title }}
                            </a>
                            <div class="flex items-center gap-2 text-xs text-ink-400">
                                <span class="uppercase font-semibold">{{ $item->file_type }}</span>
                                <span>·</span>
                                <span>{{ $item->file_size_human }}</span>
                                @if($item->subject)
                                <span>·</span>
                                <span class="chip text-[10px]">{{ $item->subject->icon }} {{ $item->subject->code }}</span>
                                @endif
                                <span>·</span>
                                <span>Saved {{ $bookmark->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    <button
                        @click="
                            removing = true;
                            fetch('{{ route('bookmarks.toggle') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ bookmarkable_type: 'document', bookmarkable_id: {{ $item->id }} })
                            }).catch(() => removing = false);
                        "
                        class="shrink-0 text-xs text-ink-300 hover:text-rust transition-colors opacity-0 group-hover:opacity-100 px-2 py-1 rounded hover:bg-rust/5"
                        title="Remove bookmark">
                        Remove
                    </button>
                </div>
                @endforeach
            </div>
        </section>
        @endif

    </div>
    @endif

</div>

</x-layouts.synapse>

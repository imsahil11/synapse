<x-layouts.synapse title="Bookmarks — Synapse">

<div class="max-w-3xl mx-auto px-4 py-8">

    <h1 class="text-xl font-semibold text-ink-900 dark:text-ink-100 mb-6">Saved Items</h1>

    @php
        $total = $bookmarks->flatten()->count();
        $articleBookmarks  = $bookmarks->get('Article',  collect());
        $questionBookmarks = $bookmarks->get('Question', collect());
        $documentBookmarks = $bookmarks->get('Document', collect());
    @endphp

    @if($total === 0)
    <div class="card py-16 text-center">
        <div class="text-4xl mb-3">🔖</div>
        <p class="font-medium text-ink-700 dark:text-ink-300">Nothing saved yet</p>
        <p class="text-sm text-ink-400 mt-1">Bookmark articles, questions, and documents to find them here.</p>
        <a href="{{ route('articles.index') }}" class="mt-4 inline-block btn-primary px-4 py-2 text-sm">Browse Articles</a>
    </div>

    @else
    <div class="space-y-8">

        @if($articleBookmarks->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>📝</span> Articles ({{ $articleBookmarks->count() }})
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($articleBookmarks as $bookmark)
                @php $item = $bookmark->bookmarkable; @endphp
                @if($item)
                <div class="flex items-start justify-between gap-4 p-4">
                    <div class="min-w-0">
                        <a href="{{ route('articles.show', $item->slug) }}" class="block font-medium text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 mb-0.5 transition-colors">
                            {{ $item->title }}
                        </a>
                        <p class="text-xs text-ink-400">{{ $item->user->name ?? '' }} · {{ $bookmark->created_at->diffForHumans() }}</p>
                    </div>
                    <form method="POST" action="{{ route('bookmarks.toggle') }}" class="shrink-0">
                        @csrf
                        <input type="hidden" name="bookmarkable_type" value="article">
                        <input type="hidden" name="bookmarkable_id" value="{{ $item->id }}">
                        <button type="submit" class="text-xs text-rust hover:underline">Remove</button>
                    </form>
                </div>
                @endif
                @endforeach
            </div>
        </section>
        @endif

        @if($questionBookmarks->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>❓</span> Questions ({{ $questionBookmarks->count() }})
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($questionBookmarks as $bookmark)
                @php $item = $bookmark->bookmarkable; @endphp
                @if($item)
                <div class="flex items-start justify-between gap-4 p-4">
                    <div class="min-w-0">
                        <a href="{{ route('questions.show', $item->id) }}" class="block font-medium text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 mb-0.5 transition-colors">
                            {{ $item->title }}
                        </a>
                        <p class="text-xs text-ink-400">{{ $item->user->name ?? '' }} · {{ $bookmark->created_at->diffForHumans() }}</p>
                    </div>
                    <form method="POST" action="{{ route('bookmarks.toggle') }}" class="shrink-0">
                        @csrf
                        <input type="hidden" name="bookmarkable_type" value="question">
                        <input type="hidden" name="bookmarkable_id" value="{{ $item->id }}">
                        <button type="submit" class="text-xs text-rust hover:underline">Remove</button>
                    </form>
                </div>
                @endif
                @endforeach
            </div>
        </section>
        @endif

        @if($documentBookmarks->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>📄</span> Documents ({{ $documentBookmarks->count() }})
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($documentBookmarks as $bookmark)
                @php $item = $bookmark->bookmarkable; @endphp
                @if($item)
                <div class="flex items-start justify-between gap-4 p-4">
                    <div class="min-w-0">
                        <a href="{{ route('documents.show', $item->id) }}" class="block font-medium text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 mb-0.5 transition-colors">
                            {{ $item->title }}
                        </a>
                        <p class="text-xs text-ink-400">{{ strtoupper($item->file_type) }} · {{ $bookmark->created_at->diffForHumans() }}</p>
                    </div>
                    <form method="POST" action="{{ route('bookmarks.toggle') }}" class="shrink-0">
                        @csrf
                        <input type="hidden" name="bookmarkable_type" value="document">
                        <input type="hidden" name="bookmarkable_id" value="{{ $item->id }}">
                        <button type="submit" class="text-xs text-rust hover:underline">Remove</button>
                    </form>
                </div>
                @endif
                @endforeach
            </div>
        </section>
        @endif

    </div>
    @endif

</div>

</x-layouts.synapse>

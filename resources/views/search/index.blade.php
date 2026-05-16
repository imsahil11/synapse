<x-layouts.synapse :title="isset($q) && $q ? 'Search: ' . $q . ' — Synapse' : 'Search — Synapse'">

<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- Search box --}}
    <form action="{{ route('search') }}" method="GET" class="mb-8">
        <div class="flex gap-3">
            <div class="flex-1 flex items-center gap-3 h-12 px-4 rounded-xl border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 focus-within:border-navy/50 transition-colors">
                <svg viewBox="0 0 24 24" width="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-ink-400 shrink-0"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search articles, questions, documents, people, tags…"
                       class="flex-1 bg-transparent text-sm text-ink-900 dark:text-ink-100 placeholder-ink-400 outline-none"
                       autofocus>
            </div>
            <button type="submit" class="btn-primary px-6 h-12 rounded-xl text-sm font-medium">Search</button>
        </div>
    </form>

    @if(!isset($results))
    {{-- Initial state before any search --}}
    <div class="text-center py-16 text-ink-400">
        <div class="text-4xl mb-3">🔍</div>
        <p class="text-sm">Type something to search across all content</p>
    </div>

    @elseif($results['total'] === 0)
    <div class="text-center py-16">
        <div class="text-4xl mb-3">😶</div>
        <p class="font-medium text-ink-700 dark:text-ink-300">No results for "{{ $q }}"</p>
        <p class="text-sm text-ink-400 mt-1">Try different keywords or check for typos</p>
    </div>

    @else
    <p class="text-sm text-ink-500 mb-6">{{ $results['total'] }} results for "<span class="font-medium text-ink-800 dark:text-ink-200">{{ $q }}</span>"</p>

    <div class="space-y-8">

        {{-- Articles --}}
        @if($results['articles']->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>📝</span> Articles ({{ $results['articles']->count() }})
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['articles'] as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="flex gap-4 p-4 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-medium text-ink-900 dark:text-ink-100 mb-0.5 hover:text-navy dark:hover:text-sky-400">{{ $article->title }}</h3>
                        @if($article->excerpt)
                            <p class="text-sm text-ink-500 line-clamp-1">{{ $article->excerpt }}</p>
                        @endif
                        <div class="flex items-center gap-2 text-xs text-ink-400 mt-1">
                            <span>{{ $article->user->name }}</span>
                            <span>·</span>
                            <span>{{ $article->vote_count }} votes</span>
                            <span>·</span>
                            <span>{{ number_format($article->views) }} views</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Questions --}}
        @if($results['questions']->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>❓</span> Questions ({{ $results['questions']->count() }})
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['questions'] as $question)
                <a href="{{ route('questions.show', $question->id) }}" class="flex gap-4 p-4 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-medium text-ink-900 dark:text-ink-100 mb-0.5 hover:text-navy dark:hover:text-sky-400">{{ $question->title }}</h3>
                        <div class="flex items-center gap-2 text-xs text-ink-400 mt-1">
                            <span>{{ $question->user->name }}</span>
                            <span>·</span>
                            <span>{{ $question->vote_count }} votes</span>
                            <span>·</span>
                            <span>{{ $question->answers_count }} answers</span>
                            @if($question->is_answered)
                                <span class="chip bg-teal/10 text-teal text-[10px]">Answered</span>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Documents --}}
        @if($results['documents']->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>📄</span> Documents ({{ $results['documents']->count() }})
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['documents'] as $doc)
                <a href="{{ route('documents.show', $doc->id) }}" class="flex gap-4 p-4 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-medium text-ink-900 dark:text-ink-100 mb-0.5">{{ $doc->title }}</h3>
                        @if($doc->description)
                            <p class="text-sm text-ink-500 line-clamp-1">{{ $doc->description }}</p>
                        @endif
                        <div class="flex items-center gap-2 text-xs text-ink-400 mt-1">
                            <span>{{ strtoupper($doc->file_type) }}</span>
                            <span>·</span>
                            <span>{{ $doc->user->name }}</span>
                            <span>·</span>
                            <span>{{ number_format($doc->downloads) }} downloads</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- People --}}
        @if($results['users']->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>👤</span> People ({{ $results['users']->count() }})
            </h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['users'] as $person)
                <a href="{{ route('profile.show', $person->username ?? $person->id) }}" class="flex items-center gap-3 p-4 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                    @if($person->avatar)
                        <img src="{{ $person->avatar }}" class="w-10 h-10 rounded-full object-cover shrink-0" alt="">
                    @else
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-sm font-bold shrink-0 select-none">
                            {{ $person->avatar_initials }}
                        </div>
                    @endif
                    <div>
                        <p class="font-medium text-ink-900 dark:text-ink-100 text-sm">{{ $person->name }}</p>
                        <p class="text-xs text-ink-400">@{{ $person->username }} · {{ number_format($person->reputation) }} rep</p>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Tags --}}
        @if($results['tags']->isNotEmpty())
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3 flex items-center gap-2">
                <span>🏷️</span> Tags ({{ $results['tags']->count() }})
            </h2>
            <div class="flex flex-wrap gap-2">
                @foreach($results['tags'] as $tag)
                <a href="{{ route('articles.index', ['search' => $tag->name]) }}"
                   class="chip hover:bg-navy/10 hover:text-navy dark:hover:text-sky-400 transition-colors text-sm px-3 py-1.5">
                    {{ $tag->name }}
                </a>
                @endforeach
            </div>
        </section>
        @endif

    </div>
    @endif

</div>

</x-layouts.synapse>

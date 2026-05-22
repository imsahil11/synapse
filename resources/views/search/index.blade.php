<x-layouts.synapse :title="isset($q) && $q ? 'Search: ' . $q . ' — Synapse' : 'Search — Synapse'">

<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- Page header --}}
    @if(!isset($results) || !$q)
    <div class="text-center py-20 text-ink-400">
        <svg class="mx-auto mb-4 text-ink-300" viewBox="0 0 24 24" width="40" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <p class="text-[15px] font-medium text-ink-500">Use the search bar above to find articles, questions, docs and people</p>
    </div>

    @elseif($results['total'] === 0)
    <div class="text-center py-20">
        <p class="text-[17px] font-semibold text-ink-800 dark:text-ink-200 mb-1">No results for "{{ $q }}"</p>
        <p class="text-[13px] text-ink-400">Try different keywords or check for typos</p>
    </div>

    @else
    <div class="mb-6">
        <h1 class="text-[22px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-tight">Results for "{{ $q }}"</h1>
        <p class="text-[13px] text-ink-500 mt-0.5">{{ $results['total'] }} {{ Str::plural('result', $results['total']) }}</p>
    </div>

    <div class="space-y-8">

        {{-- Articles --}}
        @if($results['articles']->isNotEmpty())
        <section>
            <h2 class="text-[11px] font-medium uppercase tracking-[0.08em] text-ink-500 mb-3">Articles · {{ $results['articles']->count() }}</h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['articles'] as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="flex gap-4 p-4 hover:bg-ink-50 dark:hover:bg-ink-800/40 transition-colors group">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-[14px] font-semibold text-ink-900 dark:text-ink-100 mb-0.5 group-hover:text-navy dark:group-hover:text-sky-400 transition-colors line-clamp-1">{{ $article->title }}</h3>
                        @if($article->excerpt)
                            <p class="text-[12.5px] text-ink-500 line-clamp-1 mb-1">{{ $article->excerpt }}</p>
                        @endif
                        <div class="flex items-center gap-2 text-[11.5px] text-ink-400 tabular-nums">
                            <span>{{ $article->user->name }}</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ $article->vote_count }} votes</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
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
            <h2 class="text-[11px] font-medium uppercase tracking-[0.08em] text-ink-500 mb-3">Questions · {{ $results['questions']->count() }}</h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['questions'] as $question)
                <a href="{{ route('questions.show', $question->id) }}" class="flex gap-4 p-4 hover:bg-ink-50 dark:hover:bg-ink-800/40 transition-colors group">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-[14px] font-semibold text-ink-900 dark:text-ink-100 mb-0.5 group-hover:text-navy dark:group-hover:text-sky-400 transition-colors line-clamp-1">{{ $question->title }}</h3>
                        <div class="flex items-center gap-2 text-[11.5px] text-ink-400 tabular-nums">
                            <span>{{ $question->user->name }}</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ $question->vote_count }} votes</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ $question->answers_count }} {{ Str::plural('answer', $question->answers_count) }}</span>
                            @if($question->is_answered)
                                <span class="inline-flex items-center px-1.5 h-4 rounded-full text-[10px] font-semibold bg-teal/10 text-teal">Answered</span>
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
            <h2 class="text-[11px] font-medium uppercase tracking-[0.08em] text-ink-500 mb-3">Documents · {{ $results['documents']->count() }}</h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['documents'] as $doc)
                <a href="{{ route('documents.show', $doc->id) }}" class="flex gap-4 p-4 hover:bg-ink-50 dark:hover:bg-ink-800/40 transition-colors group">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-[14px] font-semibold text-ink-900 dark:text-ink-100 mb-0.5 group-hover:text-navy dark:group-hover:text-sky-400 transition-colors line-clamp-1">{{ $doc->title }}</h3>
                        @if($doc->description)
                            <p class="text-[12.5px] text-ink-500 line-clamp-1 mb-1">{{ $doc->description }}</p>
                        @endif
                        <div class="flex items-center gap-2 text-[11.5px] text-ink-400 tabular-nums">
                            <span class="uppercase text-[10.5px] font-semibold">{{ $doc->file_type }}</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ $doc->user->name }}</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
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
            <h2 class="text-[11px] font-medium uppercase tracking-[0.08em] text-ink-500 mb-3">People · {{ $results['users']->count() }}</h2>
            <div class="card divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($results['users'] as $person)
                <a href="{{ route('profile.show', $person->username ?? $person->id) }}" class="flex items-center gap-3 p-4 hover:bg-ink-50 dark:hover:bg-ink-800/40 transition-colors">
                    @if($person->avatar)
                        <img src="{{ $person->avatar }}" class="w-9 h-9 rounded-full object-cover shrink-0" alt="">
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-sm font-semibold shrink-0 select-none">
                            {{ $person->avatar_initials }}
                        </div>
                    @endif
                    <div>
                        <p class="text-[13.5px] font-semibold text-ink-900 dark:text-ink-100">{{ $person->name }}</p>
                        <p class="text-[11.5px] text-ink-400">{{ '@'.$person->username }} · {{ number_format($person->reputation) }} rep</p>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Tags --}}
        @if($results['tags']->isNotEmpty())
        <section>
            <h2 class="text-[11px] font-medium uppercase tracking-[0.08em] text-ink-500 mb-3">Tags · {{ $results['tags']->count() }}</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($results['tags'] as $tag)
                <a href="{{ route('articles.index', ['search' => $tag->name]) }}"
                   class="chip hover:border-ink-400 dark:hover:border-ink-600 transition-colors">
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

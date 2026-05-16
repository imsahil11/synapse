<x-layouts.synapse title="Home — Synapse">

<div class="max-w-[1400px] mx-auto px-4 py-6 grid grid-cols-1 xl:grid-cols-12 gap-6">

    {{-- Left rail (xl: 3 cols) --}}
    <aside class="hidden xl:block xl:col-span-3 space-y-4">

        {{-- User mini-card with stats --}}
        <div class="card p-4">
            <div class="flex items-center gap-3">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-navy/20" alt="{{ $user->name }}">
                @else
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-lg font-semibold select-none">
                        {{ $user->avatar_initials }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="font-semibold text-sm text-ink-900 dark:text-ink-100 truncate">{{ $user->name }}</p>
                    <p class="text-xs text-ink-500 dark:text-ink-400">@{{ $user->username ?? 'user' }}</p>
                </div>
            </div>

            {{-- Reputation / articles / answers counts --}}
            <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                <div class="bg-ink-50 dark:bg-ink-800 rounded-lg p-2">
                    <p class="text-sm font-bold text-navy">{{ number_format($user->reputation ?? 0) }}</p>
                    <p class="text-[10px] text-ink-500">Rep</p>
                </div>
                <div class="bg-ink-50 dark:bg-ink-800 rounded-lg p-2">
                    <p class="text-sm font-bold text-teal">{{ $user->articles()->count() }}</p>
                    <p class="text-[10px] text-ink-500">Articles</p>
                </div>
                <div class="bg-ink-50 dark:bg-ink-800 rounded-lg p-2">
                    <p class="text-sm font-bold text-rust">{{ $user->answers()->count() }}</p>
                    <p class="text-[10px] text-ink-500">Answers</p>
                </div>
            </div>

            <a href="{{ route('profile.show', $user->username ?? $user->id) }}"
               class="mt-3 block btn btn-outline text-xs text-center w-full">
                View profile
            </a>
        </div>

        {{-- Main navigation --}}
        <div class="card overflow-hidden">
            <div class="px-4 py-3 border-b border-ink-100 dark:border-ink-800">
                <p class="text-xs font-semibold uppercase tracking-widest text-ink-400">Explore</p>
            </div>
            <nav class="py-1.5">
                @php
                    $navItems = [
                        ['icon' => 'home',     'label' => 'Home',       'href' => route('dashboard')],
                        ['icon' => 'article',  'label' => 'Articles',   'href' => route('articles.index')],
                        ['icon' => 'question', 'label' => 'Q&A',        'href' => route('questions.index')],
                        ['icon' => 'document', 'label' => 'Documents',  'href' => route('documents.index')],
                        ['icon' => 'bookmark', 'label' => 'Bookmarks',  'href' => '/bookmarks'],
                        ['icon' => 'people',   'label' => 'People',     'href' => '/people'],
                    ];
                    $currentPath = '/' . request()->path();
                @endphp
                @foreach($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="flex items-center gap-3 px-4 py-2 text-sm transition-colors
                          {{ $currentPath === '/home' && $item['label'] === 'Home'
                             ? 'bg-navy/5 dark:bg-navy/15 text-navy dark:text-sky-400 font-medium'
                             : 'text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800' }}">
                    @if($item['icon'] === 'home')
                        <svg viewBox="0 0 20 20" width="16" fill="currentColor" class="shrink-0 opacity-70"><path d="M10.707 2.293a1 1 0 0 0-1.414 0l-7 7A1 1 0 0 0 3 11h1v7a1 1 0 0 0 1 1h4v-4h2v4h4a1 1 0 0 0 1-1v-7h1a1 1 0 0 0 .707-1.707l-7-7z"/></svg>
                    @elseif($item['icon'] === 'article')
                        <svg viewBox="0 0 20 20" width="16" fill="currentColor" class="shrink-0 opacity-70"><path fill-rule="evenodd" d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4zm2 6a1 1 0 0 1 1-1h6a1 1 0 1 1 0 2H7a1 1 0 0 1-1-1zm1 3a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2H7z" clip-rule="evenodd"/></svg>
                    @elseif($item['icon'] === 'question')
                        <svg viewBox="0 0 20 20" width="16" fill="currentColor" class="shrink-0 opacity-70"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-3a1 1 0 0 0-.867.5 1 1 0 1 1-1.731-1A3 3 0 0 1 13 10a3 3 0 0 1-2 2.83V13a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1 1 1 0 1 0 0-2 1 1 0 0 0-1 1 1 1 0 1 1-2 0 3 3 0 0 1 3-3zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                    @elseif($item['icon'] === 'document')
                        <svg viewBox="0 0 20 20" width="16" fill="currentColor" class="shrink-0 opacity-70"><path d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4z"/></svg>
                    @elseif($item['icon'] === 'bookmark')
                        <svg viewBox="0 0 20 20" width="16" fill="currentColor" class="shrink-0 opacity-70"><path d="M5 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14l-5-2.5L5 18V4z"/></svg>
                    @elseif($item['icon'] === 'people')
                        <svg viewBox="0 0 20 20" width="16" fill="currentColor" class="shrink-0 opacity-70"><path d="M9 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM17 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 0 0-1.5-4.33A5 5 0 0 1 19 16v1h-6.07zM6 11a5 5 0 0 1 5 5v1H1v-1a5 5 0 0 1 5-5z"/></svg>
                    @endif
                    {{ $item['label'] }}
                </a>
                @endforeach
            </nav>
        </div>

        {{-- Subjects the user follows --}}
        @if($subjects->isNotEmpty())
        <div class="card overflow-hidden">
            <div class="px-4 py-3 border-b border-ink-100 dark:border-ink-800 flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-widest text-ink-400">My Subjects</p>
                <a href="{{ route('onboarding') }}" class="text-xs text-navy hover:underline">Edit</a>
            </div>
            <div class="py-1.5">
                @foreach($subjects as $subject)
                <a href="{{ route('articles.index', ['subject' => $subject->slug ?? $subject->code]) }}"
                   class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors">
                    <span class="text-base leading-none">{{ $subject->icon ?? '📚' }}</span>
                    <span class="truncate flex-1">{{ $subject->name }}</span>
                    <span class="text-[10px] bg-ink-100 dark:bg-ink-800 text-ink-400 rounded-full px-1.5 py-0.5">
                        {{ $subject->articles_count + $subject->questions_count }}
                    </span>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Quick create shortcuts --}}
        <div class="card p-4 space-y-2">
            <p class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Create</p>
            <a href="{{ route('articles.create') }}" class="flex items-center gap-2.5 w-full btn btn-outline text-sm justify-start">
                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                Write Article
            </a>
            <a href="{{ route('questions.create') }}" class="flex items-center gap-2.5 w-full btn btn-outline text-sm justify-start">
                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-3a1 1 0 0 0-.867.5 1 1 0 1 1-1.731-1A3 3 0 0 1 13 10a3 3 0 0 1-2 2.83V13a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1 1 1 0 1 0 0-2 1 1 0 0 0-1 1 1 1 0 1 1-2 0 3 3 0 0 1 3-3zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                Ask Question
            </a>
            <a href="{{ route('documents.create') }}" class="flex items-center gap-2.5 w-full btn btn-outline text-sm justify-start">
                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 0 1 1-1h12a1 1 0 1 1 0 2H4a1 1 0 0 1-1-1zM6.293 6.707a1 1 0 0 1 0-1.414l3-3a1 1 0 0 1 1.414 0l3 3a1 1 0 0 1-1.414 1.414L11 5.414V13a1 1 0 1 1-2 0V5.414L7.707 6.707a1 1 0 0 1-1.414 0z" clip-rule="evenodd"/></svg>
                Upload Doc
            </a>
        </div>

    </aside>

    {{-- Center feed (xl: 6 cols) --}}
    <section class="xl:col-span-6 space-y-4">

        {{-- Compose bar --}}
        <div class="card p-4">
            <div class="flex items-center gap-3">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" class="w-9 h-9 rounded-full object-cover shrink-0" alt="">
                @else
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-sm font-semibold shrink-0 select-none">
                        {{ $user->avatar_initials }}
                    </div>
                @endif
                <a href="{{ route('articles.create') }}"
                   class="flex-1 h-10 rounded-lg border border-ink-200 dark:border-ink-700 bg-ink-50 dark:bg-ink-800 px-4 flex items-center text-sm text-ink-400 dark:text-ink-500 hover:border-navy/40 transition-colors cursor-text">
                    Share knowledge — write an article or note…
                </a>
            </div>
            <div class="flex items-center gap-1 mt-3 pt-3 border-t border-ink-100 dark:border-ink-800">
                <a href="{{ route('articles.create') }}" class="flex items-center gap-1.5 text-xs text-ink-500 hover:text-navy hover:bg-navy/5 rounded-md px-2.5 py-1.5 transition-colors font-medium">
                    <svg viewBox="0 0 20 20" width="13" fill="currentColor"><path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                    Article
                </a>
                <a href="{{ route('questions.create') }}" class="flex items-center gap-1.5 text-xs text-ink-500 hover:text-rust hover:bg-rust/5 rounded-md px-2.5 py-1.5 transition-colors font-medium">
                    <svg viewBox="0 0 20 20" width="13" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-3a1 1 0 0 0-.867.5 1 1 0 1 1-1.731-1A3 3 0 0 1 13 10a3 3 0 0 1-2 2.83V13a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1 1 1 0 1 0 0-2 1 1 0 0 0-1 1 1 1 0 1 1-2 0 3 3 0 0 1 3-3zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                    Question
                </a>
                <a href="{{ route('documents.create') }}" class="flex items-center gap-1.5 text-xs text-ink-500 hover:text-teal hover:bg-teal/5 rounded-md px-2.5 py-1.5 transition-colors font-medium">
                    <svg viewBox="0 0 20 20" width="13" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 0 1 1-1h12a1 1 0 1 1 0 2H4a1 1 0 0 1-1-1zM6.293 6.707a1 1 0 0 1 0-1.414l3-3a1 1 0 0 1 1.414 0l3 3a1 1 0 0 1-1.414 1.414L11 5.414V13a1 1 0 1 1-2 0V5.414L7.707 6.707a1 1 0 0 1-1.414 0z" clip-rule="evenodd"/></svg>
                    Upload Doc
                </a>
            </div>
        </div>

        {{-- Feed tabs and content --}}
        <div class="card overflow-hidden" x-data="{ tab: 'for-you' }">

            {{-- Tab bar --}}
            <div class="flex border-b border-ink-100 dark:border-ink-800 px-1 overflow-x-auto">
                @foreach(['for-you' => 'For You', 'questions' => 'Questions', 'articles' => 'Articles', 'documents' => 'Documents'] as $key => $label)
                <button
                    @click="tab = '{{ $key }}'"
                    :class="tab === '{{ $key }}'
                        ? 'border-b-2 border-navy text-navy dark:text-sky-400 font-medium'
                        : 'text-ink-500 dark:text-ink-400 hover:text-ink-800 dark:hover:text-ink-200'"
                    class="px-4 py-3 text-sm transition-colors whitespace-nowrap shrink-0">
                    {{ $label }}
                </button>
                @endforeach
            </div>

            {{-- Empty state when user has no subjects --}}
            @if($subjects->isEmpty())
            <div class="py-16 text-center px-8">
                <div class="text-5xl mb-4">🧭</div>
                <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-1">Your feed is empty</h3>
                <p class="text-sm text-ink-500 dark:text-ink-400 mb-5">Follow some subjects to see personalised content here.</p>
                <a href="{{ route('onboarding') }}" class="btn-primary px-5 py-2 text-sm">Pick Subjects</a>
            </div>

            @elseif($feed->isEmpty())
            {{-- User has subjects but there's nothing in them yet --}}
            <div class="py-16 text-center px-8">
                <div class="text-5xl mb-4">✨</div>
                <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-1">No content yet in your subjects</h3>
                <p class="text-sm text-ink-500 dark:text-ink-400 mb-5">Be the first — write an article or ask a question!</p>
                <div class="flex items-center justify-center gap-3">
                    <a href="{{ route('articles.create') }}" class="btn-primary px-4 py-2 text-sm">Write Article</a>
                    <a href="{{ route('questions.create') }}" class="btn btn-outline px-4 py-2 text-sm">Ask Question</a>
                </div>
            </div>

            @else
            {{-- Real feed items --}}
            <div class="divide-y divide-ink-100 dark:divide-ink-800">

                {{-- For You tab shows the full mixed feed --}}
                <div x-show="tab === 'for-you'">
                    @foreach($feed as $entry)
                    @php $item = $entry['item']; $type = $entry['type']; @endphp
                    <div class="p-5 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                        <div class="flex gap-3">

                            {{-- Vote count column --}}
                            <div class="flex flex-col items-center gap-1 pt-1 shrink-0 w-8">
                                <svg viewBox="0 0 16 16" width="13" fill="currentColor" class="text-ink-300"><path d="M7.247 4.86l-4.796 5.481c-.566.647-.106 1.659.753 1.659h9.592a1 1 0 0 0 .753-1.659l-4.796-5.48a1 1 0 0 0-1.506 0z"/></svg>
                                <span class="text-xs font-semibold text-ink-600 dark:text-ink-400 leading-none">{{ $item->vote_count ?? 0 }}</span>
                                <svg viewBox="0 0 16 16" width="13" fill="currentColor" class="text-ink-300"><path d="M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/></svg>
                            </div>

                            {{-- Card body --}}
                            <div class="flex-1 min-w-0">
                                {{-- Type + subject badge --}}
                                <div class="flex items-center gap-2 mb-2 flex-wrap">
                                    @if($type === 'question')
                                        <span class="chip bg-rust/10 text-rust text-[10px] font-semibold">Q&A</span>
                                    @elseif($type === 'article')
                                        <span class="chip bg-navy/10 text-navy text-[10px] font-semibold">Article</span>
                                    @else
                                        <span class="chip bg-teal/10 text-teal text-[10px] font-semibold">Document</span>
                                    @endif
                                    @if($item->subject)
                                        <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-ink-100 dark:bg-ink-700 text-ink-600 dark:text-ink-300">
                                            {{ $item->subject->code }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Title as a link to the right page --}}
                                @if($type === 'article')
                                    <a href="{{ route('articles.show', $item->slug) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug mb-1.5 hover:text-navy dark:hover:text-sky-400 transition-colors">
                                        {{ $item->title }}
                                    </a>
                                @elseif($type === 'question')
                                    <a href="{{ route('questions.show', $item->id) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug mb-1.5 hover:text-navy dark:hover:text-sky-400 transition-colors">
                                        {{ $item->title }}
                                    </a>
                                @else
                                    <a href="{{ route('documents.show', $item->id) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug mb-1.5 hover:text-navy dark:hover:text-sky-400 transition-colors">
                                        {{ $item->title }}
                                    </a>
                                @endif

                                {{-- Excerpt / description --}}
                                @php
                                    $excerpt = match($type) {
                                        'article'  => $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content ?? ''), 140),
                                        'question' => \Illuminate\Support\Str::limit(strip_tags($item->body ?? ''), 140),
                                        default    => $item->description ?? '',
                                    };
                                @endphp
                                @if($excerpt)
                                    <p class="text-sm text-ink-500 dark:text-ink-400 line-clamp-2 mb-3">{{ $excerpt }}</p>
                                @endif

                                {{-- Tags --}}
                                @if($item->tags->isNotEmpty())
                                <div class="flex flex-wrap gap-1.5 mb-3">
                                    @foreach($item->tags->take(4) as $tag)
                                    <span class="chip text-[10px]">{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                                @endif

                                {{-- Author + timestamp + stats --}}
                                <div class="flex items-center gap-2 text-xs text-ink-400 dark:text-ink-500 flex-wrap">
                                    <span class="flex items-center gap-1.5">
                                        @if($item->user->avatar)
                                            <img src="{{ $item->user->avatar }}" class="w-4 h-4 rounded-full object-cover" alt="">
                                        @else
                                            <div class="w-4 h-4 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-[8px] font-bold text-white select-none">
                                                {{ $item->user->avatar_initials[0] ?? '?' }}
                                            </div>
                                        @endif
                                        <a href="{{ route('profile.show', $item->user->username ?? $item->user->id) }}" class="hover:underline">
                                            {{ $item->user->name }}
                                        </a>
                                    </span>
                                    <span>·</span>
                                    <span>{{ $entry['ts']->diffForHumans(null, true) }}</span>
                                    @if($type === 'question')
                                        <span>·</span>
                                        <span>{{ $item->answers_count }} {{ \Illuminate\Support\Str::plural('answer', $item->answers_count) }}</span>
                                    @elseif($type === 'article')
                                        <span>·</span>
                                        <span>{{ number_format($item->views) }} views</span>
                                        @if($item->read_time)
                                            <span>·</span>
                                            <span>{{ $item->read_time }} min read</span>
                                        @endif
                                    @elseif($type === 'document')
                                        <span>·</span>
                                        <span>{{ number_format($item->downloads) }} downloads</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Questions tab shows only questions from the feed --}}
                <div x-show="tab === 'questions'">
                    @php $questions = $feed->where('type', 'question')->values(); @endphp
                    @forelse($questions as $entry)
                    @php $item = $entry['item']; @endphp
                    <div class="p-5 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                        <a href="{{ route('questions.show', $item->id) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] mb-1 hover:text-navy dark:hover:text-sky-400 transition-colors">
                            {{ $item->title }}
                        </a>
                        <div class="flex items-center gap-2 text-xs text-ink-400 flex-wrap">
                            <span>{{ $item->vote_count }} votes</span>
                            <span>·</span>
                            <span>{{ $item->answers_count }} answers</span>
                            <span>·</span>
                            <span>{{ $entry['ts']->diffForHumans(null, true) }}</span>
                            @if($item->is_answered)
                                <span class="chip bg-teal/10 text-teal text-[10px]">Answered</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="py-10 text-center text-ink-400 text-sm">No questions in your subjects yet.</div>
                    @endforelse
                </div>

                {{-- Articles tab shows only articles --}}
                <div x-show="tab === 'articles'">
                    @php $articles = $feed->where('type', 'article')->values(); @endphp
                    @forelse($articles as $entry)
                    @php $item = $entry['item']; @endphp
                    <div class="p-5 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                        <a href="{{ route('articles.show', $item->slug) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] mb-1 hover:text-navy dark:hover:text-sky-400 transition-colors">
                            {{ $item->title }}
                        </a>
                        <div class="flex items-center gap-2 text-xs text-ink-400 flex-wrap">
                            <span>{{ $item->vote_count }} votes</span>
                            <span>·</span>
                            <span>{{ number_format($item->views) }} views</span>
                            @if($item->read_time)
                                <span>·</span>
                                <span>{{ $item->read_time }} min read</span>
                            @endif
                            <span>·</span>
                            <span>{{ $entry['ts']->diffForHumans(null, true) }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="py-10 text-center text-ink-400 text-sm">No articles in your subjects yet.</div>
                    @endforelse
                </div>

                {{-- Documents tab --}}
                <div x-show="tab === 'documents'">
                    @php $docs = $feed->where('type', 'document')->values(); @endphp
                    @forelse($docs as $entry)
                    @php $item = $entry['item']; @endphp
                    <div class="p-5 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                        <a href="{{ route('documents.show', $item->id) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] mb-1 hover:text-navy dark:hover:text-sky-400 transition-colors">
                            {{ $item->title }}
                        </a>
                        <div class="flex items-center gap-2 text-xs text-ink-400 flex-wrap">
                            <span>{{ strtoupper($item->file_type) }}</span>
                            <span>·</span>
                            <span>{{ number_format($item->downloads) }} downloads</span>
                            <span>·</span>
                            <span>{{ $entry['ts']->diffForHumans(null, true) }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="py-10 text-center text-ink-400 text-sm">No documents in your subjects yet.</div>
                    @endforelse
                </div>

                {{-- Load more link --}}
                <div class="p-4 text-center" x-show="tab === 'for-you'">
                    <a href="{{ route('articles.index') }}" class="text-sm text-navy hover:underline font-medium">Browse all content →</a>
                </div>

            </div>
            @endif

        </div>

    </section>

    {{-- Right rail (xl: 3 cols) --}}
    <aside class="hidden xl:block xl:col-span-3 space-y-4">

        {{-- Trending tags from real DB data --}}
        <div class="card p-4">
            <h3 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Trending Tags</h3>
            @if($trendingTags->isNotEmpty())
            <div class="flex flex-wrap gap-1.5">
                @foreach($trendingTags as $tag)
                <a href="{{ route('articles.index', ['search' => $tag->name]) }}"
                   class="chip hover:bg-navy/10 hover:text-navy dark:hover:text-sky-400 transition-colors cursor-pointer text-xs">
                    {{ $tag->name }}
                </a>
                @endforeach
            </div>
            @else
            <p class="text-xs text-ink-400">No tags yet — they appear as people tag their content.</p>
            @endif
        </div>

        {{-- Unanswered questions that need help --}}
        <div class="card overflow-hidden">
            <div class="px-4 py-3 border-b border-ink-100 dark:border-ink-800 flex items-center justify-between">
                <h3 class="text-xs font-semibold uppercase tracking-widest text-ink-400">Needs Answer</h3>
                <a href="{{ route('questions.index', ['filter' => 'unanswered']) }}" class="text-xs text-navy hover:underline">See all</a>
            </div>
            @if($unanswered->isNotEmpty())
            <div class="divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($unanswered as $q)
                <a href="{{ route('questions.show', $q->id) }}"
                   class="block px-4 py-3 text-sm text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors leading-snug">
                    {{ \Illuminate\Support\Str::limit($q->title, 80) }}
                </a>
                @endforeach
            </div>
            @else
            <p class="px-4 py-3 text-xs text-ink-400">All questions have been answered — great community!</p>
            @endif
        </div>

        {{-- Top contributors by reputation --}}
        <div class="card overflow-hidden">
            <div class="px-4 py-3 border-b border-ink-100 dark:border-ink-800">
                <h3 class="text-xs font-semibold uppercase tracking-widest text-ink-400">Top Contributors</h3>
            </div>
            @if($topContributors->isNotEmpty())
            <div class="divide-y divide-ink-100 dark:divide-ink-800">
                @foreach($topContributors as $i => $contributor)
                <div class="flex items-center gap-3 px-4 py-2.5">
                    <span class="text-xs font-bold text-ink-400 w-4 text-center">{{ $i + 1 }}</span>
                    @if($contributor->avatar)
                        <img src="{{ $contributor->avatar }}" class="w-8 h-8 rounded-full object-cover shrink-0" alt="{{ $contributor->name }}">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-xs font-bold shrink-0 select-none">
                            {{ $contributor->avatar_initials }}
                        </div>
                    @endif
                    <a href="{{ route('profile.show', $contributor->username ?? $contributor->id) }}"
                       class="text-sm text-ink-700 dark:text-ink-300 flex-1 truncate hover:underline">
                        {{ $contributor->name }}
                    </a>
                    <span class="text-xs font-semibold text-teal">{{ number_format($contributor->reputation) }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="px-4 py-3 text-xs text-ink-400">No contributors yet.</p>
            @endif
        </div>

        {{-- Subjects the user hasn't followed yet --}}
        @php $unfollowed = $allSubjects->whereNotIn('id', $subjects->pluck('id')); @endphp
        @if($unfollowed->isNotEmpty())
        <div class="card p-4">
            <h3 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Discover More</h3>
            <div class="space-y-2.5">
                @foreach($unfollowed->take(4) as $subject)
                <div class="flex items-center gap-2.5">
                    <span class="text-lg leading-none">{{ $subject->icon ?? '📚' }}</span>
                    <span class="text-xs text-ink-700 dark:text-ink-300 flex-1 truncate">{{ $subject->name }}</span>
                    <form method="POST" action="{{ route('subjects.follow', $subject->id) }}">
                        @csrf
                        <button type="submit" class="text-xs text-navy hover:underline font-medium">+ Follow</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </aside>

</div>

</x-layouts.synapse>

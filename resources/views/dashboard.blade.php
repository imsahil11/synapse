<x-layouts.synapse title="Home — Synapse">

<div class="max-w-[1400px] mx-auto px-4 py-6 grid grid-cols-1 xl:grid-cols-12 gap-6">

    {{-- Left rail (xl: 3 cols) --}}
    <aside class="hidden xl:block xl:col-span-3 space-y-4">

        {{-- User profile card --}}
        <div class="card p-5">

            {{-- Avatar + name (centred) --}}
            <div class="flex flex-col items-center text-center mb-4">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}"
                         class="w-16 h-16 rounded-full object-cover ring-2 ring-white dark:ring-ink-900 outline outline-1 outline-ink-200 dark:outline-ink-800 shadow-sm mb-3"
                         alt="{{ $user->name }}">
                @else
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-2xl font-semibold select-none ring-2 ring-white dark:ring-ink-900 shadow-sm mb-3">
                        {{ $user->avatar_initials }}
                    </div>
                @endif

                <p class="font-semibold text-[15px] text-ink-900 dark:text-ink-100 leading-tight">{{ $user->name }}</p>
                <p class="text-xs text-ink-500 dark:text-ink-400 mt-0.5">{{ '@' . ($user->username ?? 'user') }}</p>

                @if($user->department || $user->year)
                <p class="text-[11px] text-ink-400 dark:text-ink-500 mt-1">
                    {{ implode(' · ', array_filter([$user->year ? $user->year.' Year' : null, $user->department])) }}
                </p>
                @endif
            </div>

            {{-- Stats row — divided, no background boxes --}}
            <div class="grid grid-cols-3 border border-ink-100 dark:border-ink-800 rounded-xl overflow-hidden mb-4">
                <div class="text-center py-2.5 px-1">
                    <p class="text-sm font-bold text-ink-900 dark:text-ink-100 tabular-nums">{{ number_format($user->reputation ?? 0) }}</p>
                    <p class="text-[10px] text-ink-500 dark:text-ink-400 mt-0.5">Rep</p>
                </div>
                <div class="text-center py-2.5 px-1 border-x border-ink-100 dark:border-ink-800">
                    <p class="text-sm font-bold text-ink-900 dark:text-ink-100 tabular-nums">{{ $user->articles()->published()->count() }}</p>
                    <p class="text-[10px] text-ink-500 dark:text-ink-400 mt-0.5">Articles</p>
                </div>
                <div class="text-center py-2.5 px-1">
                    <p class="text-sm font-bold text-ink-900 dark:text-ink-100 tabular-nums">{{ $user->answers()->count() }}</p>
                    <p class="text-[10px] text-ink-500 dark:text-ink-400 mt-0.5">Answers</p>
                </div>
            </div>

            {{-- View profile button --}}
            <a href="{{ route('profile.show', $user->username ?? $user->id) }}"
               class="flex items-center justify-center gap-2 w-full h-9 rounded-lg border border-ink-200 dark:border-ink-700 text-[13px] font-medium text-ink-700 dark:text-ink-300 hover:border-ink-300 dark:hover:border-ink-600 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors">
                <svg viewBox="0 0 20 20" width="13" fill="currentColor" class="opacity-60"><path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm-7 9a7 7 0 1 1 14 0H3z"/></svg>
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
            <a href="{{ route('polls.create') }}" class="flex items-center gap-2.5 w-full btn btn-outline text-sm justify-start">
                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path d="M2 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-5zm6-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V7zm6-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V4z"/></svg>
                Create Poll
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
                <a href="{{ route('questions.create') }}" class="flex items-center gap-1.5 text-xs text-ink-500 hover:text-[#7C3AED] hover:bg-[#7C3AED]/5 rounded-md px-2.5 py-1.5 transition-colors font-medium">
                    <svg viewBox="0 0 20 20" width="13" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-3a1 1 0 0 0-.867.5 1 1 0 1 1-1.731-1A3 3 0 0 1 13 10a3 3 0 0 1-2 2.83V13a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1 1 1 0 1 0 0-2 1 1 0 0 0-1 1 1 1 0 1 1-2 0 3 3 0 0 1 3-3zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                    Question
                </a>
                <a href="{{ route('documents.create') }}" class="flex items-center gap-1.5 text-xs text-ink-500 hover:text-teal hover:bg-teal/5 rounded-md px-2.5 py-1.5 transition-colors font-medium">
                    <svg viewBox="0 0 20 20" width="13" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 0 1 1-1h12a1 1 0 1 1 0 2H4a1 1 0 0 1-1-1zM6.293 6.707a1 1 0 0 1 0-1.414l3-3a1 1 0 0 1 1.414 0l3 3a1 1 0 0 1-1.414 1.414L11 5.414V13a1 1 0 1 1-2 0V5.414L7.707 6.707a1 1 0 0 1-1.414 0z" clip-rule="evenodd"/></svg>
                    Doc
                </a>
                <a href="{{ route('polls.create') }}" class="flex items-center gap-1.5 text-xs text-ink-500 hover:text-[#A16207] hover:bg-[#A16207]/5 rounded-md px-2.5 py-1.5 transition-colors font-medium">
                    <svg viewBox="0 0 20 20" width="13" fill="currentColor"><path d="M2 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-5zm6-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V7zm6-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V4z"/></svg>
                    Poll
                </a>
            </div>
        </div>

        {{-- Feed tabs and content --}}
        <div class="card overflow-hidden" x-data="{ tab: 'my-posts' }">

            {{-- Tab bar --}}
            <div class="flex border-b border-ink-100 dark:border-ink-800 px-1 overflow-x-auto">
                @foreach(['my-posts' => 'My Posts', 'for-you' => 'For You', 'questions' => 'Questions', 'articles' => 'Articles', 'documents' => 'Documents'] as $key => $label)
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

            {{-- My Posts tab --}}
            <div x-show="tab === 'my-posts'">
                @if($myContent->isEmpty())
                <div class="py-16 text-center px-8">
                    <div class="w-12 h-12 rounded-2xl bg-ink-100 dark:bg-ink-800 flex items-center justify-center mx-auto mb-4">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-ink-400"><path d="M12 5v14M5 12h14"/></svg>
                    </div>
                    <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-1">Nothing posted yet</h3>
                    <p class="text-sm text-ink-500 dark:text-ink-400 mb-5">Your articles, questions, documents, and polls will all appear here.</p>
                    <div class="flex items-center justify-center gap-2 flex-wrap">
                        <a href="{{ route('articles.create') }}" class="btn btn-primary text-sm h-8 px-4">Write Article</a>
                        <a href="{{ route('questions.create') }}" class="btn btn-outline text-sm h-8 px-4">Ask Question</a>
                    </div>
                </div>
                @else
                <div class="divide-y divide-ink-100 dark:divide-ink-800">
                    @foreach($myContent as $entry)
                    @php $item = $entry['item']; $type = $entry['type']; @endphp

                    @if($type === 'poll')
                    {{-- poll: full inline voting card --}}
                    @include('polls._card', ['entry' => $entry, 'userVotedPolls' => $userVotedPolls, 'showAuthor' => false])

                    @else
                    {{-- article / question / document: compact row --}}
                    <div class="p-5 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors">
                        <div class="flex items-start gap-3">
                            {{-- type badge --}}
                            <div class="shrink-0 mt-0.5">
                                @if($type === 'article')
                                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-navy/8 text-navy">
                                        <svg viewBox="0 0 20 20" width="9" fill="currentColor"><path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                        Article
                                    </span>
                                @elseif($type === 'question')
                                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-[#7C3AED]/8 text-[#7C3AED]">
                                        <svg viewBox="0 0 20 20" width="9" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-3a1 1 0 0 0-.867.5 1 1 0 1 1-1.731-1A3 3 0 0 1 13 10a3 3 0 0 1-2 2.83V13a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1 1 1 0 1 0 0-2 1 1 0 0 0-1 1 1 1 0 1 1-2 0 3 3 0 0 1 3-3zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                                        Question
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-teal/8 text-teal">
                                        <svg viewBox="0 0 20 20" width="9" fill="currentColor"><path d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4z"/></svg>
                                        Doc
                                    </span>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                {{-- title --}}
                                @if($type === 'article')
                                    <a href="{{ route('articles.show', $item->slug) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug mb-1 hover:text-navy dark:hover:text-sky-400 transition-colors">{{ $item->title }}</a>
                                @elseif($type === 'question')
                                    <a href="{{ route('questions.show', $item->id) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug mb-1 hover:text-navy dark:hover:text-sky-400 transition-colors">{{ $item->title }}</a>
                                @else
                                    <a href="{{ route('documents.show', $item->id) }}" class="block font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug mb-1 hover:text-navy dark:hover:text-sky-400 transition-colors">{{ $item->title }}</a>
                                @endif

                                {{-- meta --}}
                                <div class="flex items-center gap-2 text-xs text-ink-400 flex-wrap">
                                    <span>{{ $entry['ts']->diffForHumans(null, true) }}</span>
                                    @if($item->subject)
                                        <span>·</span>
                                        <span class="font-medium text-ink-500">{{ $item->subject->code }}</span>
                                    @endif
                                    @if($type === 'article')
                                        <span>·</span>
                                        <span class="{{ $item->status === 'published' ? 'text-teal' : 'text-[#A16207]' }} font-medium">{{ $item->status === 'published' ? 'Published' : 'Draft' }}</span>
                                        <span>·</span>
                                        <span>{{ number_format($item->views) }} views</span>
                                        <a href="{{ route('articles.edit', $item->slug) }}" class="ml-auto inline-flex items-center gap-1 h-6 px-2 rounded text-[11px] hover:bg-ink-100 dark:hover:bg-ink-800 hover:text-ink-700 dark:hover:text-ink-200 transition-colors">
                                            <svg viewBox="0 0 20 20" width="11" fill="currentColor"><path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                            Edit
                                        </a>
                                    @elseif($type === 'question')
                                        <span>·</span>
                                        <span>{{ $item->answers_count }} {{ \Illuminate\Support\Str::plural('answer', $item->answers_count) }}</span>
                                        <span>·</span>
                                        <span>{{ $item->vote_count }} votes</span>
                                    @else
                                        <span>·</span>
                                        <span>{{ strtoupper($item->file_type) }}</span>
                                        <span>·</span>
                                        <span>{{ number_format($item->downloads) }} downloads</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>

            {{-- For You tab: empty state when user has no subjects AND no followed users --}}
            @if($subjects->isEmpty() && $user->following()->doesntExist())
            <div x-show="tab === 'for-you'" class="py-16 text-center px-8">
                <div class="text-5xl mb-4">🧭</div>
                <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-1">Your feed is empty</h3>
                <p class="text-sm text-ink-500 dark:text-ink-400 mb-5">Follow some subjects or people to see personalised content here.</p>
                <div class="flex items-center justify-center gap-3">
                    <a href="{{ route('onboarding') }}" class="btn-primary px-5 py-2 text-sm">Pick Subjects</a>
                    <a href="{{ route('people.index') }}" class="btn btn-outline px-5 py-2 text-sm">Find People</a>
                </div>
            </div>

            @elseif($feed->isEmpty())
            {{-- User has subjects but there's nothing in them yet --}}
            <div x-show="tab === 'for-you'" class="py-16 text-center px-8">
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
                    @if($type === 'poll')
                    @include('polls._card', ['entry' => $entry, 'userVotedPolls' => $userVotedPolls])
                    @else
                    @php
                        $deptColor = fn($code) => [
                            'DSA'  => 'text-teal   ring-teal/25   bg-teal/5',
                            'WEB'  => 'text-navy   ring-navy/25   bg-navy/5',
                            'DBMS' => 'text-rust   ring-rust/25   bg-rust/5',
                            'OS'   => 'text-[#7C3AED] ring-[#7C3AED]/25 bg-[#7C3AED]/5',
                            'NET'  => 'text-[#0891B2] ring-[#0891B2]/25 bg-[#0891B2]/5',
                            'ML'   => 'text-[#A16207] ring-[#A16207]/25 bg-[#A16207]/5',
                            'SDE'  => 'text-[#475569] ring-[#475569]/25 bg-[#475569]/5',
                            'PLAC' => 'text-[#15803D] ring-[#15803D]/25 bg-[#15803D]/5',
                        ][$code ?? ''] ?? 'text-ink-500 ring-ink-200 bg-ink-50';
                    @endphp

                    @if($type === 'question')
                    {{-- QUESTION card — identical to homepage --}}
                    @php $answers = $item->answers ?? collect(); $ansCount = $answers->count(); @endphp
                    @php $moreLabel = $ansCount > 1 ? 'Show '.($ansCount-1).' more '.Str::plural('answer',$ansCount-1) : ''; @endphp
                    <div class="p-4" x-data="{
                            expanded: false,
                            votes: {{ $item->vote_count }},
                            userVote: {{ (int)($userQuestionVotes->get($item->id) ?? 0) }},
                            async cast(value) {
                                const prev = this.userVote;
                                const next = (prev === value) ? 0 : value;
                                this.votes += (next - prev);
                                this.userVote = next;
                                const result = await window.synapse.castVote('question', {{ $item->id }}, value);
                                if (!result) { this.userVote = prev; this.votes -= (next - prev); }
                                else if (result) { this.votes = result.vote_count; this.userVote = result.user_vote ?? next; }
                            }
                        }">
                        <div class="flex items-start gap-3">
                            <div class="flex flex-col items-center gap-0.5 shrink-0 pt-0.5 w-8">
                                <button @click.prevent="cast(1)"
                                        :class="userVote===1?'border-[#7C3AED] text-[#7C3AED] bg-[#7C3AED]/10':'border-ink-200 dark:border-ink-800 text-ink-400 hover:border-[#7C3AED] hover:text-[#7C3AED] hover:bg-[#7C3AED]/5'"
                                        class="w-7 h-7 rounded-md border flex items-center justify-center transition-colors">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                </button>
                                <span class="text-[12px] font-semibold tabular-nums text-ink-700 dark:text-ink-300" x-text="votes"></span>
                                <button @click.prevent="cast(-1)"
                                        :class="userVote===-1?'border-rust text-rust bg-rust/10':'border-ink-200 dark:border-ink-800 text-ink-400 hover:border-rust hover:text-rust hover:bg-rust/5'"
                                        class="w-7 h-7 rounded-md border flex items-center justify-center transition-colors">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </button>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap mb-2">
                                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-[#7C3AED]/8 text-[#7C3AED]">
                                        <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.12 2.59-2.716 2.934C11.226 13 11 13.466 11 14v1"/><circle cx="11" cy="19" r=".5" fill="currentColor"/></svg>
                                        Question
                                    </span>
                                    @if($item->subject)
                                    <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset {{ $deptColor($item->subject->code) }}">{{ $item->subject->code }}</span>
                                    @endif
                                    @if($item->is_answered)
                                    <span class="inline-flex items-center gap-1 px-1.5 h-5 rounded-full text-[10.5px] font-semibold text-teal bg-teal/8">
                                        <svg viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                        Answered
                                    </span>
                                    @else
                                    <span class="inline-flex items-center px-1.5 h-5 rounded-full text-[10.5px] font-semibold text-[#A16207] bg-[#A16207]/8">Needs answer</span>
                                    @endif
                                    <div class="ml-auto flex items-center gap-1.5 text-[11.5px] text-ink-400">
                                        @if($item->user->avatar)
                                        <img src="{{ $item->user->avatar }}" class="w-5 h-5 rounded-full object-cover shrink-0" alt="">
                                        @else
                                        <span class="w-5 h-5 rounded-full bg-ink-200 dark:bg-ink-800 inline-flex items-center justify-center text-[9px] font-bold shrink-0">{{ $item->user->avatar_initials }}</span>
                                        @endif
                                        <a href="{{ route('profile.show', $item->user->username ?? $item->user->id) }}" class="hover:underline font-medium text-ink-600 dark:text-ink-400">{{ $item->user->name }}</a>
                                        <span>·</span>
                                        <span>{{ $item->created_at->diffForHumans(null, true) }}</span>
                                    </div>
                                </div>
                                <h2 class="text-[16px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-snug hover:text-navy dark:hover:text-sky-400 transition-colors cursor-pointer mb-1.5">
                                    <a href="{{ route('questions.show', $item->id) }}">{{ $item->title }}</a>
                                </h2>
                                <p class="text-[13.5px] leading-relaxed text-ink-500 line-clamp-2 mb-2.5">{{ \Illuminate\Support\Str::limit($item->body, 200) }}</p>
                                <div class="flex items-center gap-3 flex-wrap">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($item->tags->take(4) as $tag)
                                        <a href="/questions?tag={{ $tag->slug }}" class="text-[11.5px] text-ink-400 hover:text-ink-700 dark:hover:text-ink-200 transition-colors">#{{ $tag->name }}</a>
                                        @endforeach
                                    </div>
                                    <div class="ml-auto flex items-center gap-3 text-[11.5px] text-ink-400">
                                        <span class="flex items-center gap-1">
                                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                            <span class="tabular-nums">{{ $ansCount }} {{ $ansCount === 1 ? 'answer' : 'answers' }}</span>
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            <span class="tabular-nums">{{ number_format($item->views) }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($ansCount > 0)
                        @php $firstAnswer = $answers->first(); @endphp
                        <div class="mt-3 ml-11 border border-ink-100 dark:border-ink-900 rounded-md overflow-hidden">
                            <div class="p-3 bg-teal/3 dark:bg-teal/5" x-data="{ av: {{ $firstAnswer->vote_count }} }">
                                <div class="flex items-start gap-2">
                                    <div class="flex flex-col items-center gap-0.5 shrink-0 mt-0.5">
                                        <button class="w-6 h-6 rounded border border-ink-200 dark:border-ink-800 flex items-center justify-center hover:border-teal hover:text-teal hover:bg-teal/5 transition-colors text-ink-400">
                                            <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                        </button>
                                        <span class="text-[11px] font-semibold tabular-nums text-ink-600 dark:text-ink-400" x-text="av"></span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-1.5 mb-1.5 flex-wrap">
                                            @if($firstAnswer->user->avatar)
                                            <img src="{{ $firstAnswer->user->avatar }}" class="w-5 h-5 rounded-full object-cover shrink-0" alt="">
                                            @else
                                            <span class="w-5 h-5 rounded-full bg-teal/20 text-teal inline-flex items-center justify-center text-[9px] font-bold shrink-0">{{ $firstAnswer->user->avatar_initials }}</span>
                                            @endif
                                            <span class="text-[12px] font-semibold text-ink-800 dark:text-ink-200">{{ $firstAnswer->user->name }}</span>
                                            @if($firstAnswer->is_accepted)
                                            <span class="inline-flex items-center gap-0.5 px-1.5 h-4 rounded-full text-[9.5px] font-semibold text-teal bg-teal/10">
                                                <svg viewBox="0 0 24 24" width="8" height="8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                                Accepted
                                            </span>
                                            @endif
                                        </div>
                                        <p class="text-[12.5px] leading-relaxed text-ink-600 dark:text-ink-400 line-clamp-3">{{ \Illuminate\Support\Str::limit($firstAnswer->content, 300) }}</p>
                                    </div>
                                </div>
                            </div>
                            @if($ansCount > 1)
                            <div x-show="expanded" x-cloak class="divide-y divide-ink-100 dark:divide-ink-900">
                                @foreach($answers->skip(1) as $ans)
                                <div class="p-3" x-data="{ av: {{ $ans->vote_count }} }">
                                    <div class="flex items-start gap-2">
                                        <div class="flex flex-col items-center gap-0.5 shrink-0 mt-0.5">
                                            <button class="w-6 h-6 rounded border border-ink-200 dark:border-ink-800 flex items-center justify-center hover:border-navy hover:text-navy hover:bg-navy/5 transition-colors text-ink-400">
                                                <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                            </button>
                                            <span class="text-[11px] font-semibold tabular-nums text-ink-600 dark:text-ink-400" x-text="av"></span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-1.5 mb-1.5">
                                                @if($ans->user->avatar)
                                                <img src="{{ $ans->user->avatar }}" class="w-5 h-5 rounded-full object-cover shrink-0" alt="">
                                                @else
                                                <span class="w-5 h-5 rounded-full bg-ink-200 dark:bg-ink-800 inline-flex items-center justify-center text-[9px] font-bold shrink-0">{{ $ans->user->avatar_initials }}</span>
                                                @endif
                                                <span class="text-[12px] font-semibold text-ink-800 dark:text-ink-200">{{ $ans->user->name }}</span>
                                                @if($ans->is_accepted)
                                                <span class="inline-flex items-center gap-0.5 px-1.5 h-4 rounded-full text-[9.5px] font-semibold text-teal bg-teal/10">
                                                    <svg viewBox="0 0 24 24" width="8" height="8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                                    Accepted
                                                </span>
                                                @endif
                                            </div>
                                            <p class="text-[12.5px] leading-relaxed text-ink-600 dark:text-ink-400 line-clamp-3">{{ \Illuminate\Support\Str::limit($ans->content, 300) }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button @click="expanded = !expanded"
                                    class="w-full flex items-center justify-center gap-1.5 h-9 text-[12px] font-medium text-ink-500 hover:text-ink-800 dark:hover:text-ink-200 hover:bg-ink-50 dark:hover:bg-ink-900 transition-colors border-t border-ink-100 dark:border-ink-900">
                                <span x-text="expanded ? 'Hide answers' : '{{ $moreLabel }}'"></span>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :class="expanded ? 'rotate-180' : ''" class="transition-transform"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            @endif
                        </div>
                        @endif

                        <div class="mt-3 ml-11 flex items-center gap-1 text-ink-400">
                            <a href="{{ route('questions.show', $item->id) }}#answer-form"
                               class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md text-[12px] hover:bg-ink-100 dark:hover:bg-ink-900 hover:text-ink-800 dark:hover:text-ink-200 transition-colors font-medium">
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                Write an answer
                            </a>
                        </div>
                    </div>

                    @elseif($type === 'article')
                    {{-- ARTICLE card — identical to homepage --}}
                    <div class="p-4" x-data="{
                            votes: {{ $item->vote_count }},
                            userVote: {{ (int)($userArticleVotes->get($item->id) ?? 0) }},
                            async cast(value) {
                                const prev = this.userVote;
                                const next = (prev === value) ? 0 : value;
                                this.votes += (next - prev);
                                this.userVote = next;
                                const result = await window.synapse.castVote('article', {{ $item->id }}, value);
                                if (!result) { this.userVote = prev; this.votes -= (next - prev); }
                                else if (result) { this.votes = result.vote_count; this.userVote = result.user_vote ?? next; }
                            }
                        }">
                        <div class="flex items-start gap-3">
                            <div class="flex flex-col items-center gap-1 shrink-0 pt-0.5">
                                <button @click.prevent="cast(1)" class="flex flex-col items-center gap-0.5">
                                    <span :class="userVote===1?'border-navy text-navy bg-navy/10':'border-ink-200 dark:border-ink-800 text-ink-400 hover:border-navy hover:text-navy hover:bg-navy/5'"
                                          class="w-7 h-7 rounded-md border flex items-center justify-center transition-colors">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                    </span>
                                    <span class="text-[12px] font-semibold tabular-nums text-ink-700 dark:text-ink-300" x-text="votes"></span>
                                </button>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap mb-2">
                                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-navy/8 text-navy dark:bg-navy/20">
                                        <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/></svg>
                                        Article
                                    </span>
                                    @if($item->subject)
                                    <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset {{ $deptColor($item->subject->code) }}">{{ $item->subject->code }}</span>
                                    @endif
                                    <div class="ml-auto flex items-center gap-1.5 text-[11.5px] text-ink-400">
                                        @if($item->user->avatar)
                                        <img src="{{ $item->user->avatar }}" class="w-5 h-5 rounded-full object-cover shrink-0" alt="">
                                        @else
                                        <span class="w-5 h-5 rounded-full bg-ink-200 dark:bg-ink-800 inline-flex items-center justify-center text-[9px] font-bold">{{ $item->user->avatar_initials }}</span>
                                        @endif
                                        <a href="{{ route('profile.show', $item->user->username ?? $item->user->id) }}" class="hover:underline font-medium text-ink-600 dark:text-ink-400">{{ $item->user->name }}</a>
                                        <span>·</span>
                                        <span>{{ $item->published_at?->diffForHumans(null, true) }}</span>
                                    </div>
                                </div>
                                <h2 class="text-[16px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-snug hover:text-navy dark:hover:text-sky-400 transition-colors cursor-pointer mb-1.5">
                                    <a href="{{ route('articles.show', $item->slug) }}">{{ $item->title }}</a>
                                </h2>
                                <p class="text-[13.5px] leading-relaxed text-ink-500 line-clamp-2 mb-2.5">{{ $item->excerpt }}</p>
                                <div class="flex items-center gap-3 flex-wrap">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($item->tags->take(4) as $tag)
                                        <a href="/articles?tag={{ $tag->slug }}" class="text-[11.5px] text-ink-400 hover:text-ink-700 dark:hover:text-ink-200 transition-colors">#{{ $tag->name }}</a>
                                        @endforeach
                                    </div>
                                    <div class="ml-auto flex items-center gap-3 text-[11.5px] text-ink-400">
                                        <span>{{ $item->read_time }} min read</span>
                                        <span class="flex items-center gap-1">
                                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            {{ number_format($item->views) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2.5 flex items-center gap-1">
                                    <button class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md text-[12px] text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 hover:text-ink-800 dark:hover:text-ink-200 transition-colors">
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                        Comment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @elseif($type === 'document')
                    {{-- DOCUMENT card — identical to homepage --}}
                    <div class="p-4">
                        <div class="flex items-start gap-3">
                            <div class="flex flex-col items-center gap-1 shrink-0 pt-0.5">
                                <span class="w-7 h-7 rounded-md border border-ink-200 dark:border-ink-800 flex items-center justify-center text-ink-400">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                </span>
                                <span class="text-[12px] font-semibold tabular-nums text-ink-700 dark:text-ink-300">{{ $item->vote_count }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap mb-2">
                                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-[#A16207]/8 text-[#A16207]">
                                        <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                                        Resource
                                    </span>
                                    @if($item->subject)
                                    <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset {{ $deptColor($item->subject->code) }}">{{ $item->subject->code }}</span>
                                    @endif
                                    <span class="ml-auto text-[9.5px] font-bold uppercase text-ink-400">{{ $item->file_type }}</span>
                                    <div class="flex items-center gap-1.5 text-[11.5px] text-ink-400">
                                        @if($item->user->avatar)
                                        <img src="{{ $item->user->avatar }}" class="w-5 h-5 rounded-full object-cover shrink-0" alt="">
                                        @else
                                        <span class="w-5 h-5 rounded-full bg-ink-200 dark:bg-ink-800 inline-flex items-center justify-center text-[9px] font-bold">{{ $item->user->avatar_initials }}</span>
                                        @endif
                                        <a href="{{ route('profile.show', $item->user->username ?? $item->user->id) }}" class="hover:underline font-medium text-ink-600 dark:text-ink-400">{{ $item->user->name }}</a>
                                        <span>·</span>
                                        <span>{{ $item->created_at->diffForHumans(null, true) }}</span>
                                    </div>
                                </div>
                                <h2 class="text-[16px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-snug hover:text-navy dark:hover:text-sky-400 transition-colors cursor-pointer mb-1.5">
                                    <a href="{{ route('documents.show', $item->id) }}">{{ $item->title }}</a>
                                </h2>
                                @if($item->description)
                                <p class="text-[13.5px] leading-relaxed text-ink-500 line-clamp-2 mb-2.5">{{ $item->description }}</p>
                                @endif
                                <div class="flex items-center gap-2 flex-wrap text-[11.5px] text-ink-400">
                                    @foreach($item->tags->take(4) as $tag)
                                    <a href="/documents?tag={{ $tag->slug }}" class="hover:text-ink-700 dark:hover:text-ink-200 transition-colors">#{{ $tag->name }}</a>
                                    @endforeach
                                    <div class="ml-auto flex items-center gap-3">
                                        <span>{{ $item->file_size_human }}</span>
                                        <span class="flex items-center gap-1">
                                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            {{ number_format($item->downloads) }} downloads
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2.5 flex items-center gap-1">
                                    <a href="{{ route('documents.show', $item->id) }}"
                                       class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md text-[12px] text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 hover:text-ink-800 dark:hover:text-ink-200 transition-colors font-medium">
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                        Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endif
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

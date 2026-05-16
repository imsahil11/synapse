<x-layouts.synapse title="Articles — Synapse">

@php $subjects = $subjects ?? collect(); @endphp

<div class="max-w-[1200px] mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-12 gap-6">

    {{-- LEFT: filter rail --}}
    <aside class="hidden lg:block lg:col-span-3 space-y-4">
        <div class="card p-4">
            <h3 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Filter by Subject</h3>
            <div class="space-y-1">
                <a href="/articles"
                   class="flex items-center justify-between px-2 py-1.5 rounded-md text-sm transition-colors
                          {{ !request('subject') ? 'bg-navy/5 text-navy font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">
                    <span>All subjects</span>
                </a>
                @foreach($subjects as $subject)
                <a href="/articles?subject={{ $subject->slug }}"
                   class="flex items-center gap-2 px-2 py-1.5 rounded-md text-sm transition-colors
                          {{ request('subject') === $subject->slug ? 'bg-navy/5 text-navy font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">
                    <span>{{ $subject->icon ?? '📚' }}</span>
                    <span class="truncate">{{ $subject->name }}</span>
                </a>
                @endforeach
            </div>
        </div>

        @auth
        <a href="{{ route('articles.create') }}" class="btn-primary block text-center w-full py-2.5 text-sm">
            + Write Article
        </a>
        <a href="{{ route('articles.index', ['filter' => 'drafts']) }}"
           class="block text-center w-full py-2 text-sm rounded-lg border border-ink-200 dark:border-ink-700 text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors
                  {{ request('filter') === 'drafts' ? 'bg-ink-50 dark:bg-ink-800 border-navy/30 text-navy dark:text-sky-400 font-medium' : '' }}">
            📝 My Drafts
        </a>
        @endauth
    </aside>

    {{-- RIGHT: articles list --}}
    <section class="lg:col-span-9 space-y-4">

        {{-- Header + search --}}
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Articles</h1>
                <p class="text-sm text-ink-500 dark:text-ink-400 mt-0.5">{{ $articles->total() }} article{{ $articles->total() !== 1 ? 's' : '' }}</p>
            </div>
            <form method="GET" action="/articles" class="flex items-center gap-2">
                @if(request('subject'))
                    <input type="hidden" name="subject" value="{{ request('subject') }}">
                @endif
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search articles…"
                    class="h-9 w-56 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 text-sm text-ink-800 dark:text-ink-200 focus:outline-none focus:ring-2 focus:ring-navy/50"
                >
                <button type="submit" class="btn btn-ghost text-sm">Search</button>
            </form>
        </div>

        {{-- Articles grid --}}
        @if($articles->isEmpty())
        <div class="card py-20 text-center">
            <div class="text-5xl mb-4">📝</div>
            <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-1">No articles yet</h3>
            <p class="text-sm text-ink-500 mb-5">Be the first to share knowledge here.</p>
            @auth
            <a href="/articles/create" class="btn-primary px-6 py-2">Write the first article</a>
            @endauth
        </div>
        @else
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($articles as $article)
            <a href="/articles/{{ $article->slug }}" class="card group block p-5 hover:shadow-md transition-all hover:-translate-y-0.5">

                {{-- Subject chip --}}
                @if($article->subject)
                <span class="chip text-[10px] mb-3 inline-flex">{{ $article->subject->icon }} {{ $article->subject->code }}</span>
                @endif

                <h2 class="font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug group-hover:text-navy dark:group-hover:text-sky-400 transition-colors mb-2 line-clamp-2">
                    {{ $article->title }}
                </h2>

                <p class="text-sm text-ink-500 dark:text-ink-400 line-clamp-3 mb-4">
                    {{ $article->excerpt }}
                </p>

                {{-- Tags --}}
                @if($article->tags->isNotEmpty())
                <div class="flex flex-wrap gap-1 mb-4">
                    @foreach($article->tags->take(3) as $tag)
                    <span class="chip text-[10px]">{{ $tag->name }}</span>
                    @endforeach
                </div>
                @endif

                {{-- Meta --}}
                <div class="flex items-center gap-2 text-xs text-ink-400 mt-auto">
                    <div class="w-5 h-5 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-[9px] font-bold text-white">
                        {{ strtoupper(substr($article->user->name, 0, 1)) }}
                    </div>
                    <span class="truncate">{{ $article->user->name }}</span>
                    <span>·</span>
                    <span>{{ $article->read_time }} min</span>
                    <span>·</span>
                    <span>{{ $article->vote_count }} ↑</span>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($articles->hasPages())
        <div class="mt-6">{{ $articles->links() }}</div>
        @endif
        @endif

    </section>

</div>

</x-layouts.synapse>

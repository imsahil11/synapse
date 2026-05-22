<x-layouts.synapse :title="$article->title . ' — Synapse'">

{{-- Reading progress bar — fills as the user scrolls through the article --}}
<div class="fixed top-12 left-0 right-0 z-30 h-0.5 bg-ink-100 dark:bg-ink-800"
     x-data="{ pct: 0 }"
     @scroll.window="pct = Math.min(100, Math.round((window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100))">
    <div class="h-full bg-gradient-to-r from-navy to-teal transition-all duration-75"
         :style="'width: ' + pct + '%'"></div>
</div>

<div class="max-w-[1100px] mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

    {{-- ── Vote rail (sticky on desktop) ──────────────────────────── --}}
    <aside class="hidden lg:flex lg:col-span-1 flex-col items-center gap-2 pt-2">
        <div class="sticky top-20 flex flex-col items-center gap-1"
             x-data="{
                 vote: {{ $userVote ?? 'null' }},
                 count: {{ $article->vote_count }},
                 async cast(val) {
                     if (!{{ Auth::check() ? 'true' : 'false' }}) {
                         $dispatch('open-auth', 'login'); return;
                     }
                     const prev = this.vote;
                     this.vote  = (prev === val) ? null : val;
                     this.count += (this.vote === 1 ? 1 : this.vote === -1 ? -1 : 0)
                                   - (prev === 1 ? 1 : prev === -1 ? -1 : 0);
                     await fetch('/votes', {
                         method: 'POST',
                         headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                         body: JSON.stringify({ votable_type: 'article', votable_id: {{ $article->id }}, value: val })
                     });
                 }
             }">
            <button @click="cast(1)"
                    :class="vote === 1 ? 'text-navy' : 'text-ink-400 hover:text-navy'"
                    class="p-2 rounded-lg hover:bg-navy/5 transition-colors">
                <svg viewBox="0 0 20 20" width="22" fill="currentColor"><path d="M10 3l7 14H3L10 3z"/></svg>
            </button>
            <span x-text="count" class="text-base font-bold text-ink-700 dark:text-ink-300"></span>
            <button @click="cast(-1)"
                    :class="vote === -1 ? 'text-rust' : 'text-ink-400 hover:text-rust'"
                    class="p-2 rounded-lg hover:bg-rust/5 transition-colors">
                <svg viewBox="0 0 20 20" width="22" fill="currentColor"><path d="M10 17L3 3h14L10 17z"/></svg>
            </button>
            <div class="w-px h-6 bg-ink-200 dark:bg-ink-700 my-1"></div>
            {{-- Bookmark toggle button — state is seeded from PHP then managed by Alpine --}}
            <div x-data="{ saved: {{ $isBookmarked ? 'true' : 'false' }}, busy: false }">
                <button @click="
                    @auth
                        if (busy) return;
                        busy = true;
                        fetch('{{ route('bookmarks.toggle') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ bookmarkable_type: 'article', bookmarkable_id: {{ $article->id }} })
                        }).then(r => r.json()).then(d => { saved = d.bookmarked; }).finally(() => busy = false);
                    @else
                        $dispatch('open-auth', 'login')
                    @endauth
                    "
                    :class="saved ? 'text-navy' : 'text-ink-400 hover:text-navy'"
                    :title="saved ? 'Remove bookmark' : 'Save'"
                    class="p-2 rounded-lg hover:bg-navy/5 transition-colors">
                    <svg viewBox="0 0 20 20" width="18" :fill="saved ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.5"><path d="M5 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14l-5-2.5L5 18V4z"/></svg>
                </button>
            </div>
        </div>
    </aside>

    {{-- ── Article body ─────────────────────────────────────────────── --}}
    <article class="lg:col-span-8 min-w-0">

        {{-- Subject + tags --}}
        <div class="flex flex-wrap items-center gap-2 mb-4">
            @if($article->subject)
            <a href="/articles?subject={{ $article->subject->slug }}"
               class="chip bg-navy/10 text-navy text-xs">
                {{ $article->subject->icon }} {{ $article->subject->name }}
            </a>
            @endif
            @foreach($article->tags as $tag)
            <a href="/articles?tag={{ $tag->slug }}" class="chip text-xs hover:bg-navy/10 hover:text-navy transition-colors">
                {{ $tag->name }}
            </a>
            @endforeach
        </div>

        {{-- Title --}}
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-ink-900 dark:text-ink-100 leading-tight mb-4">
            {{ $article->title }}
        </h1>

        {{-- Author + meta --}}
        <div class="flex items-center gap-3 pb-6 border-b border-ink-200 dark:border-ink-700 mb-8">
            @if($article->user->avatar)
                <img src="{{ $article->user->avatar }}" class="w-10 h-10 rounded-full object-cover" alt="">
            @else
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white font-semibold">
                    {{ strtoupper(substr($article->user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <a href="/u/{{ $article->user->username ?? $article->user->id }}"
                   class="font-semibold text-sm text-ink-900 dark:text-ink-100 hover:text-navy transition-colors">
                    {{ $article->user->name }}
                </a>
                <p class="text-xs text-ink-500">
                    {{ $article->published_at?->format('d M Y') }} · {{ $article->read_time }} min read · {{ number_format($article->views) }} views
                </p>
            </div>
            @auth
            @if(Auth::id() === $article->user_id)
            <div class="ml-auto flex items-center gap-2">
                <a href="/articles/{{ $article->slug }}/edit" class="btn btn-ghost text-xs">Edit</a>
                <form method="POST" action="/articles/{{ $article->slug }}"
                      onsubmit="return confirm('Delete this article?')">
                    @csrf @method('DELETE')
                    <button class="btn text-xs text-rust hover:bg-rust/5 border-rust/20">Delete</button>
                </form>
            </div>
            @endif
            @endauth
        </div>

        {{-- Article content (TipTap HTML output) --}}
        <div class="prose prose-lg prose-ink dark:prose-invert max-w-none
                    prose-headings:font-serif prose-headings:font-bold
                    prose-code:before:content-none prose-code:after:content-none
                    prose-pre:bg-[#1e1e2e] prose-pre:text-[#cdd6f4]">
            {!! $article->content !!}
        </div>

        {{-- Mobile vote bar --}}
        <div class="flex items-center gap-4 mt-8 pt-6 border-t border-ink-200 dark:border-ink-700 lg:hidden">
            <span class="text-sm text-ink-500">Was this helpful?</span>
            <button class="flex items-center gap-1.5 btn btn-outline text-sm px-3 py-1.5">
                <svg viewBox="0 0 20 20" width="14" fill="currentColor"><path d="M10 3l7 14H3L10 3z"/></svg>
                {{ $article->vote_count }} Upvote
            </button>
            <button class="btn btn-ghost text-sm px-3 py-1.5 text-ink-500">
                <svg viewBox="0 0 20 20" width="14" fill="currentColor"><path d="M5 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14l-5-2.5L5 18V4z"/></svg>
                Bookmark
            </button>
        </div>

        {{-- ── Comments ──────────────────────────────────────────────── --}}
        <section class="mt-10 pt-6 border-t border-ink-200 dark:border-ink-700">
            <h2 class="text-lg font-bold text-ink-900 dark:text-ink-100 mb-6">
                Comments <span class="text-ink-400 font-normal text-base">({{ $article->comments->count() }})</span>
            </h2>

            {{-- Comment form --}}
            @auth
            <form method="POST" action="/comments" class="mb-8">
                @csrf
                <input type="hidden" name="commentable_type" value="article">
                <input type="hidden" name="commentable_id"   value="{{ $article->id }}">
                <div class="flex gap-3">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" class="w-8 h-8 rounded-full object-cover shrink-0 mt-0.5" alt="">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-xs font-semibold shrink-0 mt-0.5">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="flex-1">
                        <textarea
                            name="content"
                            rows="3"
                            placeholder="Add a comment…"
                            required
                            class="w-full rounded-xl border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-4 py-3 text-sm text-ink-800 dark:text-ink-200 placeholder-ink-400 focus:outline-none focus:ring-2 focus:ring-navy/40 resize-none"
                        ></textarea>
                        <div class="mt-2 flex justify-end">
                            <button type="submit" class="btn-primary text-sm px-4 py-1.5">Post Comment</button>
                        </div>
                    </div>
                </div>
            </form>
            @else
            <div class="mb-8 p-4 rounded-xl border border-ink-200 dark:border-ink-700 text-sm text-ink-500 text-center">
                <button @click="$dispatch('open-auth','login')" class="text-navy hover:underline font-medium">Sign in</button> to leave a comment.
            </div>
            @endauth

            {{-- Comment list --}}
            @foreach($article->comments as $comment)
            <div class="flex gap-3 mb-5">
                @if($comment->user->avatar)
                    <img src="{{ $comment->user->avatar }}" class="w-8 h-8 rounded-full object-cover shrink-0 mt-0.5" alt="">
                @else
                    <div class="w-8 h-8 rounded-full bg-ink-200 dark:bg-ink-700 flex items-center justify-center text-xs font-semibold shrink-0 mt-0.5">
                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1">
                    <div class="flex items-baseline gap-2 mb-1">
                        <span class="text-sm font-semibold text-ink-900 dark:text-ink-100">{{ $comment->user->name }}</span>
                        <span class="text-xs text-ink-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-ink-700 dark:text-ink-300 leading-relaxed">{{ $comment->content }}</p>

                    {{-- Replies --}}
                    @if($comment->replies->isNotEmpty())
                    <div class="mt-3 pl-4 border-l-2 border-ink-100 dark:border-ink-800 space-y-3">
                        @foreach($comment->replies as $reply)
                        <div class="flex gap-2">
                            <div class="w-6 h-6 rounded-full bg-ink-200 dark:bg-ink-700 flex items-center justify-center text-[10px] font-semibold shrink-0">
                                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-ink-900 dark:text-ink-100">{{ $reply->user->name }}</span>
                                <p class="text-xs text-ink-600 dark:text-ink-400 mt-0.5">{{ $reply->content }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach

            @if($article->comments->isEmpty())
            <p class="text-sm text-ink-400 text-center py-6">No comments yet — be the first!</p>
            @endif
        </section>

    </article>

    {{-- ── Right sidebar ────────────────────────────────────────────── --}}
    <aside class="hidden lg:block lg:col-span-3 space-y-4">

        {{-- Author card --}}
        <div class="card p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Written by</p>
            <div class="flex items-center gap-3">
                @if($article->user->avatar)
                    <img src="{{ $article->user->avatar }}" class="w-12 h-12 rounded-full object-cover" alt="">
                @else
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white font-semibold text-lg">
                        {{ strtoupper(substr($article->user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <a href="/u/{{ $article->user->username ?? $article->user->id }}"
                       class="font-semibold text-sm text-ink-900 dark:text-ink-100 hover:text-navy block">
                        {{ $article->user->name }}
                    </a>
                    <p class="text-xs text-ink-500">{{ number_format($article->user->reputation ?? 0) }} rep</p>
                </div>
            </div>
            @if($article->user->bio)
            <p class="text-xs text-ink-500 dark:text-ink-400 mt-3 line-clamp-3">{{ $article->user->bio }}</p>
            @endif
        </div>

        {{-- Table of contents (basic heading extractor) --}}
        @php
            preg_match_all('/<h([1-3])[^>]*>(.*?)<\/h[1-3]>/i', $article->content, $matches);
            $headings = array_map(null, $matches[1], $matches[2]);
        @endphp
        @if(!empty($headings))
        <div class="card p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Contents</p>
            <ul class="space-y-1.5">
                @foreach($headings as [$level, $text])
                <li class="text-xs text-ink-600 dark:text-ink-400 hover:text-navy dark:hover:text-sky-400 cursor-pointer transition-colors"
                    style="padding-left: {{ ($level - 1) * 12 }}px">
                    {{ strip_tags($text) }}
                </li>
                @endforeach
            </ul>
        </div>
        @endif

    </aside>

</div>

</x-layouts.synapse>

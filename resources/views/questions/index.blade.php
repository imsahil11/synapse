<x-layouts.synapse title="Q&A — Synapse">

<div class="max-w-[1100px] mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-12 gap-6">

    {{-- Sidebar --}}
    <aside class="hidden lg:block lg:col-span-3 space-y-4">
        <div class="card p-4">
            <h3 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Filter</h3>
            <div class="space-y-1 text-sm">
                <a href="/questions" class="block px-2 py-1.5 rounded-md {{ !request()->has('filter') && !request('subject') ? 'bg-navy/5 text-navy font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">All Questions</a>
                <a href="/questions?filter=unanswered" class="block px-2 py-1.5 rounded-md {{ request('filter') === 'unanswered' ? 'bg-rust/5 text-rust font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">
                    Unanswered
                </a>
            </div>
            <div class="mt-4 border-t border-ink-100 dark:border-ink-800 pt-3">
                <p class="text-xs text-ink-400 mb-2">By Subject</p>
                <div class="space-y-1">
                    @foreach($subjects as $subject)
                    <a href="/questions?subject={{ $subject->slug }}"
                       class="flex items-center gap-2 px-2 py-1.5 rounded-md text-sm transition-colors
                              {{ request('subject') === $subject->slug ? 'bg-navy/5 text-navy font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">
                        <span>{{ $subject->icon }}</span><span class="truncate">{{ $subject->name }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        @auth
        <a href="/questions/ask" class="btn-primary block text-center w-full py-2.5 text-sm">+ Ask Question</a>
        @endauth
    </aside>

    {{-- Questions list --}}
    <section class="lg:col-span-9 space-y-3">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Questions</h1>
                <p class="text-sm text-ink-500 mt-0.5">{{ $questions->total() }} question{{ $questions->total() !== 1 ? 's' : '' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <form method="GET" class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search questions…"
                           class="h-9 w-52 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy/50">
                    <button class="btn btn-ghost text-sm">Go</button>
                </form>
                @auth
                <a href="/questions/ask" class="btn-primary text-sm px-4 lg:hidden">+ Ask</a>
                @endauth
            </div>
        </div>

        @if($questions->isEmpty())
        <div class="card py-20 text-center">
            <div class="text-5xl mb-4">🤔</div>
            <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-1">No questions yet</h3>
            <p class="text-sm text-ink-500 mb-5">Ask the first question in your subject!</p>
            @auth<a href="/questions/ask" class="btn-primary px-6 py-2">Ask Question</a>@endauth
        </div>
        @else
        <div class="card divide-y divide-ink-100 dark:divide-ink-800">
            @foreach($questions as $q)
            <div class="p-5 hover:bg-ink-50/60 dark:hover:bg-ink-800/40 transition-colors">
                <div class="flex gap-4">

                    {{-- Stats column --}}
                    <div class="hidden sm:flex flex-col items-center gap-2 shrink-0 w-16 text-center">
                        <div class="text-sm font-semibold {{ $q->vote_count > 0 ? 'text-teal' : 'text-ink-500' }}">
                            {{ $q->vote_count }}<br>
                            <span class="text-[10px] font-normal text-ink-400">votes</span>
                        </div>
                        <div class="text-sm font-semibold
                            {{ $q->is_answered ? 'text-white bg-teal rounded-md px-2 py-0.5' : ($q->answers_count > 0 ? 'text-teal' : 'text-ink-500') }}">
                            {{ $q->answers_count }}<br>
                            <span class="text-[10px] font-normal {{ $q->is_answered ? 'text-white/80' : 'text-ink-400' }}">answers</span>
                        </div>
                        <div class="text-xs text-ink-400">{{ $q->views }} views</div>
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('questions.show', $q->id) }}"
                           class="font-semibold text-[15px] text-ink-900 dark:text-ink-100 hover:text-navy dark:hover:text-sky-400 transition-colors leading-snug block mb-2">
                            {{ $q->title }}
                        </a>

                        <p class="text-sm text-ink-500 dark:text-ink-400 line-clamp-2 mb-3">
                            {{ \Illuminate\Support\Str::limit($q->body, 200) }}
                        </p>

                        <div class="flex items-center gap-2 flex-wrap">
                            @if($q->subject)
                            <span class="chip text-[10px]">{{ $q->subject->icon }} {{ $q->subject->code }}</span>
                            @endif
                            @foreach($q->tags->take(4) as $tag)
                            <span class="chip text-[10px]">{{ $tag->name }}</span>
                            @endforeach

                            <div class="ml-auto flex items-center gap-2 text-xs text-ink-400">
                                <div class="w-4 h-4 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-[8px] font-bold text-white">
                                    {{ strtoupper(substr($q->user->name, 0, 1)) }}
                                </div>
                                <span>{{ $q->user->name }}</span>
                                <span>·</span>
                                <span>{{ $q->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($questions->hasPages())
        <div class="mt-4">{{ $questions->links() }}</div>
        @endif
        @endif
    </section>

</div>

</x-layouts.synapse>

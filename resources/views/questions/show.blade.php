<x-layouts.synapse :title="$question->title . ' — Synapse'">

<div class="max-w-[1000px] mx-auto px-4 py-8">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-ink-400 mb-6">
        <a href="/questions" class="hover:text-navy transition-colors">Q&A</a>
        <svg viewBox="0 0 12 12" width="10" fill="currentColor" class="opacity-40"><path d="M4 2l4 4-4 4"/></svg>
        <span class="truncate text-ink-600 dark:text-ink-400">{{ \Illuminate\Support\Str::limit($question->title, 60) }}</span>
    </div>

    {{-- ── QUESTION ─────────────────────────────────────────────────── --}}
    <div class="card mb-6">
        <div class="p-6 border-b border-ink-100 dark:border-ink-800">

            {{-- Title --}}
            <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100 leading-tight mb-3">
                {{ $question->title }}
            </h1>

            {{-- Meta row --}}
            <div class="flex items-center gap-3 flex-wrap text-xs text-ink-400 mb-4">
                <span>Asked {{ $question->created_at->diffForHumans() }}</span>
                <span>·</span>
                <span>{{ number_format($question->views) }} views</span>
                <span>·</span>
                <span>{{ $question->vote_count }} votes</span>
                @if($question->is_answered)
                <span>·</span>
                <span class="text-teal font-semibold flex items-center gap-1">
                    <svg viewBox="0 0 16 16" width="12" fill="currentColor"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg>
                    Answered
                </span>
                @endif
                @if($question->subject)
                <span>·</span>
                <a href="/questions?subject={{ $question->subject->slug }}"
                   class="chip text-[10px] hover:bg-navy/10 hover:text-navy transition-colors">
                    {{ $question->subject->icon }} {{ $question->subject->name }}
                </a>
                @endif
            </div>

            {{-- Tags --}}
            @if($question->tags->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 mb-5">
                @foreach($question->tags as $tag)
                <a href="/questions?tag={{ $tag->slug }}" class="chip text-xs hover:bg-navy/10 hover:text-navy transition-colors">{{ $tag->name }}</a>
                @endforeach
            </div>
            @endif

            <div class="flex gap-4">
                {{-- Vote column --}}
                <div class="flex flex-col items-center gap-1 pt-1 shrink-0"
                     x-data="{
                         vote: {{ $userQuestionVote ?? 'null' }},
                         count: {{ $question->vote_count }},
                         async cast(val) {
                             if (!{{ Auth::check() ? 'true' : 'false' }}) { $dispatch('open-auth','login'); return; }
                             const prev = this.vote;
                             this.vote  = (prev === val) ? null : val;
                             this.count += (this.vote === 1 ? 1 : this.vote === -1 ? -1 : 0) - (prev === 1 ? 1 : prev === -1 ? -1 : 0);
                             await fetch('/votes', { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}, body: JSON.stringify({votable_type:'question', votable_id:{{ $question->id }}, value:val}) });
                         }
                     }">
                    <button @click="cast(1)" :class="vote===1?'text-navy bg-navy/10':'text-ink-400 hover:text-navy hover:bg-navy/5'"
                            class="p-2 rounded-lg transition-colors">
                        <svg viewBox="0 0 20 20" width="20" fill="currentColor"><path d="M10 3l7 14H3L10 3z"/></svg>
                    </button>
                    <span x-text="count" class="text-lg font-bold text-ink-700 dark:text-ink-300 leading-none"></span>
                    <button @click="cast(-1)" :class="vote===-1?'text-rust bg-rust/10':'text-ink-400 hover:text-rust hover:bg-rust/5'"
                            class="p-2 rounded-lg transition-colors">
                        <svg viewBox="0 0 20 20" width="20" fill="currentColor"><path d="M10 17L3 3h14L10 17z"/></svg>
                    </button>
                    {{-- Bookmark toggle --}}
                    <div class="mt-2" x-data="{ saved: {{ $isBookmarked ? 'true' : 'false' }}, busy: false }">
                        <button @click="
                            @auth
                                if (busy) return;
                                busy = true;
                                fetch('{{ route('bookmarks.toggle') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ bookmarkable_type: 'question', bookmarkable_id: {{ $question->id }} })
                                }).then(r => r.json()).then(d => { saved = d.bookmarked; }).finally(() => busy = false);
                            @else
                                $dispatch('open-auth', 'login')
                            @endauth
                            "
                            :class="saved ? 'text-navy bg-navy/10' : 'text-ink-300 hover:text-navy hover:bg-navy/5'"
                            :title="saved ? 'Remove bookmark' : 'Bookmark'"
                            class="p-2 rounded-lg transition-colors">
                            <svg viewBox="0 0 16 16" width="16" :fill="saved ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.2"><path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2z"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Question body --}}
                <div class="flex-1 min-w-0">
                    <div class="prose prose-ink dark:prose-invert max-w-none text-sm leading-relaxed
                                prose-code:before:content-none prose-code:after:content-none">
                        {!! nl2br(e($question->body)) !!}
                    </div>

                    {{-- Author card --}}
                    <div class="mt-6 flex items-center justify-between flex-wrap gap-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white text-xs font-semibold">
                                {{ strtoupper(substr($question->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="/u/{{ $question->user->username ?? $question->user->id }}"
                                   class="text-sm font-semibold text-ink-900 dark:text-ink-100 hover:text-navy transition-colors">
                                    {{ $question->user->name }}
                                </a>
                                <p class="text-xs text-ink-400">{{ number_format($question->user->reputation ?? 0) }} rep</p>
                            </div>
                        </div>
                        @auth
                        @if(Auth::id() === $question->user_id)
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('questions.destroy', $question->id) }}"
                                  onsubmit="return confirm('Delete this question?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-rust hover:underline">Delete</button>
                            </form>
                        </div>
                        @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── ANSWERS ──────────────────────────────────────────────────── --}}
    <h2 class="text-lg font-bold text-ink-900 dark:text-ink-100 mb-4">
        {{ $question->answers->count() }} {{ Str::plural('Answer', $question->answers->count()) }}
    </h2>

    @foreach($question->answers as $answer)
    <div id="answer-{{ $answer->id }}"
         class="card mb-4 {{ $answer->is_accepted ? 'ring-2 ring-teal' : '' }}">
        <div class="p-6">
            @if($answer->is_accepted)
            <div class="flex items-center gap-2 text-teal text-xs font-semibold mb-4 pb-3 border-b border-teal/20">
                <svg viewBox="0 0 16 16" width="14" fill="currentColor"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg>
                Accepted Answer
            </div>
            @endif

            <div class="flex gap-4">
                {{-- Answer vote column --}}
                @php $avote = $answerVotes[$answer->id] ?? null; @endphp
                <div class="flex flex-col items-center gap-1 shrink-0"
                     x-data="{
                         vote: {{ $avote ?? 'null' }},
                         count: {{ $answer->vote_count }},
                         async cast(val) {
                             if (!{{ Auth::check() ? 'true' : 'false' }}) { $dispatch('open-auth','login'); return; }
                             const prev = this.vote;
                             this.vote  = (prev === val) ? null : val;
                             this.count += (this.vote===1?1:this.vote===-1?-1:0) - (prev===1?1:prev===-1?-1:0);
                             await fetch('/votes', { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}, body: JSON.stringify({votable_type:'answer', votable_id:{{ $answer->id }}, value:val}) });
                         }
                     }">
                    <button @click="cast(1)" :class="vote===1?'text-navy bg-navy/10':'text-ink-400 hover:text-navy hover:bg-navy/5'"
                            class="p-1.5 rounded-lg transition-colors">
                        <svg viewBox="0 0 20 20" width="18" fill="currentColor"><path d="M10 3l7 14H3L10 3z"/></svg>
                    </button>
                    <span x-text="count" class="text-sm font-bold text-ink-700 dark:text-ink-300 leading-none"></span>
                    <button @click="cast(-1)" :class="vote===-1?'text-rust bg-rust/10':'text-ink-400 hover:text-rust hover:bg-rust/5'"
                            class="p-1.5 rounded-lg transition-colors">
                        <svg viewBox="0 0 20 20" width="18" fill="currentColor"><path d="M10 17L3 3h14L10 17z"/></svg>
                    </button>
                    {{-- Accept tick (question author only) --}}
                    @auth
                    @if(Auth::id() === $question->user_id)
                    <form method="POST" action="{{ route('answers.accept', [$question->id, $answer->id]) }}">
                        @csrf
                        <button type="submit" title="{{ $answer->is_accepted ? 'Unaccept' : 'Accept this answer' }}"
                                class="mt-1 p-1.5 rounded-lg transition-colors {{ $answer->is_accepted ? 'text-teal bg-teal/10' : 'text-ink-300 hover:text-teal hover:bg-teal/10' }}">
                            <svg viewBox="0 0 16 16" width="18" fill="currentColor"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg>
                        </button>
                    </form>
                    @endif
                    @endauth
                </div>

                {{-- Answer content --}}
                <div class="flex-1 min-w-0">
                    <div class="prose prose-ink dark:prose-invert max-w-none text-sm leading-relaxed prose-code:before:content-none prose-code:after:content-none">
                        {!! nl2br(e($answer->content)) !!}
                    </div>

                    {{-- Answer meta --}}
                    <div class="mt-5 flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            @if($answer->user->avatar)
                                <img src="{{ $answer->user->avatar }}" class="w-7 h-7 rounded-full object-cover" alt="">
                            @else
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-teal to-navy flex items-center justify-center text-white text-[10px] font-semibold">
                                    {{ strtoupper(substr($answer->user->name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <a href="/u/{{ $answer->user->username ?? $answer->user->id }}"
                                   class="text-xs font-semibold text-ink-900 dark:text-ink-100 hover:text-navy">
                                    {{ $answer->user->name }}
                                </a>
                                <p class="text-[10px] text-ink-400">{{ $answer->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            {{-- Reply button --}}
                            @auth
                            <button
                                x-data
                                @click="$dispatch('toggle-comment-form-{{ $answer->id }}')"
                                class="text-xs text-ink-500 hover:text-navy transition-colors">
                                Add comment
                            </button>
                            @endauth
                            @auth
                            @if(Auth::id() === $answer->user_id)
                            <form method="POST" action="{{ route('answers.destroy', $answer->id) }}"
                                  onsubmit="return confirm('Delete this answer?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-rust hover:underline">Delete</button>
                            </form>
                            @endif
                            @endauth
                        </div>
                    </div>

                    {{-- Answer comments --}}
                    @if($answer->comments->isNotEmpty())
                    <div class="mt-4 pl-4 border-l-2 border-ink-100 dark:border-ink-800 space-y-3">
                        @foreach($answer->comments as $comment)
                        <div class="flex gap-2">
                            <div class="w-5 h-5 rounded-full bg-ink-200 dark:bg-ink-700 flex items-center justify-center text-[9px] font-semibold shrink-0 mt-0.5">
                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-ink-900 dark:text-ink-100">{{ $comment->user->name }}</span>
                                <span class="text-xs text-ink-400 ml-1">{{ $comment->created_at->diffForHumans() }}</span>
                                <p class="text-xs text-ink-600 dark:text-ink-400 mt-0.5">{{ $comment->content }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    {{-- Inline comment form (togglable) --}}
                    @auth
                    <div x-data="{ show: false }"
                         @toggle-comment-form-{{ $answer->id }}.window="show = !show"
                         x-show="show" x-cloak class="mt-3">
                        <form method="POST" action="{{ route('comments.store') }}" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="commentable_type" value="answer">
                            <input type="hidden" name="commentable_id"   value="{{ $answer->id }}">
                            <input
                                type="text"
                                name="content"
                                placeholder="Add a comment…"
                                required
                                class="flex-1 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-navy/50"
                            >
                            <button type="submit" class="btn-primary text-xs px-3 py-2">Post</button>
                        </form>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    @endforeach

    @if($question->answers->isEmpty())
    <div class="card py-12 text-center mb-6">
        <div class="text-4xl mb-3">💬</div>
        <p class="text-ink-500 dark:text-ink-400 text-sm">No answers yet — be the first to help!</p>
    </div>
    @endif

    {{-- ── POST AN ANSWER ───────────────────────────────────────────── --}}
    <div class="card p-6" id="answer-form">
        <h2 class="text-lg font-bold text-ink-900 dark:text-ink-100 mb-4">Your Answer</h2>

        @auth
        <form method="POST" action="{{ route('answers.store', $question->id) }}">
            @csrf

            @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-rust/10 border border-rust/20 text-sm text-rust">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
            @endif

            <textarea
                name="content"
                rows="10"
                required
                minlength="10"
                placeholder="Write a detailed, helpful answer. Minimum 10 characters."
                class="w-full rounded-xl border {{ $errors->has('content') ? 'border-rust' : 'border-ink-200 dark:border-ink-700' }} bg-white dark:bg-ink-900 px-4 py-3 text-sm text-ink-800 dark:text-ink-200 font-mono focus:outline-none focus:ring-2 focus:ring-navy/50 resize-y mb-4"
            >{{ old('content') }}</textarea>
            <div class="flex items-center justify-between">
                <p class="text-xs text-ink-400">Plain text · minimum 10 characters</p>
                <button type="submit" class="btn-primary px-8 py-2.5">Post Answer</button>
            </div>
        </form>
        @else
        <div class="py-8 text-center">
            <p class="text-sm text-ink-500 mb-4">You need to be signed in to answer questions.</p>
            <button @click="$dispatch('open-auth','login')" class="btn-primary px-6 py-2">Sign in to Answer</button>
        </div>
        @endauth
    </div>

</div>

</x-layouts.synapse>

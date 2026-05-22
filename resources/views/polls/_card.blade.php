{{--
    Inline poll card — used in dashboard "For You" and "My Posts" tabs.
    Expects: $entry (array with 'item', 'ts'), $userVotedPolls (collection keyed by poll_id)
    Optional: $showAuthor (bool, default true)
--}}
@php
    $poll      = $entry['item'];
    $pollOpts  = $poll->options->map(fn($o) => ['id' => $o->id, 'text' => $o->text, 'votes' => $o->votes_count])->toArray();
    $initVoted = $userVotedPolls->get($poll->id);   // null or option_id
    $initTotal = $poll->options->sum('votes_count');
    $isClosed  = $poll->isClosed();
    $showAuthor = $showAuthor ?? true;
@endphp

<div class="p-5 hover:bg-ink-50/70 dark:hover:bg-ink-800/40 transition-colors"
     x-data="{
         opts:    {{ Js::from($pollOpts) }},
         voted:   {{ $initVoted ? $initVoted : 'null' }},
         total:   {{ $initTotal }},
         closed:  {{ $isClosed ? 'true' : 'false' }},
         loading: false,
         async pick(id) {
             if (this.closed || this.loading || this.voted === id) return;
             this.loading = true;
             try {
                 const res = await fetch('{{ route('polls.vote', $poll->id) }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                         'Accept': 'application/json',
                     },
                     body: JSON.stringify({ option_id: id }),
                 });
                 if (!res.ok) return;
                 const d = await res.json();
                 this.voted = d.voted_option_id;
                 this.total = d.total;
                 d.options.forEach(o => {
                     const opt = this.opts.find(x => x.id === o.id);
                     if (opt) opt.votes = o.votes_count;
                 });
             } finally { this.loading = false; }
         },
         pct(opt) { return this.total > 0 ? Math.round(opt.votes / this.total * 100) : 0; }
     }">

    {{-- badges row --}}
    <div class="flex items-center gap-2 mb-2.5 flex-wrap">
        <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-[#A16207]/8 text-[#A16207]">
            <svg viewBox="0 0 20 20" width="9" fill="currentColor"><path d="M2 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-5zm6-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V7zm6-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V4z"/></svg>
            Poll
        </span>
        @if($poll->subject)
        <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-ink-100 dark:bg-ink-700 text-ink-600 dark:text-ink-300">{{ $poll->subject->code }}</span>
        @endif
        @if($isClosed)
        <span class="text-[10.5px] font-medium text-rust">Closed</span>
        @elseif($poll->closes_at)
        <span class="text-[10.5px] text-[#A16207]">Closes {{ $poll->closes_at->diffForHumans() }}</span>
        @endif
    </div>

    {{-- question --}}
    <p class="font-semibold text-ink-900 dark:text-ink-100 text-[15px] leading-snug mb-1">{{ $poll->question }}</p>

    @if($poll->description)
    <p class="text-[13px] text-ink-500 dark:text-ink-400 mb-3">{{ $poll->description }}</p>
    @else
    <div class="mb-3"></div>
    @endif

    {{-- options --}}
    <div class="space-y-2 mb-4">
        <template x-for="opt in opts" :key="opt.id">
            <div>
                {{-- before voting: radio-style row --}}
                <button x-show="!voted"
                        @click="pick(opt.id)"
                        :disabled="loading"
                        class="w-full text-left flex items-center gap-2.5 px-3 py-2.5 rounded-xl border transition-all group"
                        :class="loading
                            ? 'opacity-60 cursor-wait border-ink-200 dark:border-ink-800'
                            : 'cursor-pointer border-ink-200 dark:border-ink-800 hover:border-ink-400 dark:hover:border-ink-600 hover:bg-ink-50 dark:hover:bg-ink-800/60'">
                    <span class="w-3.5 h-3.5 rounded-full border-2 border-ink-300 dark:border-ink-600 shrink-0 transition-colors group-hover:border-ink-600 dark:group-hover:border-ink-400"></span>
                    <span class="text-[13.5px] text-ink-700 dark:text-ink-300" x-text="opt.text"></span>
                </button>

                {{-- after voting: clickable percentage bar (click a different one to change) --}}
                <button x-show="voted"
                        @click="!closed && pick(opt.id)"
                        class="relative w-full h-10 rounded-xl overflow-hidden border transition-all text-left"
                        :class="[
                            voted === opt.id
                                ? 'border-ink-800 dark:border-ink-200'
                                : 'border-ink-200 dark:border-ink-800',
                            !closed && voted !== opt.id
                                ? 'cursor-pointer hover:border-ink-500 dark:hover:border-ink-500'
                                : (closed ? 'cursor-default' : 'cursor-default')
                        ]">
                    {{-- fill bar --}}
                    <div class="absolute top-0 left-0 h-full transition-all duration-500 ease-out"
                         :class="voted === opt.id
                             ? 'bg-ink-900/10 dark:bg-ink-100/10'
                             : 'bg-ink-100 dark:bg-ink-800'"
                         :style="'width:' + pct(opt) + '%'"></div>
                    {{-- label + pct --}}
                    <div class="relative flex items-center justify-between px-3 h-full gap-2">
                        <span class="text-[13.5px] truncate flex items-center gap-1.5"
                              :class="voted === opt.id
                                  ? 'font-semibold text-ink-900 dark:text-ink-100'
                                  : 'text-ink-600 dark:text-ink-400'">
                            <template x-if="voted === opt.id">
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-ink-800 dark:text-ink-200"><path d="m5 12 5 5L20 7"/></svg>
                            </template>
                            <span x-text="opt.text"></span>
                        </span>
                        <span class="text-[12px] font-semibold tabular-nums shrink-0"
                              :class="voted === opt.id ? 'text-ink-900 dark:text-ink-100' : 'text-ink-400'"
                              x-text="pct(opt) + '%'"></span>
                    </div>
                </button>
            </div>
        </template>
    </div>

    {{-- footer --}}
    <div class="flex items-center gap-2 text-xs text-ink-400 dark:text-ink-500 flex-wrap">
        @if($showAuthor && isset($poll->user))
        <span class="flex items-center gap-1.5">
            @if($poll->user->avatar)
                <img src="{{ $poll->user->avatar }}" class="w-4 h-4 rounded-full object-cover" alt="">
            @else
                <div class="w-4 h-4 rounded-full bg-ink-200 dark:bg-ink-800 flex items-center justify-center text-[8px] font-bold text-ink-600 dark:text-ink-300 select-none">{{ $poll->user->avatar_initials[0] ?? '?' }}</div>
            @endif
            <a href="{{ route('profile.show', $poll->user->username ?? $poll->user->id) }}" class="hover:underline font-medium text-ink-500 dark:text-ink-400">{{ $poll->user->name }}</a>
        </span>
        <span>·</span>
        @endif
        <span x-text="total + (total === 1 ? ' vote' : ' votes')">{{ $initTotal }} {{ Str::plural('vote', $initTotal) }}</span>
        <span>·</span>
        <span>{{ $entry['ts']->diffForHumans(null, true) }}</span>
        {{-- hint: open polls can have their vote changed --}}
        <span x-show="voted && !closed" class="text-[10.5px] text-ink-300 dark:text-ink-600 italic">tap another to change</span>
        <a href="{{ route('polls.show', $poll->id) }}" class="ml-auto text-[11px] hover:text-ink-700 dark:hover:text-ink-200 transition-colors">View →</a>
    </div>
</div>

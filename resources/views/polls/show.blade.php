<x-layouts.synapse :title="$poll->question . ' — Synapse'">
<div class="max-w-2xl mx-auto px-4 py-8">

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition
         class="mb-4 flex items-center gap-3 p-4 rounded-xl bg-teal/10 border border-teal/20 text-sm text-teal font-medium">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
        {{ session('success') }}
        <button @click="show = false" class="ml-auto opacity-60 hover:opacity-100 transition-opacity">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

    <div class="card p-6">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 mb-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-[#7C3AED]/8 text-[#7C3AED]">
                    <svg viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Poll
                </span>
                @if($poll->subject)
                <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset text-navy ring-navy/25 bg-navy/5">{{ $poll->subject->code }}</span>
                @endif
                @if($poll->isClosed())
                <span class="inline-flex items-center px-1.5 h-5 rounded-full text-[10.5px] font-semibold text-rust bg-rust/8">Closed</span>
                @elseif($poll->closes_at)
                <span class="inline-flex items-center px-1.5 h-5 rounded-full text-[10.5px] font-semibold text-[#A16207] bg-[#A16207]/8">Closes {{ $poll->closes_at->diffForHumans() }}</span>
                @endif
            </div>
        </div>

        <h1 class="text-[20px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-snug mb-1 mt-3">{{ $poll->question }}</h1>

        @if($poll->description)
        <p class="text-[13.5px] text-ink-500 dark:text-ink-400 leading-relaxed mb-4">{{ $poll->description }}</p>
        @endif

        {{-- Author + date --}}
        <div class="flex items-center gap-2 text-[12px] text-ink-400 mb-6">
            @if($poll->user->avatar)
                <img src="{{ $poll->user->avatar }}" class="w-5 h-5 rounded-full object-cover" alt="">
            @else
                <div class="w-5 h-5 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-[9px] font-bold text-white select-none">{{ $poll->user->avatar_initials[0] ?? '?' }}</div>
            @endif
            <a href="{{ route('profile.show', $poll->user->username ?? $poll->user->id) }}" class="hover:underline">{{ $poll->user->name }}</a>
            <span class="text-ink-300 dark:text-ink-700">·</span>
            <span>{{ $poll->created_at->diffForHumans() }}</span>
            <span class="text-ink-300 dark:text-ink-700">·</span>
            <span>{{ $total }} {{ Str::plural('vote', $total) }}</span>
        </div>

        {{-- Options — vote form or results --}}
        @auth
            @if($voted || $poll->isClosed())
            {{-- Show results --}}
            <div class="space-y-3">
                @foreach($poll->options as $option)
                @php $pct = $option->percentage($total); @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[13.5px] text-ink-800 dark:text-ink-200 font-{{ $voted?->poll_option_id === $option->id ? 'semibold' : 'normal' }}">
                            {{ $option->text }}
                            @if($voted?->poll_option_id === $option->id)
                            <svg class="inline w-3.5 h-3.5 text-teal ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                            @endif
                        </span>
                        <span class="text-[12px] text-ink-500 tabular-nums">{{ $pct }}%</span>
                    </div>
                    <div class="h-2 rounded-full bg-ink-100 dark:bg-ink-800 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $voted?->poll_option_id === $option->id ? 'bg-ink-950 dark:bg-ink-50' : 'bg-ink-300 dark:bg-ink-600' }}"
                             style="width: {{ $pct }}%"></div>
                    </div>
                    <p class="text-[11px] text-ink-400 mt-0.5">{{ $option->votes_count }} {{ Str::plural('vote', $option->votes_count) }}</p>
                </div>
                @endforeach
            </div>
            @if($voted)
            <p class="text-[12px] text-ink-400 mt-4">You voted · <span class="font-medium text-ink-600 dark:text-ink-400">{{ $voted->option->text }}</span></p>
            @endif

            @else
            {{-- Vote form --}}
            <form method="POST" action="{{ route('polls.vote', $poll) }}">
                @csrf
                <div class="space-y-2.5 mb-5">
                    @foreach($poll->options as $option)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-ink-200 dark:border-ink-800 hover:border-ink-400 dark:hover:border-ink-600 cursor-pointer transition-colors has-[:checked]:border-ink-900 dark:has-[:checked]:border-ink-100 has-[:checked]:bg-ink-950/5 dark:has-[:checked]:bg-ink-50/5 group">
                        <input type="radio" name="option_id" value="{{ $option->id }}"
                               class="w-4 h-4 accent-current text-ink-950 dark:text-ink-50 cursor-pointer">
                        <span class="text-[13.5px] text-ink-800 dark:text-ink-200 select-none">{{ $option->text }}</span>
                    </label>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-primary h-9 px-5">Cast vote</button>
            </form>
            @endif

        @else
        {{-- Guest — show options without voting --}}
        <div class="space-y-2.5 mb-5">
            @foreach($poll->options as $option)
            <div class="flex items-center gap-3 p-3 rounded-xl border border-ink-200 dark:border-ink-800 opacity-60">
                <div class="w-4 h-4 rounded-full border-2 border-ink-300 shrink-0"></div>
                <span class="text-[13.5px] text-ink-700 dark:text-ink-300">{{ $option->text }}</span>
            </div>
            @endforeach
        </div>
        <button @click="$dispatch('open-auth','login')" class="btn btn-primary h-9 px-5">Sign in to vote</button>
        @endauth

    </div>
</div>
</x-layouts.synapse>

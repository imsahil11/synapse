@php
// map subject code to color for dept badges, matches the landing page palette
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

$acceptedAnswers = $answers->where('is_accepted', true)->count();
$totalViews      = $articles->sum('views');
@endphp

<x-layouts.synapse :title="$user->name . ' — Synapse'">
<div class="max-w-[1100px] mx-auto px-4 pt-6 pb-16">

    {{-- ── Header card ───────────────────────────────────────────────────────── --}}
    <div class="card p-8 mb-4">

        <div class="flex items-start gap-8">

            {{-- Avatar — circular, professional app style. Inline styles ensure size is locked. --}}
            @if($user->avatar)
                <img src="{{ $user->avatar }}"
                     style="width: 144px; height: 144px; min-width: 144px;"
                     class="rounded-full object-cover ring-2 ring-white dark:ring-ink-900 shadow-md outline outline-1 outline-ink-200 dark:outline-ink-800 shrink-0"
                     alt="{{ $user->name }}">
            @else
                <div style="width: 144px; height: 144px; min-width: 144px;"
                     class="rounded-full bg-gradient-to-br from-navy via-teal to-navy/80 flex items-center justify-center ring-2 ring-white dark:ring-ink-900 shadow-md outline outline-1 outline-ink-200 dark:outline-ink-800 shrink-0">
                    <span style="font-size: 56px; line-height: 1;" class="text-white font-semibold tracking-tight select-none">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                </div>
            @endif

            {{-- Info column — flex-col with consistent vertical rhythm --}}
            <div class="flex-1 min-w-0 self-stretch flex flex-col">

                {{-- Top row: name+chips on left, action button on right --}}
                <div class="flex items-start justify-between gap-4 mb-1">

                    {{-- Name + chips --}}
                    <div class="flex items-center gap-2 flex-wrap min-w-0">
                        <h1 class="text-[22px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-tight">
                            {{ $user->name }}
                        </h1>

                        @if($user->role === 'admin')
                        <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset text-navy ring-navy/25 bg-navy/5">
                            Admin
                        </span>
                        @elseif($user->role === 'moderator')
                        <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset text-teal ring-teal/25 bg-teal/5">
                            Mod
                        </span>
                        @endif

                        @foreach($user->badges as $badge)
                        <span class="inline-flex items-center gap-1 px-1.5 h-5 rounded-full text-[10.5px] font-medium text-[#A16207] bg-[#A16207]/8 ring-1 ring-inset ring-[#A16207]/20"
                              title="{{ $badge->name }}{{ $badge->pivot->earned_at ? ' · earned ' . \Carbon\Carbon::parse($badge->pivot->earned_at)->format('M Y') : '' }}">
                            <span class="text-[11px] leading-none">{{ $badge->icon ?? '🏅' }}</span>
                            {{ $badge->name }}
                        </span>
                        @endforeach
                    </div>

                    {{-- Action button — shrink-0 keeps it from collapsing --}}
                    <div class="shrink-0">
                        @if($isOwner)
                            <a href="{{ route('profile.edit.settings') }}"
                               style="padding: 0 22px; height: 40px;" class="rounded-lg text-[13.5px] font-medium inline-flex items-center justify-center gap-2.5 border border-ink-200 dark:border-ink-800 text-ink-700 dark:text-ink-300 bg-white dark:bg-ink-900 hover:border-ink-300 dark:hover:border-ink-700 transition-colors whitespace-nowrap">
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                Edit profile
                            </a>
                        @elseif(Auth::check())
                            <div x-data="{ following: {{ $isFollowing ? 'true' : 'false' }}, loading: false }">
                                <button
                                    @click="
                                        loading = true;
                                        fetch('{{ route('users.follow', $user->id) }}', {
                                            method: 'POST',
                                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                        }).then(() => { following = !following; loading = false; })
                                    "
                                    :disabled="loading"
                                    :class="following
                                        ? 'border border-ink-200 dark:border-ink-800 text-ink-700 dark:text-ink-300 bg-white dark:bg-ink-900 hover:border-rust/40 hover:text-rust hover:bg-rust/5'
                                        : 'bg-ink-950 dark:bg-ink-50 text-ink-50 dark:text-ink-950 border border-ink-950 dark:border-ink-50 hover:opacity-90'"
                                    style="padding: 0 22px; height: 40px;"
                                    class="rounded-lg text-[13.5px] font-medium inline-flex items-center justify-center gap-2.5 transition-colors disabled:opacity-60 whitespace-nowrap">
                                    <template x-if="!following">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                    </template>
                                    <template x-if="following">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                    </template>
                                    <span x-text="following ? 'Following' : 'Follow'"></span>
                                </button>
                            </div>
                        @else
                            <button @click="$dispatch('open-auth', 'login')"
                                    style="padding: 0 22px; height: 40px;"
                                    class="rounded-lg text-[13.5px] font-medium bg-ink-950 dark:bg-ink-50 text-ink-50 dark:text-ink-950 hover:opacity-90 transition-opacity inline-flex items-center justify-center gap-2.5 whitespace-nowrap">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                Follow
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Meta line --}}
                <div class="flex items-center gap-1.5 text-[13px] text-ink-500 dark:text-ink-400 mt-1 flex-wrap">
                    <span class="font-mono text-ink-400 dark:text-ink-500">{{ '@'.$user->username }}</span>
                    @if($user->department)
                    <span class="text-ink-300 dark:text-ink-700">·</span>
                    <span>{{ $user->department }}</span>
                    @endif
                    @if($user->year)
                    <span class="text-ink-300 dark:text-ink-700">·</span>
                    <span>{{ $user->year }} Year</span>
                    @endif
                    <span class="text-ink-300 dark:text-ink-700">·</span>
                    <span>Joined {{ $user->created_at->format('M Y') }}</span>
                </div>

                {{-- Bio --}}
                @if($user->bio)
                <p class="text-[13.5px] leading-relaxed text-ink-700 dark:text-ink-300 mt-3 max-w-2xl">
                    {{ $user->bio }}
                </p>
                @endif

                {{-- Inline stats strip — pushed to bottom of info column to align with avatar bottom --}}
                <div class="flex items-center gap-5 mt-auto pt-4 border-t border-ink-100 dark:border-ink-900 flex-wrap">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-[15px] font-semibold tabular-nums text-ink-950 dark:text-ink-50">{{ number_format($user->reputation ?? 0) }}</span>
                        <span class="text-[11.5px] text-ink-500">reputation</span>
                    </div>
                    <span class="w-px h-3.5 bg-ink-200 dark:bg-ink-800"></span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-[15px] font-semibold tabular-nums text-ink-950 dark:text-ink-50">{{ number_format($followersCount) }}</span>
                        <span class="text-[11.5px] text-ink-500">{{ Str::plural('follower', $followersCount) }}</span>
                    </div>
                    <span class="w-px h-3.5 bg-ink-200 dark:bg-ink-800"></span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-[15px] font-semibold tabular-nums text-ink-950 dark:text-ink-50">{{ number_format($followingCount) }}</span>
                        <span class="text-[11.5px] text-ink-500">following</span>
                    </div>
                    <span class="w-px h-3.5 bg-ink-200 dark:bg-ink-800"></span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-[15px] font-semibold tabular-nums text-ink-950 dark:text-ink-50">{{ number_format($acceptedAnswers) }}</span>
                        <span class="text-[11.5px] text-ink-500">accepted</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Tab bar + content ─────────────────────────────────────────────────── --}}
    <div x-data="{ tab: 'articles' }">

        {{-- Sticky tab bar (matches landing page style) --}}
        <div class="sticky top-12 z-20 bg-ink-50/95 dark:bg-ink-950/95 backdrop-blur border-b border-ink-200 dark:border-ink-800 -mx-2 px-2 mb-4">
            <nav class="flex items-center gap-1 overflow-x-auto scroll-thin">
                @foreach([
                    'articles'  => ['label' => 'Articles',   'count' => $articles->count()],
                    'questions' => ['label' => 'Questions',  'count' => $questions->count()],
                    'answers'   => ['label' => 'Answers',    'count' => $answers->count()],
                    'documents' => ['label' => 'Documents',  'count' => $documents->count()],
                ] as $key => $item)
                <button @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}'
                            ? 'text-ink-950 dark:text-ink-50 font-medium'
                            : 'text-ink-500 hover:text-ink-800 dark:hover:text-ink-200 transition-colors'"
                        class="relative h-11 inline-flex items-center gap-1.5 px-3 text-[13px] rounded-md whitespace-nowrap">
                    {{ $item['label'] }}
                    <span :class="tab === '{{ $key }}' ? 'bg-ink-950 dark:bg-ink-50 text-ink-50 dark:text-ink-950' : 'bg-ink-100 dark:bg-ink-900 text-ink-500'"
                          class="inline-flex items-center justify-center min-w-[18px] h-[17px] px-1 rounded-full text-[10px] font-semibold tabular-nums leading-none transition-colors">
                        {{ $item['count'] }}
                    </span>
                    <span x-show="tab === '{{ $key }}'" class="absolute bottom-0 left-3 right-3 h-[2px] bg-ink-950 dark:bg-ink-50 rounded-t-full"></span>
                </button>
                @endforeach
            </nav>
        </div>

        {{-- ── Articles tab ─────────────────────────────────────────────────── --}}
        <div x-show="tab === 'articles'" class="space-y-2.5">
            @forelse($articles as $article)
            <a href="{{ route('articles.show', $article->slug) }}"
               class="block card p-4 hover:border-ink-300 dark:hover:border-ink-700 transition-colors group">
                <div class="flex items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap mb-2">
                            <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-navy/8 text-navy">
                                <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/></svg>
                                Article
                            </span>
                            @if($article->subject)
                            <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset {{ $deptColor($article->subject->code) }}">
                                {{ $article->subject->code }}
                            </span>
                            @endif
                            @if($article->status === 'draft')
                            <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset text-[#A16207] ring-[#A16207]/25 bg-[#A16207]/5">
                                Draft
                            </span>
                            @endif
                        </div>

                        <h3 class="text-[15.5px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-snug group-hover:text-navy dark:group-hover:text-sky-400 transition-colors line-clamp-1 mb-1">
                            {{ $article->title }}
                        </h3>
                        @if($article->excerpt)
                        <p class="text-[13px] leading-relaxed text-ink-500 dark:text-ink-400 line-clamp-1 mb-2">{{ $article->excerpt }}</p>
                        @endif

                        <div class="flex items-center gap-3 text-[11.5px] text-ink-400 dark:text-ink-500 tabular-nums">
                            <span class="flex items-center gap-1">
                                <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                {{ $article->vote_count }}
                            </span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ number_format($article->views) }} views</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ $article->read_time }} min read</span>
                            @if($article->published_at)
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ $article->published_at->diffForHumans(null, true) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
            @empty
            <div class="card p-12 text-center">
                <p class="text-sm text-ink-400 dark:text-ink-500">No articles yet.</p>
            </div>
            @endforelse
        </div>

        {{-- ── Questions tab ────────────────────────────────────────────────── --}}
        <div x-show="tab === 'questions'" x-cloak class="space-y-2.5">
            @forelse($questions as $question)
            <a href="{{ route('questions.show', $question->id) }}"
               class="block card p-4 hover:border-ink-300 dark:hover:border-ink-700 transition-colors group">
                <div class="flex items-center gap-2 flex-wrap mb-2">
                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-[#7C3AED]/8 text-[#7C3AED]">
                        <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.12 2.59-2.716 2.934C11.226 13 11 13.466 11 14v1"/><circle cx="11" cy="19" r=".5" fill="currentColor"/></svg>
                        Question
                    </span>
                    @if($question->subject)
                    <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset {{ $deptColor($question->subject->code) }}">
                        {{ $question->subject->code }}
                    </span>
                    @endif
                    @if($question->is_answered)
                    <span class="inline-flex items-center gap-1 px-1.5 h-5 rounded-full text-[10.5px] font-semibold text-teal bg-teal/8">
                        <svg viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                        Answered
                    </span>
                    @else
                    <span class="inline-flex items-center px-1.5 h-5 rounded-full text-[10.5px] font-semibold text-[#A16207] bg-[#A16207]/8">Needs answer</span>
                    @endif
                </div>

                <h3 class="text-[15.5px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-snug group-hover:text-navy dark:group-hover:text-sky-400 transition-colors line-clamp-1 mb-2">
                    {{ $question->title }}
                </h3>

                <div class="flex items-center gap-3 text-[11.5px] text-ink-400 dark:text-ink-500 tabular-nums">
                    <span class="flex items-center gap-1">
                        <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                        {{ $question->vote_count }}
                    </span>
                    <span class="text-ink-300 dark:text-ink-700">·</span>
                    <span>{{ $question->answers_count ?? 0 }} {{ Str::plural('answer', $question->answers_count ?? 0) }}</span>
                    <span class="text-ink-300 dark:text-ink-700">·</span>
                    <span>{{ $question->created_at->diffForHumans(null, true) }}</span>
                </div>
            </a>
            @empty
            <div class="card p-12 text-center">
                <p class="text-sm text-ink-400 dark:text-ink-500">No questions yet.</p>
            </div>
            @endforelse
        </div>

        {{-- ── Answers tab ──────────────────────────────────────────────────── --}}
        <div x-show="tab === 'answers'" x-cloak class="space-y-2.5">
            @forelse($answers as $answer)
            <a href="{{ route('questions.show', $answer->question_id) }}#answer-{{ $answer->id }}"
               class="block card p-4 hover:border-ink-300 dark:hover:border-ink-700 transition-colors group">

                <div class="flex items-center gap-2 flex-wrap mb-2">
                    @if($answer->is_accepted)
                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold text-teal bg-teal/8">
                        <svg viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                        Accepted answer
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1 px-2 h-5 rounded-full text-[10.5px] font-semibold bg-ink-100 dark:bg-ink-900 text-ink-600 dark:text-ink-400">
                        <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        Answer
                    </span>
                    @endif
                </div>

                <p class="text-[12px] text-ink-400 dark:text-ink-500 mb-1.5 flex items-center gap-1.5">
                    <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="m22 6-10 7L2 6"/></svg>
                    <span class="line-clamp-1">{{ $answer->question->title ?? 'Deleted question' }}</span>
                </p>

                <p class="text-[13.5px] leading-relaxed text-ink-700 dark:text-ink-300 line-clamp-2 mb-2.5 group-hover:text-ink-900 dark:group-hover:text-ink-100 transition-colors">
                    {{ Str::limit(strip_tags($answer->content), 200) }}
                </p>

                <div class="flex items-center gap-3 text-[11.5px] text-ink-400 dark:text-ink-500 tabular-nums">
                    <span class="flex items-center gap-1">
                        <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                        {{ $answer->vote_count }}
                    </span>
                    <span class="text-ink-300 dark:text-ink-700">·</span>
                    <span>{{ $answer->created_at->diffForHumans(null, true) }}</span>
                </div>
            </a>
            @empty
            <div class="card p-12 text-center">
                <p class="text-sm text-ink-400 dark:text-ink-500">No answers yet.</p>
            </div>
            @endforelse
        </div>

        {{-- ── Documents tab ────────────────────────────────────────────────── --}}
        <div x-show="tab === 'documents'" x-cloak class="space-y-2.5">
            @forelse($documents as $doc)
            <a href="{{ route('documents.show', $doc->id) }}"
               class="block card p-4 hover:border-ink-300 dark:hover:border-ink-700 transition-colors group">
                <div class="flex items-center gap-5">

                    {{-- File icon --}}
                    <div class="w-12 h-12 rounded-lg bg-ink-100 dark:bg-ink-900 ring-1 ring-inset ring-ink-200 dark:ring-ink-800 flex items-center justify-center text-[22px] shrink-0">
                        {{ ['pdf' => '📄', 'pptx' => '📊', 'docx' => '📝', 'xlsx' => '📈'][$doc->file_type] ?? '📁' }}
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                            <span class="inline-flex items-center px-1.5 h-[18px] rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset text-ink-500 ring-ink-200 dark:ring-ink-700 bg-ink-50 dark:bg-ink-900">
                                {{ $doc->file_type ?? 'file' }}
                            </span>
                        </div>
                        <h3 class="text-[15px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-snug group-hover:text-navy dark:group-hover:text-sky-400 transition-colors line-clamp-1 mb-1.5">
                            {{ $doc->title }}
                        </h3>
                        <div class="flex items-center gap-3 text-[11.5px] text-ink-400 dark:text-ink-500 tabular-nums">
                            <span>{{ $doc->file_size_human ?? '—' }}</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ number_format($doc->downloads ?? 0) }} downloads</span>
                            <span class="text-ink-300 dark:text-ink-700">·</span>
                            <span>{{ $doc->created_at->diffForHumans(null, true) }}</span>
                        </div>
                    </div>
                </div>
            </a>
            @empty
            <div class="card p-12 text-center">
                <p class="text-sm text-ink-400 dark:text-ink-500">No documents yet.</p>
            </div>
            @endforelse
        </div>

    </div>

</div>
</x-layouts.synapse>

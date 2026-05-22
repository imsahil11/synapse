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
                            <button type="button" @click="$dispatch('open-edit-profile')"
                               style="padding: 0 22px; height: 40px;" class="rounded-lg text-[13.5px] font-medium inline-flex items-center justify-center gap-2.5 border border-ink-200 dark:border-ink-800 text-ink-700 dark:text-ink-300 bg-white dark:bg-ink-900 hover:border-ink-300 dark:hover:border-ink-700 transition-colors whitespace-nowrap">
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                Edit profile
                            </button>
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
                    <span class="text-ink-400 dark:text-ink-500">{{ '@'.$user->username }}</span>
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

    {{-- Success toast (profile update, password change, etc.) --}}
    @php
        $toastMsg = session('success') ?: (session('status') === 'password-updated' ? 'Password updated successfully.' : null);
    @endphp
    @if($toastMsg)
    <div x-data="{ show: true }" x-show="show" x-transition
         class="mb-4 flex items-center gap-3 p-4 rounded-xl bg-teal/10 border border-teal/20 text-sm text-teal font-medium">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
        {{ $toastMsg }}
        <button @click="show = false" class="ml-auto text-teal/60 hover:text-teal transition-colors">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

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

@if($isOwner)
@push('modals')
{{-- ── Edit profile modal ─────────────────────────────────────────────────── --}}
<div x-data="{
         open: {{ ($errors->any() || $errors->updatePassword->any() || $errors->userDeletion->any()) ? 'true' : 'false' }},
         tab: '{{ ($errors->updatePassword->any() || $errors->userDeletion->any()) ? 'security' : 'profile' }}',
         previewUrl: @js($user->avatar),
         newFileName: '',
         hasUploadedAvatar: {{ $user->avatar ? 'true' : 'false' }},
         username: @js(old('username', $user->username)),
         usernameState: 'idle',
         usernameMessage: '',
         usernameTimer: null,
         showDeleteConfirm: {{ $errors->userDeletion->any() ? 'true' : 'false' }},

         onFileChange(event) {
             const file = event.target.files[0];
             if (!file) return;
             if (file.size > 4 * 1024 * 1024) { alert('File too large. Max 4 MB.'); event.target.value = ''; return; }
             this.newFileName  = file.name;
             this.previewUrl   = URL.createObjectURL(file);
             this.hasUploadedAvatar = true;
         },

         confirmRemove() {
             if (!confirm('Remove your profile picture?')) return;
             document.getElementById('modal-avatar-remove-form').submit();
         },

         checkUsername() {
             this.username = this.username.toLowerCase().replace(/\s+/g, '');
             this.usernameMessage = '';
             clearTimeout(this.usernameTimer);
             if (!this.username) { this.usernameState = 'idle'; return; }
             if (this.username.length < 3) { this.usernameState = 'too_short'; this.usernameMessage = 'At least 3 characters'; return; }
             if (!/^[a-z0-9_\.]+$/.test(this.username)) { this.usernameState = 'invalid'; this.usernameMessage = 'Letters, numbers, _ and . only'; return; }
             this.usernameState = 'checking';
             this.usernameTimer = setTimeout(async () => {
                 try {
                     const d = await (await fetch(`/api/username/check?username=${encodeURIComponent(this.username)}`, { headers: { 'Accept': 'application/json' } })).json();
                     this.usernameState = d.reason;
                     this.usernameMessage = { available: '✓ Available', taken: 'Already taken', reserved: 'That username is reserved', invalid: 'Letters, numbers, _ and . only', too_short: 'At least 3 characters', too_long: 'Max 30 characters' }[d.reason] || '';
                 } catch(e) { this.usernameState = 'idle'; }
             }, 350);
         },
     }"
     @open-edit-profile.window="open = true; tab = 'profile'"
     x-show="open"
     x-cloak
     style="position:fixed;inset:0;z-index:9999;"
     @keydown.escape.window="open = false">

    {{-- Backdrop --}}
    <div style="position:absolute;inset:0;background:rgba(9,9,11,0.65);"
         class="backdrop-blur-sm"
         @click="open = false"></div>

    {{-- Centering wrapper --}}
    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;padding:1rem;pointer-events:none;">

    {{-- Card --}}
    <div style="pointer-events:auto;width:100%;max-width:32rem;max-height:calc(100dvh - 3rem);"
         class="bg-white dark:bg-ink-900 rounded-2xl shadow-2xl ring-1 ring-ink-200 dark:ring-ink-700 overflow-hidden flex flex-col"
         @click.stop>

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-ink-100 dark:border-ink-800 shrink-0">
            <div class="flex items-center gap-1">
                <button @click="tab = 'profile'"
                        class="px-3 py-1 rounded-md text-[13px] font-medium transition-colors"
                        :class="tab === 'profile' ? 'bg-ink-100 dark:bg-ink-800 text-ink-900 dark:text-ink-100' : 'text-ink-500 hover:text-ink-700 dark:hover:text-ink-300'">
                    Profile
                </button>
                <button @click="tab = 'security'"
                        class="px-3 py-1 rounded-md text-[13px] font-medium transition-colors"
                        :class="tab === 'security' ? 'bg-ink-100 dark:bg-ink-800 text-ink-900 dark:text-ink-100' : 'text-ink-500 hover:text-ink-700 dark:hover:text-ink-300'">
                    Security
                </button>
            </div>
            <button type="button" @click="open = false"
                    class="w-7 h-7 inline-flex items-center justify-center rounded text-ink-400 hover:text-ink-700 dark:hover:text-ink-200 hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Validation errors (profile tab) --}}
        @if($errors->any() && !$errors->updatePassword->any() && !$errors->userDeletion->any())
        <div class="mx-6 mt-4 p-3.5 rounded-xl bg-rust/10 border border-rust/20 text-sm text-rust space-y-0.5 shrink-0">
            @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
        </div>
        @endif

        {{-- Modal body --}}
        <div class="min-h-0 flex-1 overflow-y-auto scroll-thin">

            {{-- ── PROFILE TAB ─────────────────────────────────────────────── --}}
            <div x-show="tab === 'profile'">
            <form method="POST" action="{{ route('profile.update.settings') }}" enctype="multipart/form-data"
                  class="px-6 py-5 space-y-5">
                @csrf
                @method('PATCH')

                {{-- Avatar --}}
                <div>
                    <p class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-2.5">Profile picture</p>
                    <div class="flex items-center gap-4">
                        <div class="shrink-0">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" style="width:72px;height:72px;"
                                     class="rounded-full object-cover ring-2 ring-white dark:ring-ink-900 outline outline-1 outline-ink-200 dark:outline-ink-800 shadow">
                            </template>
                            <template x-if="!previewUrl">
                                <div style="width:72px;height:72px;"
                                     class="rounded-full bg-gradient-to-br from-navy via-teal to-navy/80 flex items-center justify-center ring-2 ring-white dark:ring-ink-900 outline outline-1 outline-ink-200 dark:outline-ink-800 shadow">
                                    <span class="text-white text-[26px] font-semibold leading-none select-none">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[11.5px] text-ink-500 dark:text-ink-400 mb-2.5">JPG, PNG, GIF or WebP · Max 4 MB</p>
                            <div class="flex items-center gap-2 flex-wrap">
                                <label class="btn btn-outline cursor-pointer">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    <span x-text="previewUrl ? 'Change photo' : 'Upload photo'"></span>
                                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp"
                                           @change="onFileChange($event)" class="sr-only">
                                </label>
                                <template x-if="previewUrl && hasUploadedAvatar">
                                    <button type="button" @click="confirmRemove()"
                                            class="btn btn-outline text-rust hover:border-rust/40 hover:bg-rust/5 hover:text-rust">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        Remove
                                    </button>
                                </template>
                            </div>
                            <p x-show="newFileName" class="text-[11px] text-ink-400 mt-1.5 truncate" x-text="newFileName"></p>
                        </div>
                    </div>
                </div>

                {{-- Name & Username --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Full name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100"
                               class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-sm text-ink-400 pointer-events-none">@</span>
                            <input type="text" name="username" required minlength="3" maxlength="30"
                                   x-model="username" @input="checkUsername()"
                                   class="w-full h-10 rounded-lg border bg-white dark:bg-ink-900 pl-7 pr-9 text-sm focus:outline-none focus:ring-2 transition-colors"
                                   :class="usernameState === 'available' ? 'border-teal/60 focus:ring-teal/30' : (['taken','invalid','reserved','too_short','too_long'].includes(usernameState) ? 'border-rust/60 focus:ring-rust/30' : 'border-ink-200 dark:border-ink-800 focus:ring-ink-900/20')">
                            <div class="absolute inset-y-0 right-3 flex items-center">
                                <template x-if="usernameState === 'checking'">
                                    <svg class="animate-spin text-ink-400" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                                </template>
                                <template x-if="usernameState === 'available'">
                                    <svg class="text-teal" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                </template>
                                <template x-if="['taken','invalid','reserved'].includes(usernameState)">
                                    <svg class="text-rust" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                </template>
                            </div>
                        </div>
                        <p class="text-[11px] mt-1 min-h-[14px]"
                           :class="usernameState === 'available' ? 'text-teal' : (['idle','checking'].includes(usernameState) ? 'text-ink-400' : 'text-rust')"
                           x-text="usernameMessage"></p>
                    </div>
                </div>

                {{-- Bio --}}
                <div>
                    <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Bio</label>
                    <textarea name="bio" rows="3" maxlength="500"
                              placeholder="Tell people about yourself…"
                              class="w-full rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 resize-none transition-colors">{{ old('bio', $user->bio) }}</textarea>
                </div>

                {{-- Year & Department --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Year</label>
                        <select name="year"
                                class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors">
                            <option value="">— Select —</option>
                            @foreach(['1st','2nd','3rd','4th','Faculty','Alumni'] as $yr)
                            <option value="{{ $yr }}" {{ old('year', $user->year) === $yr ? 'selected' : '' }}>
                                {{ in_array($yr, ['Faculty','Alumni']) ? $yr : $yr.' Year' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Department</label>
                        <select name="department"
                                class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors">
                            <option value="">— Select —</option>
                            @foreach(['Computer Science & Engineering','Information Technology','Electronics & Communication','Electrical Engineering','Mechanical Engineering','Civil Engineering','Chemical Engineering','Biotechnology','Mathematics & Computing','Other'] as $deptOpt)
                            <option value="{{ $deptOpt }}" {{ old('department', $user->department) === $deptOpt ? 'selected' : '' }}>{{ $deptOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex justify-end pt-1 pb-1">
                    <button type="submit" class="btn btn-primary h-9 px-5">Save changes</button>
                </div>
            </form>
            </div>

            {{-- ── SECURITY TAB ─────────────────────────────────────────────── --}}
            <div x-show="tab === 'security'" class="px-6 py-5 space-y-6">

                {{-- Change email --}}
                <div>
                    <p class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-3">Email address</p>
                    <form method="POST" action="{{ route('profile.update.settings') }}" class="space-y-3">
                        @csrf @method('PATCH')
                        {{-- send name/username along so the validator doesn't complain --}}
                        <input type="hidden" name="name"     value="{{ $user->name }}">
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors"
                               placeholder="your@email.com">
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-outline h-9 px-4 text-[13px]">Update email</button>
                        </div>
                    </form>
                </div>

                <div class="border-t border-ink-100 dark:border-ink-800"></div>

                {{-- Change password --}}
                <div>
                    <p class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-3">Change password</p>
                    @if($errors->updatePassword->any())
                    <div class="mb-3 p-3 rounded-xl bg-rust/10 border border-rust/20 text-sm text-rust space-y-0.5">
                        @foreach($errors->updatePassword->all() as $error)<p>• {{ $error }}</p>@endforeach
                    </div>
                    @endif
                    <form method="POST" action="{{ route('password.update') }}" class="space-y-3">
                        @csrf @method('PUT')
                        <input type="password" name="current_password"
                               value="{{ old('current_password') }}"
                               placeholder="Current password"
                               class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors">
                        <input type="password" name="password"
                               placeholder="New password (min 8 chars)"
                               class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors">
                        <input type="password" name="password_confirmation"
                               placeholder="Confirm new password"
                               class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors">
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-outline h-9 px-4 text-[13px]">Change password</button>
                        </div>
                    </form>
                </div>

                <div class="border-t border-ink-100 dark:border-ink-800"></div>

                {{-- Delete account --}}
                <div>
                    <p class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1">Danger zone</p>
                    <p class="text-[12px] text-ink-500 dark:text-ink-400 mb-3">Permanently delete your account and all content. This cannot be undone.</p>

                    <div x-show="!showDeleteConfirm">
                        <button type="button" @click="showDeleteConfirm = true"
                                class="inline-flex items-center gap-2 h-9 px-4 rounded-lg text-[13px] font-medium text-rust border border-rust/30 hover:bg-rust/5 transition-colors">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            Delete account
                        </button>
                    </div>

                    <div x-show="showDeleteConfirm" class="rounded-xl border border-rust/25 bg-rust/5 p-4 space-y-3">
                        <p class="text-[13px] font-medium text-rust">Enter your password to confirm</p>
                        @if($errors->userDeletion->any())
                        <div class="p-2.5 rounded-lg bg-rust/10 border border-rust/20 text-[12px] text-rust">
                            @foreach($errors->userDeletion->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                        @endif
                        <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-3">
                            @csrf @method('DELETE')
                            <input type="password" name="password"
                                   placeholder="Your password"
                                   class="w-full h-10 rounded-lg border border-rust/30 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-rust/20 transition-colors">
                            <div class="flex items-center gap-2">
                                <button type="button" @click="showDeleteConfirm = false"
                                        class="text-[12px] text-ink-500 hover:text-ink-700 dark:hover:text-ink-300 transition-colors">
                                    Cancel
                                </button>
                                <button type="submit"
                                        class="ml-auto inline-flex items-center gap-1.5 h-9 px-4 rounded-lg text-[13px] font-medium bg-rust text-white hover:bg-rust/90 transition-colors">
                                    Yes, permanently delete
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="pb-2"></div>
            </div>

        </div>{{-- end scrollable body --}}
    </div>
    </div>{{-- end flex centering wrapper --}}
</div>

{{-- Hidden form for avatar removal — must live outside the main PATCH form --}}
<form id="modal-avatar-remove-form" method="POST" action="{{ route('profile.avatar.remove') }}" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endpush
@endif

</x-layouts.synapse>

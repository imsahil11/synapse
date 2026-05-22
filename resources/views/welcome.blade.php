@php
// pull all subjects for the left rail nav (cached 1 hour)
$subjects = \App\Models\Subject::cached();

// ── Tab & Pagination ──────────────────────────────────────────────────────────
$tab  = in_array(request('tab'), ['latest','trending','top-week','unanswered'])
        ? request('tab') : 'latest';
$page = max(1, (int) request('page', 1));

$questionEagerLoads = [
    'user', 'subject', 'tags',
    'answers' => fn($q) => $q->with('user')
        ->orderByDesc('is_accepted')
        ->orderByDesc('vote_count')
        ->limit(3),
];

// ── Build feed based on active tab ───────────────────────────────────────────
$paginator = null;

if ($tab === 'unanswered') {
    // Only unanswered questions — true paginator
    $feedArticles  = collect();
    $feedDocuments = collect();
    $paginatedFeed = \App\Models\Question::with($questionEagerLoads)
        ->withCount('answers')
        ->where('is_answered', false)
        ->orderByDesc('created_at')
        ->paginate(15);
    $feedQuestions = $paginatedFeed->getCollection();
    $paginator     = $paginatedFeed;
    $feed = $feedQuestions
        ->map(fn($q) => ['type' => 'question', 'item' => $q, 'ts' => $q->created_at])
        ->values();
} else {
    // Mixed feed — offset per content type
    $typeLimit  = 8;
    $typeOffset = ($page - 1) * $typeLimit;

    $articleQ  = \App\Models\Article::with(['user','subject','tags'])->published();
    $questionQ = \App\Models\Question::with($questionEagerLoads)->withCount('answers');
    $docQ      = \App\Models\Document::with(['user','subject','tags']);

    if ($tab === 'top-week') {
        $cutoff = now()->subDays(7);
        $articleQ->where('published_at', '>=', $cutoff)->orderByDesc('vote_count');
        $questionQ->where('created_at',  '>=', $cutoff)->orderByDesc('vote_count');
        $docQ->where('created_at',       '>=', $cutoff)->orderByDesc('vote_count');
    } elseif ($tab === 'trending') {
        $articleQ->orderByDesc('vote_count');
        $questionQ->orderByDesc('vote_count');
        $docQ->orderByDesc('vote_count');
    } else { // latest (default)
        $articleQ->orderByDesc('published_at');
        $questionQ->orderByDesc('created_at');
        $docQ->orderByDesc('created_at');
    }

    $feedArticles  = $articleQ->limit($typeLimit)->offset($typeOffset)->get();
    $feedQuestions = $questionQ->limit($typeLimit)->offset($typeOffset)->get();
    $feedDocuments = $docQ->limit(4)->offset(($page - 1) * 4)->get();

    $feed = collect()
        ->concat($feedArticles->map(fn($a) => ['type' => 'article',  'item' => $a, 'ts' => $a->published_at ?? $a->created_at]))
        ->concat($feedQuestions->map(fn($q) => ['type' => 'question', 'item' => $q, 'ts' => $q->created_at]))
        ->concat($feedDocuments->map(fn($d) => ['type' => 'document', 'item' => $d, 'ts' => $d->created_at]))
        ->sortByDesc('ts')
        ->values();

    // We have more pages if we got a full batch from any type
    $hasMorePages = $feedArticles->count() === $typeLimit
                 || $feedQuestions->count() === $typeLimit
                 || $feedDocuments->count() === 4;
}

$trendingQuestions = \App\Models\Question::with('subject')
    ->where('created_at', '>=', now()->subDays(7))
    ->orderByDesc('vote_count')
    ->limit(3)
    ->get()
    ->map(fn($q) => ['title' => $q->title, 'code' => $q->subject?->code, 'votes' => $q->vote_count]);

$trendingArticles = \App\Models\Article::with('subject')
    ->published()
    ->where('published_at', '>=', now()->subDays(7))
    ->orderByDesc('vote_count')
    ->limit(2)
    ->get()
    ->map(fn($a) => ['title' => $a->title, 'code' => $a->subject?->code, 'votes' => $a->vote_count]);

$trending = $trendingQuestions->concat($trendingArticles)
    ->sortByDesc('votes')
    ->values()
    ->take(5);

$contributors = \App\Models\User::orderByDesc('reputation')
    ->whereNotNull('username')
    ->limit(3)
    ->get();

// unanswered questions — show the most recent ones that still need help
$unanswered = \App\Models\Question::where('is_answered', false)
    ->orderByDesc('created_at')
    ->limit(3)
    ->pluck('title');

// seed vote + bookmark state for authenticated users so buttons persist across refreshes
$welcomeArticleVotes      = collect();
$welcomeQuestionVotes     = collect();
$welcomeArticleBookmarks  = collect();
$welcomeQuestionBookmarks = collect();
$welcomeDocumentBookmarks = collect();
if (\Illuminate\Support\Facades\Auth::check()) {
    $uid  = \Illuminate\Support\Facades\Auth::id();
    $aIds = $feedArticles->pluck('id');
    $qIds = $feedQuestions->pluck('id');
    $dIds = $feedDocuments->pluck('id');
    if ($aIds->isNotEmpty()) {
        $welcomeArticleVotes = \App\Models\Vote::where('user_id', $uid)
            ->where('votable_type', \App\Models\Article::class)
            ->whereIn('votable_id', $aIds)
            ->pluck('value', 'votable_id');
        $welcomeArticleBookmarks = \App\Models\Bookmark::where('user_id', $uid)
            ->where('bookmarkable_type', \App\Models\Article::class)
            ->whereIn('bookmarkable_id', $aIds)
            ->pluck('bookmarkable_id');
    }
    if ($qIds->isNotEmpty()) {
        $welcomeQuestionVotes = \App\Models\Vote::where('user_id', $uid)
            ->where('votable_type', \App\Models\Question::class)
            ->whereIn('votable_id', $qIds)
            ->pluck('value', 'votable_id');
        $welcomeQuestionBookmarks = \App\Models\Bookmark::where('user_id', $uid)
            ->where('bookmarkable_type', \App\Models\Question::class)
            ->whereIn('bookmarkable_id', $qIds)
            ->pluck('bookmarkable_id');
    }
    if ($dIds->isNotEmpty()) {
        $welcomeDocumentBookmarks = \App\Models\Bookmark::where('user_id', $uid)
            ->where('bookmarkable_type', \App\Models\Document::class)
            ->whereIn('bookmarkable_id', $dIds)
            ->pluck('bookmarkable_id');
    }
}

// real counts for the stats widget
$statsArticles  = \App\Models\Article::published()->count();
$statsQuestions = \App\Models\Question::count();
$statsUsers     = \App\Models\User::count();

// maps subject code to tailwind color classes for the dept badge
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

<x-layouts.synapse>
<div class="max-w-[1400px] mx-auto px-4 grid grid-cols-12 gap-6 pt-6 pb-16">

    {{-- left sidebar: nav links and subject list --}}
    <aside class="hidden lg:block col-span-3 xl:col-span-2">
        <div class="sticky top-[72px] space-y-5 overflow-y-auto max-h-[calc(100vh-88px)] scroll-thin">

            <nav class="space-y-0.5">
                @php
                    $navItems = [
                        ['Home',      '/',            true],
                        ['Articles',  '/articles',    false],
                        ['Q & A',     '/questions',   false],
                        ['Documents', '/documents',   false],
                        ['People',    '/people',      false],
                        ['Bookmarks', '/bookmarks',   false],
                    ];
                @endphp
                @foreach($navItems as [$label, $href, $active])
                <a href="{{ $href }}"
                   class="flex items-center gap-2.5 h-8 px-2 rounded-md text-[13px] {{ $active ? 'bg-ink-100 dark:bg-ink-900 font-medium text-ink-950 dark:text-ink-50' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 transition-colors' }}">
                    @if($label === 'Home')
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12L12 3l9 9"/><path d="M5 10v10h4v-6h6v6h4V10"/></svg>
                    @elseif($label === 'Articles')
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/></svg>
                    @elseif($label === 'Q & A')
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.12 2.59-2.716 2.934C11.226 13 11 13.466 11 14v1"/><circle cx="11" cy="19" r=".5" fill="currentColor"/></svg>
                    @elseif($label === 'Documents')
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8M16 17H8M10 9H8"/></svg>
                    @elseif($label === 'People')
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    @elseif($label === 'Bookmarks')
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                    @endif
                    {{ $label }}
                </a>
                @endforeach
            </nav>

            <div class="border-t border-ink-100 dark:border-ink-900"></div>

            {{-- subjects from DB --}}
            <div>
                <p class="text-[10.5px] uppercase tracking-[0.08em] text-ink-400 font-medium px-2 mb-1.5">Browse by subject</p>
                <div class="space-y-0.5">
                    @foreach($subjects as $subject)
                    <a href="/questions?subject={{ $subject->slug }}"
                       class="flex items-center gap-2 h-7 px-2 rounded-md text-[12.5px] text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 transition-colors">
                        <span class="inline-flex items-center justify-center min-w-[36px] h-[18px] rounded text-[9px] font-bold uppercase tracking-[0.04em] ring-1 ring-inset {{ $deptColor($subject->code) }}">
                            {{ $subject->code }}
                        </span>
                        <span class="truncate">{{ $subject->name }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </aside>

    {{-- center feed --}}
    <section class="col-span-12 lg:col-span-9 xl:col-span-7 min-w-0">

        {{-- sticky tab bar --}}
        <div class="sticky top-12 z-20 bg-ink-50/95 dark:bg-ink-950/95 backdrop-blur border-b border-ink-200 dark:border-ink-800 -mx-2 px-2">
            <div class="flex items-center justify-between">
                <nav class="flex items-center gap-1">
                    @php
                        $tabDefs = [
                            'latest'     => 'Latest',
                            'top-week'   => 'Top this week',
                            'trending'   => 'Trending',
                            'unanswered' => 'Unanswered',
                        ];
                    @endphp
                    @foreach($tabDefs as $tabKey => $tabLabel)
                    @php $isActive = $tab === $tabKey; @endphp
                    <a href="{{ url('/') . '?tab=' . $tabKey }}"
                       class="relative h-11 inline-flex items-center px-3 text-[13px] rounded-md {{ $isActive ? 'text-ink-950 dark:text-ink-50 font-medium' : 'text-ink-500 hover:text-ink-800 dark:hover:text-ink-200 transition-colors' }}">
                        {{ $tabLabel }}
                        @if($isActive)
                        <span class="absolute bottom-0 left-3 right-3 h-[2px] bg-ink-950 dark:bg-ink-50 rounded-t-full"></span>
                        @endif
                    </a>
                    @endforeach
                </nav>
                <div class="flex items-center gap-1.5">
                    @auth
                    <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                        <button @click="open = !open" class="btn btn-primary text-xs h-7 gap-1.5">
                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                            Create
                            <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" :class="open ? 'rotate-180' : ''" class="transition-transform"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 top-full mt-1 w-44 rounded-xl border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 shadow-xl z-50 py-1 overflow-hidden">
                            <a href="{{ route('articles.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-[12.5px] text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors">
                                <svg viewBox="0 0 20 20" width="14" fill="currentColor" class="text-navy shrink-0"><path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                Article
                            </a>
                            <a href="{{ route('questions.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-[12.5px] text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors">
                                <svg viewBox="0 0 20 20" width="14" fill="currentColor" class="text-[#7C3AED] shrink-0"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0zm-8-3a1 1 0 0 0-.867.5 1 1 0 1 1-1.731-1A3 3 0 0 1 13 10a3 3 0 0 1-2 2.83V13a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1 1 1 0 1 0 0-2 1 1 0 0 0-1 1 1 1 0 1 1-2 0 3 3 0 0 1 3-3zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd"/></svg>
                                Question
                            </a>
                            <a href="{{ route('documents.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-[12.5px] text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors">
                                <svg viewBox="0 0 20 20" width="14" fill="currentColor" class="text-teal shrink-0"><path fill-rule="evenodd" d="M3 17a1 1 0 0 1 1-1h12a1 1 0 1 1 0 2H4a1 1 0 0 1-1-1zM6.293 6.707a1 1 0 0 1 0-1.414l3-3a1 1 0 0 1 1.414 0l3 3a1 1 0 0 1-1.414 1.414L11 5.414V13a1 1 0 1 1-2 0V5.414L7.707 6.707a1 1 0 0 1-1.414 0z" clip-rule="evenodd"/></svg>
                                Document
                            </a>
                            <div class="my-1 border-t border-ink-100 dark:border-ink-800"></div>
                            <a href="{{ route('polls.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-[12.5px] text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors">
                                <svg viewBox="0 0 20 20" width="14" fill="currentColor" class="text-[#A16207] shrink-0"><path d="M2 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-5zm6-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V7zm6-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V4z"/></svg>
                                Poll
                            </a>
                        </div>
                    </div>
                    @else
                    <button @click="$dispatch('open-auth','register')" class="btn btn-primary text-xs h-7 gap-1.5">
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Create
                    </button>
                    @endauth
                </div>
            </div>
        </div>

        {{-- feed items --}}
        <div class="mt-4 space-y-3">

            @if($feed->isEmpty())
            {{-- shown when the DB has no content yet --}}
            <div class="card p-12 text-center">
                <div class="text-5xl mb-4">📚</div>
                <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-2">Nothing here yet</h3>
                <p class="text-sm text-ink-500 mb-6">Be the first to share something — ask a question or write an article.</p>
                <div class="flex items-center justify-center gap-3">
                    @auth
                    <a href="/articles/create" class="btn btn-primary text-sm">Write Article</a>
                    <a href="/questions/ask" class="btn btn-outline text-sm">Ask Question</a>
                    @else
                    <button @click="$dispatch('open-auth','register')" class="btn btn-primary text-sm">Join Synapse</button>
                    @endauth
                </div>
            </div>
            @else

            @foreach($feed as $entry)
            @php $type = $entry['type']; $item = $entry['item']; @endphp
            <div class="card overflow-hidden">

                @if($type === 'question')
                {{-- question card with expandable answers --}}
                @php $answers = $item->answers; $ansCount = $answers->count(); @endphp
                @php $moreLabel = 'Show ' . ($ansCount - 1) . ' more ' . (($ansCount - 1) === 1 ? 'answer' : 'answers'); @endphp
                <div class="p-4" x-data="{
                        expanded: false,
                        votes: {{ $item->vote_count }},
                        userVote: {{ (int)($welcomeQuestionVotes->get($item->id) ?? 0) }},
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
                        {{-- upvote / downvote --}}
                        <div class="flex flex-col items-center gap-0.5 shrink-0 pt-0.5 w-8">
                            <button @click.prevent="cast(1)"
                                    :class="userVote === 1 ? 'border-[#7C3AED] text-[#7C3AED] bg-[#7C3AED]/10' : 'border-ink-200 dark:border-ink-800 text-ink-400 hover:border-[#7C3AED] hover:text-[#7C3AED] hover:bg-[#7C3AED]/5'"
                                    class="w-7 h-7 rounded-md border flex items-center justify-center transition-colors">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                            </button>
                            <span class="text-[12px] font-semibold tabular-nums text-ink-700 dark:text-ink-300" x-text="votes"></span>
                            <button @click.prevent="cast(-1)"
                                    :class="userVote === -1 ? 'border-rust text-rust bg-rust/10' : 'border-ink-200 dark:border-ink-800 text-ink-400 hover:border-rust hover:text-rust hover:bg-rust/5'"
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
                                <span class="inline-flex items-center px-1.5 h-5 rounded text-[9.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset {{ $deptColor($item->subject->code) }}">
                                    {{ $item->subject->code }}
                                </span>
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
                                    <span class="font-medium text-ink-600 dark:text-ink-400">{{ $item->user->name }}</span>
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

                    {{-- answers section — first answer always visible, rest collapsible --}}
                    @if($ansCount > 0)
                    @php $firstAnswer = $answers->first(); @endphp
                    <div class="mt-3 ml-11 border border-ink-100 dark:border-ink-900 rounded-md overflow-hidden">

                        <div class="p-3 bg-teal/3 dark:bg-teal/5" x-data="{ av: {{ $firstAnswer->vote_count }} }">
                            <div class="flex items-start gap-2">
                                <div class="flex flex-col items-center gap-0.5 shrink-0 mt-0.5">
                                    <button @click.prevent="{{ Auth::check() ? '' : '$dispatch(\'open-auth\',\'login\')' }}"
                                            class="w-6 h-6 rounded border border-ink-200 dark:border-ink-800 flex items-center justify-center hover:border-teal hover:text-teal hover:bg-teal/5 transition-colors text-ink-400">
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
                                        <button @click.prevent="{{ Auth::check() ? '' : '$dispatch(\'open-auth\',\'login\')' }}"
                                                class="w-6 h-6 rounded border border-ink-200 dark:border-ink-800 flex items-center justify-center hover:border-navy hover:text-navy hover:bg-navy/5 transition-colors text-ink-400">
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
                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :class="expanded ? 'rotate-180' : ''" class="transition-transform">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        @endif
                    </div>
                    @endif

                    <div class="mt-3 ml-11 flex items-center gap-1 text-ink-400">
                        @auth
                        <a href="{{ route('questions.show', $item->id) }}#answer-form"
                           class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md text-[12px] hover:bg-ink-100 dark:hover:bg-ink-900 hover:text-ink-800 dark:hover:text-ink-200 transition-colors font-medium">
                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            Write an answer
                        </a>
                        @else
                        <button @click="$dispatch('open-auth','login')"
                                class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md text-[12px] hover:bg-ink-100 dark:hover:bg-ink-900 hover:text-ink-800 dark:hover:text-ink-200 transition-colors font-medium">
                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            Write an answer
                        </button>
                        @endauth
                        <div x-data="{ saved: {{ $welcomeQuestionBookmarks->contains($item->id) ? 'true' : 'false' }} }">
                            <button @click="
                                @auth
                                    fetch('{{ route('bookmarks.toggle') }}', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                        body: JSON.stringify({ bookmarkable_type: 'question', bookmarkable_id: {{ $item->id }} })
                                    }).then(r => r.json()).then(d => { saved = d.bookmarked; });
                                @else
                                    $dispatch('open-auth', 'login')
                                @endauth
                                "
                                :class="saved ? 'text-navy bg-navy/10' : 'text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900'"
                                :title="saved ? 'Remove bookmark' : 'Bookmark'"
                                class="inline-flex items-center justify-center w-7 h-7 rounded-md transition-colors ml-auto">
                                <svg viewBox="0 0 24 24" width="12" height="12" :fill="saved ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                @elseif($type === 'article')
                {{-- article card --}}
                <div class="p-4" x-data="{
                        votes: {{ $item->vote_count }},
                        userVote: {{ (int)($welcomeArticleVotes->get($item->id) ?? 0) }},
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
                                <span :class="userVote === 1 ? 'border-navy text-navy bg-navy/10' : 'border-ink-200 dark:border-ink-800 text-ink-400 hover:border-navy hover:text-navy hover:bg-navy/5'"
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
                                    <span class="font-medium text-ink-600 dark:text-ink-400">{{ $item->user->name }}</span>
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
                                <button @click="{{ Auth::check() ? '' : '$dispatch(\'open-auth\',\'login\')' }}"
                                        class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md text-[12px] text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 hover:text-ink-800 dark:hover:text-ink-200 transition-colors">
                                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    Comment
                                </button>
                                <div x-data="{ saved: {{ $welcomeArticleBookmarks->contains($item->id) ? 'true' : 'false' }} }">
                                    <button @click="
                                        @auth
                                            fetch('{{ route('bookmarks.toggle') }}', {
                                                method: 'POST',
                                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                                body: JSON.stringify({ bookmarkable_type: 'article', bookmarkable_id: {{ $item->id }} })
                                            }).then(r => r.json()).then(d => { saved = d.bookmarked; });
                                        @else
                                            $dispatch('open-auth', 'login')
                                        @endauth
                                        "
                                        :class="saved ? 'text-navy bg-navy/10' : 'text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900'"
                                        :title="saved ? 'Remove bookmark' : 'Bookmark'"
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-md transition-colors ml-auto">
                                        <svg viewBox="0 0 24 24" width="12" height="12" :fill="saved ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @elseif($type === 'document')
                {{-- document card --}}
                <div class="p-4">
                    <div class="flex items-start gap-3">
                        <div class="flex flex-col items-center gap-1 shrink-0 pt-0.5">
                            <button @click.prevent="{{ Auth::check() ? '' : '$dispatch(\'open-auth\',\'login\')' }}" class="flex flex-col items-center gap-0.5">
                                <span class="w-7 h-7 rounded-md border border-ink-200 dark:border-ink-800 flex items-center justify-center hover:border-navy hover:text-navy hover:bg-navy/5 transition-colors text-ink-400">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                </span>
                                <span class="text-[12px] font-semibold tabular-nums text-ink-700 dark:text-ink-300">{{ $item->vote_count }}</span>
                            </button>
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
                                    <span class="font-medium text-ink-600 dark:text-ink-400">{{ $item->user->name }}</span>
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
                                <div x-data="{ saved: {{ $welcomeDocumentBookmarks->contains($item->id) ? 'true' : 'false' }} }">
                                    <button @click="
                                        @auth
                                            fetch('{{ route('bookmarks.toggle') }}', {
                                                method: 'POST',
                                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                                body: JSON.stringify({ bookmarkable_type: 'document', bookmarkable_id: {{ $item->id }} })
                                            }).then(r => r.json()).then(d => { saved = d.bookmarked; });
                                        @else
                                            $dispatch('open-auth', 'login')
                                        @endauth
                                        "
                                        :class="saved ? 'text-navy bg-navy/10' : 'text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900'"
                                        :title="saved ? 'Remove bookmark' : 'Bookmark'"
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-md transition-colors ml-auto">
                                        <svg viewBox="0 0 24 24" width="12" height="12" :fill="saved ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>
            @endforeach
            @endif

            {{-- sign up CTA at the bottom of the feed --}}
            @guest
            <div class="card p-8 text-center space-y-3 mt-2">
                <p class="text-[15px] font-medium text-ink-700 dark:text-ink-300">Join your college knowledge base</p>
                <p class="text-sm text-ink-500">Answer questions, share notes, build your reputation.</p>
                <div class="flex items-center justify-center gap-3 pt-1">
                    <button @click="$dispatch('open-auth','register')" class="btn btn-primary">Create free account</button>
                    <button @click="$dispatch('open-auth','login')" class="btn btn-outline">Sign in</button>
                </div>
            </div>
            @endguest

            {{-- Pagination --}}
            @if($paginator)
            <div class="pt-2">{{ $paginator->appends(['tab' => $tab])->links() }}</div>
            @elseif(!$feed->isEmpty())
            <div class="flex items-center justify-between pt-4 pb-2 px-1">
                @if($page > 1)
                <a href="{{ url('/') . '?' . http_build_query(['tab' => $tab, 'page' => $page - 1]) }}"
                   class="inline-flex items-center gap-1.5 h-8 px-4 rounded-lg border border-ink-200 dark:border-ink-700 text-sm text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors font-medium">
                    ← Previous
                </a>
                @else
                <span></span>
                @endif
                @if(!empty($hasMorePages) && $hasMorePages)
                <a href="{{ url('/') . '?' . http_build_query(['tab' => $tab, 'page' => $page + 1]) }}"
                   class="inline-flex items-center gap-1.5 h-8 px-4 rounded-lg bg-navy text-white text-sm font-medium hover:bg-navy/90 transition-colors">
                    Next →
                </a>
                @endif
            </div>
            @endif

        </div>
    </section>

    {{-- right rail: stats, trending, contributors, unanswered --}}
    <aside class="hidden xl:block col-span-3">
        <div class="sticky top-[72px] space-y-6">

            {{-- welcome card with real stats --}}
            <div class="card p-4 space-y-3">
                <div>
                    <p class="text-[10.5px] uppercase tracking-[0.08em] text-ink-400 font-medium">Welcome to Synapse</p>
                    <h3 class="font-semibold text-[15px] tracking-tight leading-snug mt-1">Your college knowledge base — built by students, for students.</h3>
                </div>
                <div class="grid grid-cols-3 gap-1 py-2 border-y border-ink-100 dark:border-ink-900 text-center">
                    <div>
                        <div class="text-[15px] font-semibold tabular-nums text-ink-900 dark:text-ink-100">{{ number_format($statsArticles) }}</div>
                        <div class="text-[10.5px] text-ink-400">Articles</div>
                    </div>
                    <div>
                        <div class="text-[15px] font-semibold tabular-nums text-ink-900 dark:text-ink-100">{{ number_format($statsQuestions) }}</div>
                        <div class="text-[10.5px] text-ink-400">Q&As</div>
                    </div>
                    <div>
                        <div class="text-[15px] font-semibold tabular-nums text-ink-900 dark:text-ink-100">{{ number_format($statsUsers) }}</div>
                        <div class="text-[10.5px] text-ink-400">People</div>
                    </div>
                </div>
                @guest
                <div class="grid grid-cols-2 gap-2">
                    <button @click="$dispatch('open-auth','register')" class="btn btn-primary h-8 text-xs">Sign up free</button>
                    <button @click="$dispatch('open-auth','login')" class="btn btn-outline h-8 text-xs">Sign in</button>
                </div>
                @endguest
            </div>

            {{-- trending this week --}}
            @if($trending->isNotEmpty())
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-[10.5px] uppercase tracking-[0.08em] text-ink-400 font-medium">Trending this week</h4>
                    <a href="/questions" class="text-[11px] text-ink-400 hover:text-ink-700 dark:hover:text-ink-200 transition-colors">All →</a>
                </div>
                <ol class="space-y-3">
                    @foreach($trending as $i => $t)
                    <li class="flex gap-3">
                        <span class="text-[14px] font-bold text-ink-200 dark:text-ink-800 tabular-nums shrink-0 w-5 text-right pt-0.5">{{ $i + 1 }}</span>
                        <div class="min-w-0">
                            <p class="text-[12.5px] text-ink-700 dark:text-ink-300 leading-snug line-clamp-2">{{ $t['title'] }}</p>
                            <div class="mt-1 flex items-center gap-2 text-[10.5px] text-ink-400">
                                @if($t['code'])
                                <span class="inline-flex items-center px-1 h-[14px] rounded text-[8.5px] font-bold uppercase tracking-[0.05em] ring-1 ring-inset {{ $deptColor($t['code']) }}">{{ $t['code'] }}</span>
                                @endif
                                <span class="tabular-nums">{{ $t['votes'] }} upvotes</span>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ol>
            </div>
            @endif

            {{-- top contributors by reputation --}}
            @if($contributors->isNotEmpty())
            <div>
                <h4 class="text-[10.5px] uppercase tracking-[0.08em] text-ink-400 font-medium mb-3">Top contributors</h4>
                <ul class="space-y-3">
                    @foreach($contributors as $c)
                    <li class="flex items-center gap-2.5">
                        @if($c->avatar)
                        <img src="{{ $c->avatar }}" class="w-7 h-7 rounded-full object-cover shrink-0" alt="">
                        @else
                        <span class="w-7 h-7 rounded-full bg-ink-200 dark:bg-ink-800 inline-flex items-center justify-center text-[10px] font-bold text-ink-600 dark:text-ink-300 shrink-0">{{ $c->avatar_initials }}</span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <a href="/u/{{ $c->username }}" class="text-[12.5px] font-medium text-ink-900 dark:text-ink-100 truncate block hover:text-navy transition-colors">{{ $c->name }}</a>
                            <div class="text-[11px] text-ink-400">{{ number_format($c->reputation ?? 0) }} rep</div>
                        </div>
                        @guest
                        <button @click="$dispatch('open-auth','login')" class="text-[11px] font-medium px-2 h-6 rounded border border-ink-200 dark:border-ink-800 hover:bg-ink-100 dark:hover:bg-ink-900 text-ink-500 transition-colors shrink-0">Follow</button>
                        @endguest
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- unanswered questions that need help --}}
            @if($unanswered->isNotEmpty())
            <div>
                <h4 class="text-[10.5px] uppercase tracking-[0.08em] text-ink-400 font-medium mb-3">Needs an answer</h4>
                <ul class="space-y-2.5">
                    @foreach($unanswered as $q)
                    <li class="flex gap-2 items-start">
                        <span class="text-[#7C3AED] shrink-0 mt-0.5">
                            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.12 2.59-2.716 2.934C11.226 13 11 13.466 11 14v1m0 4h.01"/></svg>
                        </span>
                        <a href="/questions" class="text-[12.5px] text-ink-600 dark:text-ink-400 hover:text-navy dark:hover:text-sky-400 transition-colors leading-snug line-clamp-2">{{ $q }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="pt-3 border-t border-ink-100 dark:border-ink-900">
                <div class="flex flex-wrap gap-x-3 gap-y-1 text-[10.5px] text-ink-400">
                    @foreach(['About','Help','Privacy','Terms'] as $l)
                    <a href="#" class="hover:text-ink-600 dark:hover:text-ink-200 transition-colors">{{ $l }}</a>
                    @endforeach
                </div>
                <p class="mt-1 text-[10.5px] text-ink-400">© {{ date('Y') }} Synapse</p>
            </div>
        </div>
    </aside>

</div>
</x-layouts.synapse>

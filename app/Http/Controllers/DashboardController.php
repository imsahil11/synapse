<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Document;
use App\Models\Poll;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // ['auth', 'verified'] middleware applied in routes/web.php

    public function index()
    {
        $user = Auth::user();

        // load the subjects this user follows, along with content counts for the sidebar badge
        $subjects = $user->subjects()->withCount(['articles', 'questions'])->get();
        $subjectIds = $subjects->pluck('id');

        // IDs of users this person follows — used to pull their content into the feed
        $followingIds = $user->following()->pluck('users.id');

        // build a personalised feed:
        //   • content in the user's followed subjects  (excluding own posts)
        //   • content from people the user follows     (regardless of subject)
        // if no subjects are followed yet the feed stays empty → empty-state CTA shows
        $feed = collect();

        if ($subjectIds->isNotEmpty() || $followingIds->isNotEmpty()) {
            $articles = Article::with(['user', 'subject', 'tags'])
                ->published()
                ->where('user_id', '!=', $user->id)
                ->where(function ($q) use ($subjectIds, $followingIds) {
                    if ($subjectIds->isNotEmpty()) {
                        $q->whereIn('subject_id', $subjectIds);
                    }
                    if ($followingIds->isNotEmpty()) {
                        $q->orWhereIn('user_id', $followingIds);
                    }
                })
                ->orderByDesc('published_at')
                ->limit(8)
                ->get()
                ->map(fn ($a) => ['type' => 'article',  'item' => $a, 'ts' => $a->published_at ?? $a->created_at]);

            $questions = Question::with(['user', 'subject', 'tags',
                        'answers' => fn ($q) => $q->with('user')->orderByDesc('is_accepted')->orderByDesc('vote_count')->limit(3),
                    ])
                ->withCount('answers')
                ->where('user_id', '!=', $user->id)
                ->where(function ($q) use ($subjectIds, $followingIds) {
                    if ($subjectIds->isNotEmpty()) {
                        $q->whereIn('subject_id', $subjectIds);
                    }
                    if ($followingIds->isNotEmpty()) {
                        $q->orWhereIn('user_id', $followingIds);
                    }
                })
                ->orderByDesc('created_at')
                ->limit(8)
                ->get()
                ->map(fn ($q) => ['type' => 'question', 'item' => $q, 'ts' => $q->created_at]);

            $documents = Document::with(['user', 'subject', 'tags'])
                ->where('user_id', '!=', $user->id)
                ->where(function ($q) use ($subjectIds, $followingIds) {
                    if ($subjectIds->isNotEmpty()) {
                        $q->whereIn('subject_id', $subjectIds);
                    }
                    if ($followingIds->isNotEmpty()) {
                        $q->orWhereIn('user_id', $followingIds);
                    }
                })
                ->orderByDesc('created_at')
                ->limit(4)
                ->get()
                ->map(fn ($d) => ['type' => 'document', 'item' => $d, 'ts' => $d->created_at]);

            $polls = Poll::with(['user', 'subject', 'options'])
                ->where('user_id', '!=', $user->id)
                ->where(function ($q) use ($subjectIds, $followingIds) {
                    if ($subjectIds->isNotEmpty()) {
                        $q->whereIn('subject_id', $subjectIds);
                    }
                    if ($followingIds->isNotEmpty()) {
                        $q->orWhereIn('user_id', $followingIds);
                    }
                })
                ->orderByDesc('created_at')
                ->limit(4)
                ->get()
                ->map(fn ($p) => ['type' => 'poll', 'item' => $p, 'ts' => $p->created_at]);

            $feed = collect()
                ->concat($articles)
                ->concat($questions)
                ->concat($documents)
                ->concat($polls)
                ->sortByDesc('ts')
                ->values();
        }

        // if subjects/following exist but there's still no content, fall back to a global feed
        // so new users don't stare at an empty page after onboarding
        if ($feed->isEmpty() && ($subjectIds->isNotEmpty() || $followingIds->isNotEmpty())) {
            $articles = Article::with(['user', 'subject', 'tags'])
                ->published()
                ->where('user_id', '!=', $user->id)
                ->orderByDesc('published_at')
                ->limit(5)
                ->get()
                ->map(fn ($a) => ['type' => 'article',  'item' => $a, 'ts' => $a->published_at ?? $a->created_at]);

            $questions = Question::with(['user', 'subject', 'tags',
                        'answers' => fn ($q) => $q->with('user')->orderByDesc('is_accepted')->orderByDesc('vote_count')->limit(3),
                    ])
                ->withCount('answers')
                ->where('user_id', '!=', $user->id)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
                ->map(fn ($q) => ['type' => 'question', 'item' => $q, 'ts' => $q->created_at]);

            $documents = Document::with(['user', 'subject', 'tags'])
                ->where('user_id', '!=', $user->id)
                ->orderByDesc('created_at')
                ->limit(2)
                ->get()
                ->map(fn ($d) => ['type' => 'document', 'item' => $d, 'ts' => $d->created_at]);

            $polls = Poll::with(['user', 'subject', 'options'])
                ->where('user_id', '!=', $user->id)
                ->orderByDesc('created_at')
                ->limit(3)
                ->get()
                ->map(fn ($p) => ['type' => 'poll', 'item' => $p, 'ts' => $p->created_at]);

            $feed = collect()
                ->concat($articles)
                ->concat($questions)
                ->concat($documents)
                ->concat($polls)
                ->sortByDesc('ts')
                ->values();
        }

        // the logged-in user's own content — all types, newest first
        $myArticles  = Article::with(['subject', 'tags'])->where('user_id', $user->id)
            ->orderByDesc('created_at')->limit(20)->get()
            ->map(fn ($a) => ['type' => 'article',  'item' => $a, 'ts' => $a->created_at]);

        $myQuestions = Question::with(['subject', 'tags'])->withCount('answers')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')->limit(20)->get()
            ->map(fn ($q) => ['type' => 'question', 'item' => $q, 'ts' => $q->created_at]);

        $myDocuments = Document::with(['subject', 'tags'])->where('user_id', $user->id)
            ->orderByDesc('created_at')->limit(20)->get()
            ->map(fn ($d) => ['type' => 'document', 'item' => $d, 'ts' => $d->created_at]);

        $myPolls     = Poll::with(['subject', 'options'])->where('user_id', $user->id)
            ->withCount('votes')->orderByDesc('created_at')->limit(20)->get()
            ->map(fn ($p) => ['type' => 'poll',    'item' => $p, 'ts' => $p->created_at]);

        $myContent = collect()
            ->concat($myArticles)
            ->concat($myQuestions)
            ->concat($myDocuments)
            ->concat($myPolls)
            ->sortByDesc('ts')
            ->values();

        // seed upvote/downvote state for the current user on all feed items
        // keyed by model ID → vote value (1, -1), missing key = no vote
        $feedArticleIds  = $feed->where('type', 'article')->map(fn ($e) => $e['item']->id)->values();
        $feedQuestionIds = $feed->where('type', 'question')->map(fn ($e) => $e['item']->id)->values();
        $feedDocumentIds = $feed->where('type', 'document')->map(fn ($e) => $e['item']->id)->values();

        $userArticleVotes = $feedArticleIds->isNotEmpty()
            ? \App\Models\Vote::where('user_id', $user->id)
                ->where('votable_type', Article::class)
                ->whereIn('votable_id', $feedArticleIds)
                ->pluck('value', 'votable_id')
            : collect();

        $userQuestionVotes = $feedQuestionIds->isNotEmpty()
            ? \App\Models\Vote::where('user_id', $user->id)
                ->where('votable_type', Question::class)
                ->whereIn('votable_id', $feedQuestionIds)
                ->pluck('value', 'votable_id')
            : collect();

        $userDocumentVotes = $feedDocumentIds->isNotEmpty()
            ? \App\Models\Vote::where('user_id', $user->id)
                ->where('votable_type', Document::class)
                ->whereIn('votable_id', $feedDocumentIds)
                ->pluck('value', 'votable_id')
            : collect();

        // which poll option has the logged-in user already voted for?
        // covers both the "For You" feed polls and the "My Posts" polls
        $allPollIds = collect()
            ->concat($feed->where('type', 'poll')->map(fn ($e) => $e['item']->id))
            ->concat($myContent->where('type', 'poll')->map(fn ($e) => $e['item']->id))
            ->unique()->values();

        $userVotedPolls = $allPollIds->isNotEmpty()
            ? \App\Models\PollVote::where('user_id', $user->id)
                ->whereIn('poll_id', $allPollIds)
                ->pluck('poll_option_id', 'poll_id')   // keyed by poll_id → voted option_id
            : collect();

        // trending tags — the ones attached to the most content overall
        $trendingTags = DB::table('taggables')
            ->join('tags', 'tags.id', '=', 'taggables.tag_id')
            ->select('tags.id', 'tags.name', 'tags.slug', DB::raw('count(*) as use_count'))
            ->groupBy('tags.id', 'tags.name', 'tags.slug')
            ->orderByDesc('use_count')
            ->limit(12)
            ->get();

        // questions that nobody has answered yet, highest-voted first
        $unanswered = Question::with('user')
            ->where('is_answered', false)
            ->orderByDesc('vote_count')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // top contributors ranked by total reputation
        $topContributors = User::orderByDesc('reputation')
            ->limit(5)
            ->get();

        // all subjects so the right rail can show ones the user hasn't followed yet
        $allSubjects = \App\Models\Subject::cached();

        return view('dashboard', compact(
            'user', 'subjects', 'feed', 'myContent', 'userVotedPolls',
            'userArticleVotes', 'userQuestionVotes', 'userDocumentVotes',
            'trendingTags', 'unanswered', 'topContributors', 'allSubjects'
        ));
    }
}

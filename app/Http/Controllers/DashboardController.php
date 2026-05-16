<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Document;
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

        // build a personalised feed from content in the user's subjects
        // if they have no subjects yet the feed stays empty so the empty-state CTA shows
        $feed = collect();

        if ($subjectIds->isNotEmpty()) {
            $articles = Article::with(['user', 'subject', 'tags'])
                ->published()
                ->whereIn('subject_id', $subjectIds)
                ->orderByDesc('published_at')
                ->limit(6)
                ->get()
                ->map(fn ($a) => ['type' => 'article',  'item' => $a, 'ts' => $a->published_at ?? $a->created_at]);

            $questions = Question::with(['user', 'subject', 'tags'])
                ->withCount('answers')
                ->whereIn('subject_id', $subjectIds)
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
                ->map(fn ($q) => ['type' => 'question', 'item' => $q, 'ts' => $q->created_at]);

            $documents = Document::with(['user', 'subject', 'tags'])
                ->whereIn('subject_id', $subjectIds)
                ->orderByDesc('created_at')
                ->limit(3)
                ->get()
                ->map(fn ($d) => ['type' => 'document', 'item' => $d, 'ts' => $d->created_at]);

            $feed = collect()
                ->concat($articles)
                ->concat($questions)
                ->concat($documents)
                ->sortByDesc('ts')
                ->values();
        }

        // if subjects exist but none of them have content yet, fall back to a global feed
        // so new users don't stare at an empty page after onboarding
        if ($feed->isEmpty() && $subjectIds->isNotEmpty()) {
            $articles = Article::with(['user', 'subject', 'tags'])
                ->published()
                ->orderByDesc('published_at')
                ->limit(5)
                ->get()
                ->map(fn ($a) => ['type' => 'article',  'item' => $a, 'ts' => $a->published_at ?? $a->created_at]);

            $questions = Question::with(['user', 'subject', 'tags'])
                ->withCount('answers')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
                ->map(fn ($q) => ['type' => 'question', 'item' => $q, 'ts' => $q->created_at]);

            $documents = Document::with(['user', 'subject', 'tags'])
                ->orderByDesc('created_at')
                ->limit(2)
                ->get()
                ->map(fn ($d) => ['type' => 'document', 'item' => $d, 'ts' => $d->created_at]);

            $feed = collect()
                ->concat($articles)
                ->concat($questions)
                ->concat($documents)
                ->sortByDesc('ts')
                ->values();
        }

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
            'user', 'subjects', 'feed',
            'trendingTags', 'unanswered', 'topContributors', 'allSubjects'
        ));
    }
}

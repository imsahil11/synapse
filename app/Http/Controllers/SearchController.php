<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Document;
use App\Models\Question;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // global search — searches articles, questions, documents, users, and tags
    // results are grouped by type and returned together in one view
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return view('search.index', ['query' => $q, 'results' => null]);
        }

        $term = "%{$q}%";

        $articles = Article::with(['user', 'subject'])
            ->published()
            ->where(fn ($query) => $query
                ->where('title',   'ilike', $term)
                ->orWhere('excerpt', 'ilike', $term)
            )
            ->orderByDesc('vote_count')
            ->limit(8)
            ->get();

        $questions = Question::with(['user', 'subject'])
            ->withCount('answers')
            ->where(fn ($query) => $query
                ->where('title', 'ilike', $term)
                ->orWhere('body',  'ilike', $term)
            )
            ->orderByDesc('vote_count')
            ->limit(8)
            ->get();

        $documents = Document::with(['user', 'subject'])
            ->where(fn ($query) => $query
                ->where('title',       'ilike', $term)
                ->orWhere('description', 'ilike', $term)
            )
            ->orderByDesc('downloads')
            ->limit(6)
            ->get();

        $users = User::where(fn ($query) => $query
                ->where('name',     'ilike', $term)
                ->orWhere('username', 'ilike', $term)
                ->orWhere('bio',      'ilike', $term)
            )
            ->orderByDesc('reputation')
            ->limit(6)
            ->get();

        $tags = Tag::where('name', 'ilike', $term)
            ->orWhere('slug', 'ilike', $term)
            ->limit(10)
            ->get();

        $results = [
            'articles'  => $articles,
            'questions' => $questions,
            'documents' => $documents,
            'users'     => $users,
            'tags'      => $tags,
            'total'     => $articles->count() + $questions->count() + $documents->count() + $users->count() + $tags->count(),
        ];

        return view('search.index', compact('results', 'q'));
    }

    // JSON endpoint for the Cmd+K palette — returns lightweight results fast
    public function api(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 1) {
            return response()->json(['results' => []]);
        }

        $term = "%{$q}%";

        $articles = Article::published()
            ->where('title', 'ilike', $term)
            ->limit(4)
            ->get(['id', 'title', 'slug'])
            ->map(fn ($a) => ['type' => 'article', 'label' => $a->title, 'url' => route('articles.show', $a->slug), 'icon' => '📝']);

        $questions = Question::where('title', 'ilike', $term)
            ->limit(4)
            ->get(['id', 'title'])
            ->map(fn ($q) => ['type' => 'question', 'label' => $q->title, 'url' => route('questions.show', $q->id), 'icon' => '❓']);

        $documents = Document::where('title', 'ilike', $term)
            ->limit(3)
            ->get(['id', 'title'])
            ->map(fn ($d) => ['type' => 'document', 'label' => $d->title, 'url' => route('documents.show', $d->id), 'icon' => '📄']);

        $users = User::where('name', 'ilike', $term)
            ->orWhere('username', 'ilike', $term)
            ->limit(3)
            ->get(['id', 'name', 'username'])
            ->map(fn ($u) => ['type' => 'user', 'label' => $u->name . ' @' . $u->username, 'url' => route('profile.show', $u->username ?? $u->id), 'icon' => '👤']);

        $results = collect()
            ->concat($articles)
            ->concat($questions)
            ->concat($documents)
            ->concat($users)
            ->values();

        return response()->json(['results' => $results]);
    }
}

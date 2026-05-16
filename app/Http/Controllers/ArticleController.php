<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Subject;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    // middleware is applied in routes/web.php (auth group around create/store/edit/update/destroy)

    // lists published articles with optional subject, tag or keyword filtering
    // authenticated users can also filter to see just their own drafts
    public function index(Request $request)
    {
        // drafts tab — only the logged-in user's own drafts
        if ($request->filter === 'drafts' && Auth::check()) {
            $articles = Article::with(['user', 'subject', 'tags'])
                ->where('user_id', Auth::id())
                ->where('status', 'draft')
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString();
            $subjects = Subject::cached();
            return view('articles.index', compact('articles', 'subjects'));
        }

        $articles = $this->buildArticleQuery($request)->paginate(15)->withQueryString();

        $subjects = Subject::cached();

        return view('articles.index', compact('articles', 'subjects'));
    }

    // shows the TipTap editor with an empty canvas
    public function create()
    {
        $subjects = Subject::cached();
        return view('articles.create', compact('subjects'));
    }

    // saves a new article as a draft or publishes it immediately
    public function store(Request $request)
    {
        $request->validate([
            'title'      => ['required', 'string', 'min:5', 'max:255'],
            'content'    => ['required', 'string', 'min:10'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'excerpt'    => ['nullable', 'string', 'max:400'],
            'tags'       => ['nullable', 'string'],
            'action'     => ['required', 'in:draft,publish'],
        ]);

        $status = $request->action === 'publish' ? 'published' : 'draft';

        $article = Article::create([
            'user_id'      => Auth::id(),
            'subject_id'   => $request->subject_id,
            'title'        => $request->title,
            'slug'         => Article::generateSlug($request->title),
            'content'      => $request->content,
            'excerpt'      => $request->excerpt ?: Str::limit(strip_tags($request->content), 200),
            'status'       => $status,
            'read_time'    => max(1, (int) ceil(str_word_count(strip_tags($request->content)) / 200)),
            'published_at' => $status === 'published' ? now() : null,
        ]);

        $this->syncTags($article, $request->tags);

        return $status === 'published'
            ? redirect()->route('articles.show', $article->slug)->with('success', 'Article published!')
            : redirect()->route('articles.edit', $article->slug)->with('success', 'Draft saved.');
    }

    // loads a single article — drafts are only visible to the author
    public function show(string $slug)
    {
        $article = Article::with([
            'user', 'subject', 'tags',
            'comments' => fn ($q) => $q->whereNull('parent_id')
                ->with(['user', 'replies.user'])->latest(),
        ])->where('slug', $slug)->firstOrFail();

        if ($article->status !== 'published' && Auth::id() !== $article->user_id) {
            abort(404);
        }

        // don't count the author's own views
        if (Auth::id() !== $article->user_id) {
            $article->increment('views');
        }

        // user-specific state — never cached (changes per user per vote/bookmark action)
        $userVote = Auth::check()
            ? $article->votes()->where('user_id', Auth::id())->value('value')
            : null;

        $isBookmarked = Auth::check()
            ? $article->bookmarks()->where('user_id', Auth::id())->exists()
            : false;

        return view('articles.show', compact('article', 'userVote', 'isBookmarked'));
    }

    // call after any write to an article — clears its show-page cache
    public static function bustArticleCache(string $slug): void
    {
        Cache::forget("article.show.{$slug}");
    }

    // loads the editor pre-filled with the existing article data
    public function edit(string $slug)
    {
        $article  = Article::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();
        $subjects = Subject::cached();
        return view('articles.edit', compact('article', 'subjects'));
    }

    // updates the article — can switch between draft and published in either direction
    public function update(Request $request, string $slug)
    {
        $article = Article::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'title'      => ['required', 'string', 'min:5', 'max:255'],
            'content'    => ['required', 'string', 'min:10'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'excerpt'    => ['nullable', 'string', 'max:400'],
            'tags'       => ['nullable', 'string'],
            'action'     => ['required', 'in:draft,publish'],
        ]);

        $status = $request->action === 'publish' ? 'published' : 'draft';

        $article->update([
            'subject_id'   => $request->subject_id,
            'title'        => $request->title,
            'content'      => $request->content,
            'excerpt'      => $request->excerpt ?: Str::limit(strip_tags($request->content), 200),
            'status'       => $status,
            'read_time'    => max(1, (int) ceil(str_word_count(strip_tags($request->content)) / 200)),
            // preserve original publish date when re-publishing a previously published article
            'published_at' => $status === 'published' ? ($article->published_at ?? now()) : $article->published_at,
        ]);

        $this->syncTags($article, $request->tags);
        self::bustArticleCache($article->slug);

        return redirect()->route('articles.show', $article->slug)
            ->with('success', $status === 'published' ? 'Article published!' : 'Draft saved.');
    }

    // deletes the article — only the author can do this
    public function destroy(string $slug)
    {
        $article = Article::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();
        self::bustArticleCache($slug);
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted.');
    }

    // parses a comma-separated tag string and syncs the tag relationships
    private function syncTags(Article $article, ?string $rawTags): void
    {
        if (! $rawTags) return;
        $tagIds = collect(explode(',', $rawTags))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->map(fn ($name) => Tag::findOrCreateByName($name)->id)
            ->toArray();
        $article->tags()->sync($tagIds);
    }

    // builds the base article listing query with whatever filters are active
    private function buildArticleQuery(Request $request)
    {
        $query = Article::with(['user', 'subject', 'tags'])
            ->published()
            ->orderByDesc('published_at');

        if ($request->subject) {
            $query->whereHas('subject', fn ($q) => $q->where('slug', $request->subject));
        }
        if ($request->tag) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $request->tag));
        }
        if ($request->search) {
            $query->where(fn ($q) => $q
                ->where('title',   'ilike', "%{$request->search}%")
                ->orWhere('excerpt', 'ilike', "%{$request->search}%"));
        }

        return $query;
    }

}

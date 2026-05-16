<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Document;
use App\Models\Question;
use App\Models\Subject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ['auth', 'admin'] middleware applied in routes/web.php

    // main analytics dashboard — site-wide stats and growth numbers
    public function index()
    {
        $stats = [
            'users'     => User::count(),
            'articles'  => Article::published()->count(),
            'questions' => Question::count(),
            'documents' => Document::count(),
            'answered'  => Question::where('is_answered', true)->count(),
        ];

        // content created in the last 30 days broken into weekly buckets for a simple bar chart
        $growth = DB::table(DB::raw("(
            SELECT DATE_TRUNC('week', created_at) AS week, 'article' AS type FROM articles WHERE status = 'published'
            UNION ALL
            SELECT DATE_TRUNC('week', created_at), 'question' FROM questions
            UNION ALL
            SELECT DATE_TRUNC('week', created_at), 'document' FROM documents
        ) AS content"))
            ->select('week', 'type', DB::raw('count(*) as count'))
            ->where('week', '>=', now()->subWeeks(8))
            ->groupBy('week', 'type')
            ->orderBy('week')
            ->get()
            ->groupBy('week');

        // top 10 contributors overall
        $topUsers = User::orderByDesc('reputation')->limit(10)->get();

        // subjects with least content — these are knowledge gaps
        $gaps = Subject::withCount(['articles', 'questions'])
            ->get()
            ->sortBy(fn ($s) => $s->articles_count + $s->questions_count)
            ->take(5);

        return view('admin.index', compact('stats', 'growth', 'topUsers', 'gaps'));
    }

    // lists all users with pagination and a role filter
    public function users(Request $request)
    {
        $users = User::when($request->role, fn ($q) => $q->where('role', $request->role))
            ->when($request->search, fn ($q) => $q->where('name', 'ilike', "%{$request->search}%")
                ->orWhere('email', 'ilike', "%{$request->search}%"))
            ->orderByDesc('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.users', compact('users'));
    }

    // changes a user's role — admin / editor / viewer
    public function updateUserRole(Request $request, User $user)
    {
        $request->validate(['role' => ['required', 'in:admin,moderator,user']]);
        $user->update(['role' => $request->role]);
        $user->bustAuthCache();
        return back()->with('success', "Role updated to {$request->role}.");
    }

    // content moderation — shows all content across types for admin review
    public function content(Request $request)
    {
        $type = $request->get('type', 'articles');

        $articles  = $type === 'articles'  ? Article::with('user')->latest()->paginate(25)->withQueryString()  : collect();
        $questions = $type === 'questions' ? Question::with('user')->latest()->paginate(25)->withQueryString() : collect();
        $documents = $type === 'documents' ? Document::with('user')->latest()->paginate(25)->withQueryString() : collect();

        return view('admin.content', compact('type', 'articles', 'questions', 'documents'));
    }

    // hard-deletes any content item — admin override regardless of ownership
    public function deleteContent(Request $request)
    {
        $request->validate([
            'type' => ['required', 'in:article,question,document'],
            'id'   => ['required', 'integer'],
        ]);

        $map = ['article' => Article::class, 'question' => Question::class, 'document' => Document::class];
        $map[$request->type]::findOrFail($request->id)->delete();

        return back()->with('success', 'Content deleted.');
    }

    // subjects management — list, create, edit, delete
    public function subjects()
    {
        $subjects = Subject::withCount(['articles', 'questions'])->get();
        return view('admin.subjects', compact('subjects'));
    }

    public function storeSubject(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'code'        => ['required', 'string', 'max:20', 'unique:subjects'],
            'icon'        => ['nullable', 'string', 'max:10'],
            'color'       => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        Subject::create($data);
        Subject::bustCache();

        return back()->with('success', 'Subject created.');
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'icon'        => ['nullable', 'string', 'max:10'],
            'color'       => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $subject->update($data);
        Subject::bustCache();

        return back()->with('success', 'Subject updated.');
    }

    public function deleteSubject(Subject $subject)
    {
        $subject->delete();
        Subject::bustCache();
        return back()->with('success', 'Subject deleted.');
    }

    // tags management — list and delete (tags are auto-created when content is posted)
    public function tags()
    {
        $tags = Tag::withCount(['articles', 'questions', 'documents'])
            ->orderByDesc('articles_count')
            ->paginate(50);

        return view('admin.tags', compact('tags'));
    }

    public function deleteTag(Tag $tag)
    {
        $tag->delete();
        return back()->with('success', 'Tag deleted.');
    }
}

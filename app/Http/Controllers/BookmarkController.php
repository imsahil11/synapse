<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Bookmark;
use App\Models\Document;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    // auth middleware applied in routes/web.php

    // shows all items the current user has bookmarked, grouped by type
    public function index()
    {
        $bookmarks = Auth::user()->bookmarks()
            ->with(['bookmarkable' => function ($morphTo) {
                $morphTo->morphWith([
                    Article::class  => ['user', 'subject'],
                    Question::class => ['user', 'subject'],
                    Document::class => ['user', 'subject'],
                ]);
            }])
            ->latest()
            ->get()
            // Filter out orphaned bookmarks (content was deleted)
            ->filter(fn ($b) => $b->bookmarkable !== null)
            ->groupBy(fn ($b) => class_basename($b->bookmarkable_type));

        return view('bookmarks.index', compact('bookmarks'));
    }

    // toggles a bookmark — adds it if it doesn't exist, removes it if it does
    public function toggle(Request $request)
    {
        $request->validate([
            'bookmarkable_type' => ['required', 'in:article,question,document'],
            'bookmarkable_id'   => ['required', 'integer'],
        ]);

        $morphMap = [
            'article'  => Article::class,
            'question' => Question::class,
            'document' => Document::class,
        ];

        $modelClass = $morphMap[$request->bookmarkable_type];
        $modelClass::findOrFail($request->bookmarkable_id);

        $existing = Bookmark::where([
            'user_id'           => Auth::id(),
            'bookmarkable_type' => $modelClass,
            'bookmarkable_id'   => $request->bookmarkable_id,
        ])->first();

        if ($existing) {
            $existing->delete();
            $bookmarked = false;
        } else {
            Bookmark::create([
                'user_id'           => Auth::id(),
                'bookmarkable_type' => $modelClass,
                'bookmarkable_id'   => $request->bookmarkable_id,
            ]);
            $bookmarked = true;
        }

        if ($request->wantsJson()) {
            return response()->json(['bookmarked' => $bookmarked]);
        }

        return back()->with('success', $bookmarked ? 'Saved to bookmarks.' : 'Removed from bookmarks.');
    }
}

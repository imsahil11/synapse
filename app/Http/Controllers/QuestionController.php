<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Subject;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class QuestionController extends Controller
{
    // auth middleware applied in routes/web.php

    // lists questions with optional filters for unanswered, subject or keyword search
    public function index(Request $request)
    {
        $questions = $this->buildQuestionQuery($request)->paginate(20)->withQueryString();

        $subjects = Subject::cached();

        return view('questions.index', compact('questions', 'subjects'));
    }

    private function buildQuestionQuery(Request $request)
    {
        $query = Question::with(['user', 'subject', 'tags', 'acceptedAnswer'])
            ->withCount('answers')
            ->orderByDesc('vote_count');

        if ($request->filter === 'unanswered') {
            $query->where('is_answered', false);
        }
        if ($request->subject) {
            $query->whereHas('subject', fn ($q) => $q->where('slug', $request->subject));
        }
        if ($request->search) {
            $query->where(fn ($q) => $q
                ->where('title', 'ilike', "%{$request->search}%")
                ->orWhere('body',  'ilike', "%{$request->search}%"));
        }

        return $query;
    }

    // shows the ask question form
    public function create()
    {
        $subjects = Subject::cached();
        return view('questions.ask', compact('subjects'));
    }

    // saves a new question and syncs any tags
    public function store(Request $request)
    {
        $request->validate([
            'title'      => ['required', 'string', 'min:10', 'max:255'],
            'body'       => ['required', 'string', 'min:20'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'tags'       => ['nullable', 'string'],
        ]);

        $question = Question::create([
            'user_id'    => Auth::id(),
            'subject_id' => $request->subject_id,
            'title'      => $request->title,
            'body'       => $request->body,
        ]);

        if ($request->filled('tags')) {
            $tagIds = collect(explode(',', $request->tags))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->map(fn ($name) => Tag::findOrCreateByName($name)->id)
                ->toArray();
            $question->tags()->sync($tagIds);
        }

        return redirect()->route('questions.show', $question->id)
            ->with('success', 'Question posted!');
    }

    // loads a single question with all answers sorted by acceptance then votes
    // also pre-fetches the current user's votes on the question and each answer in one query
    public function show(Question $question)
    {
        $question->load([
            'user', 'subject', 'tags', 'acceptedAnswer',
            'answers' => fn ($q) => $q->with(['user', 'votes', 'comments.user'])
                ->orderByDesc('is_accepted')
                ->orderByDesc('vote_count'),
        ]);

        $question->increment('views');

        // user-specific state — not cached
        $userQuestionVote = Auth::check()
            ? $question->votes()->where('user_id', Auth::id())->value('value')
            : null;

        $answerVotes = [];
        if (Auth::check()) {
            $answerVotes = \App\Models\Vote::where('user_id', Auth::id())
                ->where('votable_type', \App\Models\Answer::class)
                ->whereIn('votable_id', $question->answers->pluck('id'))
                ->pluck('value', 'votable_id');
        }

        $isBookmarked = Auth::check()
            ? $question->bookmarks()->where('user_id', Auth::id())->exists()
            : false;

        return view('questions.show', compact('question', 'userQuestionVote', 'answerVotes', 'isBookmarked'));
    }

    public static function bustQuestionCache(int $id): void
    {
        Cache::forget("question.show.{$id}");
    }

    // only the question author can delete their own question
    public function destroy(Question $question)
    {
        abort_unless(Auth::id() === $question->user_id, 403);
        self::bustQuestionCache($question->id);
        $question->delete();
        return redirect()->route('questions.index')->with('success', 'Question deleted.');
    }
}

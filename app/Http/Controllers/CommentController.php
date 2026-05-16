<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Answer;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // auth middleware applied in routes/web.php

    public function store(Request $request)
    {
        $request->validate([
            'commentable_type' => ['required', 'in:article,question,answer'],
            'commentable_id'   => ['required', 'integer'],
            'parent_id'        => ['nullable', 'exists:comments,id'],
            'content'          => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $morphMap = [
            'article'  => Article::class,
            'question' => Question::class,
            'answer'   => Answer::class,
        ];

        $modelClass = $morphMap[$request->commentable_type];
        $model      = $modelClass::findOrFail($request->commentable_id);

        Comment::create([
            'user_id'          => Auth::id(),
            'commentable_type' => $modelClass,
            'commentable_id'   => $request->commentable_id,
            'parent_id'        => $request->parent_id,
            'content'          => $request->content,
        ]);

        // notify the content owner when someone else comments
        $owner = $model->user ?? null;
        if ($owner && $owner->id !== Auth::id()) {
            $link = match($request->commentable_type) {
                'article'  => route('articles.show', $model->slug),
                'question' => route('questions.show', $model->id),
                'answer'   => route('questions.show', $model->question_id),
            };
            Notification::notify($owner, 'comment_posted', [
                'message' => Auth::user()->name . ' commented on your ' . $request->commentable_type,
                'link'    => $link,
                'actor'   => Auth::user()->name,
            ]);
        }

        // bust the relevant page cache so the new comment shows immediately
        match($request->commentable_type) {
            'article'  => ArticleController::bustArticleCache($model->slug),
            'question' => QuestionController::bustQuestionCache($model->id),
            'answer'   => QuestionController::bustQuestionCache($model->question_id),
        };

        return back()->with('success', 'Comment posted.');
    }

    public function destroy(Comment $comment)
    {
        abort_unless(Auth::id() === $comment->user_id, 403);
        // bust cache for whichever page this comment lives on
        if ($comment->commentable_type === Article::class) {
            ArticleController::bustArticleCache($comment->commentable->slug);
        } elseif ($comment->commentable_type === Question::class) {
            QuestionController::bustQuestionCache($comment->commentable_id);
        }
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}

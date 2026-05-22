<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Article;
use App\Models\Document;
use App\Models\Notification;
use App\Models\Question;
use App\Models\Vote;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    // auth middleware applied in routes/web.php

    // handles upvote and downvote for articles, questions, and answers
    // if the same vote is cast again it gets retracted, if flipped the delta is applied correctly
    public function store(Request $request)
    {
        $request->validate([
            'votable_type' => ['required', 'in:article,question,answer,document'],
            'votable_id'   => ['required', 'integer'],
            'value'        => ['required', 'in:-1,1'],
        ]);

        $morphMap = [
            'article'  => Article::class,
            'question' => Question::class,
            'answer'   => Answer::class,
            'document' => Document::class,
        ];

        $modelClass = $morphMap[$request->votable_type];
        $model      = $modelClass::findOrFail($request->votable_id);

        $existing = Vote::where([
            'user_id'      => Auth::id(),
            'votable_type' => $modelClass,
            'votable_id'   => $request->votable_id,
        ])->first();

        $delta     = 0;
        $finalVote = 0; // 0 = no vote after operation

        if ($existing) {
            if ($existing->value === (int) $request->value) {
                // same vote again → retract it
                $delta     = -$existing->value;
                $finalVote = 0;
                $existing->delete();
            } else {
                // switched from up→down or down→up
                $delta     = (int) $request->value - $existing->value;
                $finalVote = (int) $request->value;
                $existing->update(['value' => $request->value]);
            }
        } else {
            Vote::create([
                'user_id'      => Auth::id(),
                'votable_type' => $modelClass,
                'votable_id'   => $request->votable_id,
                'value'        => $request->value,
            ]);
            $delta     = (int) $request->value;
            $finalVote = (int) $request->value;
        }

        $model->increment('vote_count', $delta);

        // update the content author's reputation
        // upvote = +10, downvote = -2, retract reverses those values
        $author = $model->user;
        if ($author && $author->id !== Auth::id()) {
            $repDelta = $delta > 0 ? ($delta * 10) : ($delta * 2);
            $author->increment('reputation', $repDelta);


            // notify the author when someone upvotes their content (skip downvotes to avoid spam)
            if ($delta > 0) {
                $type  = class_basename($model);
                $link  = match(true) {
                    $model instanceof Article  => route('articles.show', $model->slug),
                    $model instanceof Question => route('questions.show', $model->id),
                    default                    => route('questions.show', $model->question_id),
                };
                Notification::notify($author, 'vote_received', [
                    'message' => Auth::user()->name . " upvoted your {$type}",
                    'link'    => $link,
                    'actor'   => Auth::user()->name,
                ]);
            }

            // check if crossing a badge threshold
            app(BadgeService::class)->checkAndAward($author);
        }

        $fresh = $model->fresh();
        return response()->json([
            'vote_count' => $fresh->vote_count,
            'user_vote'  => $finalVote,
        ]);
    }
}

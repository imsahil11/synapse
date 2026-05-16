<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Notification;
use App\Models\Question;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswerController extends Controller
{
    // auth middleware applied in routes/web.php

    // posts a new answer and notifies the question author
    public function store(Request $request, Question $question)
    {
        $request->validate([
            'content' => ['required', 'string', 'min:10', 'max:10000'],
        ]);

        $answer = $question->answers()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        // let the question author know someone answered — but don't notify yourself
        if ($question->user_id !== Auth::id()) {
            Notification::notify($question->user, 'answer_posted', [
                'message' => Auth::user()->name . ' answered your question: ' . \Illuminate\Support\Str::limit($question->title, 60),
                'link'    => route('questions.show', $question->id) . '#answer-' . $answer->id,
                'actor'   => Auth::user()->name,
            ]);
        }

        QuestionController::bustQuestionCache($question->id);

        return redirect()->route('questions.show', $question->id)
            ->with('success', 'Answer posted!')
            ->withFragment('answer-' . $answer->id);
    }

    // lets the question author mark an answer as accepted — clicking again un-accepts it
    public function accept(Question $question, Answer $answer)
    {
        abort_unless(Auth::id() === $question->user_id, 403);

        if ($question->accepted_answer_id === $answer->id) {
            // undo acceptance — remove reputation bonus from the answer author
            $question->update(['accepted_answer_id' => null, 'is_answered' => false]);
            $answer->update(['is_accepted' => false]);

            if ($answer->user_id !== Auth::id()) {
                $answer->user->decrement('reputation', 15);
            }
        } else {
            // un-accept any previously accepted answer first and reverse its rep bonus
            if ($question->accepted_answer_id) {
                $prev = Answer::find($question->accepted_answer_id);
                if ($prev && $prev->user_id !== Auth::id()) {
                    $prev->user->decrement('reputation', 15);
                }
                Answer::where('id', $question->accepted_answer_id)->update(['is_accepted' => false]);
            }

            $answer->update(['is_accepted' => true]);
            $question->update(['accepted_answer_id' => $answer->id, 'is_answered' => true]);

            // award +15 reputation to the answer author and notify them
            if ($answer->user_id !== Auth::id()) {
                $answer->user->increment('reputation', 15);

                Notification::notify($answer->user, 'answer_accepted', [
                    'message' => Auth::user()->name . ' accepted your answer on: ' . \Illuminate\Support\Str::limit($question->title, 60),
                    'link'    => route('questions.show', $question->id) . '#answer-' . $answer->id,
                    'actor'   => Auth::user()->name,
                ]);

                app(BadgeService::class)->checkAndAward($answer->user);
            }
        }

        QuestionController::bustQuestionCache($question->id);

        return back()->with('success', 'Answer acceptance updated.');
    }

    // only the answer author can delete their own answer
    public function destroy(Answer $answer)
    {
        abort_unless(Auth::id() === $answer->user_id, 403);
        $question = $answer->question;
        QuestionController::bustQuestionCache($question->id);
        $answer->delete();
        return redirect()->route('questions.show', $question->id)
            ->with('success', 'Answer deleted.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function create()
    {
        return view('polls.create', ['subjects' => Subject::cached()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question'    => 'required|string|max:300',
            'description' => 'nullable|string|max:1000',
            'subject_id'  => 'nullable|exists:subjects,id',
            'closes_at'   => 'nullable|date|after:now',
            'is_multiple' => 'boolean',
            'options'     => 'required|array|min:2|max:6',
            'options.*'   => 'required|string|max:150',
        ]);

        $poll = Poll::create([
            'user_id'     => Auth::id(),
            'subject_id'  => $data['subject_id'] ?? null,
            'question'    => $data['question'],
            'description' => $data['description'] ?? null,
            'closes_at'   => $data['closes_at'] ?? null,
            'is_multiple' => $data['is_multiple'] ?? false,
        ]);

        foreach ($data['options'] as $text) {
            if (trim($text)) {
                $poll->options()->create(['text' => trim($text)]);
            }
        }

        return redirect()->route('polls.show', $poll)->with('success', 'Poll created!');
    }

    public function show(Poll $poll)
    {
        $poll->load(['user', 'subject', 'options', 'votes']);
        $voted    = Auth::check() ? $poll->userVote(Auth::id()) : null;
        $total    = $poll->totalVotes();

        return view('polls.show', compact('poll', 'voted', 'total'));
    }

    public function vote(Request $request, Poll $poll)
    {
        if ($poll->isClosed()) {
            return $request->expectsJson()
                ? response()->json(['error' => 'This poll has closed.'], 422)
                : back()->with('error', 'This poll has closed.');
        }

        $request->validate(['option_id' => 'required|exists:poll_options,id']);

        $option = PollOption::where('poll_id', $poll->id)->findOrFail($request->option_id);

        $existingVote = PollVote::where('poll_id', $poll->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingVote) {
            if ($existingVote->poll_option_id !== $option->id) {
                // user is changing their vote — swap counts atomically
                DB::transaction(function () use ($existingVote, $option) {
                    $oldOption = PollOption::find($existingVote->poll_option_id);
                    if ($oldOption) $oldOption->decrement('votes_count');
                    $existingVote->update(['poll_option_id' => $option->id]);
                    $option->increment('votes_count');
                });
            }
            // same option clicked → no-op, just return current state below
        } else {
            DB::transaction(function () use ($poll, $option) {
                PollVote::create([
                    'poll_id'        => $poll->id,
                    'poll_option_id' => $option->id,
                    'user_id'        => Auth::id(),
                ]);
                $option->increment('votes_count');
            });
        }

        if ($request->expectsJson()) {
            $poll->load('options');
            return response()->json([
                'voted_option_id' => $option->id,
                'options'         => $poll->options->map(fn ($o) => ['id' => $o->id, 'votes_count' => $o->votes_count]),
                'total'           => $poll->options->sum('votes_count'),
            ]);
        }

        return back()->with('success', 'Vote recorded!');
    }
}

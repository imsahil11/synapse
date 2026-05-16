<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    // auth middleware applied in routes/web.php

    // toggles whether the logged-in user follows a subject
    // if they already follow it the request unfollows it, otherwise it follows
    public function follow(Subject $subject)
    {
        Auth::user()->subjects()->toggle($subject->id);

        return back()->with('success', 'Subject updated.');
    }
}

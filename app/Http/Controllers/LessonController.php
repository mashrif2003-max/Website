<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;

 
class LessonController extends Controller
{
    // show a lesson (optional separate page)
    public function show($id)
    {
        $lesson = Lesson::findOrFail($id);
        return view('lessons.show', compact('lesson'));
    }

    // mark lesson completed (POST)
   

// ...

public function markComplete(Request $request, $lessonId)
{
    // Ensure user is authenticated
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    // Fetch a fresh User model instance to avoid weird proxy/cached objects
    $user = User::find(Auth::id());

    if (! $user) {
        return redirect()->route('login');
    }

    $lesson = Lesson::findOrFail($lessonId);

    // Use the relationship safely: attach with pivot data if not exists
    // This avoids calling methods on non-User objects
    $user->completedLessons()->syncWithoutDetaching([
        $lesson->id => ['completed_at' => Carbon::now()]
    ]);

    return back()->with('success', 'Lesson marked as completed');
}

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lesson;

class LessonAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // optional admin check if you already use it in CourseAdminController
        // $this->middleware(function ($request, $next) {
        //     if (auth()->user()->role !== 'admin') abort(403);
        //     return $next($request);
        // });
    }

    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();
        return view('admin.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('admin.lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $course->lessons()->create([
            'title' => $request->title,
            'content' => $request->content,
            'order' => $request->input('order', 0),
        ]);

        return redirect()->route('admin.courses.lessons.index', $course->id)
                         ->with('success', 'Lesson created.');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('admin.lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $lesson->update([
            'title' => $request->title,
            'content' => $request->content,
            'order' => $request->input('order', $lesson->order),
        ]);

        return redirect()->route('admin.courses.lessons.index', $course->id)
                         ->with('success', 'Lesson updated.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();
        return back()->with('success', 'Lesson deleted.');
    }
}

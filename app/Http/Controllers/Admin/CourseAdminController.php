<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;   // <-- THIS IS REQUIRED
use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


class CourseAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'admin') {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $courses = Course::latest()->paginate(20);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $r)
    {
        $r->validate(['title'=>'required|string|max:255']);
        $course = Course::create([
            'creator_id' => Auth::id(),
            'title' => $r->title,
            'slug' => Str::slug($r->title).'-'.Str::random(5),
            'description' => $r->description,
            'published' => $r->has('published'),
        ]);
        return redirect()->route('admin.courses.index')->with('success','Course created');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $r, Course $course)
    {
        $r->validate(['title'=>'required|string|max:255']);
        $course->update([
            'title' => $r->title,
            'description' => $r->description,
            'published' => $r->has('published'),
        ]);
        return redirect()->route('admin.courses.index')->with('success','Course updated');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return back()->with('success','Course deleted');
    }
}

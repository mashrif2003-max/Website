<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::where('published', true)
            ->latest()
            ->paginate(12);

        // FORCE randomness using microtime (kills cache issues)
        $quotes = [
            ['content' => 'Learning never exhausts the mind.', 'author' => 'Leonardo da Vinci'],
            ['content' => 'Education is the passport to the future.', 'author' => 'Malcolm X'],
            ['content' => 'The beautiful thing about learning is nobody can take it away from you.', 'author' => 'B.B. King'],
            ['content' => 'Success is the sum of small efforts repeated day after day.', 'author' => 'Robert Collier'],
            ['content' => 'An investment in knowledge pays the best interest.', 'author' => 'Benjamin Franklin'],
            ['content' => 'Tell me and I forget. Teach me and I remember. Involve me and I learn.', 'author' => 'Benjamin Franklin'],
        ];

        // 🔥 THIS LINE FORCES A NEW QUOTE EVERY REQUEST
        $index = crc32(microtime(true) . rand()) % count($quotes);
        $quote = $quotes[$index];

        return view('courses.index', compact('courses', 'quote'));
    }

    public function show($id)
    {
        $course = Course::with('lessons')->findOrFail($id);
        return view('courses.show', compact('course'));
    }
}

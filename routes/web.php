<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\CourseAdminController;
use App\Http\Controllers\Admin\LessonAdminController;

/*
|--------------------------------------------------------------------------
| Admin routes (AUTH required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('courses', CourseAdminController::class)->except(['show']);
        Route::resource('courses.lessons', LessonAdminController::class)->except(['show']);
    });

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/
Route::get('/', [CourseController::class, 'index'])->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');

/*
|--------------------------------------------------------------------------
| Contact
|--------------------------------------------------------------------------
*/
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Lessons (AUTH required)
|--------------------------------------------------------------------------
*/
Route::post('/lessons/{id}/complete', [LessonController::class, 'markComplete'])
    ->middleware('auth')
    ->name('lessons.complete');

Route::get('/lessons/{id}', [LessonController::class, 'show'])->name('lessons.show');

/*
|--------------------------------------------------------------------------
| Dashboard & Profile
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/api/quote', function () {
    $quotes = [
        ['content' => 'Learning never exhausts the mind.', 'author' => 'Leonardo da Vinci'],
        ['content' => 'The beautiful thing about learning is nobody can take it away from you.', 'author' => 'B.B. King'],
        ['content' => 'Success is the sum of small efforts repeated day after day.', 'author' => 'Robert Collier'],
        ['content' => 'Education is the passport to the future.', 'author' => 'Malcolm X'],
        ['content' => 'An investment in knowledge pays the best interest.', 'author' => 'Benjamin Franklin'],
    ];

    return $quotes[array_rand($quotes)];
});


require __DIR__.'/auth.php';

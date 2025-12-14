<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // Create admin user (or update existing admin@example.com)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'), // password
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create a regular user
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Demo User',
                'password' => bcrypt('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Create 3 demo courses by admin
        $courses = Course::factory()->count(3)->make()->each(function ($c) use ($admin) {
            $c->creator_id = $admin->id;
            $c->save();
        });

        // For each course create 2-4 lessons
        foreach ($courses as $course) {
            $lessonCount = rand(2,4);
            for ($i = 1; $i <= $lessonCount; $i++) {
                $lesson = Lesson::factory()->make([
                    'order' => $i,
                ]);
                $course->lessons()->save($lesson);
            }
        }

        // Mark the first lesson of the first course as completed by demo user
        $firstCourse = $courses->first();
        if ($firstCourse) {
            $firstLesson = $firstCourse->lessons()->orderBy('order')->first();
            if ($firstLesson) {
                // ensure pivot table exists: completed_lessons (user_id, lesson_id, completed_at, timestamps)
                DB::table('completed_lessons')->insertOrIgnore([
                    'user_id' => $user->id,
                    'lesson_id' => $firstLesson->id,
                    'completed_at' => Carbon::now(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}

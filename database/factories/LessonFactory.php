<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition()
    {
        return [
            // 'course_id' will be set in the seeder when creating lessons for a course
            'title' => $this->faker->sentence(4),
            'content' => $this->faker->paragraphs(2, true),
            'order' => 1,
        ];
    }
}

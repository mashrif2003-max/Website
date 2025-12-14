<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // CORRECT casts property (not a method)
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // A user can create many courses (admin/instructor)
    public function coursesCreated()
    {
        return $this->hasMany(Course::class, 'creator_id');
    }

    // A user can complete many lessons (pivot table completed_lessons)
    public function completedLessons()
    {
        return $this->belongsToMany(Lesson::class, 'completed_lessons', 'user_id', 'lesson_id')
                    ->withPivot('completed_at')
                    ->withTimestamps();
    }
}

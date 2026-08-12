<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $table = 'course_lessons';

    protected $fillable = [
        'module_id',
        'title',
        'slug',
        'type',
        'video_url',
        'duration_seconds',
        'is_preview',
        'is_downloadable',
        'position'
    ];

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function resources()
    {
        return $this->hasMany(CourseResource::class, 'lesson_id');
    }

    public function progress()
    {
        return $this->hasMany(LessonProgress::class, 'lesson_id');
    }
}

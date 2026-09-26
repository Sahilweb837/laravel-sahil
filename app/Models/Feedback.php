<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'seminar_feedback';

    protected $fillable = [
        'student_name',
        'contact_number',
        'email',
        'course',
        'semester',
        'heard_about',
        'overall_assessment',
        'seminar_length',
        'recommend',
        'team_experience',
        'session_interest',
        'suggestions',
        'interested_courses',
        'status',
    ];

    protected $casts = [
        'interested_courses' => 'array',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];
}

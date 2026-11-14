<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Masterclass extends Model
{
    use HasFactory;

    protected $table = 'masterclasses';

    protected $fillable = [
        'course_id',
        'instructor_id',
        'title',
        'description',
        'starts_at',
        'ends_at',
        'meeting_url',
        'recording_url',
        'status',
        'instructor_name',
        'instructor_role',
        'price',
        'banner_image',
        'duration_minutes',
        'max_attendees',
        'registered_count',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'price' => 'decimal:2',
        'duration_minutes' => 'integer',
        'max_attendees' => 'integer',
        'registered_count' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}


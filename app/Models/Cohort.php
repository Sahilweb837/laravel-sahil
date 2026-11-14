<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cohort extends Model
{
    use HasFactory;

    protected $table = 'cohorts';

    protected $fillable = [
        'course_id',
        'mentor_id',
        'cohort_code',
        'name',
        'description',
        'starts_at',
        'ends_at',
        'status',
        'seats_total',
        'seats_booked',
        'price',
        'sale_price',
        'mode',
        'image',
        'mentor_name',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'seats_total' => 'integer',
        'seats_booked' => 'integer',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(CohortMember::class, 'cohort_id');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(CourseResource::class, 'cohort_id');
    }
}


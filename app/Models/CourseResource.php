<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseResource extends Model
{
    use HasFactory;

    protected $table = 'course_resources';

    protected $fillable = [
        'course_id',
        'module_id',
        'lesson_id',
        'cohort_id',
        'title',
        'description',
        'file_path',
        'file_type',
        'file_size_kb',
        'download_count',
        'is_downloadable',
        'is_shareable',
        'sort_order',
    ];

    protected $casts = [
        'is_downloadable' => 'boolean',
        'is_shareable' => 'boolean',
        'download_count' => 'integer',
        'file_size_kb' => 'integer',
        'sort_order' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class, 'cohort_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(ResourceDownload::class, 'resource_id');
    }
}


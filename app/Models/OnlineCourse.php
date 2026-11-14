<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OnlineCourse extends Model
{
    use HasFactory;

    protected $table = 'online_courses';

    protected $fillable = [
        'title',
        'slug',
        'programming_language',
        'category',
        'subtitle',
        'description',
        'video_url',
        'video_file',
        'thumbnail',
        'price',
        'original_price',
        'is_free',
        'duration_hours',
        'total_lessons',
        'level',
        'instructor_name',
        'has_live_option',
        'status',
    ];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'is_free' => 'boolean',
        'has_live_option' => 'boolean',
        'total_lessons' => 'integer',
    ];

    /**
     * Get effective video URL for playback.
     */
    public function getVideoPlaybackUrlAttribute(): string
    {
        if ($this->video_file) {
            return asset('storage/' . $this->video_file);
        }
        return $this->video_url ?: '';
    }

    /**
     * Scope for active/published online courses.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'online_course_enrollments')
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }

    public function getResolvedThumbnailAttribute(): string
    {
        $thumb = $this->thumbnail;
        if ($thumb && !str_starts_with($thumb, 'https://images.unsplash.com')) {
            return str_starts_with($thumb, 'http') ? $thumb : asset($thumb);
        }

        $s = strtolower($this->slug . ' ' . $this->title . ' ' . ($this->programming_language ?? ''));
        if (str_contains($s, 'mern')) return asset('images/mern-stack.png');
        if (str_contains($s, 'mean')) return asset('images/mean-stack.png');
        if (str_contains($s, 'python') || str_contains($s, 'agentic') || str_contains($s, 'ai')) return asset('images/python-bootcamp.png');
        if (str_contains($s, 'next') || str_contains($s, 'react')) return asset('images/full-stact-development.png');
        if (str_contains($s, 'java') || str_contains($s, 'spring')) return asset('images/software-engineering.png');
        if (str_contains($s, 'c++') || str_contains($s, 'dsa') || str_contains($s, 'cpp')) return asset('images/Data-Structures.png');
        if (str_contains($s, 'php') || str_contains($s, 'laravel')) return asset('images/web-development.png');
        if (str_contains($s, 'devops') || str_contains($s, 'kubernetes') || str_contains($s, 'cloud')) return asset('images/software-engineering.png');
        if (str_contains($s, 'cyber') || str_contains($s, 'security')) return asset('images/cyber-security.png');
        if (str_contains($s, 'data')) return asset('images/DataScience-BusinessAnalytics.png');
        if (str_contains($s, 'design') || str_contains($s, 'ui')) return asset('images/ui-designing.png');
        return asset('images/development.png');
    }
}

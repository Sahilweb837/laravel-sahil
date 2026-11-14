<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'instructor_id',
        'source_instructor_name',
        'title',
        'slug',
        'subtitle',
        'description',
        'thumbnail',
        'preview_video_url',
        'price',
        'sale_price',
        'currency',
        'is_free',
        'duration_weeks',
        'level',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('position');
    }

    public function prices()
    {
        return $this->hasMany(CoursePrice::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function liveClasses()
    {
        return $this->hasMany(LiveClass::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function getActivePriceAttribute()
    {
        if ($this->is_free) return 0.00;
        if (config('services.lms.test_price_mode', env('LMS_TEST_PRICE_MODE', true))) {
            return 1.00;
        }
        if ($this->sale_price && $this->sale_price < $this->price) {
            return $this->sale_price;
        }
        return $this->price;
    }

    public function getResolvedThumbnailAttribute(): string
    {
        $thumb = $this->thumbnail;
        if ($thumb && !str_starts_with($thumb, 'https://images.unsplash.com')) {
            return str_starts_with($thumb, 'http') ? $thumb : asset($thumb);
        }

        $s = strtolower($this->slug . ' ' . $this->title);
        if (str_contains($s, 'mern')) return asset('images/mern-stack.png');
        if (str_contains($s, 'mean')) return asset('images/mean-stack.png');
        if (str_contains($s, 'python') || str_contains($s, 'agentic') || str_contains($s, 'ai') || str_contains($s, 'mcp')) return asset('images/python-bootcamp.png');
        if (str_contains($s, 'data-science') || str_contains($s, 'predictive') || str_contains($s, 'analytics')) return asset('images/DataScience-BusinessAnalytics.png');
        if (str_contains($s, 'cyber') || str_contains($s, 'security') || str_contains($s, 'devsecops')) return asset('images/cyber-security.png');
        if (str_contains($s, 'dsa') || str_contains($s, 'data-structure') || str_contains($s, 'c++')) return asset('images/Data-Structures.png');
        if (str_contains($s, 'design') || str_contains($s, 'ui') || str_contains($s, 'ux')) return asset('images/ui-designing.png');
        if (str_contains($s, 'marketing')) return asset('images/digital-marketing.png');
        if (str_contains($s, 'software') || str_contains($s, 'kubernetes') || str_contains($s, 'cloud')) return asset('images/software-engineering.png');
        if (str_contains($s, 'web') || str_contains($s, 'fullstack') || str_contains($s, 'full-stack')) return asset('images/full-stact-development.png');
        return asset('images/development.png');
    }
}

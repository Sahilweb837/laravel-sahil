<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipQuestion extends Model
{
    use HasFactory;

    protected $table = 'scholarship_questions';

    protected $fillable = [
        'category',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'difficulty',
        'explanation',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope to filter by track or general tech
     */
    public function scopeForTrack($query, ?string $track)
    {
        if (empty($track)) {
            return $query->where('is_active', true);
        }

        $track = strtolower(trim($track));
        $category = match (true) {
            str_contains($track, 'web') || str_contains($track, 'full') || str_contains($track, 'front') || str_contains($track, 'php') || str_contains($track, 'node') || str_contains($track, 'react') => 'web-development',
            str_contains($track, 'data') || str_contains($track, 'python') || str_contains($track, 'ai') || str_contains($track, 'machine') || str_contains($track, 'ml') => 'data-science-ai',
            str_contains($track, 'cyber') || str_contains($track, 'hack') || str_contains($track, 'security') => 'cyber-security',
            str_contains($track, 'ui') || str_contains($track, 'ux') || str_contains($track, 'design') || str_contains($track, 'graphic') => 'ui-ux-design',
            str_contains($track, 'cloud') || str_contains($track, 'devops') || str_contains($track, 'aws') || str_contains($track, 'docker') => 'cloud-devops',
            str_contains($track, 'market') || str_contains($track, 'seo') || str_contains($track, 'digital') => 'digital-marketing',
            default => 'core-programming',
        };

        return $query->where('is_active', true)
            ->where(function ($q) use ($category) {
                $q->where('category', $category);
                if ($category === 'web-development') {
                    $q->orWhereIn('category', ['php-laravel', 'mern-stack', 'core-programming']);
                } else {
                    $q->orWhere('category', 'core-programming');
                }
            });
    }
}


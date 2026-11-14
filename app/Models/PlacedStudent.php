<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlacedStudent extends Model
{
    use HasFactory;

    protected $table = 'placed_students';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company_name',
        'company_logo',
        'role',
        'package_ctc',
        'course_name',
        'student_image',
        'testimonial',
        'placement_year',
        'batch',
        'linkedin_url',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Helper to get full or asset image URL
     */
    public function getStudentImageUrlAttribute(): string
    {
        if (empty($this->student_image)) {
            return asset('images/abhishek.png');
        }
        if (str_starts_with($this->student_image, 'http://') || str_starts_with($this->student_image, 'https://')) {
            return $this->student_image;
        }
        return asset(ltrim($this->student_image, '/'));
    }

    /**
     * Helper to get company logo asset URL
     */
    public function getCompanyLogoUrlAttribute(): string
    {
        if (empty($this->company_logo)) {
            return asset('images/logo.png');
        }
        if (str_starts_with($this->company_logo, 'http://') || str_starts_with($this->company_logo, 'https://')) {
            return $this->company_logo;
        }
        return asset(ltrim($this->company_logo, '/'));
    }
}

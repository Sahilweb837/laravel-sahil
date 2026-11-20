<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingApplication extends Model
{
    use HasFactory;

    protected $table = 'training_applications';

    protected $fillable = [
        'application_no',
        'user_id',
        'name',
        'email',
        'phone',
        'college',
        'qualification',
        'course_domain',
        'course_id',
        'duration',
        'mode',
        'batch_start',
        'otp_code',
        'otp_verified',
        'status',
        'payment_status',
        'amount',
        'plan_type',
        'transaction_id',
        'project_title',
        'notes',
        'ip_address',
    ];

    protected $casts = [
        'otp_verified' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function getDurationLabelAttribute(): string
    {
        return match ($this->duration) {
            '4_weeks', '4 weeks', '4w', '4-weeks', '28_days', '28 days', '28' => '4 Weeks Boot Camp',
            '6_weeks', '6 weeks', '6w', '6-weeks', '45_days', '45 days', '45' => '6 Weeks Industrial Training',
            '3_months', '3 months', '3m', '3-months' => '3 Months Tech Immersion',
            '6_months', '6 months', '6m', '6-months' => '6 Months Career Diploma',
            default => ucfirst(str_replace('_', ' ', (string)$this->duration)),
        };
    }

    public function getDurationBadgeColorAttribute(): string
    {
        return match ($this->duration) {
            '4_weeks', '4 weeks', '4w', '4-weeks', '28_days', '28 days', '28' => '#3b82f6', // blue
            '6_weeks', '6 weeks', '6w', '6-weeks', '45_days', '45 days', '45' => '#f97316', // orange
            '3_months', '3 months', '3m', '3-months' => '#8b5cf6', // purple
            '6_months', '6 months', '6m', '6-months' => '#059669', // emerald
            default => '#64748b',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => '#f59e0b',
            'contacted' => '#3b82f6',
            'enrolled' => '#059669',
            'in_progress' => '#8b5cf6',
            'completed' => '#10b981',
            'cancelled' => '#ef4444',
            default => '#64748b',
        };
    }
}

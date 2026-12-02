<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipTestAttempt extends Model
{
    use HasFactory;

    protected $table = 'scholarship_test_attempts';

    protected $fillable = [
        'user_id',
        'student_name',
        'student_phone',
        'student_email',
        'college',
        'city',
        'education_level',
        'payment_status',
        'attempt_status',
        'tech_track',
        'course_slug',
        'duration',
        'mode',
        'base_fee',
        'discounted_fee',
        'score',
        'total_questions',
        'percentage',
        'discount_percent',
        'tier_label',
        'coupon_code',
        'coupon_unique_id',
        'is_used',
        'used_at',
        'used_by_phone',
        'used_by_email',
        'order_id',
        'max_uses',
        'times_used',
        'answers_summary',
        'ip_address',
    ];

    protected $casts = [
        'score' => 'integer',
        'total_questions' => 'integer',
        'percentage' => 'decimal:2',
        'discount_percent' => 'integer',
        'is_used' => 'boolean',
        'used_at' => 'datetime',
        'max_uses' => 'integer',
        'times_used' => 'integer',
    ];

    /**
     * Scope for active (non-reset) scholarship test submissions.
     */
    public function scopeActive($query)
    {
        if (\Illuminate\Support\Facades\Schema::hasColumn($this->getTable(), 'attempt_status')) {
            return $query->where(function ($q) {
                $q->whereNull('attempt_status')
                  ->orWhereNotIn('attempt_status', ['retake_reset', 'deleted_by_admin', 'registered']);
            });
        }
        return $query;
    }

    public function setAnswersSummaryAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['answers_summary'] = json_encode($value, JSON_UNESCAPED_UNICODE);
        } else {
            $this->attributes['answers_summary'] = $value;
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAnswersDecodedAttribute(): array
    {
        if (empty($this->answers_summary)) {
            return [];
        }
        if (is_array($this->answers_summary)) {
            return $this->answers_summary;
        }
        $decoded = json_decode($this->answers_summary, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function getAptitudeScoreAttribute(): int
    {
        $sum = $this->answers_decoded;
        if (isset($sum['aptitude_score'])) {
            return (int) $sum['aptitude_score'];
        }
        return (int) round($this->score * 0.5);
    }

    public function getTechnicalScoreAttribute(): int
    {
        $sum = $this->answers_decoded;
        if (isset($sum['technical_score'])) {
            return (int) $sum['technical_score'];
        }
        return max(0, $this->score - $this->aptitude_score);
    }

    public function getCollegeAttribute(): ?string
    {
        if (!empty($this->attributes['college'])) {
            return $this->attributes['college'];
        }
        $sum = $this->answers_decoded;
        if (!empty($sum['college'])) {
            return $sum['college'];
        }
        $app = TrainingApplication::where('phone', $this->student_phone)
            ->orWhere('email', $this->student_email)
            ->first();
        return $app?->college ?: null;
    }

    public function getCityAttribute(): ?string
    {
        if (!empty($this->attributes['city'])) {
            return $this->attributes['city'];
        }
        $sum = $this->answers_decoded;
        if (!empty($sum['city'])) {
            return $sum['city'];
        }
        return null;
    }

    public function getEducationLevelAttribute(): ?string
    {
        if (!empty($this->attributes['education_level'])) {
            return $this->attributes['education_level'];
        }
        $sum = $this->answers_decoded;
        if (!empty($sum['education_level'])) {
            return $sum['education_level'];
        }
        $app = TrainingApplication::where('phone', $this->student_phone)
            ->orWhere('email', $this->student_email)
            ->first();
        return $app?->qualification ?: null;
    }

    public function getDurationLabelAttribute(): string
    {
        return match (strtolower(trim((string)$this->duration))) {
            '4_weeks', '4 weeks', '4w', '28', '28_days', '28 days' => '4 Weeks Boot Camp',
            '6_weeks', '6 weeks', '6w', '45', '45_days', '45 days' => '6 Weeks Industrial Training',
            '3', '3_months', '3 months', '3m' => '3 Months Specialization',
            '6', '6_months', '6 months', '6m' => '6 Months Diploma',
            default => $this->duration ?: '6 Weeks Industrial Training',
        };
    }

    public function getModeLabelAttribute(): string
    {
        $m = strtolower(trim((string)$this->mode));
        return str_contains($m, 'offline') ? 'On-Campus (Dharamshala)' : 'Online Live';
    }

    public function getTimeSpentFormattedAttribute(): string
    {
        $sum = $this->answers_decoded;
        $seconds = (int) ($sum['time_spent'] ?? 0);
        if ($seconds <= 0) return '—';
        $m = floor($seconds / 60);
        $s = $seconds % 60;
        return ($m > 0 ? "{$m}m " : "") . "{$s}s";
    }
}

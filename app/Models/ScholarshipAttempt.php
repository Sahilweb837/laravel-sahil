<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ScholarshipAttempt extends Model
{
    use HasFactory;

    protected $table = 'scholarship_test_attempts';

    protected $fillable = [
        'user_id',
        'student_name',
        'student_phone',
        'student_email',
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
    ];

    protected $casts = [
        'score' => 'integer',
        'total_questions' => 'integer',
        'percentage' => 'float',
        'discount_percent' => 'integer',
        'is_used' => 'boolean',
        'used_at' => 'datetime',
        'max_uses' => 'integer',
        'times_used' => 'integer',
        'answers_summary' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Compute marks calculation & scholarship tier with one-time unique coupon
     */
    public static function calculateMarks(int $score, int $total, ?string $seedToken = null): array
    {
        $total = max(1, $total);
        $pct = round(($score / $total) * 100, 1);

        if ($pct >= 85) {
            $discount = 30;
            $tier = 'Gold Merit Scholar - 30% Scholarship Awarded';
            $prefix = 'NT-IDT';
        } elseif ($pct >= 70) {
            $discount = 25;
            $tier = 'Silver Academic Scholar - 25% Scholarship Awarded';
            $prefix = 'SCH25';
        } elseif ($pct >= 50) {
            $discount = 20;
            $tier = 'Bronze Achiever - 20% Scholarship Awarded';
            $prefix = 'SCH20';
        } else {
            $discount = 15;
            $tier = 'Participation Award - 15% Scholarship Awarded';
            $prefix = 'SCH15';
        }

        $uniqueToken = $seedToken ?: strtoupper(Str::random(6));
        $code = "{$prefix}-{$uniqueToken}";
        $uniqueId = 'NET-SCH-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));

        return [
            'score' => $score,
            'total' => $total,
            'percentage' => $pct,
            'discount_percent' => $discount,
            'tier_label' => $tier,
            'coupon_code' => $code,
            'coupon_unique_id' => $uniqueId,
            'is_used' => false,
            'max_uses' => 1,
            'times_used' => 0,
        ];
    }
}


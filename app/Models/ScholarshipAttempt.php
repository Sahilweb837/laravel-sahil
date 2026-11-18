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
     * Exactly 1% scholarship discount per correct technical question (max 30% for 30 questions)
     */
    public static function calculateMarks(int $score, int $total = 30, ?string $seedToken = null): array
    {
        $total = max(1, $total);
        $pct = round(($score / $total) * 100, 1);

        // 1% per correct technical question (max 30%)
        $discount = min(30, max(1, $score * 1));

        if ($discount >= 28) {
            $tier = "Distinction Gold Scholar - {$discount}% Scholarship Awarded";
        } elseif ($discount >= 20) {
            $tier = "Merit Silver Scholar - {$discount}% Scholarship Awarded";
        } elseif ($discount >= 10) {
            $tier = "Academic Bronze Scholar - {$discount}% Scholarship Awarded";
        } else {
            $tier = "Scholarship Participant - {$discount}% Scholarship Awarded";
        }

        $prefix = 'NT-IDT';
        $uniqueToken = $seedToken ?: strtoupper(Str::random(5));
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


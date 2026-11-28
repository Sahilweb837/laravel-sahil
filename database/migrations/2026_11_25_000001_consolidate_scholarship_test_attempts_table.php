<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Consolidate all scholarship test attempt records into the single
     * authoritative `scholarship_test_attempts` table with status tracking.
     */
    public function up(): void
    {
        if (Schema::hasTable('scholarship_test_attempts')) {
            Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                if (!Schema::hasColumn('scholarship_test_attempts', 'attempt_status')) {
                    $table->string('attempt_status', 50)->default('active')->index()->after('payment_status');
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'ip_address')) {
                    $table->string('ip_address', 45)->nullable()->after('answers_summary');
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'college')) {
                    $table->string('college', 255)->nullable();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'city')) {
                    $table->string('city', 100)->nullable();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'education_level')) {
                    $table->string('education_level', 150)->nullable();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'payment_status')) {
                    $table->string('payment_status', 50)->default('unpaid');
                }
            });

            DB::table('scholarship_test_attempts')
                ->whereNull('attempt_status')
                ->orWhere('attempt_status', '')
                ->update(['attempt_status' => 'active']);

            // Merge any historical records from scholarship_attempts_archive into scholarship_test_attempts
            if (Schema::hasTable('scholarship_attempts_archive')) {
                $archivedRows = DB::table('scholarship_attempts_archive')->orderBy('id', 'asc')->get();
                foreach ($archivedRows as $arc) {
                    $origId = $arc->original_attempt_id ?? null;
                    $arcEmail = strtolower(trim((string) ($arc->student_email ?? '')));
                    $arcCoupon = trim((string) ($arc->coupon_code ?? ''));
                    $arcUnique = trim((string) ($arc->coupon_unique_id ?? ''));

                    $status = (($arc->archive_status ?? '') === 'retake_reset' || ($arc->archive_status ?? '') === 'deleted_by_admin')
                        ? 'retake_reset'
                        : 'active';

                    $existing = DB::table('scholarship_test_attempts')
                        ->where(function ($q) use ($origId, $arcEmail, $arcCoupon, $arcUnique) {
                            if ($origId && $arcEmail !== '') {
                                $q->orWhere(function ($sub) use ($origId, $arcEmail) {
                                    $sub->where('id', $origId)
                                        ->whereRaw('LOWER(student_email) = ?', [$arcEmail]);
                                });
                            }
                            if ($arcUnique !== '') {
                                $q->orWhere('coupon_unique_id', $arcUnique);
                            }
                            if ($arcEmail !== '' && $arcCoupon !== '') {
                                $q->orWhere(function ($sub) use ($arcEmail, $arcCoupon) {
                                    $sub->whereRaw('LOWER(student_email) = ?', [$arcEmail])
                                        ->where('coupon_code', $arcCoupon);
                                });
                            }
                        })
                        ->first();

                    if ($existing) {
                        if ($status === 'retake_reset' && ($existing->attempt_status ?? 'active') !== 'retake_reset') {
                            DB::table('scholarship_test_attempts')
                                ->where('id', $existing->id)
                                ->update(['attempt_status' => 'retake_reset', 'updated_at' => now()]);
                        }
                        continue;
                    }

                    if (!$existing) {

                        DB::table('scholarship_test_attempts')->insert([
                            'user_id' => $arc->user_id ?? null,
                            'student_name' => $arc->student_name ?? null,
                            'student_phone' => $arc->student_phone ?? null,
                            'student_email' => $arc->student_email ?? null,
                            'college' => $arc->college ?? null,
                            'city' => $arc->city ?? null,
                            'education_level' => $arc->education_level ?? null,
                            'payment_status' => $arc->payment_status ?? 'unpaid',
                            'attempt_status' => $status,
                            'tech_track' => $arc->tech_track ?? 'Technical Course Track',
                            'course_slug' => $arc->course_slug ?? null,
                            'duration' => $arc->duration ?? '6_weeks',
                            'mode' => $arc->mode ?? 'offline',
                            'base_fee' => $arc->base_fee ?? 0,
                            'discounted_fee' => $arc->discounted_fee ?? 0,
                            'score' => $arc->score ?? 0,
                            'total_questions' => $arc->total_questions ?? 15,
                            'percentage' => $arc->percentage ?? 0,
                            'discount_percent' => $arc->discount_percent ?? 20,
                            'tier_label' => $arc->tier_label ?? null,
                            'coupon_code' => $arc->coupon_code ?? null,
                            'coupon_unique_id' => $arc->coupon_unique_id ?? null,
                            'is_used' => $arc->is_used ?? 0,
                            'used_at' => $arc->used_at ?? null,
                            'used_by_phone' => $arc->used_by_phone ?? null,
                            'used_by_email' => $arc->used_by_email ?? null,
                            'order_id' => $arc->order_id ?? null,
                            'max_uses' => $arc->max_uses ?? 1,
                            'times_used' => $arc->times_used ?? 0,
                            'answers_summary' => $arc->answers_summary ?? null,
                            'created_at' => $arc->created_at ?? now(),
                            'updated_at' => $arc->updated_at ?? now(),
                        ]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('scholarship_test_attempts')) {
            try {
                Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                    $table->dropIndex('scholarship_test_attempts_attempt_status_index');
                });
            } catch (\Throwable $e) {
                // Index may already be absent on some engines
            }

            Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                if (Schema::hasColumn('scholarship_test_attempts', 'attempt_status')) {
                    $table->dropColumn('attempt_status');
                }
                if (Schema::hasColumn('scholarship_test_attempts', 'ip_address')) {
                    $table->dropColumn('ip_address');
                }
            });
        }
    }
};

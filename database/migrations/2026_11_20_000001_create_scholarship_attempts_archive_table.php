<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates permanent SQL archive table to preserve student records & attempts
     * even when an attempt is reset by admin for a test retake.
     */
    public function up(): void
    {
        if (!Schema::hasTable('scholarship_attempts_archive')) {
            Schema::create('scholarship_attempts_archive', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('original_attempt_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('student_name', 255)->nullable();
                $table->string('student_phone', 50)->nullable()->index();
                $table->string('student_email', 255)->nullable()->index();
                $table->string('college', 255)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('education_level', 150)->nullable();
                $table->string('payment_status', 50)->default('unpaid');
                $table->string('tech_track', 255)->nullable();
                $table->string('course_slug', 255)->nullable();
                $table->string('duration', 50)->default('45_days');
                $table->string('mode', 50)->default('offline');
                $table->decimal('base_fee', 10, 2)->default(0.00);
                $table->decimal('discounted_fee', 10, 2)->default(0.00);
                $table->integer('score')->default(0);
                $table->integer('total_questions')->default(30);
                $table->decimal('percentage', 5, 2)->default(0.00);
                $table->integer('discount_percent')->default(20);
                $table->string('tier_label', 100)->nullable();
                $table->string('coupon_code', 100)->nullable()->index();
                $table->string('coupon_unique_id', 64)->nullable()->index();
                $table->boolean('is_used')->default(false)->index();
                $table->timestamp('used_at')->nullable();
                $table->string('used_by_phone', 50)->nullable();
                $table->string('used_by_email', 255)->nullable();
                $table->string('order_id', 100)->nullable();
                $table->integer('max_uses')->default(1);
                $table->integer('times_used')->default(0);
                $table->longText('answers_summary')->nullable();
                $table->string('archive_status', 50)->default('active')->index(); // 'active', 'retake_reset', 'deleted_by_admin'
                $table->timestamp('archived_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_attempts_archive');
    }
};

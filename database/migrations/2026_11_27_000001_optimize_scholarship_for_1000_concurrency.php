<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for 1,000+ Concurrent Students Scholarship Engine.
     */
    public function up(): void
    {
        // 1. High-Performance OTP Verifications Table
        if (!Schema::hasTable('scholarship_otp_verifications')) {
            Schema::create('scholarship_otp_verifications', function (Blueprint $table) {
                $table->id();
                $table->string('phone', 20)->index();
                $table->string('otp_code', 10);
                $table->boolean('is_verified')->default(false)->index();
                $table->timestamp('verified_at')->nullable();
                $table->timestamp('expires_at')->index();
                $table->integer('attempts')->default(0);
                $table->string('ip_address', 45)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['phone', 'expires_at', 'is_verified'], 'idx_sov_fast_lookup');
            });
        }

        // 2. Add Composite Performance Indexes to scholarship_questions
        if (Schema::hasTable('scholarship_questions')) {
            Schema::table('scholarship_questions', function (Blueprint $table) {
                try {
                    $table->index(['is_active', 'category', 'id'], 'idx_sq_active_cat_id');
                } catch (\Throwable $e) {}
            });
        }

        // 3. Add Composite Performance Indexes to scholarship_test_attempts
        if (Schema::hasTable('scholarship_test_attempts')) {
            Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                try {
                    $table->index(['student_phone', 'attempt_status'], 'idx_sta_phone_status');
                } catch (\Throwable $e) {}
                try {
                    $table->index(['student_email', 'attempt_status'], 'idx_sta_email_status');
                } catch (\Throwable $e) {}
                try {
                    $table->index(['user_id', 'attempt_status'], 'idx_sta_user_status');
                } catch (\Throwable $e) {}
            });
        }

        // 4. Add Composite Performance Indexes to training_applications
        if (Schema::hasTable('training_applications')) {
            Schema::table('training_applications', function (Blueprint $table) {
                try {
                    $table->index(['phone', 'status'], 'idx_ta_phone_status');
                } catch (\Throwable $e) {}
                try {
                    $table->index(['email', 'status'], 'idx_ta_email_status');
                } catch (\Throwable $e) {}
            });
        }

        // 5. Add Performance Index to users
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                try {
                    $table->index('phone', 'idx_users_phone');
                } catch (\Throwable $e) {}
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_otp_verifications');
    }
};

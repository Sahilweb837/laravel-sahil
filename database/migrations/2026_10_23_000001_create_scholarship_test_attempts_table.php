<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('scholarship_test_attempts')) {
            Schema::create('scholarship_test_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('student_name')->nullable();
                $table->string('student_phone')->nullable();
                $table->string('student_email')->nullable();
                $table->string('tech_track');
                $table->string('course_slug')->nullable();
                $table->integer('score')->default(0);
                $table->integer('total_questions')->default(25);
                $table->decimal('percentage', 5, 2)->default(0.00);
                $table->integer('discount_percent')->default(20);
                $table->string('tier_label')->nullable();
                $table->string('coupon_code')->nullable();
                $table->text('answers_summary')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_test_attempts');
    }
};

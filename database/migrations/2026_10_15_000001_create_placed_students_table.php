<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('placed_students')) {
            Schema::create('placed_students', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('company_name');
                $table->string('company_logo')->nullable();
                $table->string('role');
                $table->string('package_ctc');
                $table->string('course_name');
                $table->string('student_image')->nullable();
                $table->text('testimonial')->nullable();
                $table->string('placement_year')->default('2026');
                $table->string('batch')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->boolean('is_featured')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // Ensure placement_applications table exists and has all fields
        if (!Schema::hasTable('placement_applications')) {
            Schema::create('placement_applications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('full_name');
                $table->string('email');
                $table->string('phone');
                $table->string('location')->nullable();
                $table->string('highest_qualification')->nullable();
                $table->string('course_slug')->nullable();
                $table->string('target_role')->nullable();
                $table->string('preferred_track')->default('online');
                $table->string('current_status')->nullable();
                $table->text('notes')->nullable();
                $table->string('status')->default('submitted');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placed_students');
    }
};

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
        // 0. Ensure users table has LMS columns (phone, role, status, avatar, firebase_uid)
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'phone')) {
                    $table->string('phone', 30)->nullable();
                }
                if (!Schema::hasColumn('users', 'firebase_uid')) {
                    $table->string('firebase_uid')->nullable();
                }
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role', 30)->default('student');
                }
                if (!Schema::hasColumn('users', 'status')) {
                    $table->string('status', 30)->default('active');
                }
                if (!Schema::hasColumn('users', 'avatar')) {
                    $table->string('avatar')->nullable();
                }
            });
        }

        // 1. User profiles table
        if (!Schema::hasTable('user_profiles')) {
            Schema::create('user_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->text('bio')->nullable();
                $table->string('city', 100)->nullable();
                $table->string('state', 100)->nullable();
                $table->string('qualification', 150)->nullable();
                $table->string('github_url')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('website')->nullable();
                $table->boolean('is_complete')->default(false);
                $table->timestamps();
            });
        }

        // 2. Course Categories
        if (!Schema::hasTable('course_categories')) {
            Schema::create('course_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('icon')->nullable();
                $table->text('description')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 3. Courses
        if (!Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained('course_categories')->onDelete('cascade');
                $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('subtitle')->nullable();
                $table->longText('description')->nullable();
                $table->string('thumbnail')->nullable();
                $table->string('preview_video_url')->nullable();
                $table->decimal('price', 10, 2)->default(0.00);
                $table->decimal('sale_price', 10, 2)->nullable();
                $table->string('currency', 10)->default('INR');
                $table->boolean('is_free')->default(false);
                $table->integer('duration_weeks')->default(4);
                $table->enum('level', ['beginner', 'intermediate', 'advanced', 'all_levels'])->default('all_levels');
                $table->enum('status', ['draft', 'published', 'archived'])->default('published');
                $table->timestamps();
            });
        }

        // 4. Dynamic Course Prices
        if (!Schema::hasTable('course_prices')) {
            Schema::create('course_prices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->decimal('price', 10, 2);
                $table->decimal('sale_price', 10, 2)->nullable();
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('ends_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 5. Course Modules
        if (!Schema::hasTable('course_modules')) {
            Schema::create('course_modules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('position')->default(1);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        // 6. Course Lessons
        if (!Schema::hasTable('course_lessons')) {
            Schema::create('course_lessons', function (Blueprint $table) {
                $table->id();
                $table->foreignId('module_id')->constrained('course_modules')->onDelete('cascade');
                $table->string('title');
                $table->string('slug');
                $table->enum('type', ['video', 'pdf', 'notes', 'quiz'])->default('video');
                $table->string('video_url')->nullable();
                $table->integer('duration_seconds')->default(0);
                $table->boolean('is_preview')->default(false);
                $table->boolean('is_downloadable')->default(false);
                $table->integer('position')->default(1);
                $table->timestamps();
            });
        }

        // 7. Course Resources
        if (!Schema::hasTable('course_resources')) {
            Schema::create('course_resources', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->foreignId('lesson_id')->nullable()->constrained('course_lessons')->onDelete('set null');
                $table->string('title');
                $table->string('file_path');
                $table->string('file_type', 50)->default('pdf');
                $table->boolean('is_downloadable')->default(true);
                $table->boolean('is_shareable')->default(false);
                $table->timestamps();
            });
        }

        // 8. Live Classes
        if (!Schema::hasTable('live_classes')) {
            Schema::create('live_classes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('meeting_url');
                $table->dateTime('start_at');
                $table->dateTime('end_at');
                $table->enum('status', ['scheduled', 'live', 'completed', 'cancelled'])->default('scheduled');
                $table->string('recording_url')->nullable();
                $table->timestamps();
            });
        }

        // 9. Quizzes
        if (!Schema::hasTable('quizzes')) {
            Schema::create('quizzes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->foreignId('lesson_id')->nullable()->constrained('course_lessons')->onDelete('set null');
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('passing_percentage')->default(70);
                $table->integer('max_attempts')->default(3);
                $table->integer('time_limit_minutes')->default(20);
                $table->boolean('is_randomized')->default(true);
                $table->boolean('show_answers')->default(true);
                $table->timestamps();
            });
        }

        // 10. Quiz Questions
        if (!Schema::hasTable('quiz_questions')) {
            Schema::create('quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade');
                $table->text('question_text');
                $table->enum('question_type', ['single', 'multiple', 'text'])->default('single');
                $table->integer('points')->default(1);
                $table->integer('position')->default(1);
                $table->timestamps();
            });
        }

        // 11. Quiz Options
        if (!Schema::hasTable('quiz_options')) {
            Schema::create('quiz_options', function (Blueprint $table) {
                $table->id();
                $table->foreignId('question_id')->constrained('quiz_questions')->onDelete('cascade');
                $table->text('option_text');
                $table->boolean('is_correct')->default(false);
                $table->integer('position')->default(1);
                $table->timestamps();
            });
        }

        // 12. Quiz Attempts
        if (!Schema::hasTable('quiz_attempts')) {
            Schema::create('quiz_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->integer('attempt_number')->default(1);
                $table->dateTime('started_at');
                $table->dateTime('submitted_at')->nullable();
                $table->integer('score')->default(0);
                $table->decimal('percentage', 5, 2)->default(0.00);
                $table->boolean('passed')->default(false);
                $table->timestamps();
            });
        }

        // 13. Quiz Answers
        if (!Schema::hasTable('quiz_answers')) {
            Schema::create('quiz_answers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('attempt_id')->constrained('quiz_attempts')->onDelete('cascade');
                $table->foreignId('question_id')->constrained('quiz_questions')->onDelete('cascade');
                $table->foreignId('selected_option_id')->nullable()->constrained('quiz_options')->onDelete('set null');
                $table->text('answer_text')->nullable();
                $table->boolean('is_correct')->default(false);
                $table->integer('points_awarded')->default(0);
                $table->timestamps();
            });
        }

        // 14. Orders & Payments
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number', 50)->unique();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->decimal('total_amount', 10, 2);
                $table->decimal('discount_amount', 10, 2)->default(0.00);
                $table->decimal('net_amount', 10, 2);
                $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
                $table->string('payment_method', 50)->nullable();
                $table->string('transaction_id', 100)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->decimal('price', 10, 2);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                $table->string('payment_gateway', 50)->default('razorpay');
                $table->string('transaction_reference', 100);
                $table->longText('payload')->nullable();
                $table->enum('status', ['success', 'failed', 'pending'])->default('pending');
                $table->dateTime('paid_at')->nullable();
                $table->timestamps();
            });
        }

        // 15. Enrollments
        if (!Schema::hasTable('enrollments')) {
            Schema::create('enrollments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->foreignId('order_id')->nullable()->constrained('orders')->onDelete('set null');
                $table->dateTime('enrolled_at');
                $table->dateTime('expires_at')->nullable();
                $table->enum('status', ['active', 'completed', 'revoked'])->default('active');
                $table->timestamps();
                $table->unique(['user_id', 'course_id']);
            });
        }

        // 16. Progress Tracking
        if (!Schema::hasTable('lesson_progress')) {
            Schema::create('lesson_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('lesson_id')->constrained('course_lessons')->onDelete('cascade');
                $table->integer('watched_seconds')->default(0);
                $table->boolean('completed')->default(false);
                $table->integer('last_position_seconds')->default(0);
                $table->dateTime('completed_at')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'lesson_id']);
            });
        }

        if (!Schema::hasTable('course_progress')) {
            Schema::create('course_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->integer('completed_lessons_count')->default(0);
                $table->integer('total_lessons_count')->default(0);
                $table->decimal('percentage', 5, 2)->default(0.00);
                $table->boolean('is_completed')->default(false);
                $table->dateTime('completed_at')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'course_id']);
            });
        }

        // 17. Coupons & Certificates
        if (!Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
                $table->decimal('discount_value', 10, 2);
                $table->decimal('min_order_amount', 10, 2)->default(0.00);
                $table->dateTime('expires_at')->nullable();
                $table->integer('usage_limit')->nullable();
                $table->integer('times_used')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('certificates')) {
            Schema::create('certificates', function (Blueprint $table) {
                $table->id();
                $table->string('certificate_number', 100)->unique();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->dateTime('issued_at');
                $table->string('certificate_url')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('course_progress');
        Schema::dropIfExists('lesson_progress');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('quiz_answers');
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('quiz_options');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('live_classes');
        Schema::dropIfExists('course_resources');
        Schema::dropIfExists('course_lessons');
        Schema::dropIfExists('course_modules');
        Schema::dropIfExists('course_prices');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('course_categories');
        Schema::dropIfExists('user_profiles');
    }
};

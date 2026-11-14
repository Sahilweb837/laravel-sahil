<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cohorts')) {
            Schema::create('cohorts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->foreignId('mentor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name');
                $table->text('description')->nullable();
                $table->dateTime('starts_at')->nullable();
                $table->dateTime('ends_at')->nullable();
                $table->string('status', 30)->default('open')->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cohort_members')) {
            Schema::create('cohort_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cohort_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('status', 30)->default('active');
                $table->timestamps();
                $table->unique(['cohort_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('online_course_enrollments')) {
            Schema::create('online_course_enrollments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('online_course_id')->constrained('online_courses')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->dateTime('enrolled_at');
                $table->timestamps();
                $table->unique(['online_course_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('masterclasses')) {
            Schema::create('masterclasses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->dateTime('starts_at')->nullable();
                $table->dateTime('ends_at')->nullable();
                $table->string('meeting_url')->nullable();
                $table->string('recording_url')->nullable();
                $table->string('status', 30)->default('upcoming')->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('masterclass_registrations')) {
            Schema::create('masterclass_registrations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('masterclass_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['masterclass_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('study_groups')) {
            Schema::create('study_groups', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('status', 30)->default('open');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('study_group_members')) {
            Schema::create('study_group_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('study_group_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['study_group_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('community_posts')) {
            Schema::create('community_posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('category', 50)->default('discussion');
                $table->string('title', 180);
                $table->text('body');
                $table->timestamps();
                $table->index(['category', 'created_at']);
            });
        }

        if (!Schema::hasTable('community_replies')) {
            Schema::create('community_replies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('post_id')->constrained('community_posts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->text('body');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('community_likes')) {
            Schema::create('community_likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('post_id')->constrained('community_posts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['post_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('practice_progress')) {
            Schema::create('practice_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('challenge_slug', 120);
                $table->longText('draft')->nullable();
                $table->boolean('is_solved')->default(false);
                $table->dateTime('solved_at')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'challenge_slug']);
            });
        }

        if (!Schema::hasTable('lms_notes')) {
            Schema::create('lms_notes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('title');
                $table->longText('content');
                $table->string('visibility', 30)->default('students');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lms_tasks')) {
            Schema::create('lms_tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('task_key', 120)->unique();
                $table->string('title');
                $table->text('description')->nullable();
                $table->dateTime('due_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('placement_applications')) {
            Schema::create('placement_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('full_name');
                $table->string('email');
                $table->string('phone', 30);
                $table->string('location')->nullable();
                $table->string('highest_qualification')->nullable();
                $table->string('course_slug')->nullable();
                $table->string('target_role')->nullable();
                $table->string('preferred_track', 30)->default('online');
                $table->string('current_status', 50)->nullable();
                $table->text('notes')->nullable();
                $table->string('status', 30)->default('submitted');
                $table->timestamps();
                $table->index(['email', 'created_at']);
            });
        }

        if (!Schema::hasTable('lms_attendance')) {
            Schema::create('lms_attendance', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->date('attended_on');
                $table->timestamps();
                $table->unique(['user_id', 'attended_on']);
            });
        }

        if (!Schema::hasTable('lms_user_preferences')) {
            Schema::create('lms_user_preferences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('language', 20)->default('en');
                $table->string('appearance', 20)->default('light');
                $table->boolean('email_updates')->default(true);
                $table->boolean('class_reminders')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('resource_downloads')) {
            Schema::create('resource_downloads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('resource_id')->constrained('course_resources')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->index(['resource_id', 'created_at']);
            });
        }

        if (!Schema::hasTable('lms_task_submissions')) {
            Schema::create('lms_task_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('task_key', 120);
                $table->string('course_slug', 120)->nullable();
                $table->text('submission_url')->nullable();
                $table->text('notes')->nullable();
                $table->dateTime('submitted_at')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'task_key']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_task_submissions');
        Schema::dropIfExists('online_course_enrollments');
        Schema::dropIfExists('resource_downloads');
        Schema::dropIfExists('lms_user_preferences');
        Schema::dropIfExists('lms_attendance');
        Schema::dropIfExists('placement_applications');
        Schema::dropIfExists('lms_tasks');
        Schema::dropIfExists('lms_notes');
        Schema::dropIfExists('practice_progress');
        Schema::dropIfExists('community_likes');
        Schema::dropIfExists('community_replies');
        Schema::dropIfExists('community_posts');
        Schema::dropIfExists('study_group_members');
        Schema::dropIfExists('study_groups');
        Schema::dropIfExists('masterclass_registrations');
        Schema::dropIfExists('masterclasses');
        Schema::dropIfExists('cohort_members');
        Schema::dropIfExists('cohorts');
    }
};

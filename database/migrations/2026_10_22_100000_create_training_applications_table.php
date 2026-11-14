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
        if (!Schema::hasTable('training_applications')) {
            Schema::create('training_applications', function (Blueprint $table) {
                $table->id();
                $table->string('application_no')->unique();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('name');
                $table->string('email')->index();
                $table->string('phone')->index();
                $table->string('college')->nullable();
                $table->string('qualification')->nullable();
                $table->string('course_domain');
                $table->unsignedBigInteger('course_id')->nullable();
                $table->string('duration')->default('45_days')->index(); // 28_days, 45_days, 3_months, 6_months
                $table->string('mode')->default('offline'); // offline, online, hybrid
                $table->string('batch_start')->nullable();
                $table->string('otp_code', 10)->nullable();
                $table->boolean('otp_verified')->default(true);
                $table->string('status')->default('pending')->index(); // pending, contacted, enrolled, in_progress, completed, cancelled
                $table->string('project_title')->nullable();
                $table->text('notes')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_applications');
    }
};

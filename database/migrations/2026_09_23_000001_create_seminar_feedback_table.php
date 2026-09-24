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
        if (!Schema::hasTable('seminar_feedback')) {
            Schema::create('seminar_feedback', function (Blueprint $table) {
                $table->id();
                $table->string('student_name');
                $table->string('contact_number', 20);
                $table->string('course');
                $table->string('semester', 50);
                $table->string('heard_about', 100);
                $table->string('overall_assessment', 100);
                $table->string('seminar_length', 100);
                $table->string('recommend', 100);
                $table->string('team_experience', 100);
                $table->string('session_interest', 100);
                $table->text('suggestions')->nullable();
                $table->json('interested_courses')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminar_feedback');
    }
};

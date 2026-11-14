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
        if (!Schema::hasTable('scholarship_questions')) {
            Schema::create('scholarship_questions', function (Blueprint $table) {
                $table->id();
                $table->string('category', 80)->index(); // web-development, data-science-ai, cyber-security, ui-ux-design, cloud-devops, digital-marketing, core-programming
                $table->text('question');
                $table->text('option_a');
                $table->text('option_b');
                $table->text('option_c');
                $table->text('option_d');
                $table->char('correct_option', 1); // 'A', 'B', 'C', 'D'
                $table->string('difficulty', 30)->default('intermediate'); // beginner, intermediate, advanced
                $table->text('explanation')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_questions');
    }
};


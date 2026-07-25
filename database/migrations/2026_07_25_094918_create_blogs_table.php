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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->default('');
            $table->text('excerpt')->nullable();
            $table->text('main_content')->nullable();
            $table->string('main_image')->nullable();
            $table->string('author')->default('Admin');
            $table->string('tags')->nullable();
            $table->string('category')->default('Uncategorized');
            $table->string('status', 50)->default('published');
            $table->date('date_posted')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};

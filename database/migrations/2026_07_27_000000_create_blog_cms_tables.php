<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Categories
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        // 2. Tags
        if (!Schema::hasTable('tags')) {
            Schema::create('tags', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
        }

        // 3. Blogs
        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt')->nullable();
                $table->longText('main_content')->nullable();
                $table->string('main_image')->nullable();
                $table->string('author')->default('Admin');
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('category')->default('Uncategorized');
                $table->string('tags')->nullable();
                $table->string('status')->default('published'); // draft, published, trash
                $table->unsignedBigInteger('views')->default(0);
                $table->unsignedInteger('reading_time')->default(3); // in minutes
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('meta_keywords')->nullable();
                $table->string('canonical_url')->nullable();
                $table->string('og_image')->nullable();
                $table->date('date_posted')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        // 4. Blog Tag Pivot
        if (!Schema::hasTable('blog_tag')) {
            Schema::create('blog_tag', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('blog_id');
                $table->unsignedBigInteger('tag_id');
                $table->timestamps();

                $table->foreign('blog_id')->references('id')->on('blogs')->onDelete('cascade');
                $table->foreign('tag_id')->references('id')->on('tags')->onDelete('cascade');
            });
        }

        // 5. Blog Sections
        if (!Schema::hasTable('blog_sections')) {
            Schema::create('blog_sections', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('blog_id');
                $table->string('section_title')->nullable();
                $table->longText('section_content')->nullable();
                $table->string('section_image')->nullable();
                $table->timestamps();

                $table->foreign('blog_id')->references('id')->on('blogs')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_sections');
        Schema::dropIfExists('blog_tag');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
            }

            if (!Schema::hasColumn('blogs', 'og_image')) {
                $table->string('og_image')->nullable();
            }
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->longText('main_content')->nullable()->change();
        });

        if (Schema::hasTable('blog_sections')) {
            Schema::table('blog_sections', function (Blueprint $table) {
                $table->longText('section_content')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'og_image')) {
                $table->dropColumn('og_image');
            }

            if (Schema::hasColumn('blogs', 'category_id')) {
                $table->dropColumn('category_id');
            }
        });
    }
};

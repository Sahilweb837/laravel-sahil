<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for high-traffic visitor tracking, blog comments & cohort materials.
     */
    public function up(): void
    {
        // 1. Daily Aggregated Visitor Analytics (Sub-millisecond query performance)
        if (!Schema::hasTable('daily_visitor_stats')) {
            Schema::create('daily_visitor_stats', function (Blueprint $table) {
                $table->id();
                $table->date('stat_date')->unique();
                $table->unsignedBigInteger('total_pageviews')->default(0);
                $table->unsignedBigInteger('unique_visitors')->default(0);
                $table->unsignedBigInteger('desktop_views')->default(0);
                $table->unsignedBigInteger('mobile_views')->default(0);
                $table->unsignedBigInteger('tablet_views')->default(0);
                $table->unsignedInteger('new_leads_count')->default(0);
                $table->timestamps();
            });
        }

        // 2. Individual Visitor Log (Optimized for asynchronous ingestion)
        if (!Schema::hasTable('site_visitors')) {
            Schema::create('site_visitors', function (Blueprint $table) {
                $table->id();
                $table->string('session_id', 100)->nullable();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('ip_hash', 64)->index();
                $table->string('page_url', 255);
                $table->string('route_name', 100)->nullable()->index();
                $table->string('referer', 255)->nullable();
                $table->string('device_type', 30)->default('desktop');
                $table->string('browser', 100)->nullable();
                $table->string('operating_system', 100)->nullable();
                $table->timestamp('visited_at')->useCurrent()->index();
            });
        }

        // 3. Blog Comments (Community & Engagement on Inner Articles)
        if (!Schema::hasTable('blog_comments')) {
            Schema::create('blog_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('parent_id')->nullable()->constrained('blog_comments')->cascadeOnDelete();
                $table->string('author_name', 150);
                $table->string('author_email', 150);
                $table->text('comment_text');
                $table->enum('status', ['pending', 'approved', 'spam'])->default('approved')->index();
                $table->timestamps();
            });
        }

        // 4. Unique Blog Views Log
        if (!Schema::hasTable('blog_views')) {
            Schema::create('blog_views', function (Blueprint $table) {
                $table->id();
                $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
                $table->string('ip_hash', 64)->index();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('viewed_at')->useCurrent()->index();
            });
        }

        // 5. Enhance Cohorts Table with production fields if missing
        if (Schema::hasTable('cohorts')) {
            Schema::table('cohorts', function (Blueprint $table) {
                if (!Schema::hasColumn('cohorts', 'cohort_code')) {
                    $table->string('cohort_code', 50)->nullable()->unique()->after('mentor_id');
                }
                if (!Schema::hasColumn('cohorts', 'seats_total')) {
                    $table->unsignedInteger('seats_total')->default(30)->after('status');
                }
                if (!Schema::hasColumn('cohorts', 'seats_booked')) {
                    $table->unsignedInteger('seats_booked')->default(0)->after('seats_total');
                }
                if (!Schema::hasColumn('cohorts', 'price')) {
                    $table->decimal('price', 10, 2)->default(0.00)->after('seats_booked');
                }
                if (!Schema::hasColumn('cohorts', 'sale_price')) {
                    $table->decimal('sale_price', 10, 2)->nullable()->after('price');
                }
                if (!Schema::hasColumn('cohorts', 'mode')) {
                    $table->string('mode', 30)->default('offline')->after('sale_price');
                }
                if (!Schema::hasColumn('cohorts', 'image')) {
                    $table->string('image', 255)->nullable()->after('mode');
                }
                if (!Schema::hasColumn('cohorts', 'mentor_name')) {
                    $table->string('mentor_name', 150)->nullable()->after('image');
                }
            });
        }

        // 6. Enhance Course Resources / Materials with cohort_id and counters
        if (Schema::hasTable('course_resources')) {
            Schema::table('course_resources', function (Blueprint $table) {
                if (!Schema::hasColumn('course_resources', 'cohort_id')) {
                    $table->foreignId('cohort_id')->nullable()->after('lesson_id')->constrained('cohorts')->nullOnDelete();
                }
                if (!Schema::hasColumn('course_resources', 'description')) {
                    $table->text('description')->nullable()->after('title');
                }
                if (!Schema::hasColumn('course_resources', 'download_count')) {
                    $table->unsignedBigInteger('download_count')->default(0)->after('file_type');
                }
                if (!Schema::hasColumn('course_resources', 'file_size_kb')) {
                    $table->unsignedInteger('file_size_kb')->default(0)->after('download_count');
                }
                if (!Schema::hasColumn('course_resources', 'sort_order')) {
                    $table->integer('sort_order')->default(1)->after('is_shareable');
                }
            });
        }

        // 7. Enhance Blog Sections with code snippets & quotes for inner articles
        if (Schema::hasTable('blog_sections')) {
            Schema::table('blog_sections', function (Blueprint $table) {
                if (!Schema::hasColumn('blog_sections', 'code_snippet')) {
                    $table->text('code_snippet')->nullable()->after('section_image');
                }
                if (!Schema::hasColumn('blog_sections', 'quote_text')) {
                    $table->text('quote_text')->nullable()->after('code_snippet');
                }
                if (!Schema::hasColumn('blog_sections', 'sort_order')) {
                    $table->integer('sort_order')->default(1)->after('quote_text');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_views');
        Schema::dropIfExists('blog_comments');
        Schema::dropIfExists('site_visitors');
        Schema::dropIfExists('daily_visitor_stats');
    }
};


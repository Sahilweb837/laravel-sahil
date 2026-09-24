<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\FeedbackController;

// Clear Cache Route
Route::get('/clear-cache', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return '<div style="font-family:sans-serif; padding:40px; text-align:center;">'
             . '<h2 style="color:green;">✓ Cache Cleared Successfully!</h2>'
             . '<p>All view, config, route, and application caches have been cleared on the server.</p>'
             . '<a href="' . url('/blog') . '" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#4f46e5; color:#fff; text-decoration:none; border-radius:5px;">Go to Blog</a>'
             . '</div>';
    } catch (\Throwable $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// View live file content for debugging
Route::get('/view-show-blade', function () {
    try {
        $path = resource_path('views/frontend/blog/show.blade.php');
        if (!file_exists($path)) {
            return 'File not found at: ' . $path;
        }
        return '<pre>' . htmlspecialchars(file_get_contents($path)) . '</pre>';
    } catch (\Throwable $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Front Page
Route::get('/', function () {
    try {
        try {
            $blogs = \App\Models\Blog::where('status', 'published')
                ->orderBy('date_posted', 'desc')
                ->limit(3)
                ->get();
        } catch (\Throwable $e) {
            $blogs = collect();
        }
        return view('index', compact('blogs'));
    } catch (\Throwable $err) {
        return '<div style="padding:20px; font-family:sans-serif; background:#fff; color:#333;">'
             . '<h2>Homepage View Error Details:</h2>'
             . '<p style="color:red; font-weight:bold;">' . htmlspecialchars($err->getMessage()) . '</p>'
             . '<p><b>File:</b> ' . htmlspecialchars($err->getFile()) . ' (Line ' . $err->getLine() . ')</p>'
             . '<pre style="background:#f4f4f4; padding:15px; overflow:auto;">' . htmlspecialchars($err->getTraceAsString()) . '</pre>'
             . '</div>';
    }
});

// Static Pages
Route::get('/about', function () { return view('about'); });
Route::get('/contact', function () { return view('contact'); });
Route::get('/services', function () { return view('services'); });
Route::get('/career', function () { return view('career'); });
Route::get('/gallery', function () { return view('gallery'); });
Route::get('/privacy-policy', function () { return view('privacy-policy'); });
Route::get('/industrial-training', function () { return view('industrial-training'); });
Route::get('/bootcamp', function () { return view('bootcamp'); });

// On-Campus Courses
Route::get('/on-campus', function () { return redirect('/'); });
Route::get('/on-campus-courses', function () { return redirect('/'); });
Route::get('/foundation-graphic', function () { return view('foundation-graphic'); });
Route::get('/web-designing', function () { return view('web-designing'); });
Route::get('/ui-ux', function () { return view('ui-ux'); });
Route::get('/animation', function () { return view('animation'); });
Route::get('/motion-graphics', function () { return view('motion-graphics'); });
Route::get('/graphic-and-web-designing', function () { return view('graphic-and-web-designing'); });
Route::get('/digital-content-creator', function () { return view('digital-content-creator'); });
Route::get('/autocad', function () { return view('autocad'); });
Route::get('/web-development', function () { return view('web-development'); });
Route::get('/fullstack-web-development', function () { return view('fullstack-web-development'); });
Route::get('/mern-stack', function () { return view('mern-stack'); });
Route::get('/mean-stack', function () { return view('mean-stack'); });
Route::get('/php-training', function () { return view('php-training'); });
Route::get('/wordpress', function () { return view('wordpress'); });
Route::get('/digital-marketing', function () { return view('digital-marketing'); });
Route::get('/social-media-marketing', function () { return view('social-media-marketing'); });
Route::get('/seo-course', function () { return view('seo-course'); });
Route::get('/business-analytics', function () { return view('business-analytics'); });
Route::get('/data-science-machine-learning', function () { return view('data-science-machine-learning'); });
Route::get('/data-analytics', function () { return view('data-analytics'); });
Route::get('/cyber-security', function () { return view('cyber-security'); });
Route::get('/ethical-hacking', function () { return view('ethical-hacking'); });
Route::get('/software-engineering', function () { return view('software-engineering'); });
Route::get('/system-design', function () { return view('system-design'); });
Route::get('/data-structures', function () { return view('data-structures'); });
Route::get('/devops-course', function () { return view('devops-course'); });

// Online Courses
Route::get('/web-app-online', function () { return view('web&app-online'); });
Route::get('/web&app-online', function () { return redirect('/web-app-online'); });
Route::get('/digital-marketing-online', function () { return view('digital-marketing-online'); });
Route::get('/data-science-online', function () { return view('data-science-online'); });
Route::get('/data-analytics-online', function () { return view('data-analytics-online'); });
Route::get('/ethical-hacking-online', function () { return view('ethical-hacking-online'); });

// Frontend Blogs
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/search', [BlogController::class, 'search']);
Route::get('/blog/category/{slug}', [BlogController::class, 'category']);
Route::get('/blog/tag/{slug}', [BlogController::class, 'tag']);
Route::get('/blog/{slug}', [BlogController::class, 'show']);

// Dynamic XML Sitemap & Robots for SEO
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index']);
Route::get('/robots.txt', [\App\Http\Controllers\SitemapController::class, 'robots']);

// Static Blogs
Route::get('/blog-4', function () { return view('blog-4'); });
Route::get('/blog-5', function () { return view('blog-5'); });
Route::get('/graphics-trend-blog', function () { return view('graphics-trend-blog'); });
Route::get('/typography-blog', function () { return view('typography-blog'); });
Route::get('/web-dev-blog', function () { return view('web-dev-blog'); });

// Admin Gateway & Auth
Route::get('/admin', function () { return redirect('/admin/dashboard'); });
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/login-firebase', [AdminAuthController::class, 'loginFirebase']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout']);

// Admin CRUD Dashboard (Protected)
Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/dashboard', function(\Illuminate\Http\Request $request) {
        try {
            return app(AdminBlogController::class)->index($request);
        } catch (\Throwable $e) {
            return response('<div style="padding:20px;font-family:sans-serif;background:#fff;color:#333;">'
                .'<h2>Admin Dashboard Error:</h2>'
                .'<p style="color:red;font-weight:bold;">'.htmlspecialchars($e->getMessage()).'</p>'
                .'<p><b>File:</b> '.htmlspecialchars($e->getFile()).' (Line '.$e->getLine().')</p>'
                .'<pre style="background:#f4f4f4;padding:15px;overflow:auto;">'.htmlspecialchars($e->getTraceAsString()).'</pre>'
                .'</div>', 500);
        }
    });
    Route::post('/admin/blog/store', function(\Illuminate\Http\Request $request) {
        try {
            return app(AdminBlogController::class)->store($request);
        } catch (\Throwable $e) {
            return response('<div style="padding:20px;font-family:sans-serif;background:#fff;color:#333;">'
                .'<h2>Admin Store Error:</h2>'
                .'<p style="color:red;font-weight:bold;">'.htmlspecialchars($e->getMessage()).'</p>'
                .'<p><b>File:</b> '.htmlspecialchars($e->getFile()).' (Line '.$e->getLine().')</p>'
                .'<pre style="background:#f4f4f4;padding:15px;overflow:auto;">'.htmlspecialchars($e->getTraceAsString()).'</pre>'
                .'</div>', 500);
        }
    });
    Route::post('/admin/blog/update/{id}', [AdminBlogController::class, 'update']);
    Route::post('/admin/blog/toggle-status/{id}', [AdminBlogController::class, 'toggleStatus']);
    Route::match(['get', 'post', 'delete'], '/admin/blog/delete/{id}', [AdminBlogController::class, 'destroy']);
    Route::post('/admin/blog/bulk-delete', [AdminBlogController::class, 'bulkDestroy']);
    Route::get('/admin/blog/section/delete/{id}', [AdminBlogController::class, 'destroySection']);

    // AI Generation & Settings API Endpoints
    Route::post('/admin/api/ai/generate-blog', [AdminBlogController::class, 'generateAiBlog']);
    Route::post('/admin/api/ai/generate-image', [AdminBlogController::class, 'generateAiImage']);
    Route::post('/admin/api/ai/save-key', [AdminBlogController::class, 'saveOpenAiKey']);

    // Blog Backup & Restore Management Routes
    Route::post('/admin/blog/backup/create', [AdminBlogController::class, 'createBackup']);
    Route::post('/admin/blog/backup/restore/{filename}', [AdminBlogController::class, 'restoreBackup']);
    Route::post('/admin/blog/backup/upload-restore', [AdminBlogController::class, 'uploadAndRestoreBackup']);
    Route::get('/admin/blog/backup/download/{filename}', [AdminBlogController::class, 'downloadBackup']);
    Route::get('/admin/blog/backup/delete/{filename}', [AdminBlogController::class, 'deleteBackup']);

    // Admin Online Portal Course Management Routes
    Route::match(['get', 'post'], '/admin/course/store', [AdminBlogController::class, 'storeCourse']);
    Route::get('/admin/course/delete/{id}', [AdminBlogController::class, 'destroyCourse']);

    // Admin Security & 2FA Configuration
    Route::post('/admin/security/update', [AdminAuthController::class, 'updateSecuritySettings']);

    // Admin Feedback CRUD & Archive Protection Routes
    Route::post('/admin/feedback/store', [AdminBlogController::class, 'storeFeedback'])->name('admin.feedback.store');
    Route::post('/admin/feedback/update/{id}', [AdminBlogController::class, 'updateFeedback'])->name('admin.feedback.update');
    Route::match(['get', 'delete', 'post'], '/admin/feedback/delete/{id}', [AdminBlogController::class, 'destroyFeedback'])->name('admin.feedback.destroy');
    Route::post('/admin/feedback/restore', [AdminBlogController::class, 'restoreFeedback'])->name('admin.feedback.restore');
    Route::post('/admin/feedback/backup-sync', [AdminBlogController::class, 'backupFeedback'])->name('admin.feedback.backup');
});

// Helper route to setup database tables directly via browser URL
Route::get('/setup-db', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $artisanMsg = \Illuminate\Support\Facades\Artisan::output();
    } catch (\Throwable $e) {
        $artisanMsg = 'Artisan migrate note: ' . $e->getMessage();
    }

    $createdTables = [];

    // Create categories table if missing
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('categories')) {
            \Illuminate\Support\Facades\Schema::create('categories', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
            });
            $createdTables[] = 'categories';
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'categories error: ' . $e->getMessage();
    }

    // Create tags table if missing
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('tags')) {
            \Illuminate\Support\Facades\Schema::create('tags', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
            $createdTables[] = 'tags';
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'tags error: ' . $e->getMessage();
    }

    // Create blogs table if missing
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('blogs')) {
            \Illuminate\Support\Facades\Schema::create('blogs', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->default('');
                $table->text('excerpt')->nullable();
                $table->longText('main_content')->nullable();
                $table->string('main_image')->nullable();
                $table->string('author')->default('Admin');
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('category')->default('Uncategorized');
                $table->string('tags')->nullable();
                $table->string('status')->default('published');
                $table->unsignedBigInteger('views')->default(0);
                $table->unsignedInteger('reading_time')->default(3);
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('meta_keywords')->nullable();
                $table->string('canonical_url')->nullable();
                $table->string('og_image')->nullable();
                $table->date('date_posted')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
            $createdTables[] = 'blogs (created)';
        } else {
            // Add missing columns to existing blogs table
            $missingColumns = [
                'category_id'      => ['type' => 'unsignedBigInteger', 'nullable' => true],
                'views'            => ['type' => 'unsignedBigInteger', 'default' => 0],
                'reading_time'     => ['type' => 'unsignedInteger', 'default' => 3],
                'meta_title'       => ['type' => 'string', 'nullable' => true],
                'meta_description' => ['type' => 'text', 'nullable' => true],
                'meta_keywords'    => ['type' => 'string', 'nullable' => true],
                'canonical_url'    => ['type' => 'string', 'nullable' => true],
                'og_image'         => ['type' => 'string', 'nullable' => true],
                'published_at'     => ['type' => 'timestamp', 'nullable' => true],
            ];

            $addedColumns = [];
            foreach ($missingColumns as $col => $def) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('blogs', $col)) {
                    \Illuminate\Support\Facades\Schema::table('blogs', function (\Illuminate\Database\Schema\Blueprint $table) use ($col, $def) {
                        $column = null;
                        switch ($def['type']) {
                            case 'unsignedBigInteger':
                                $column = $table->unsignedBigInteger($col);
                                break;
                            case 'unsignedInteger':
                                $column = $table->unsignedInteger($col);
                                break;
                            case 'text':
                                $column = $table->text($col);
                                break;
                            case 'timestamp':
                                $column = $table->timestamp($col);
                                break;
                            default:
                                $column = $table->string($col);
                                break;
                        }
                        if (isset($def['nullable']) && $def['nullable']) {
                            $column->nullable();
                        }
                        if (isset($def['default'])) {
                            $column->default($def['default']);
                        }
                    });
                    $addedColumns[] = $col;
                }
            }
            if (!empty($addedColumns)) {
                $createdTables[] = 'blogs (added columns: ' . implode(', ', $addedColumns) . ')';
            } else {
                $createdTables[] = 'blogs (all columns exist)';
            }
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'blogs error: ' . $e->getMessage();
    }

    // Create blog_tag pivot table if missing
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('blog_tag')) {
            \Illuminate\Support\Facades\Schema::create('blog_tag', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('blog_id');
                $table->unsignedBigInteger('tag_id');
                $table->timestamps();
            });
            $createdTables[] = 'blog_tag';
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'blog_tag error: ' . $e->getMessage();
    }

    // Create blog_sections table if missing
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('blog_sections')) {
            \Illuminate\Support\Facades\Schema::create('blog_sections', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('blog_id');
                $table->string('section_title')->nullable();
                $table->longText('section_content')->nullable();
                $table->string('section_image')->nullable();
                $table->timestamps();
            });
            $createdTables[] = 'blog_sections';
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'blog_sections error: ' . $e->getMessage();
    }

    // Auto-recover Feedback table and records from permanent archive
    try {
        \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();
        $fbCount = \Illuminate\Support\Facades\DB::table('seminar_feedback')->count();
        $createdTables[] = "seminar_feedback ({$fbCount} records restored/verified)";
    } catch (\Throwable $e) {
        $createdTables[] = 'seminar_feedback error: ' . $e->getMessage();
    }

    return '<div style="padding:20px;font-family:sans-serif;background:#fff;color:#333;">'
         . '<h2>Database Setup Status:</h2>'
         . '<p><b>Artisan Output:</b> ' . htmlspecialchars($artisanMsg) . '</p>'
         . '<p><b>Tables Setup Result:</b> ' . htmlspecialchars(implode(', ', $createdTables)) . '</p>'
         . '</div>';
});

// ============================================================================
// LMS Authentication & Student Dashboard Routes
// ============================================================================
Route::get('/auth/login', [\App\Http\Controllers\Auth\OtpAuthController::class, 'showLogin'])->name('login');
Route::post('/auth/verify-otp', [\App\Http\Controllers\Auth\OtpAuthController::class, 'verifyOtp']);
Route::get('/auth/dummy-login', [\App\Http\Controllers\Auth\OtpAuthController::class, 'dummyLogin']);
Route::get('/auth/logout', [\App\Http\Controllers\Auth\OtpAuthController::class, 'logout']);

Route::get('/student/dashboard', [\App\Http\Controllers\Student\StudentDashboardController::class, 'index']);
Route::get('/student/enroll/{courseId}', [\App\Http\Controllers\Student\StudentDashboardController::class, 'enroll']);
Route::post('/student/profile/update', [\App\Http\Controllers\Student\StudentDashboardController::class, 'updateProfile']);

// LMS Player, Module Syllabus, Quiz & Certificate Routes
Route::get('/student/course/{courseId}/learn', [\App\Http\Controllers\Student\StudentDashboardController::class, 'learnCourse']);
Route::get('/student/lesson/complete/{courseId}/{lessonId}', [\App\Http\Controllers\Student\StudentDashboardController::class, 'completeLesson']);
Route::get('/student/quiz/{quizId}', [\App\Http\Controllers\Student\StudentDashboardController::class, 'takeQuiz']);
Route::match(['get', 'post'], '/student/quiz/{quizId}/submit', [\App\Http\Controllers\Student\StudentDashboardController::class, 'submitQuiz']);
Route::get('/student/certificate/{courseId}', [\App\Http\Controllers\Student\StudentDashboardController::class, 'viewCertificate']);

// ============================================================================
// Seminar / Workshop Feedback Form Routes
// ============================================================================
// Public: Show the feedback form
Route::get('/feedback', [FeedbackController::class, 'showForm'])->name('feedback.form');
// Public: Submit feedback (POST)
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
// Admin: View all feedback submissions
Route::get('/admin/feedback', [FeedbackController::class, 'adminIndex'])->name('admin.feedback');
// Admin: Delete a feedback record
Route::delete('/admin/feedback/delete/{id}', [FeedbackController::class, 'adminDelete'])->name('admin.feedback.delete');

// Dynamic Root Blog URL Fallback (Prevents 404s for direct /post-id links)
Route::get('/{slug}', function($slug) {
    try {
        // Check by slug first, then by ID
        $blog = \App\Models\Blog::where('slug', $slug)->first();
        if (!$blog && is_numeric($slug)) {
            $blog = \App\Models\Blog::find($slug);
        }
        if ($blog && $blog->status === 'published') {
            // Redirect to proper /blog/slug URL
            return redirect(url('/blog/' . $blog->slug), 301);
        }
    } catch (\Throwable $e) {}
    return response()->view('errors.404', [], 404);
});

// Universal 404 Fallback Route
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


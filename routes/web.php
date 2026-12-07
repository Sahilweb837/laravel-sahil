<?php

use Illuminate\Support\Facades\Route;

Route::get('/certificate/{certificateNumber}', [\App\Http\Controllers\Student\LmsController::class, 'publicCertificate'])
    ->where('certificateNumber', '[A-Za-z0-9-]+')
    ->name('certificate.public');
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AdminLmsController;
use App\Http\Controllers\FeedbackController;

Route::post('/api/brochure/request', [\App\Http\Controllers\BrochureController::class, 'sendRequest'])
    ->middleware('throttle:10,1')
    ->name('api.brochure.request');

// Clear Cache Route
Route::get('/clear-cache', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return '<div style="font-family:sans-serif; padding:40px; text-align:center;">'
             . '<h2 style="color:green;">&#10003; Cache Cleared Successfully!</h2>'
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
})->name('home');

// Static Pages
Route::get('/courses', function () { return redirect('/', 301); })->name('courses');
Route::get('/services', function () { return view('services'); })->name('services');
Route::redirect('/course', '/on-campus-courses', 301);
Route::redirect('/learning', '/on-campus-courses', 301);
Route::redirect('/service', '/services', 301);
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/career', function () { return view('career'); })->name('career');
Route::get('/gallery', function () { return view('gallery'); })->name('gallery');
Route::get('/privacy-policy', function () { return view('privacy-policy'); })->name('privacy-policy');
Route::get('/industrial-training', [\App\Http\Controllers\TrainingController::class, 'index'])->name('industrial.training');
Route::get('/training-program', [\App\Http\Controllers\TrainingController::class, 'index'])->name('training.program');
Route::get('/training', [\App\Http\Controllers\TrainingController::class, 'index'])->name('training.index');
Route::get('/internship', [\App\Http\Controllers\TrainingController::class, 'index'])->name('internship.index');
Route::get('/scholarshiptest', [\App\Http\Controllers\Student\LmsController::class, 'showScholarshipStudio'])->name('scholarshiptest');
Route::get('/scholarship-test', [\App\Http\Controllers\Student\LmsController::class, 'showScholarshipStudio'])->name('scholarship.test');
Route::get('/scholarship', function () { return redirect()->route('scholarshiptest'); })->name('scholarship.index');
Route::post('/training-program/send-otp', [\App\Http\Controllers\TrainingController::class, 'sendOtp'])->name('training.send_otp');
Route::post('/training-program/apply', [\App\Http\Controllers\TrainingController::class, 'apply'])->name('training.apply');
Route::post('/training/session-login', [\App\Http\Controllers\TrainingController::class, 'sessionLogin'])->name('training.session_login');
Route::post('/internship/register', [\App\Http\Controllers\TrainingController::class, 'sessionLogin'])->name('internship.register');
Route::post('/training/select-tenure', [\App\Http\Controllers\TrainingController::class, 'selectTenure'])->name('training.select_tenure');
Route::get('/bootcamp', function () { return view('bootcamp'); });
Route::get('/placement', [\App\Http\Controllers\Student\LmsController::class, 'placement'])->name('placement');
Route::post('/placement/apply', [\App\Http\Controllers\Student\LmsController::class, 'applyPlacement'])->name('placement.apply');
Route::get('/lms/placement', [\App\Http\Controllers\Student\LmsController::class, 'placement'])->name('lms.placement');
Route::post('/lms/placement/apply', [\App\Http\Controllers\Student\LmsController::class, 'applyPlacement'])->name('lms.placement.apply');

// On-Campus Courses
Route::get('/on-campus', function () { return view('on-campus-courses'); })->name('on-campus');
Route::get('/on-campus-courses', function () { return view('on-campus-courses'); })->name('on-campus.courses');
Route::get('/online-courses', function () { return redirect('/#online-courses', 301); })->name('online-courses');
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
Route::match(['get', 'post'], '/blog/preview', [AdminBlogController::class, 'previewBlog']);
Route::get('/blog/{slug}', [BlogController::class, 'show']);

// Dynamic XML Sitemap & Robots for SEO
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index']);
Route::get('/robots.txt', [\App\Http\Controllers\SitemapController::class, 'robots']);

// Static Blogs
Route::get('/blog-4', function () { return view('blog-4'); });
Route::get('/graphics-trend-blog', function () { return view('graphics-trend-blog'); });
Route::get('/typography-blog', function () { return view('typography-blog'); });
Route::get('/web-dev-blog', function () { return view('web-dev-blog'); });

// ============================================================================
// Secure Admin Gateway & Cloaked Routes (Default: /nickadmin005)
// ============================================================================
$adminPrefix = function_exists('admin_prefix') ? admin_prefix() : 'nickadmin005';

// Case-insensitive / uppercase redirect (e.g. /NICKADMIN005 -> /nickadmin005)
if (strtolower($adminPrefix) !== 'admin') {
    Route::any('/' . strtoupper($adminPrefix) . '{any?}', function ($any = '') use ($adminPrefix) {
        $clean = ltrim($any, '/');
        return redirect('/' . $adminPrefix . ($clean ? '/' . $clean : ''), 301);
    })->where('any', '.*');
}

// Redirect legacy /admin to secure $adminPrefix (e.g. /nickadmin005)
Route::any('/admin{any?}', function ($any = '') use ($adminPrefix) {
    $clean = ltrim($any, '/');
    return redirect('/' . $adminPrefix . ($clean ? '/' . $clean : ''), 302);
})->where('any', '.*');

// Secure Admin Gateway & Auth (under $adminPrefix)
Route::group(['prefix' => $adminPrefix], function () use ($adminPrefix) {
    Route::get('/', function () use ($adminPrefix) { return redirect('/' . $adminPrefix . '/dashboard'); });
    Route::get('/setup', [AdminAuthController::class, 'showSetup'])->name('admin.setup');
    Route::post('/setup', [AdminAuthController::class, 'completeSetup']);
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/login-firebase', [AdminAuthController::class, 'loginFirebase']);
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Admin CRUD Dashboard (Protected)
    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminBlogController::class, 'index'])->name('admin.dashboard');
        Route::post('/blog/store', [AdminBlogController::class, 'store'])->name('admin.blog.store');
        Route::match(['post', 'put'], '/blog/update/{id}', [AdminBlogController::class, 'update'])->name('admin.blog.update');
        Route::match(['post', 'put'], '/blog/toggle-status/{id}', [AdminBlogController::class, 'toggleStatus'])->name('admin.blog.toggle-status');
        Route::match(['get', 'post', 'delete'], '/blog/delete/{id}', [AdminBlogController::class, 'destroy'])->name('admin.blog.destroy');
        Route::match(['get', 'post', 'delete'], '/blog/bulk-delete', [AdminBlogController::class, 'bulkDestroy'])->name('admin.blog.bulk-destroy');
        Route::get('/blog/section/delete/{id}', [AdminBlogController::class, 'destroySection'])->name('admin.blog.section.destroy');
        Route::get('/blog/sections/{id}', [AdminBlogController::class, 'getSections'])->name('admin.blog.sections');
        Route::get('/blog/data/{id}', [AdminBlogController::class, 'getBlogData'])->name('admin.blog.data');
        Route::match(['get', 'post'], '/blog/preview', [AdminBlogController::class, 'previewBlog'])->name('admin.blog.preview');

        // AI Generation & Settings API Endpoints
        Route::post('/api/ai/generate-blog', [AdminBlogController::class, 'generateAiBlog'])->name('admin.ai.blog');
        Route::post('/api/ai/generate-image', [AdminBlogController::class, 'generateAiImage'])->name('admin.ai.image');
        Route::post('/api/ai/save-key', [AdminBlogController::class, 'saveOpenAiKey'])->name('admin.ai.save-key');

        // Blog Backup & Restore Management Routes
        Route::match(['get', 'post'], '/blog/backup/create', [AdminBlogController::class, 'createBackup'])->name('admin.backup.create');
        Route::match(['get', 'post'], '/blog/backup/restore/{filename?}', [AdminBlogController::class, 'restoreBackup'])->name('admin.backup.restore.file');
        Route::match(['get', 'post'], '/blog/backup/restore', [AdminBlogController::class, 'restoreBackup'])->name('admin.backup.restore');
        Route::match(['get', 'post'], '/blog/backup/recover-all', [AdminBlogController::class, 'recoverAllBlogs'])->name('admin.backup.recover-all');
        Route::post('/blog/backup/upload-restore', [AdminBlogController::class, 'uploadAndRestoreBackup'])->name('admin.backup.upload');
        Route::match(['get', 'post'], '/blog/backup/download/{filename?}', [AdminBlogController::class, 'downloadBackup'])->name('admin.backup.download.file');
        Route::match(['get', 'post'], '/blog/backup/download', [AdminBlogController::class, 'downloadBackup'])->name('admin.backup.download');
        Route::match(['get', 'post', 'delete'], '/blog/backup/delete/{filename?}', [AdminBlogController::class, 'deleteBackup'])->name('admin.backup.delete.file');
        Route::match(['get', 'post', 'delete'], '/blog/backup/delete', [AdminBlogController::class, 'deleteBackup'])->name('admin.backup.delete');

        // Admin Online Portal Course Management Routes
        Route::match(['get', 'post'], '/course/store', [AdminLmsController::class, 'storeCourse'])->name('admin.course.store');
        Route::get('/course/data/{id}', [AdminLmsController::class, 'getCourseData'])->name('admin.course.data');
        Route::match(['post', 'put'], '/course/update/{id}', [AdminLmsController::class, 'updateCourse'])->name('admin.course.update');
        Route::match(['get', 'post'], '/course/toggle-status/{id}', [AdminLmsController::class, 'toggleCourseStatus'])->name('admin.course.toggle-status');
        Route::match(['get', 'post', 'delete'], '/course/delete/{id}', [AdminLmsController::class, 'destroyCourse'])->name('admin.course.destroy');

        // Admin Course Category Management Routes
        Route::post('/category/store', [AdminLmsController::class, 'storeCategory'])->name('admin.category.store');
        Route::get('/category/data/{id}', [AdminLmsController::class, 'getCategoryData'])->name('admin.category.data');
        Route::match(['post', 'put'], '/category/update/{id}', [AdminLmsController::class, 'updateCategory'])->name('admin.category.update');
        Route::match(['get', 'post', 'delete'], '/category/delete/{id}', [AdminLmsController::class, 'destroyCategory'])->name('admin.category.destroy');

        // Admin Active Student Course Enrollment Management Routes
        Route::post('/student/enroll', [AdminLmsController::class, 'enrollStudent'])->name('admin.student.enroll');
        Route::get('/student/enrollment/data/{id}', [AdminLmsController::class, 'getEnrollmentData'])->name('admin.student.enrollment.data');
        Route::match(['post', 'put'], '/student/enrollment/update/{id}', [AdminLmsController::class, 'updateEnrollment'])->name('admin.student.enrollment.update');
        Route::match(['get', 'post'], '/student/enrollment/verify-payment/{id}', [AdminLmsController::class, 'verifyManualPayment'])->name('admin.student.enrollment.verify-payment');
        Route::match(['get', 'post', 'delete'], '/student/enrollment/delete/{id}', [AdminLmsController::class, 'destroyEnrollment'])->name('admin.student.enrollment.destroy');

        // Admin Security & 2FA Configuration
        Route::post('/security/update', [AdminAuthController::class, 'updateSecuritySettings'])->name('admin.security.update');
        Route::post('/security/credentials', [AdminAuthController::class, 'updateCredentials'])->name('admin.security.credentials');

        // Admin Database Control & Scholarship Table Explorer Routes
        Route::get('/database/tables', [AdminBlogController::class, 'getDatabaseTables'])->name('admin.database.tables');
        Route::get('/database/table/{table}', [AdminBlogController::class, 'getDatabaseTableRows'])->name('admin.database.table');

        // Admin Feedback CRUD & Archive Protection Routes
        Route::post('/feedback/store', [AdminBlogController::class, 'storeFeedback'])->name('admin.feedback.store');
        Route::post('/feedback/update/{id}', [AdminBlogController::class, 'updateFeedback'])->name('admin.feedback.update');
        Route::match(['get', 'delete', 'post'], '/feedback/delete/{id}', [AdminBlogController::class, 'destroyFeedback'])->name('admin.feedback.destroy');
        Route::post('/feedback/restore', [AdminBlogController::class, 'restoreFeedback'])->name('admin.feedback.restore');
        Route::get('/feedback', [FeedbackController::class, 'adminIndex'])->name('admin.feedback');

        // Admin Placement & Placed Students Management Routes
        Route::post('/placement/student/store', [AdminLmsController::class, 'storePlacedStudent'])->name('admin.placement.student.store');
        Route::get('/placement/student/data/{id}', [AdminLmsController::class, 'getPlacedStudentData'])->name('admin.placement.student.data');
        Route::match(['post', 'put'], '/placement/student/update/{id}', [AdminLmsController::class, 'updatePlacedStudent'])->name('admin.placement.student.update');
        Route::match(['get', 'post', 'delete'], '/placement/student/delete/{id}', [AdminLmsController::class, 'destroyPlacedStudent'])->name('admin.placement.student.destroy');

        // Admin Placement Candidate Applications Routes
        Route::post('/placement/application/status/{id}', [AdminLmsController::class, 'updatePlacementApplicationStatus'])->name('admin.placement.application.status');
        Route::post('/placement/application/enroll/{id}', [AdminLmsController::class, 'enrollPlacementApplication'])->name('admin.placement.application.enroll');
        Route::match(['get', 'post', 'delete'], '/placement/application/delete/{id}', [AdminLmsController::class, 'destroyPlacementApplication'])->name('admin.placement.application.destroy');

        // Admin Training Candidate Applications Routes (28-day, 45-day, 3-month, 6-month)
        Route::post('/training/application/status/{id}', [\App\Http\Controllers\TrainingController::class, 'updateStatus'])->name('admin.training.application.status');
        Route::match(['get', 'post', 'delete'], '/training/application/delete/{id}', [\App\Http\Controllers\TrainingController::class, 'destroy'])->name('admin.training.application.destroy');

        // Admin Scholarship Test & Fee Settings Route
        Route::post('/scholarship/settings/update', [AdminBlogController::class, 'updateScholarshipSettings'])->name('admin.scholarship.settings.update');

        // Admin Scholarship Candidate Attempt Delete Route (Allows Student to Retake Test)
        Route::match(['get', 'post', 'delete'], '/scholarship/attempt/delete/{id}', [AdminBlogController::class, 'destroyScholarshipAttempt'])->name('admin.scholarship.attempt.destroy');

        // Admin Scholarship CSV Export Route (All Candidates Data Download)
        Route::match(['get', 'post'], '/scholarship/export/csv', [AdminBlogController::class, 'exportScholarshipCsv'])->name('admin.scholarship.export.csv');

        // Admin Scholarship Backup & Restore Routes
        Route::match(['get', 'post'], '/scholarship/backup/sync', [AdminBlogController::class, 'backupScholarship'])->name('admin.scholarship.backup.sync');
        Route::match(['get', 'post'], '/scholarship/backup/restore', [AdminBlogController::class, 'restoreScholarship'])->name('admin.scholarship.backup.restore');

        // Admin Scholarship Master Question & Answer Sheet Routes
        Route::get('/scholarship/questions/api', [AdminBlogController::class, 'apiGetScholarshipQuestions'])->name('admin.scholarship.questions.api');
        Route::post('/scholarship/questions/reseed', [AdminBlogController::class, 'reseedScholarshipQuestions'])->name('admin.scholarship.questions.reseed');
    });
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

    // Ensure enrollments fee columns exist
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('enrollments')) {
            \Illuminate\Support\Facades\Schema::table('enrollments', function (\Illuminate\Database\Schema\Blueprint $table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'fee_total')) {
                    $table->decimal('fee_total', 10, 2)->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'fee_paid')) {
                    $table->decimal('fee_paid', 10, 2)->default(0.00);
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'fee_due')) {
                    $table->decimal('fee_due', 10, 2)->default(0.00);
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'fee_status')) {
                    $table->string('fee_status', 50)->default('paid');
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'payment_method')) {
                    $table->string('payment_method', 100)->nullable()->default('Cash');
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'payment_notes')) {
                    $table->text('payment_notes')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'due_date')) {
                    $table->date('due_date')->nullable();
                }
            });
            $createdTables[] = 'enrollments fee columns (verified)';
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'enrollments fee columns note: ' . $e->getMessage();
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
Route::get('/login', [\App\Http\Controllers\Auth\LmsAuthController::class, 'showLogin'])->name('login');
Route::get('/lms/login', [\App\Http\Controllers\Auth\LmsAuthController::class, 'showLogin'])->name('lms.login');
Route::post('/login', [\App\Http\Controllers\Auth\LmsAuthController::class, 'login'])->name('lms.login.submit');
Route::post('/lms/login', [\App\Http\Controllers\Auth\LmsAuthController::class, 'login']);
Route::get('/register', [\App\Http\Controllers\Auth\LmsAuthController::class, 'showRegister'])->name('register');
Route::get('/lms/register', [\App\Http\Controllers\Auth\LmsAuthController::class, 'showRegister'])->name('lms.register');
Route::post('/register', [\App\Http\Controllers\Auth\LmsAuthController::class, 'register'])->name('lms.register.submit');
Route::post('/lms/register', [\App\Http\Controllers\Auth\LmsAuthController::class, 'register']);
Route::post('/auth/mobile-verify', [\App\Http\Controllers\Auth\LmsAuthController::class, 'mobileVerify'])->name('auth.mobile-verify');
Route::post('/auth/social-login', [\App\Http\Controllers\Auth\LmsAuthController::class, 'socialLogin'])->name('auth.social-login');
Route::get('/auth/status', function () {
    $user = auth()->user();
    if ($user) {
        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'role' => $user->role ?? 'student',
            ],
            'csrf_token' => csrf_token(),
        ]);
    }
    return response()->json([
        'authenticated' => false,
        'csrf_token' => csrf_token(),
    ]);
})->name('auth.status');
Route::match(['get', 'post'], '/logout', [\App\Http\Controllers\Auth\LmsAuthController::class, 'logout'])->name('logout');
Route::match(['get', 'post'], '/lms/logout', [\App\Http\Controllers\Auth\LmsAuthController::class, 'logout'])->name('lms.logout');
Route::get('/student/login', fn () => redirect()->route('login'))->name('student.login');
Route::get('/auth/login', fn () => redirect()->route('login'))->name('auth.otp.login');
Route::post('/auth/verify-otp', [\App\Http\Controllers\Auth\OtpAuthController::class, 'verifyOtp']);
Route::get('/auth/dummy-login', [\App\Http\Controllers\Auth\OtpAuthController::class, 'dummyLogin']);
Route::get('/auth/logout', [\App\Http\Controllers\Auth\LmsAuthController::class, 'logout']);

Route::match(['get', 'post'], '/lms/start-course/{slug}', [\App\Http\Controllers\Student\LmsController::class, 'startCourse'])->name('lms.start-course');
Route::post('/api/advisor/inquiry', [\App\Http\Controllers\Student\LmsController::class, 'advisorInquiry'])->name('api.advisor.inquiry');
Route::post('/api/lms/enroll-inquiry', [\App\Http\Controllers\Student\LmsController::class, 'enrollInquiry'])->name('api.lms.enroll-inquiry');

// Header Notification Bar & Slide-over Sidebar API Routes
Route::get('/api/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('api.notifications.index');
Route::post('/api/notifications/mark-read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('api.notifications.mark-read');
Route::post('/api/notifications/clear', [\App\Http\Controllers\NotificationController::class, 'clear'])->name('api.notifications.clear');
Route::post('/api/notifications/reset', [\App\Http\Controllers\NotificationController::class, 'reset'])->name('api.notifications.reset');
Route::post('/api/notifications/simulate', [\App\Http\Controllers\NotificationController::class, 'simulate'])->name('api.notifications.simulate');

Route::middleware('auth')->group(function () {
    $lmsController = \App\Http\Controllers\Student\LmsController::class;

    Route::get('/lms', [$lmsController, 'index'])->name('lms.home');
    Route::get('/lms/dashboard', [$lmsController, 'section'])->defaults('section', 'dashboard')->name('lms.dashboard');
    Route::get('/lms/courses', [$lmsController, 'section'])->defaults('section', 'courses')->name('lms.courses');
    Route::get('/lms/profile', [$lmsController, 'section'])->defaults('section', 'profile')->name('lms.profile');
    Route::get('/lms/cohorts', [$lmsController, 'section'])->defaults('section', 'cohorts')->name('lms.cohorts');
    Route::get('/lms/practice', [$lmsController, 'section'])->defaults('section', 'practice')->name('lms.practice');
    Route::get('/lms/community', [$lmsController, 'section'])->defaults('section', 'community')->name('lms.community');
    Route::get('/lms/courses/{slug}', [$lmsController, 'course'])->name('lms.course');
    Route::get('/lms/online-courses', [$lmsController, 'onlineCourses'])->name('lms.online-courses');
    Route::get('/lms/online-courses/{slug}', [$lmsController, 'onlineCourse'])->name('lms.online-course');
    Route::get('/lms/classroom/{slug}/{lessonId?}', fn (string $slug, ?int $lessonId = null) => redirect()->route('lms.course', ['slug' => $slug]))->whereNumber('lessonId')->name('lms.classroom');
    Route::get('/lms/classroom/{slug}/lesson/{lessonId}', fn (string $slug, int $lessonId) => redirect()->route('lms.course', ['slug' => $slug]))->whereNumber('lessonId')->name('lms.classroom.lesson');
    Route::get('/lms/catalog', fn () => redirect()->route('lms.section', ['section' => 'courses']))->name('lms.catalog');
    Route::get('/lms/explore', fn () => redirect()->route('lms.section', ['section' => 'courses', 'tab' => 'explore']))->name('lms.explore');
    Route::get('/lms/select-course', fn () => redirect()->route('lms.section', ['section' => 'courses']))->name('lms.select-course');
    Route::get('/lms/live-masterclasses', fn () => redirect()->route('lms.section', ['section' => 'masterclasses']))->name('lms.live-masterclasses');
    Route::get('/lms/scholarship-test/{slug}', [$lmsController, 'scholarshipTest'])->name('lms.scholarship-test');
    Route::get('/lms/masterclasses/{id}', [$lmsController, 'masterclassDetail'])->whereNumber('id')->name('lms.masterclass');
    Route::get('/lms/live-masterclasses/{id}', [$lmsController, 'masterclassDetail'])->whereNumber('id')->name('lms.live-masterclass');
    Route::get('/lms/{section}', [$lmsController, 'section'])
        ->whereIn('section', ['dashboard', 'courses', 'cohorts', 'masterclasses', 'resources', 'practice', 'community', 'profile', 'pathway', 'online-track', 'challenges'])
        ->name('lms.section');

    Route::post('/lms/enrollments', [$lmsController, 'enroll'])->name('lms.enroll');
    Route::post('/lms/online-enrollments', [$lmsController, 'enrollOnlineCourse'])->name('lms.online-enroll');
    Route::post('/lms/checkout', [$lmsController, 'createOrder'])->name('lms.checkout.create');
    Route::post('/lms/profile', [$lmsController, 'profile'])->name('lms.profile.update');
    Route::post('/lms/progress/lesson', [$lmsController, 'markLesson'])->name('lms.progress.lesson');
    Route::post('/lms/attendance', [$lmsController, 'markAttendance'])->name('lms.attendance');
    Route::post('/lms/cohorts/{cohort}/join', [$lmsController, 'joinCohort'])->whereNumber('cohort')->name('lms.cohorts.join');
    Route::get('/lms/live-classes/{id}/join', [$lmsController, 'joinLiveClass'])->whereNumber('id')->name('lms.live-classes.join');
    Route::post('/lms/masterclasses/{masterclass}/register', [$lmsController, 'registerForMasterclass'])->whereNumber('masterclass')->name('lms.masterclasses.register');
    Route::post('/lms/community/posts', [$lmsController, 'createPost'])->name('lms.community.posts');
    Route::post('/lms/community/posts/{post}/reply', [$lmsController, 'replyToPost'])->whereNumber('post')->name('lms.community.reply');
    Route::post('/lms/community/posts/{post}/like', [$lmsController, 'toggleLike'])->whereNumber('post')->name('lms.community.like');
    Route::post('/lms/community/groups', [$lmsController, 'createStudyGroup'])->name('lms.community.groups');
    Route::post('/lms/community/groups/{group}/join', [$lmsController, 'joinStudyGroup'])->whereNumber('group')->name('lms.community.groups.join');
    Route::post('/lms/practice', [$lmsController, 'savePractice'])->name('lms.practice.save');
    Route::post('/lms/resources/{resource}/download', [$lmsController, 'downloadResource'])->whereNumber('resource')->name('lms.resource.download');
    Route::post('/lms/tasks/{taskKey}/submit', [$lmsController, 'submitTask'])->name('lms.tasks.submit');

    Route::get('/api/courses', [$lmsController, 'apiCourses'])->name('api.lms.courses');
    Route::get('/api/online-courses', [$lmsController, 'apiOnlineCourses'])->name('api.online-courses.index');
    Route::get('/api/online-courses/{slug}', [$lmsController, 'apiOnlineCourse'])->name('api.online-courses.show');
    Route::get('/api/online-enrollments', [$lmsController, 'apiOnlineEnrollments'])->name('api.online-enrollments.index');
    Route::post('/api/online-enrollments', [$lmsController, 'enrollOnlineCourse'])->name('api.online-enrollments.store');
    Route::match(['get', 'post'], '/api/enrollments', [$lmsController, 'apiEnrollments'])->name('api.lms.enrollments');
    Route::match(['get', 'post', 'put', 'delete'], '/api/lms/classes', [$lmsController, 'apiClasses'])->name('api.lms.classes');
    Route::get('/api/lms/cohorts', [$lmsController, 'apiCohorts'])->name('api.lms.cohorts');
    Route::get('/api/lms/masterclasses', [$lmsController, 'apiMasterclasses'])->name('api.lms.masterclasses');
    Route::get('/api/lms/masterclasses/{id}', [$lmsController, 'apiMasterclass'])->whereNumber('id')->name('api.lms.masterclass');
    Route::post('/api/lms/masterclasses/{id}/register', [$lmsController, 'apiRegisterMasterclass'])->whereNumber('id')->name('api.lms.masterclass.register');
    Route::get('/api/lms/resources', [$lmsController, 'apiResources'])->name('api.lms.resources');
    Route::post('/api/lms/resources/download/{id}', [$lmsController, 'apiResourceDownload'])->whereNumber('id')->name('api.lms.resources.download');
    Route::match(['get', 'post', 'delete'], '/api/lms/notes', [$lmsController, 'apiNotes'])->name('api.lms.notes');
    Route::match(['get', 'post', 'delete'], '/api/lms/tasks', [$lmsController, 'apiTasks'])->name('api.lms.tasks');
    Route::post('/api/progress', [$lmsController, 'apiProgress'])->name('api.lms.progress');
    Route::post('/api/placement/apply', [$lmsController, 'apiPlacement'])->name('api.placement.apply');

    Route::get('/student/dashboard', fn () => redirect()->route('lms.dashboard'))->name('student.dashboard');
    Route::get('/student/enroll/{courseId}', [$lmsController, 'legacyEnroll'])->whereNumber('courseId');
    Route::post('/student/profile/update', [$lmsController, 'profile']);
    Route::get('/student/course/{courseId}/learn', fn (int $courseId) => redirect()->route('lms.course', ['slug' => \App\Models\Course::findOrFail($courseId)->slug]))->whereNumber('courseId');
    Route::get('/student/lesson/complete/{courseId}/{lessonId}', fn (int $courseId) => redirect()->route('lms.course', ['slug' => \App\Models\Course::findOrFail($courseId)->slug])->with('status', 'Course progress updated.'))->whereNumber('courseId')->whereNumber('lessonId');
    Route::get('/student/quiz/{quizId}', [$lmsController, 'quiz'])->whereNumber('quizId')->name('student.quiz');
    Route::post('/student/quiz/{quizId}/submit', [$lmsController, 'submitQuiz'])->whereNumber('quizId')->name('student.quiz.submit');
    Route::get('/student/certificate/{courseId}', [$lmsController, 'certificate'])->whereNumber('courseId')->name('student.certificate');
});

Route::get('/api/scholarship/questions', [\App\Http\Controllers\Student\LmsController::class, 'apiGetQuestions'])->name('api.scholarship.questions');
Route::get('/api/scholarship/settings', [\App\Http\Controllers\Student\LmsController::class, 'apiGetSettings'])->name('api.scholarship.settings');
Route::match(['GET', 'POST'], '/api/scholarship/check-user', [\App\Http\Controllers\Student\LmsController::class, 'apiCheckUserAttempt'])->name('api.scholarship.check-user');
Route::match(['GET', 'POST'], '/api/scholarship/check-attempt', [\App\Http\Controllers\Student\LmsController::class, 'apiCheckUserAttempt'])->name('api.scholarship.check-attempt');
Route::post('/api/scholarship/send-otp', [\App\Http\Controllers\Student\LmsController::class, 'apiSendOtp'])->name('api.scholarship.send-otp');
Route::post('/api/scholarship/verify-otp', [\App\Http\Controllers\Student\LmsController::class, 'apiVerifyOtp'])->name('api.scholarship.verify-otp');
Route::post('/api/scholarship/register-lead', [\App\Http\Controllers\Student\LmsController::class, 'registerLead'])->name('api.scholarship.register-lead');
Route::get('/lms/checkout/{slug}', [\App\Http\Controllers\Student\LmsController::class, 'checkout'])->name('lms.checkout');
Route::get('/lms/checkout/success/{orderNumber?}', [\App\Http\Controllers\Student\LmsController::class, 'checkoutStatus'])->name('lms.checkout.status');
Route::post('/api/checkout/process', [\App\Http\Controllers\Student\LmsController::class, 'apiCheckout'])->name('api.checkout.process');
Route::post('/api/checkout/verify', [\App\Http\Controllers\Student\LmsController::class, 'apiVerifyPayment'])->name('api.checkout.verify');
Route::get('/api/checkout/order/{orderNumber}', [\App\Http\Controllers\Student\LmsController::class, 'apiOrder'])->name('api.checkout.order');
Route::post('/api/checkout/validate-coupon', [\App\Http\Controllers\Student\LmsController::class, 'apiValidateCoupon'])->name('api.checkout.validate-coupon');
Route::post('/api/scholarship/submit-test', [\App\Http\Controllers\Student\LmsController::class, 'apiSubmitScholarshipTest'])->name('api.scholarship.submit-test');
Route::post('/api/scholarship/submit-assessment', [\App\Http\Controllers\Student\LmsController::class, 'submitAssessment'])->name('api.scholarship.submit-assessment');
Route::post('/api/scholarship/submit', [\App\Http\Controllers\Student\LmsController::class, 'apiSubmitScholarshipTest'])->name('api.scholarship.submit');

// ============================================================================
// Secure Mentor Portal (Excluded from Sitemap & Blocked in robots.txt)
// ============================================================================
Route::get('/mentor', [\App\Http\Controllers\MentorController::class, 'index'])->name('mentor.portal');
Route::get('/.mentor-page', fn () => redirect()->route('mentor.portal'));
Route::post('/mentor/login', [\App\Http\Controllers\MentorController::class, 'login'])->name('mentor.login');
Route::get('/mentor/logout', [\App\Http\Controllers\MentorController::class, 'logout'])->name('mentor.logout');

Route::middleware('auth')->group(function () {
    Route::get('/mentor/dashboard', [\App\Http\Controllers\MentorController::class, 'dashboard'])->name('mentor.dashboard');
    Route::post('/mentor/live-class/store', [\App\Http\Controllers\MentorController::class, 'storeLiveClass'])->name('mentor.live-class.store');
    Route::post('/mentor/live-class/status/{id}', [\App\Http\Controllers\MentorController::class, 'toggleClassStatus'])->whereNumber('id')->name('mentor.live-class.status');
});

// ============================================================================
// Seminar / Workshop Feedback Form Routes
// ============================================================================
// Public: Show the feedback form
Route::get('/feedback', [FeedbackController::class, 'showForm'])->name('feedback.form');
// Public: Submit feedback (POST)
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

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


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminBlogController;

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

// On-Campus Courses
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
Route::get('/digital-marketing-online', function () { return view('digital-marketing-online'); });
Route::get('/data-science-online', function () { return view('data-science-online'); });
Route::get('/data-analytics-online', function () { return view('data-analytics-online'); });
Route::get('/ethical-hacking-online', function () { return view('ethical-hacking-online'); });

// Frontend Blogs
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/{id_or_slug}', [BlogController::class, 'show']);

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
    Route::get('/admin/blog/delete/{id}', [AdminBlogController::class, 'destroy']);
    Route::get('/admin/blog/section/delete/{id}', [AdminBlogController::class, 'destroySection']);
});

// Helper route to clear caches via browser URL
Route::get('/clear-cache', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
    } catch (\Throwable $e) {}

    $viewsPath = storage_path('framework/views');
    if (is_dir($viewsPath)) {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($viewsPath, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($files as $fileinfo) {
            if ($fileinfo->isFile() && $fileinfo->getFilename() !== '.gitignore') {
                @unlink($fileinfo->getRealPath());
            }
        }
    }

    $dbStatus = 'Connected Successfully!';
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
    } catch (\Throwable $e) {
        $dbStatus = 'DB Error: ' . $e->getMessage();
    }

    return 'All compiled view files and caches cleared successfully! DB Status: ' . $dbStatus;
});

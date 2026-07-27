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

// Dynamic XML Sitemap for SEO / Search Console
Route::get('/sitemap.xml', function () {
    try {
        $blogs = \App\Models\Blog::where('status', 'published')->get();
    } catch (\Throwable $e) {
        $blogs = collect();
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    
    // Homepage
    $xml .= '<url><loc>' . url('/') . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
    $xml .= '<url><loc>' . url('/blog') . '</loc><changefreq>daily</changefreq><priority>0.9</priority></url>';

    foreach ($blogs as $blog) {
        $slug = $blog->slug ?: $blog->id;
        $xml .= '<url>';
        $xml .= '<loc>' . url('/blog/' . $slug) . '</loc>';
        $xml .= '<lastmod>' . ($blog->updated_at ? $blog->updated_at->toAtomString() : date('Y-m-d')) . '</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.8</priority>';
        $xml .= '</url>';
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'text/xml');
});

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

// Helper route to setup database tables directly via browser URL
Route::get('/setup-db', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $artisanMsg = \Illuminate\Support\Facades\Artisan::output();
    } catch (\Throwable $e) {
        $artisanMsg = 'Artisan migrate note: ' . $e->getMessage();
    }

    $createdTables = [];

    // Create blogs table if missing
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('blogs')) {
            \Illuminate\Support\Facades\Schema::create('blogs', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt')->nullable();
                $table->longText('main_content')->nullable();
                $table->string('main_image')->nullable();
                $table->string('author')->default('Admin');
                $table->string('tags')->nullable();
                $table->string('category')->default('Uncategorized');
                $table->string('status')->default('published');
                $table->date('date_posted')->nullable();
                $table->timestamps();
            });
            $createdTables[] = 'blogs';
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'blogs error: ' . $e->getMessage();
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

                $table->foreign('blog_id')->references('id')->on('blogs')->onDelete('cascade');
            });
            $createdTables[] = 'blog_sections';
        }
    } catch (\Throwable $e) {
        $createdTables[] = 'blog_sections error: ' . $e->getMessage();
    }

    return '<div style="padding:20px;font-family:sans-serif;background:#fff;color:#333;">'
         . '<h2>Database Setup Status:</h2>'
         . '<p><b>Artisan Output:</b> ' . htmlspecialchars($artisanMsg) . '</p>'
         . '<p><b>Tables Setup Result:</b> ' . htmlspecialchars(implode(', ', $createdTables)) . '</p>'
         . '</div>';
});

// Dynamic Root Blog URL Fallback (Prevents 404s for direct /post-slug links)
Route::get('/{id_or_slug}', function($id_or_slug) {
    try {
        $blog = \App\Models\Blog::where('slug', $id_or_slug)->orWhere('id', $id_or_slug)->first();
        if ($blog && $blog->status === 'published') {
            return app(\App\Http\Controllers\BlogController::class)->show($id_or_slug);
        }
    } catch (\Throwable $e) {}
    abort(404);
});

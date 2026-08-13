<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Auto-ensure default blogs exist so code updates never delete or erase blog posts
     */
    private function ensureDefaultBlogsExist()
    {
        try {
            if (Blog::count() === 0) {
                Blog::create([
                    'title' => 'Complete Full Stack Web Development Guide for 2026',
                    'slug' => 'full-stack-web-development-guide-2026',
                    'excerpt' => 'Learn MERN Stack, PHP Laravel, and modern web application architecture for career growth.',
                    'main_content' => '<h1>Full Stack Web Development in 2026</h1><p>Full Stack Web Development combines front-end design with back-end engineering. Netcoder Technology provides hands-on practical training on MERN Stack, React.js, Node.js, and Laravel framework.</p>',
                    'author' => 'Netcoder Technology',
                    'date_posted' => now()->format('Y-m-d'),
                    'category' => 'Web Development',
                    'tags' => 'FullStack, MERN, Laravel, Coding',
                    'status' => 'published'
                ]);

                Blog::create([
                    'title' => 'Career Opportunities in Cyber Security & Ethical Hacking',
                    'slug' => 'cyber-security-ethical-hacking-careers',
                    'excerpt' => 'Explore the growing demand for certified ethical hackers and security engineers in modern IT.',
                    'main_content' => '<h1>Cyber Security & Hacking Careers</h1><p>With digital expansion comes the critical need for cyber defense. Ethical hackers test software vulnerabilities to protect enterprise infrastructure.</p>',
                    'author' => 'Security Team',
                    'date_posted' => now()->format('Y-m-d'),
                    'category' => 'Cyber Security',
                    'tags' => 'CyberSecurity, EthicalHacking, IT',
                    'status' => 'published'
                ]);

                Blog::create([
                    'title' => 'Mastering Data Science and Machine Learning',
                    'slug' => 'mastering-data-science-machine-learning',
                    'excerpt' => 'Python, AI models, data analytics, and real-world industrial projects in Dharamshala.',
                    'main_content' => '<h1>Data Science & AI Revolution</h1><p>Data Science enables companies to make data-driven decisions. Learn Python, Machine Learning models, and Pandas analytics with Netcoder Technology.</p>',
                    'author' => 'Data Science Team',
                    'date_posted' => now()->format('Y-m-d'),
                    'category' => 'Data Science',
                    'tags' => 'DataScience, Python, AI, MachineLearning',
                    'status' => 'published'
                ]);
            }
        } catch (\Throwable $e) {}
    }

    public function index(Request $request)
    {
        $this->ensureDefaultBlogsExist();

        $search = $request->input('search', '');
        $categorySlug = $request->input('category', '');

        try {
            $query = Blog::where('status', 'published');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('excerpt', 'like', '%' . $search . '%')
                      ->orWhere('tags', 'like', '%' . $search . '%');
                });
            }

            if (!empty($categorySlug)) {
                $query->where(function($q) use ($categorySlug) {
                    $q->where('category', $categorySlug)
                      ->orWhereHas('categoryRelation', function($catQ) use ($categorySlug) {
                          $catQ->where('slug', $categorySlug)->orWhere('name', $categorySlug);
                      });
                });
            }

            $blogs = $query->orderBy('date_posted', 'desc')
                           ->orderBy('id', 'desc')
                           ->paginate(9)
                           ->withQueryString();

            $categories = Category::where('status', 'active')->get();
            if ($categories->isEmpty()) {
                $categories = Blog::where('status', 'published')
                                  ->where('category', '!=', '')
                                  ->distinct()
                                  ->select('category')
                                  ->get();
            }

            $recentBlogs = Blog::where('status', 'published')
                               ->orderBy('date_posted', 'desc')
                               ->limit(5)
                               ->get();
        } catch (\Throwable $e) {
            $blogs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
            $categories = collect();
            $recentBlogs = collect();
        }

        if (view()->exists('frontend.blog.index')) {
            return view('frontend.blog.index', compact('blogs', 'search', 'categorySlug', 'categories', 'recentBlogs'));
        }

        return view('blog', compact('blogs', 'search', 'categorySlug', 'categories', 'recentBlogs'));
    }

    public function show($slug)
    {
        $this->ensureDefaultBlogsExist();

        // Try finding by slug first (SEO-friendly URL)
        $blog = Blog::with(['sections', 'categoryRelation', 'tagRelations'])
            ->where('slug', $slug)
            ->first();

        // Fallback: find by ID for backward compatibility (e.g. /blog/1)
        if (!$blog && is_numeric($slug)) {
            $blog = Blog::with(['sections', 'categoryRelation', 'tagRelations'])->find($slug);

            if ($blog) {
                if (empty($blog->slug)) {
                    $blog->save(); // Triggers booted saving event to auto-generate slug
                }
                if (!empty($blog->slug)) {
                    return redirect($blog->url, 301);
                }
            }
        }

        if (!$blog || $blog->status !== 'published') {
            abort(404);
        }

        // Increment view count
        try {
            $blog->incrementViews();
        } catch (\Throwable $e) {}

        // Fetch recent posts
        try {
            $recentBlogs = Blog::where('status', 'published')
                ->where('id', '!=', $blog->id)
                ->orderBy('date_posted', 'desc')
                ->limit(5)
                ->get();
        } catch (\Throwable $e) {
            $recentBlogs = collect();
        }

        if (view()->exists('frontend.blog.show')) {
            return view('frontend.blog.show', compact('blog', 'recentBlogs'));
        }

        if (view()->exists('blogs.show')) {
            return view('blogs.show', compact('blog', 'recentBlogs'));
        }

        return view('post', compact('blog', 'recentBlogs'));
    }

    public function category($slug)
    {
        $this->ensureDefaultBlogsExist();

        try {
            $category = Category::where('slug', $slug)->first();
            $blogs = Blog::where('status', 'published')
                ->where(function($q) use ($slug, $category) {
                    if ($category) {
                        $q->where('category', $category->name)
                          ->orWhere('category', $slug);
                    } else {
                        $q->where('category', $slug);
                    }
                })
                ->orderBy('date_posted', 'desc')
                ->paginate(9);
        } catch (\Throwable $e) {
            $blogs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
        }

        if (view()->exists('frontend.blog.index')) {
            return view('frontend.blog.index', compact('blogs', 'slug'));
        }

        return view('blog', compact('blogs', 'slug'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Frontend Blog Listing Grid
     */
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $categorySlug = trim($request->input('category', ''));

        try {
            $query = Blog::where('status', 'published');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('excerpt', 'like', '%' . $search . '%')
                      ->orWhere('tags', 'like', '%' . $search . '%')
                      ->orWhere('category', 'like', '%' . $search . '%');
                });
            }

            if (!empty($categorySlug)) {
                $query->where(function($q) use ($categorySlug) {
                    $q->where('category', $categorySlug)
                      ->orWhere('category', 'like', '%' . $categorySlug . '%')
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
                                  ->whereNotNull('category')
                                  ->where('category', '!=', '')
                                  ->distinct()
                                  ->select('category as name', 'category as slug')
                                  ->get();
            }

            $recentBlogs = Blog::where('status', 'published')
                               ->orderBy('date_posted', 'desc')
                               ->orderBy('id', 'desc')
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

        return view('blogs.index', compact('blogs', 'search', 'categorySlug', 'categories', 'recentBlogs'));
    }

    /**
     * Frontend Search Filter Endpoint
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Redirect legacy query-string article links to the canonical blog URL.
     */
    public function legacyShow(Request $request)
    {
        $slug = trim($request->query('slug', ''));
        if ($slug === '') {
            abort(404);
        }

        $blog = Blog::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return redirect()->to($blog->url, 301);
    }

    /**
     * Frontend Single Blog Article Page
     */
    public function show($slug)
    {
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

        $tagNames = array_filter(array_map('trim', explode(',', (string) $blog->tags)));
        $relatedQuery = Blog::where('status', 'published')
            ->where('id', '!=', $blog->id);

        if (!empty($blog->category) || !empty($tagNames)) {
            $relatedQuery->where(function ($query) use ($blog, $tagNames) {
                if (!empty($blog->category)) {
                    $query->where('category', $blog->category);
                }

                foreach ($tagNames as $tagName) {
                    $query->orWhere('tags', 'like', '%' . $tagName . '%');
                }
            });
        }

        $relatedBlogs = $relatedQuery
            ->orderBy('date_posted', 'desc')
            ->orderBy('id', 'desc')
            ->limit(3)
            ->get();

        if ($relatedBlogs->count() < 3) {
            $fallbackQuery = Blog::where('status', 'published')
                ->where('id', '!=', $blog->id);

            if ($relatedBlogs->isNotEmpty()) {
                $fallbackQuery->whereNotIn('id', $relatedBlogs->modelKeys());
            }

            $relatedBlogs = $relatedBlogs->concat(
                $fallbackQuery
                    ->orderBy('date_posted', 'desc')
                    ->orderBy('id', 'desc')
                    ->limit(3 - $relatedBlogs->count())
                    ->get()
            );
        }

        // Increment real-time DB view count
        try {
            $blog->incrementViews();
        } catch (\Throwable $e) {}

        // Fetch recent posts
        try {
            $recentBlogs = Blog::where('status', 'published')
                ->where('id', '!=', $blog->id)
                ->orderBy('date_posted', 'desc')
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get();
        } catch (\Throwable $e) {
            $recentBlogs = collect();
        }

        // Fetch categories for sidebar
        try {
            $categories = Category::where('status', 'active')->get();
            if ($categories->isEmpty()) {
                $categories = Blog::where('status', 'published')
                    ->whereNotNull('category')
                    ->where('category', '!=', '')
                    ->distinct()
                    ->select('category as name', 'category as slug')
                    ->get();
            }
        } catch (\Throwable $e) {
            $categories = collect();
        }

        if (view()->exists('frontend.blog.show')) {
            return view('frontend.blog.show', compact('blog', 'recentBlogs', 'relatedBlogs', 'categories'));
        }

        if (view()->exists('blogs.show')) {
            return view('blogs.show', compact('blog', 'recentBlogs', 'relatedBlogs', 'categories'));
        }

        return view('post', compact('blog', 'recentBlogs', 'relatedBlogs', 'categories'));
    }

    /**
     * Frontend Filter by Category
     */
    public function category($slug)
    {
        $request = request();
        $request->merge(['category' => $slug]);
        return $this->index($request);
    }

    /**
     * Frontend Filter by Tag
     */
    public function tag($slug)
    {
        $request = request();
        $request->merge(['search' => $slug]);
        return $this->index($request);
    }
}

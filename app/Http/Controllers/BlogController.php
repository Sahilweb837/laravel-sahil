<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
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
        } catch (\Throwable $e) {
            $blogs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
            $categories = collect();
        }

        if (view()->exists('frontend.blog.index')) {
            return view('frontend.blog.index', compact('blogs', 'search', 'categorySlug', 'categories'));
        }

        return view('blog', compact('blogs', 'search', 'categorySlug', 'categories'));
    }

    public function show($id_or_slug)
    {
        $blog = null;
        try {
            if (is_numeric($id_or_slug)) {
                $blog = Blog::with(['sections', 'categoryRelation', 'tagRelations'])->find($id_or_slug);
            } else {
                $blog = Blog::with(['sections', 'categoryRelation', 'tagRelations'])->where('slug', $id_or_slug)->first();
                if (!$blog && is_numeric($id_or_slug)) {
                    $blog = Blog::with(['sections', 'categoryRelation', 'tagRelations'])->find($id_or_slug);
                }
            }
        } catch (\Throwable $e) {
            $blog = null;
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

        $slugView = 'blogs.' . ($blog->slug ?: $blog->id);
        if (view()->exists($slugView)) {
            return view($slugView, compact('blog', 'recentBlogs'));
        }

        if (view()->exists('blogs.show')) {
            return view('blogs.show', compact('blog', 'recentBlogs'));
        }

        return view('post', compact('blog', 'recentBlogs'));
    }

    public function category($slug)
    {
        try {
            $category = Category::where('slug', $slug)->first();
            $blogs = Blog::where('status', 'published')
                ->where(function($q) use ($slug, $category) {
                    if ($category) {
                        $q->where('category_id', $category->id)->orWhere('category', $category->name);
                    } else {
                        $q->where('category', $slug);
                    }
                })
                ->orderBy('date_posted', 'desc')
                ->paginate(9);
        } catch (\Throwable $e) {
            $category = null;
            $blogs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
        }

        if (view()->exists('frontend.blog.category')) {
            return view('frontend.blog.category', compact('category', 'blogs', 'slug'));
        }

        return view('blog', ['blogs' => $blogs, 'category' => $slug, 'search' => '']);
    }

    public function tag($slug)
    {
        try {
            $tag = Tag::where('slug', $slug)->first();
            $blogs = Blog::where('status', 'published')
                ->where(function($q) use ($slug, $tag) {
                    if ($tag) {
                        $q->whereHas('tagRelations', function($tQ) use ($tag) {
                            $tQ->where('tags.id', $tag->id);
                        })->orWhere('tags', 'like', '%' . $tag->name . '%');
                    } else {
                        $q->where('tags', 'like', '%' . $slug . '%');
                    }
                })
                ->orderBy('date_posted', 'desc')
                ->paginate(9);
        } catch (\Throwable $e) {
            $tag = null;
            $blogs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
        }

        if (view()->exists('frontend.blog.tag')) {
            return view('frontend.blog.tag', compact('tag', 'blogs', 'slug'));
        }

        return view('blog', ['blogs' => $blogs, 'search' => '', 'category' => '']);
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }
}

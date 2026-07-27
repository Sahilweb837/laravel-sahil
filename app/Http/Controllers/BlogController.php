<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $category = $request->input('category', '');

        try {
            $query = Blog::where('status', 'published');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('excerpt', 'like', '%' . $search . '%')
                      ->orWhere('tags', 'like', '%' . $search . '%');
                });
            }

            if (!empty($category)) {
                $query->where('category', $category);
            }

            $blogs = $query->orderBy('date_posted', 'desc')
                           ->paginate(9)
                           ->withQueryString();

            // Get distinct categories
            $categories = Blog::where('status', 'published')
                              ->where('category', '!=', '')
                              ->distinct()
                              ->select('category')
                              ->get();
        } catch (\Throwable $e) {
            $blogs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
            $categories = collect();
        }

        return view('blog', compact('blogs', 'search', 'category', 'categories'));
    }

    public function show($id_or_slug)
    {
        $blog = null;
        try {
            if (is_numeric($id_or_slug)) {
                $blog = Blog::with('sections')->find($id_or_slug);
            } else {
                $blog = Blog::with('sections')->where('slug', $id_or_slug)->first();
                if (!$blog && is_numeric($id_or_slug)) {
                    $blog = Blog::with('sections')->find($id_or_slug);
                }
            }
        } catch (\Throwable $e) {
            $blog = null;
        }

        if (!$blog || $blog->status !== 'published') {
            abort(404);
        }

        // Fetch recent posts for sidebar
        try {
            $recentBlogs = Blog::where('status', 'published')
                ->where('id', '!=', $blog->id)
                ->orderBy('date_posted', 'desc')
                ->limit(5)
                ->get();
        } catch (\Throwable $e) {
            $recentBlogs = collect();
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
}

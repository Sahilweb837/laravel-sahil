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

        return view('blog', compact('blogs', 'search', 'category', 'categories'));
    }

    public function show($id_or_slug)
    {
        $blog = null;
        if (is_numeric($id_or_slug)) {
            $blog = Blog::with('sections')->find($id_or_slug);
        } else {
            $blog = Blog::with('sections')->where('slug', $id_or_slug)->first();
        }

        if (!$blog || $blog->status !== 'published') {
            abort(404);
        }

        // Fetch recent posts for sidebar
        $recentBlogs = Blog::where('status', 'published')
            ->where('id', '!=', $blog->id)
            ->orderBy('date_posted', 'desc')
            ->limit(5)
            ->get();

        return view('post', compact('blog', 'recentBlogs'));
    }
}

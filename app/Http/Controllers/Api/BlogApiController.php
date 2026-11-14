<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;

class BlogApiController extends Controller
{
    /**
     * Get Paginated Blogs with Filters
     */
    public function index(Request $request)
    {
        $query = Blog::with(['categoryRelation:id,name,slug,icon'])
            ->where('status', 'published');

        // Filter by category
        if ($request->has('category')) {
            $catSlug = $request->input('category');
            $query->whereHas('categoryRelation', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        // Search query
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('main_content', 'like', "%{$search}%");
            });
        }

        // Featured or trending filter
        if ($request->boolean('featured')) {
            $query->where('is_featured', 1);
        }
        if ($request->boolean('trending')) {
            $query->where('is_trending', 1);
        }

        $perPage = min((int) $request->input('per_page', 9), 50);
        $blogs = $query->orderBy('published_at', 'desc')
                       ->orderBy('id', 'desc')
                       ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $blogs->items(),
            'meta' => [
                'current_page' => $blogs->currentPage(),
                'last_page' => $blogs->lastPage(),
                'total' => $blogs->total(),
            ]
        ]);
    }

    /**
     * Get Single Inner Blog Article with Sections & Approved Comments
     */
    public function show($slug)
    {
        $blog = Blog::with([
            'sections' => function ($q) {
                $q->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
            },
            'categoryRelation:id,name,slug,icon',
            'tagsRelation:id,name,slug'
        ])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

        // Increment view count safely
        $blog->increment('views');

        // Fetch approved threaded comments
        $comments = BlogComment::where('blog_id', $blog->id)
            ->where('status', 'approved')
            ->whereNull('parent_id')
            ->with(['replies' => function ($q) {
                $q->where('status', 'approved')->orderBy('created_at', 'asc');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        // Related articles
        $related = Blog::where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->where('status', 'published')
            ->limit(3)
            ->get(['id', 'title', 'slug', 'excerpt', 'main_image', 'reading_time', 'published_at']);

        return response()->json([
            'success' => true,
            'data' => [
                'article' => $blog,
                'sections' => $blog->sections,
                'comments' => $comments,
                'related' => $related,
            ]
        ]);
    }

    /**
     * Store Comment on Inner Blog Article
     */
    public function storeComment(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $validated = $request->validate([
            'author_name' => 'required|string|max:150',
            'author_email' => 'required|email|max:150',
            'comment_text' => 'required|string|min:3|max:2000',
            'parent_id' => 'nullable|exists:blog_comments,id',
        ]);

        $comment = BlogComment::create([
            'blog_id' => $blog->id,
            'user_id' => $request->user()?->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'comment_text' => $validated['comment_text'],
            'status' => 'approved',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your comment has been posted.',
            'data' => $comment
        ], 201);
    }
}


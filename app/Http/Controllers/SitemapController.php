<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        try {
            $blogs = Blog::where('status', 'published')->get();
            $categories = Category::where('status', 'active')->get();
            $tags = Tag::all();
        } catch (\Throwable $e) {
            $blogs = collect();
            $categories = collect();
            $tags = collect();
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Main pages
        $xml .= '<url><loc>' . url('/') . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
        $xml .= '<url><loc>' . url('/blog') . '</loc><changefreq>daily</changefreq><priority>0.9</priority></url>';

        // Blogs
        foreach ($blogs as $blog) {
            $slug = $blog->slug ?: $blog->id;
            $xml .= '<url>';
            $xml .= '<loc>' . url('/blog/' . $slug) . '</loc>';
            $xml .= '<lastmod>' . ($blog->updated_at ? $blog->updated_at->toAtomString() : date('Y-m-d')) . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        // Categories
        foreach ($categories as $cat) {
            $xml .= '<url>';
            $xml .= '<loc>' . url('/blog/category/' . $cat->slug) . '</loc>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.6</priority>';
            $xml .= '</url>';
        }

        // Tags
        foreach ($tags as $tag) {
            $xml .= '<url>';
            $xml .= '<loc>' . url('/blog/tag/' . $tag->slug) . '</loc>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.5</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\n\nSitemap: " . url('/sitemap.xml');
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}

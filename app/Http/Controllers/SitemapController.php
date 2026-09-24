<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;

class SitemapController extends Controller
{
    public function index()
    {
        try {
            $blogs      = Blog::where('status', 'published')->orderBy('updated_at', 'desc')->get();
            $categories = Category::where('status', 'active')->get();
            $tags       = Tag::all();
        } catch (\Throwable $e) {
            $blogs = $categories = $tags = collect();
        }

        $today = now()->toAtomString();

        $mainPages = [
            ['/', 'daily', '1.0'], ['/about', 'monthly', '0.8'],
            ['/contact', 'monthly', '0.8'], ['/services', 'monthly', '0.8'],
            ['/career', 'monthly', '0.7'], ['/gallery', 'monthly', '0.6'],
            ['/blog', 'daily', '0.9'], ['/industrial-training', 'monthly', '0.8'],
            ['/bootcamp', 'monthly', '0.8'], ['/feedback', 'yearly', '0.4'],
            ['/privacy-policy', 'yearly', '0.3'],
        ];

        $coursePages = [
            '/foundation-graphic', '/web-designing', '/ui-ux', '/animation',
            '/motion-graphics', '/graphic-and-web-designing', '/digital-content-creator',
            '/autocad', '/web-development', '/fullstack-web-development',
            '/mern-stack', '/mean-stack', '/php-training', '/wordpress',
            '/digital-marketing', '/social-media-marketing', '/seo-course',
            '/data-science-machine-learning', '/business-analytics', '/data-analytics',
            '/cyber-security', '/ethical-hacking', '/software-engineering',
            '/system-design', '/data-structures', '/devops-course',
        ];

        $onlinePages = [
            '/web-app-online', '/digital-marketing-online', '/data-science-online',
            '/data-analytics-online', '/ethical-hacking-online',
        ];

        $staticBlogs = ['/web-dev-blog', '/graphics-trend-blog', '/typography-blog'];

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($mainPages as [$slug, $freq, $pri]) {
            $xml .= "<url><loc>" . url($slug) . "</loc><lastmod>{$today}</lastmod><changefreq>{$freq}</changefreq><priority>{$pri}</priority></url>";
        }
        foreach (array_merge($coursePages, $onlinePages) as $slug) {
            $xml .= "<url><loc>" . url($slug) . "</loc><lastmod>{$today}</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>";
        }
        foreach ($staticBlogs as $slug) {
            $xml .= "<url><loc>" . url($slug) . "</loc><lastmod>{$today}</lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>";
        }
        foreach ($blogs as $blog) {
            $slug = $blog->slug ?: $blog->id;
            $lm   = $blog->updated_at ? $blog->updated_at->toAtomString() : $today;
            $xml .= "<url><loc>" . url('/blog/' . $slug) . "</loc><lastmod>{$lm}</lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>";
        }
        foreach ($categories as $cat) {
            $xml .= "<url><loc>" . url('/blog?category=' . urlencode($cat->name ?? $cat->slug)) . "</loc><changefreq>weekly</changefreq><priority>0.6</priority></url>";
        }
        foreach ($tags as $tag) {
            $xml .= "<url><loc>" . url('/blog/tag/' . $tag->slug) . "</loc><changefreq>weekly</changefreq><priority>0.5</priority></url>";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'text/xml; charset=UTF-8');
    }

    public function robots()
    {
        $content  = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /auth/\nDisallow: /student/\n\n";
        $content .= "Sitemap: " . url('/sitemap.xml');
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}

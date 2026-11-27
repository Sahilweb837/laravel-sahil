<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Support\Facades\File;

class SitemapController extends Controller
{
    public const CANONICAL_DOMAIN = 'https://www.netcoder.in';

    public function index()
    {
        $xml = self::buildXml();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $content  = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /nickadmin005/\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /auth/\n";
        $content .= "Disallow: /student/\n";
        $content .= "Disallow: /lms/\n";
        $content .= "Disallow: /mentor/\n";
        $content .= "Disallow: /api/\n";
        $content .= "Disallow: /storage/framework/\n";
        $content .= "Disallow: /clear-cache\n";
        $content .= "Disallow: /setup-db\n";
        $content .= "Disallow: /view-show-blade\n\n";
        $content .= "# Sitemaps\n";
        $content .= 'Sitemap: ' . self::CANONICAL_DOMAIN . "/sitemap.xml\n";

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public static function canonicalUrl(string $path): string
    {
        $base = rtrim(self::CANONICAL_DOMAIN, '/');
        if ($path === '' || $path === '/') {
            return $base . '/';
        }

        return $base . '/' . ltrim($path, '/');
    }

    public static function buildXml(): string
    {
        $today = now()->toDateString();

        $blogs = collect();

        try {
            $blogs = Blog::where('status', 'published')->orderBy('updated_at', 'desc')->get();
        } catch (\Throwable $e) {
            $archivePath = database_path('seeders/blogs_archive.json');
            if (is_file($archivePath)) {
                $archive = json_decode((string) file_get_contents($archivePath), true);
                if (is_array($archive)) {
                    $blogs = collect($archive['blogs'] ?? [])
                        ->filter(fn ($b) => ($b['status'] ?? '') === 'published')
                        ->map(fn ($b) => (object) $b);
                }
            }
        }

        $mainPages = [
            ['/', 'daily', '1.0'],
            ['/on-campus-courses', 'weekly', '0.9'],
            ['/industrial-training', 'weekly', '0.9'],
            ['/scholarship-test', 'weekly', '0.9'],
            ['/bootcamp', 'monthly', '0.8'],
            ['/services', 'monthly', '0.8'],
            ['/about', 'monthly', '0.8'],
            ['/contact', 'monthly', '0.8'],
            ['/blog', 'daily', '0.9'],
            ['/career', 'monthly', '0.7'],
            ['/gallery', 'monthly', '0.6'],
            ['/feedback', 'yearly', '0.4'],
            ['/privacy-policy', 'yearly', '0.3'],
        ];

        $coursePages = [
            '/foundation-graphic',
            '/web-designing',
            '/ui-ux',
            '/animation',
            '/motion-graphics',
            '/graphic-and-web-designing',
            '/digital-content-creator',
            '/autocad',
            '/web-development',
            '/fullstack-web-development',
            '/mern-stack',
            '/mean-stack',
            '/php-training',
            '/wordpress',
            '/digital-marketing',
            '/social-media-marketing',
            '/seo-course',
            '/data-science-machine-learning',
            '/business-analytics',
            '/data-analytics',
            '/cyber-security',
            '/ethical-hacking',
            '/software-engineering',
            '/system-design',
            '/data-structures',
            '/devops-course',
        ];

        $onlinePages = [
            '/web-app-online',
            '/digital-marketing-online',
            '/data-science-online',
            '/data-analytics-online',
            '/ethical-hacking-online',
        ];

        $staticBlogs = [
            '/web-dev-blog',
            '/graphics-trend-blog',
            '/typography-blog',
            '/blog-4',
        ];

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            '',
            '  <!-- ========== MAIN PAGES ========== -->',
        ];

        $appendUrl = function (string $path, string $lastmod, string $freq, string $priority) use (&$lines) {
            $loc = htmlspecialchars(self::canonicalUrl($path), ENT_XML1, 'UTF-8');
            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
            if ($lastmod !== '') {
                $lines[] = "    <lastmod>{$lastmod}</lastmod>";
            }
            $lines[] = "    <changefreq>{$freq}</changefreq>";
            $lines[] = "    <priority>{$priority}</priority>";
            $lines[] = '  </url>';
        };

        foreach ($mainPages as [$slug, $freq, $pri]) {
            $appendUrl($slug, $today, $freq, $pri);
        }

        $lines[] = '';
        $lines[] = '  <!-- ========== ON-CAMPUS COURSES ========== -->';
        foreach ($coursePages as $slug) {
            $appendUrl($slug, $today, 'monthly', '0.8');
        }

        $lines[] = '';
        $lines[] = '  <!-- ========== ONLINE COURSES ========== -->';
        foreach ($onlinePages as $slug) {
            $appendUrl($slug, $today, 'monthly', '0.8');
        }

        $lines[] = '';
        $lines[] = '  <!-- ========== BLOG ARTICLES ========== -->';
        foreach ($staticBlogs as $slug) {
            $appendUrl($slug, $today, 'monthly', '0.6');
        }

        foreach ($blogs as $blog) {
            $slug = $blog->slug ?: $blog->id;
            $rawLm = $blog->updated_at ?? ($blog->date_posted ?? null);
            if ($rawLm instanceof \DateTimeInterface) {
                $lm = $rawLm->format('Y-m-d');
            } elseif (is_string($rawLm) && trim($rawLm) !== '') {
                $lm = substr(trim($rawLm), 0, 10);
            } else {
                $lm = $today;
            }
            $appendUrl('/blog/' . $slug, $lm, 'weekly', '0.8');
        }

        $lines[] = '';
        $lines[] = '</urlset>';

        return implode("\n", $lines) . "\n";
    }

    public static function syncStaticFile(): bool
    {
        try {
            File::put(public_path('sitemap.xml'), self::buildXml());
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}

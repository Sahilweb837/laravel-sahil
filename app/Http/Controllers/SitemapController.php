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

        $sections = [
            'MAIN PAGES' => [
                ['/', 'daily', '1.0'],
                ['/scholarship-test', 'daily', '1.0'],
                ['/industrial-training', 'weekly', '0.9'],
                ['/on-campus-courses', 'weekly', '0.9'],
                ['/about', 'monthly', '0.8'],
                ['/contact', 'monthly', '0.8'],
                ['/services', 'monthly', '0.8'],
                ['/career', 'monthly', '0.7'],
                ['/gallery', 'monthly', '0.6'],
                ['/blog', 'daily', '0.9'],
                ['/feedback', 'yearly', '0.4'],
                ['/bootcamp', 'monthly', '0.8'],
                ['/privacy-policy', 'yearly', '0.3'],
            ],
            'ON-CAMPUS COURSES - DESIGN & MULTIMEDIA' => [
                ['/foundation-graphic', 'monthly', '0.8'],
                ['/web-designing', 'monthly', '0.8'],
                ['/ui-ux', 'monthly', '0.8'],
                ['/animation', 'monthly', '0.8'],
                ['/motion-graphics', 'monthly', '0.8'],
                ['/graphic-and-web-designing', 'monthly', '0.8'],
                ['/digital-content-creator', 'monthly', '0.8'],
                ['/autocad', 'monthly', '0.7'],
            ],
            'ON-CAMPUS COURSES - WEB & DEVELOPMENT' => [
                ['/web-development', 'monthly', '0.9'],
                ['/fullstack-web-development', 'monthly', '0.9'],
                ['/mern-stack', 'monthly', '0.8'],
                ['/mean-stack', 'monthly', '0.8'],
                ['/php-training', 'monthly', '0.8'],
                ['/wordpress', 'monthly', '0.7'],
            ],
            'ON-CAMPUS COURSES - DIGITAL MARKETING' => [
                ['/digital-marketing', 'monthly', '0.8'],
                ['/social-media-marketing', 'monthly', '0.8'],
                ['/seo-course', 'monthly', '0.8'],
            ],
            'ON-CAMPUS COURSES - PROFESSIONAL TRAINING' => [
                ['/data-science-machine-learning', 'monthly', '0.9'],
                ['/business-analytics', 'monthly', '0.8'],
                ['/data-analytics', 'monthly', '0.8'],
                ['/cyber-security', 'monthly', '0.8'],
                ['/ethical-hacking', 'monthly', '0.8'],
                ['/software-engineering', 'monthly', '0.8'],
                ['/system-design', 'monthly', '0.7'],
                ['/data-structures', 'monthly', '0.7'],
                ['/devops-course', 'monthly', '0.8'],
            ],
            'ONLINE COURSES' => [
                ['/web-app-online', 'monthly', '0.8'],
                ['/digital-marketing-online', 'monthly', '0.8'],
                ['/data-science-online', 'monthly', '0.8'],
                ['/data-analytics-online', 'monthly', '0.8'],
                ['/ethical-hacking-online', 'monthly', '0.8'],
            ],
        ];

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"',
            '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">',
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

        foreach ($sections as $sectionTitle => $items) {
            $lines[] = '';
            $lines[] = "  <!-- ========== {$sectionTitle} ========== -->";
            foreach ($items as [$slug, $freq, $pri]) {
                $appendUrl($slug, $today, $freq, $pri);
            }
        }

        if ($blogs->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '  <!-- ========== BLOG ARTICLES ========== -->';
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

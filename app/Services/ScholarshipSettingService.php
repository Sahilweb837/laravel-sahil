<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ScholarshipSettingService
{
    protected static string $settingsFile = 'scholarship_settings.json';

    /**
     * Get path to the scholarship settings JSON file
     */
    public static function getFilePath(): string
    {
        return storage_path('app/' . self::$settingsFile);
    }

    /**
     * Get default settings for scholarship test & training
     */
    public static function getDefaultSettings(): array
    {
        return [
            'assessment_fee' => 1.00,
            'discount_min' => 10,
            'discount_max' => 30,
            'tenures' => [
                '28_days' => [
                    'id' => '28_days',
                    'name' => '28 Days — Fast-Track Bootcamp',
                    'display_name' => '28 Days',
                    'badge' => 'Fast-Track Immersion Bootcamp',
                    'sub' => '1 Live Practical Mini-Project',
                    'btn_text' => 'Start 28-Day Assessment Now',
                    'base_fee' => 3500.00,
                    'offline_fee' => 3500.00,
                    'online_fee' => 2500.00,
                    'status' => 'active',
                    'sort_order' => 1,
                ],
                '45_days' => [
                    'id' => '45_days',
                    'name' => '45 Days — Industrial Training (Popular)',
                    'display_name' => '45 Days',
                    'badge' => 'Industrial Training & Major Project',
                    'sub' => 'College Major Project & ISO Certificate',
                    'btn_text' => 'Start 45-Day Assessment Now',
                    'base_fee' => 5500.00,
                    'offline_fee' => 5500.00,
                    'online_fee' => 4500.00,
                    'status' => 'active',
                    'sort_order' => 2,
                ],
                '3_months' => [
                    'id' => '3_months',
                    'name' => '3 Months — Core Specialization',
                    'display_name' => '3 Months',
                    'badge' => 'Core Specialization & 2 Capstones',
                    'sub' => '2 Live Industry Capstones & Mentorship',
                    'btn_text' => 'Start 3-Month Assessment Now',
                    'base_fee' => 13500.00,
                    'offline_fee' => 13500.00,
                    'online_fee' => 10500.00,
                    'status' => 'active',
                    'sort_order' => 3,
                ],
                '6_months' => [
                    'id' => '6_months',
                    'name' => '6 Months — Professional Diploma',
                    'display_name' => '6 Months',
                    'badge' => 'Professional Diploma & Full Internship',
                    'sub' => '100% Placement Support & Stipend Track',
                    'btn_text' => 'Start 6-Month Assessment Now',
                    'base_fee' => 21500.00,
                    'offline_fee' => 21500.00,
                    'online_fee' => 16500.00,
                    'status' => 'active',
                    'sort_order' => 4,
                ],
            ],
            'courses' => [
                [
                    'slug' => 'full-stack-web-development',
                    'name' => 'Full-Stack Web Development — MERN & Laravel Core',
                    'short_name' => 'Full-Stack Web Development',
                    'sub' => 'MERN & Laravel Core',
                    'badge' => 'High Demand',
                    'icon' => 'fa-graduation-cap',
                    'category' => 'web-development',
                    'status' => 'active',
                    'sort_order' => 1,
                ],
                [
                    'slug' => 'data-science-machine-learning',
                    'name' => 'Python AI & Machine Learning — Data Science & Deep Learning',
                    'short_name' => 'Python AI & Machine Learning',
                    'sub' => 'AI Models & Data',
                    'badge' => 'Hot & Trending',
                    'icon' => 'fa-robot',
                    'category' => 'data-science-ai',
                    'status' => 'active',
                    'sort_order' => 2,
                ],
                [
                    'slug' => 'cyber-security-ethical-hacking',
                    'name' => 'Cyber Security & Ethical Hacking — Network & Bug Bounty',
                    'short_name' => 'Cyber Security & Ethical Hacking',
                    'sub' => 'Network & Bug Bounty',
                    'badge' => 'Top Rated',
                    'icon' => 'fa-shield-halved',
                    'category' => 'cyber-security',
                    'status' => 'active',
                    'sort_order' => 3,
                ],
                [
                    'slug' => 'cloud-computing-devops',
                    'name' => 'Cloud Computing & DevOps — AWS, Docker & CI/CD',
                    'short_name' => 'Cloud Computing & DevOps',
                    'sub' => 'AWS, Docker & CI/CD',
                    'badge' => 'Enterprise',
                    'icon' => 'fa-cloud',
                    'category' => 'cloud-devops',
                    'status' => 'active',
                    'sort_order' => 4,
                ],
                [
                    'slug' => 'ui-ux-design-masterclass',
                    'name' => 'UI/UX Design & Product Figma — Design Systems & Wireframing',
                    'short_name' => 'UI/UX Design & Product Figma',
                    'sub' => 'Figma & Design Systems',
                    'badge' => 'Creative',
                    'icon' => 'fa-palette',
                    'category' => 'ui-ux-design',
                    'status' => 'active',
                    'sort_order' => 5,
                ],
                [
                    'slug' => 'digital-marketing-growth',
                    'name' => 'Digital Marketing & Growth SEO — Ads, Analytics & Performance',
                    'short_name' => 'Digital Marketing & Growth SEO',
                    'sub' => 'Ads, Analytics & SEO',
                    'badge' => 'Live ROI',
                    'icon' => 'fa-bullhorn',
                    'category' => 'digital-marketing',
                    'status' => 'active',
                    'sort_order' => 6,
                ],
                [
                    'slug' => 'php-training',
                    'name' => 'PHP & Modern Laravel Framework — MVC & RESTful APIs',
                    'short_name' => 'PHP & Modern Laravel Framework',
                    'sub' => 'MVC & RESTful APIs',
                    'badge' => 'Core IT',
                    'icon' => 'fa-cubes',
                    'category' => 'web-development',
                    'status' => 'active',
                    'sort_order' => 7,
                ],
                [
                    'slug' => 'mern-stack',
                    'name' => 'MERN Stack Engineering — React, Node, Express & MongoDB',
                    'short_name' => 'MERN Stack Engineering',
                    'sub' => 'React, Node & MongoDB',
                    'badge' => 'Popular',
                    'icon' => 'fa-layer-group',
                    'category' => 'web-development',
                    'status' => 'active',
                    'sort_order' => 8,
                ],
                [
                    'slug' => 'data-analytics',
                    'name' => 'Data Analytics & Business Intelligence — Power BI, SQL & Tableau',
                    'short_name' => 'Data Analytics & Power BI',
                    'sub' => 'Power BI & SQL Analysis',
                    'badge' => 'In Demand',
                    'icon' => 'fa-chart-pie',
                    'category' => 'data-science-ai',
                    'status' => 'active',
                    'sort_order' => 9,
                ],
            ],
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * Retrieve all scholarship settings
     */
    public static function getSettings(): array
    {
        $filePath = self::getFilePath();
        if (File::exists($filePath)) {
            try {
                $content = File::get($filePath);
                $decoded = json_decode($content, true);
                if (is_array($decoded) && !empty($decoded['tenures'])) {
                    // Merge with defaults to ensure all keys exist
                    return array_replace_recursive(self::getDefaultSettings(), $decoded);
                }
            } catch (\Throwable $e) {}
        }

        // Return defaults and write file
        $defaults = self::getDefaultSettings();
        self::saveSettings($defaults);
        return $defaults;
    }

    /**
     * Persist settings to JSON file
     */
    public static function saveSettings(array $settings): bool
    {
        try {
            $filePath = self::getFilePath();
            $dir = dirname($filePath);
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $settings['updated_at'] = date('Y-m-d H:i:s');
            File::put($filePath, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Get question bank stats from scholarship_questions table
     */
    public static function getQuestionStats(): array
    {
        $stats = [
            'total' => 0,
            'tracks' => [],
        ];

        if (Schema::hasTable('scholarship_questions')) {
            try {
                $stats['total'] = DB::table('scholarship_questions')->count();
                $column = Schema::hasColumn('scholarship_questions', 'category') ? 'category' : (Schema::hasColumn('scholarship_questions', 'tech_track') ? 'tech_track' : null);
                if ($column) {
                    $trackCounts = DB::table('scholarship_questions')
                        ->select($column, DB::raw('count(*) as count'))
                        ->groupBy($column)
                        ->pluck('count', $column)
                        ->toArray();
                    $stats['tracks'] = $trackCounts;
                }
            } catch (\Throwable $e) {}
        }

        return $stats;
    }

    /**
     * Resolve exact fee dynamically based on duration tenure and learning mode (Online vs Offline)
     */
    public static function getFee(string $tenureId, string $mode = 'offline'): float
    {
        $settings = self::getSettings();
        $isOnline = str_contains(strtolower($mode), 'online');
        $normTenure = match (strtolower(trim($tenureId))) {
            '28', '28 days', '28_days', '4_weeks' => '28_days',
            '45', '45 days', '45_days', '6_weeks' => '45_days',
            '3', '3m', '3 months', '3_months' => '3_months',
            '6', '6m', '6 months', '6_months' => '6_months',
            default => '45_days',
        };

        if (isset($settings['tenures'][$normTenure])) {
            $t = $settings['tenures'][$normTenure];
            if ($isOnline && isset($t['online_fee'])) {
                return (float) $t['online_fee'];
            } elseif (!$isOnline && isset($t['offline_fee'])) {
                return (float) $t['offline_fee'];
            }
        }

        return (float) match ($normTenure) {
            '28_days' => $isOnline ? 2500 : 3500,
            '45_days' => $isOnline ? 4500 : 5500,
            '3_months' => $isOnline ? 10500 : 13500,
            '6_months' => $isOnline ? 16500 : 21500,
            default => $isOnline ? 4500 : 5500,
        };
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ScholarshipSettingService
{
    protected static string $settingsFile = 'scholarship_settings.json';
    protected static ?array $cachedSettings = null;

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
                '4_weeks' => [
                    'id' => '4_weeks',
                    'name' => '4 Weeks — Fast-Track Bootcamp',
                    'display_name' => '4 Weeks',
                    'badge' => 'Fast-Track Immersion Bootcamp',
                    'sub' => '1 Live Practical Mini-Project',
                    'btn_text' => 'Start 4-Week Assessment Now',
                    'base_fee' => 2500.00,
                    'offline_fee' => 2500.00,
                    'online_fee' => 1500.00,
                    'status' => 'active',
                    'sort_order' => 1,
                ],
                '6_weeks' => [
                    'id' => '6_weeks',
                    'name' => '6 Weeks — Industrial Training (Popular)',
                    'display_name' => '6 Weeks',
                    'badge' => 'Industrial Training & Major Project',
                    'sub' => 'College Major Project & ISO Certificate',
                    'btn_text' => 'Start 6-Week Assessment Now',
                    'base_fee' => 5500.00,
                    'offline_fee' => 4500.00,
                    'online_fee' => 5500.00,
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
                    'sub' => 'Placement Support & Stipend Track',
                    'btn_text' => 'Start 6-Month Assessment Now',
                    'base_fee' => 21500.00,
                    'offline_fee' => 21500.00,
                    'online_fee' => 16500.00,
                    'status' => 'active',
                    'sort_order' => 4,
                ],
                // Backwards compatibility aliases
                '28_days' => [
                    'id' => '4_weeks',
                    'name' => '4 Weeks — Fast-Track Bootcamp',
                    'display_name' => '4 Weeks',
                    'badge' => 'Fast-Track Immersion Bootcamp',
                    'sub' => '1 Live Practical Mini-Project',
                    'btn_text' => 'Start 4-Week Assessment Now',
                    'base_fee' => 2500.00,
                    'offline_fee' => 2500.00,
                    'online_fee' => 1500.00,
                    'status' => 'active',
                    'sort_order' => 1,
                ],
                '45_days' => [
                    'id' => '6_weeks',
                    'name' => '6 Weeks — Industrial Training (Popular)',
                    'display_name' => '6 Weeks',
                    'badge' => 'Industrial Training & Major Project',
                    'sub' => 'College Major Project & ISO Certificate',
                    'btn_text' => 'Start 6-Week Assessment Now',
                    'base_fee' => 5500.00,
                    'offline_fee' => 4500.00,
                    'online_fee' => 5500.00,
                    'status' => 'active',
                    'sort_order' => 2,
                ],
            ],
            'courses' => [
                [
                    'slug' => 'web-design',
                    'name' => 'Web Design — HTML, CSS & Responsive UI',
                    'short_name' => 'Web Design',
                    'sub' => 'HTML, CSS & Responsive UI',
                    'badge' => 'Foundation',
                    'icon' => 'fa-pen-ruler',
                    'category' => 'web-development',
                    'status' => 'active',
                    'sort_order' => 1,
                ],
                [
                    'slug' => 'web-development',
                    'name' => 'Web Development — Full-Stack with React & Node',
                    'short_name' => 'Web Development',
                    'sub' => 'React, Node & APIs',
                    'badge' => 'High Demand',
                    'icon' => 'fa-code',
                    'category' => 'web-development',
                    'status' => 'active',
                    'sort_order' => 2,
                ],
                [
                    'slug' => 'ui-ux-design',
                    'name' => 'UI & UX Design — Figma, Prototyping & Design Systems',
                    'short_name' => 'UI & UX Design',
                    'sub' => 'Figma & Prototyping',
                    'badge' => 'Creative',
                    'icon' => 'fa-palette',
                    'category' => 'ui-ux-design',
                    'status' => 'active',
                    'sort_order' => 3,
                ],
                [
                    'slug' => 'python-with-ai',
                    'name' => 'Python with AI — Machine Learning & Deep Learning',
                    'short_name' => 'Python with AI',
                    'sub' => 'AI, ML & Deep Learning',
                    'badge' => 'Hot & Trending',
                    'icon' => 'fa-robot',
                    'category' => 'data-science-ai',
                    'status' => 'active',
                    'sort_order' => 4,
                ],
                [
                    'slug' => 'embedded-systems',
                    'name' => 'Embedded Systems — Microcontrollers, RTOS & IoT Hardware',
                    'short_name' => 'Embedded Systems',
                    'sub' => 'Microcontrollers & RTOS',
                    'badge' => 'Engineering',
                    'icon' => 'fa-microchip',
                    'category' => 'embedded-iot',
                    'status' => 'active',
                    'sort_order' => 5,
                ],
                [
                    'slug' => 'iot-training',
                    'name' => 'IoT — Internet of Things, Sensors & Smart Systems',
                    'short_name' => 'IoT — Internet of Things',
                    'sub' => 'Sensors & Smart Systems',
                    'badge' => 'Future Tech',
                    'icon' => 'fa-wifi',
                    'category' => 'embedded-iot',
                    'status' => 'active',
                    'sort_order' => 6,
                ],
                [
                    'slug' => 'ethical-hacking',
                    'name' => 'Ethical Hacking — Penetration Testing & Cyber Security',
                    'short_name' => 'Ethical Hacking',
                    'sub' => 'Pen Testing & Security',
                    'badge' => 'Top Rated',
                    'icon' => 'fa-shield-halved',
                    'category' => 'cyber-security',
                    'status' => 'active',
                    'sort_order' => 7,
                ],
                [
                    'slug' => 'digital-marketing',
                    'name' => 'Digital Marketing — SEO, Social Media & Google Ads',
                    'short_name' => 'Digital Marketing',
                    'sub' => 'SEO, Ads & Analytics',
                    'badge' => 'Live ROI',
                    'icon' => 'fa-bullhorn',
                    'category' => 'digital-marketing',
                    'status' => 'active',
                    'sort_order' => 8,
                ],
                [
                    'slug' => 'autocad-training',
                    'name' => 'AutoCAD — 2D Drafting, 3D Modeling & Engineering Design',
                    'short_name' => 'AutoCAD',
                    'sub' => '2D & 3D CAD Design',
                    'badge' => 'Engineering',
                    'icon' => 'fa-drafting-compass',
                    'category' => 'cad-design',
                    'status' => 'active',
                    'sort_order' => 9,
                ],
                [
                    'slug' => 'solidworks-training',
                    'name' => 'SolidWorks — 3D Mechanical Design & Product Engineering',
                    'short_name' => 'SolidWorks',
                    'sub' => '3D Mechanical Design',
                    'badge' => 'Manufacturing',
                    'icon' => 'fa-cube',
                    'category' => 'cad-design',
                    'status' => 'active',
                    'sort_order' => 10,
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
        if (self::$cachedSettings !== null) {
            return self::$cachedSettings;
        }

        $filePath = self::getFilePath();
        if (File::exists($filePath)) {
            try {
                $content = File::get($filePath);
                $decoded = json_decode($content, true);
                if (is_array($decoded) && !empty($decoded['tenures'])) {
                    // Merge with defaults to ensure all keys exist
                    self::$cachedSettings = array_replace_recursive(self::getDefaultSettings(), $decoded);
                    return self::$cachedSettings;
                }
            } catch (\Throwable $e) {}
        }

        // Return defaults and write file
        $defaults = self::getDefaultSettings();
        self::saveSettings($defaults);
        self::$cachedSettings = $defaults;
        return $defaults;
    }

    /**
     * Persist settings to JSON file
     */
    public static function saveSettings(array $settings): bool
    {
        try {
            self::$cachedSettings = null;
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
            '28', '28 days', '28_days', '4', '4w', '4 weeks', '4_weeks' => '4_weeks',
            '45', '45 days', '45_days', '6', '6w', '6 weeks', '6_weeks' => '6_weeks',
            '3', '3m', '3 months', '3_months' => '3_months',
            '6', '6m', '6 months', '6_months' => '6_months',
            default => '6_weeks',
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
            '4_weeks', '28_days' => $isOnline ? 1500 : 2500,
            '6_weeks', '45_days' => $isOnline ? 5500 : 4500,
            '3_months' => $isOnline ? 10500 : 13500,
            '6_months' => $isOnline ? 16500 : 21500,
            default => $isOnline ? 5500 : 4500,
        };
    }
}

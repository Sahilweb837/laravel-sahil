<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists(app_path('helpers.php'))) {
            require_once app_path('helpers.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Safe SQLite Self-Healing (ensure sqlite file exists if requested)
        try {
            $defaultConnection = config('database.default');
            if ($defaultConnection === 'sqlite') {
                $sqlitePath = config('database.connections.sqlite.database');
                if ($sqlitePath && $sqlitePath !== ':memory:' && !file_exists($sqlitePath)) {
                    $dir = dirname($sqlitePath);
                    if (!is_dir($dir)) {
                        @mkdir($dir, 0755, true);
                    }
                    @touch($sqlitePath);
                }
            }
        } catch (\Throwable $e) {}

        // Auto-recover blogs and feedback if database is empty on fresh deploy
        try {
            \App\Services\BlogArchiveService::autoRecoverIfEmpty();
            \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();
        } catch (\Throwable $e) {}

        \Illuminate\Support\Facades\View::composer([
            'index',
            'career',
            'bootcamp',
            'web&app-online',
            'industrial-training',
            'ethical-hacking-online',
            'digital-marketing-online',
            'data-science-online',
            'data-analytics-online'
        ], function ($view) {
            try {
                $blogs = \App\Models\Blog::where('status', 'published')
                    ->orderBy('date_posted', 'desc')
                    ->limit(3)
                    ->get();
            } catch (\Throwable $e) {
                $blogs = collect();
            }
            $view->with('blogs', $blogs);
        });
    }
}

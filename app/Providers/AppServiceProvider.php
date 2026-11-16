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

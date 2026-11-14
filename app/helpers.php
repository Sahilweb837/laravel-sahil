<?php

if (!function_exists('admin_prefix')) {
    function admin_prefix(): string
    {
        return config('app.admin_prefix', 'nickadmin005');
    }
}

if (!function_exists('admin_url')) {
    function admin_url(string $path = ''): string
    {
        $prefix = admin_prefix();
        $cleanPath = ltrim($path, '/');
        return url($prefix . ($cleanPath ? '/' . $cleanPath : ''));
    }
}


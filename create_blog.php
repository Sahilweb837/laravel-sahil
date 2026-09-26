<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Blog;

$blog = Blog::create([
    'title' => 'Test Blog Post',
    'slug' => 'test-blog-post',
    'excerpt' => 'This is a test excerpt',
    'main_content' => '<p>Test content</p>',
    'author' => 'Admin',
    'category' => 'Web Development',
    'status' => 'published',
    'date_posted' => date('Y-m-d'),
    'reading_time' => 5,
]);

echo 'Created blog ID: ' . $blog->id . PHP_EOL;
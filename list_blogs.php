<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Blog;

$blogs = Blog::all();
foreach($blogs as $b) {
    echo $b->id . ': ' . $b->title . PHP_EOL;
}
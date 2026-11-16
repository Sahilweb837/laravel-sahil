<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();
$blogs = \App\Models\Blog::all();
foreach ($blogs as $b) {
    echo 'ID: ' . $b->id . ', Title: ' . $b->title . PHP_EOL;
}

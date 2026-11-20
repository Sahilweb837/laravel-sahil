<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$total = DB::table('scholarship_questions')->count();
echo "Total Questions: " . $total . PHP_EOL;

$cats = DB::table('scholarship_questions')
    ->select('category', DB::raw('count(*) as count'))
    ->groupBy('category')
    ->pluck('count', 'category')
    ->toArray();

print_r($cats);

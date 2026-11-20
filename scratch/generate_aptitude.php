<?php
// Scratch script to build and seed 1000 aptitude questions into scholarship_questions
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Starting generation of 1,000 General Aptitude & Critical Reasoning Questions...\n";

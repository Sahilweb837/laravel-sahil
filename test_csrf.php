<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Test CSRF token
$token = csrf_token();
echo "CSRF Token: " . $token . PHP_EOL;
echo "Session ID: " . session()->getId() . PHP_EOL;
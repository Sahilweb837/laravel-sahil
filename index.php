<?php

/**
 * Netcoder Technology - Auto Cache Cleaner & Request Forwarder
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

// Automatically clear all caches without requiring terminal commands
@array_map('unlink', glob(__DIR__.'/bootstrap/cache/*.php'));
@array_map('unlink', glob(__DIR__.'/storage/framework/views/*.php'));
@array_map('unlink', glob(__DIR__.'/storage/framework/cache/data/*'));

require __DIR__.'/public/index.php';

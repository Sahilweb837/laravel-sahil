<?php

/**
 * Netcoder Technology - Auto Cache Cleaner & Request Forwarder
 */

// Automatically clear all caches without requiring terminal commands
@array_map('unlink', glob(__DIR__.'/bootstrap/cache/*.php'));
@array_map('unlink', glob(__DIR__.'/storage/framework/views/*.php'));
@array_map('unlink', glob(__DIR__.'/storage/framework/cache/data/*'));

require __DIR__.'/public/index.php';

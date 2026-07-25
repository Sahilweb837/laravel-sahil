<?php

/**
 * Netcoder Technology - Auto Cache Cleaner & Request Forwarder
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

// Force-clear compiled Blade view cache files from disk
$files = glob(__DIR__.'/storage/framework/views/*');
if (is_array($files)) {
    foreach ($files as $f) {
        if (is_file($f) && basename($f) !== '.gitignore') {
            @unlink($f);
        }
    }
}

require __DIR__.'/public/index.php';

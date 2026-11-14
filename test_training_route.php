<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

// Capture exceptions directly
try {
    $ctrl = $app->make(\App\Http\Controllers\TrainingController::class);
    $view = $ctrl->index(new \Illuminate\Http\Request());
    echo "Controller returned view: " . $view->name() . PHP_EOL;
    $rendered = $view->render();
    echo "Rendered successfully! Length: " . strlen($rendered) . PHP_EOL;
} catch (\Throwable $e) {
    echo "EXCEPTION: " . $e->getMessage() . PHP_EOL;
    echo "FILE: " . $e->getFile() . ":" . $e->getLine() . PHP_EOL;
    echo "TRACE:\n" . $e->getTraceAsString() . PHP_EOL;
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiSyncController;
use App\Http\Controllers\Api\BlogApiController;
use App\Http\Controllers\Api\VisitorTrackerController;

/*
|--------------------------------------------------------------------------
| Netcoder Scalable API Routes (Directly Connected in Laravel-Sahil)
|--------------------------------------------------------------------------
| Unified REST endpoints eliminating the need for a separate backend-api folder.
| Handles 100,000+ users, real-time visitor stats, blog CMS, and student LMS.
|
*/

Route::prefix('v1')->group(function () {
    // 1. Platform Statistics & High-Scale Metrics
    Route::get('/stats', [ApiSyncController::class, 'stats']);

    // 2. Scholarship Engine & Lead Capture (One-time test & unique coupons)
    Route::post('/scholarship/submit', [ApiSyncController::class, 'submitScholarship']);
    Route::get('/scholarship/check', [ApiSyncController::class, 'checkUserAttempt']);

    // 3. Training Applications & Admission Inquiries
    Route::post('/forms/submit', [ApiSyncController::class, 'saveFormApplication']);

    // 4. Payment Records & Orders Verification
    Route::post('/payments/record', [ApiSyncController::class, 'recordPayment']);

    // 5. Total Site Visitors & High-Traffic Analytics
    Route::post('/visitors/track', [VisitorTrackerController::class, 'trackHit']);
    Route::get('/visitors/stats', [VisitorTrackerController::class, 'getStats']);

    // 6. Blog Management & Inner Blog Articles
    Route::get('/blogs', [BlogApiController::class, 'index']);
    Route::get('/blogs/{slug}', [BlogApiController::class, 'show']);
    Route::post('/blogs/{id}/comments', [BlogApiController::class, 'storeComment']);

    // 7. Cohorts & Course Materials Management
    Route::get('/cohorts', [ApiSyncController::class, 'listCohorts']);
    Route::get('/cohorts/{id}', [ApiSyncController::class, 'showCohort']);
    Route::get('/courses/{id}/materials', [ApiSyncController::class, 'courseMaterials']);
    Route::post('/materials/{id}/download', [ApiSyncController::class, 'recordDownload']);
});


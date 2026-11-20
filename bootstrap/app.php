<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);
        if (class_exists(\App\Http\Middleware\TrackVisitorMiddleware::class)) {
            $middleware->append(\App\Http\Middleware\TrackVisitorMiddleware::class);
        }
        $middleware->validateCsrfTokens(except: [
            'api/*',
            '/api/*',
            '*/blog/backup/*',
            '/nickadmin005/blog/backup/*',
            'nickadmin005/blog/backup/*',
            '/admin/blog/backup/*',
            'admin/blog/backup/*',
            'api/advisor/inquiry',
            '/api/advisor/inquiry',
            'api/lms/enroll-inquiry',
            '/api/lms/enroll-inquiry',
            'auth/mobile-verify',
            '/auth/mobile-verify',
            'auth/social-login',
            '/auth/social-login',
            'training-program/send-otp',
            '/training-program/send-otp',
            'training-program/apply',
            '/training-program/apply',
            'api/checkout/validate-coupon',
            '/api/checkout/validate-coupon',
            'api/checkout/process',
            '/api/checkout/process',
            'api/scholarship/register-lead',
            '/api/scholarship/register-lead',
            'api/scholarship/check-attempt',
            '/api/scholarship/check-attempt',
            'api/scholarship/check-user',
            '/api/scholarship/check-user',
            'api/scholarship/submit-assessment',
            '/api/scholarship/submit-assessment',
            'api/scholarship/submit-test',
            '/api/scholarship/submit-test',
            'api/scholarship/submit',
            '/api/scholarship/submit',
            '*/training/application/status/*',
            '*/scholarship/attempt/delete/*',
            'scholarship/attempt/delete/*',
            '*/scholarship/attempt/delete*',
            '*/scholarship/backup/*',
            'scholarship/backup/*',
            '*/scholarship/backup/sync',
            'scholarship/backup/sync',
            '*/scholarship/backup/restore',
            'scholarship/backup/restore',
            '*/scholarship/export/*',
            'scholarship/export/*',
            '*/scholarship/export/csv',
            'scholarship/export/csv',
            '*/scholarship/settings/update',
            'scholarship/settings/update',
        ]);
        $middleware->encryptCookies(except: [
            'lms_user',
            'lms_auth_user',
        ]);
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

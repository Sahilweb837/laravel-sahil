<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

class AdminAuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 120;

    /**
     * Dummy bcrypt hash used to normalize verification timing when no user matches.
     */
    private const DUMMY_BCRYPT_HASH = '$2y$12$eImiTXuWVxfM37uY4JANjQ.nI5/Z9K8vA7lQ1uH3bT2pW4sY5eK6q';

    private const WEAK_PASSWORDS = [
        'admin',
        'admin123',
        'admin@123',
        'administrator',
        'nickadmin005',
        'password',
        'password123',
        '123456',
        '12345678',
        '123456789',
        'qwerty123',
    ];

    /**
     * Path for storing admin configuration settings
     */
    private static function getSettingsPath(): string
    {
        return storage_path('app/admin_settings.json');
    }

    /**
     * Get a setting from admin_settings.json
     */
    public static function getSetting($key, $default = null)
    {
        try {
            $path = self::getSettingsPath();
            if (File::exists($path)) {
                $data = json_decode(File::get($path), true);
                if (is_array($data) && array_key_exists($key, $data)) {
                    return $data[$key];
                }
            }
        } catch (\Throwable $e) {
        }
        return env(strtoupper($key), $default);
    }

    /**
     * Save a setting to admin_settings.json
     */
    public static function saveSetting($key, $value): bool
    {
        try {
            $path = self::getSettingsPath();
            $data = [];
            if (File::exists($path)) {
                $data = json_decode(File::get($path), true) ?: [];
            } else {
                $dir = dirname($path);
                if (!File::isDirectory($dir)) {
                    File::makeDirectory($dir, 0755, true);
                }
            }
            $data[$key] = $value;
            File::put($path, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Check whether custom credentials have been explicitly configured in settings or .env
     */
    public static function hasCustomCredentials(): bool
    {
        return !empty(self::getSetting('admin_password_hash'))
            || !empty(env('ADMIN_PASSWORD_HASH'))
            || !empty(env('ADMIN_PASSWORD'));
    }

    /**
     * Check whether at least one valid admin credential source exists (settings, .env, or active DB admin).
     */
    public static function hasAnyConfiguredAdmin(): bool
    {
        if (self::hasCustomCredentials()) {
            return true;
        }

        try {
            if (Schema::hasTable('users')) {
                $hasIsAdmin = Schema::hasColumn('users', 'is_admin');
                $hasDbAdmin = User::where(function ($q) use ($hasIsAdmin) {
                    $q->whereIn('role', ['admin', 'super_admin', 'super-admin', 'ADMIN', 'SUPER_ADMIN', 'SUPER-ADMIN']);
                    if ($hasIsAdmin) {
                        $q->orWhere('is_admin', true);
                    }
                })
                    ->whereNotNull('password')
                    ->where('password', '!=', '')
                    ->whereRaw("LOWER(COALESCE(status, 'active')) = 'active'")
                    ->exists();

                if ($hasDbAdmin) {
                    return true;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Admin setup detection check notice: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Validate admin password strength and reject predictable defaults.
     */
    public static function validateStrongPassword(string $password, string $username = ''): ?string
    {
        $trimmed = trim($password);
        $lower = strtolower($trimmed);

        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters long.';
        }

        if (in_array($lower, self::WEAK_PASSWORDS, true) || $lower === strtolower(trim((string) admin_prefix()))) {
            return 'Please choose a strong, non-default password.';
        }

        if ($username !== '' && $lower === strtolower(trim($username))) {
            return 'Password cannot match your admin username.';
        }

        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9\W_]/', $password)) {
            return 'Password must include both letters and at least one number or special character.';
        }

        return null;
    }

    /**
     * Normalize and validate admin username (disallow predictable generic "admin").
     */
    public static function validateAdminUsername(string $username): ?string
    {
        $clean = trim($username);
        if (strlen($clean) < 3 || strlen($clean) > 100) {
            return 'Admin username must be between 3 and 100 characters.';
        }

        if (strtolower($clean) === 'admin') {
            return 'Please choose a custom username rather than generic "admin".';
        }

        return null;
    }

    /**
     * Normalize comma-separated email whitelist string.
     */
    public static function normalizeEmailList(string $raw): string
    {
        $emails = array_filter(array_map(fn ($v) => strtolower(trim($v)), explode(',', $raw)));
        $validEmails = array_values(array_unique(array_filter($emails, fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))));
        return implode(', ', $validEmails);
    }

    /**
     * Persist hashed admin credentials (and optional email whitelist) to admin_settings.json.
     */
    public static function saveAdminCredentials(string $username, string $password, ?string $allowedEmails = null): string
    {
        $cleanUser = trim($username);
        $hash = Hash::make($password);

        self::saveSetting('admin_username', $cleanUser);
        self::saveSetting('admin_password_hash', $hash);

        if ($allowedEmails !== null) {
            self::saveSetting('admin_allowed_email', self::normalizeEmailList($allowedEmails));
        }

        return $hash;
    }

    /**
     * Resolve and verify admin credentials securely without disclosing valid accounts.
     */
    private function verifyAdminCredentials(string $username, string $password): ?array
    {
        $cleanUser = trim($username);
        $lowerUser = strtolower($cleanUser);

        if ($cleanUser === '' || $password === '') {
            return null;
        }

        // 1. Check explicitly configured admin_settings.json hashed credentials
        $storedHash = (string) self::getSetting('admin_password_hash', '');
        $storedUser = strtolower(trim((string) self::getSetting('admin_username', '')));
        if ($storedHash !== '' && $storedUser !== '' && hash_equals($storedUser, $lowerUser) && Hash::check($password, $storedHash)) {
            return [
                'user_id' => null,
                'username' => self::getSetting('admin_username'),
                'email' => (string) self::getSetting('admin_allowed_email', ''),
                'role' => 'super_admin',
            ];
        }

        // 2. Check .env configured credentials if explicitly set
        $envUser = strtolower(trim((string) env('ADMIN_USERNAME', '')));
        $envPassHash = (string) env('ADMIN_PASSWORD_HASH', '');
        $envPassPlain = (string) env('ADMIN_PASSWORD', '');
        if ($envUser !== '' && hash_equals($envUser, $lowerUser)) {
            if ($envPassHash !== '' && Hash::check($password, $envPassHash)) {
                return [
                    'user_id' => null,
                    'username' => env('ADMIN_USERNAME'),
                    'email' => '',
                    'role' => 'super_admin',
                ];
            }
            if ($envPassPlain !== '' && hash_equals($envPassPlain, $password)) {
                return [
                    'user_id' => null,
                    'username' => env('ADMIN_USERNAME'),
                    'email' => '',
                    'role' => 'super_admin',
                ];
            }
        }

        // 3. Check database users table strictly restricted to verified active admin/super_admin accounts
        $checkedHash = false;
        try {
            if (Schema::hasTable('users')) {
                $hasIsAdmin = Schema::hasColumn('users', 'is_admin');
                $dbUser = User::where(function ($q) use ($lowerUser) {
                    $q->whereRaw('LOWER(email) = ?', [$lowerUser])
                        ->orWhereRaw('LOWER(name) = ?', [$lowerUser]);
                })->where(function ($q) use ($hasIsAdmin) {
                    $q->whereIn('role', ['admin', 'super_admin', 'super-admin', 'ADMIN', 'SUPER_ADMIN', 'SUPER-ADMIN']);
                    if ($hasIsAdmin) {
                        $q->orWhere('is_admin', true);
                    }
                })->first();

                if ($dbUser && !empty($dbUser->password)) {
                    $checkedHash = true;
                    $isActive = strtolower((string) ($dbUser->status ?? 'active')) === 'active';
                    if (Hash::check($password, $dbUser->password) && $isActive) {
                        return [
                            'user_id' => $dbUser->id,
                            'username' => $dbUser->name ?: $dbUser->email,
                            'email' => $dbUser->email ?? '',
                            'role' => $dbUser->role ?: 'admin',
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Admin DB auth check notice: ' . $e->getMessage());
        }

        // Perform constant-time dummy hash check to mitigate timing-based username enumeration
        if (!$checkedHash) {
            Hash::check($password, self::DUMMY_BCRYPT_HASH);
        }

        return null;
    }

    /**
     * Establish authenticated admin session after credential verification.
     */
    private function startAdminSession(Request $request, array $adminData, string $authMethod): void
    {
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        session([
            'admin_logged_in' => true,
            'admin_user_id' => $adminData['user_id'] ?? null,
            'admin_username' => $adminData['username'] ?: 'Administrator',
            'admin_email' => $adminData['email'] ?? '',
            'admin_role' => $adminData['role'] ?? 'admin',
            'admin_auth_method' => $authMethod,
            'admin_login_ip' => $request->ip(),
            'admin_last_activity' => time(),
        ]);
    }

    public function showLogin()
    {
        if (session('admin_logged_in') === true) {
            return redirect(admin_url('/dashboard'));
        }

        if (!self::hasAnyConfiguredAdmin()) {
            return redirect(admin_url('/setup'));
        }

        return view('admin.login');
    }

    /**
     * First-time admin creation page (accessible ONLY when zero admins are configured)
     */
    public function showSetup()
    {
        if (session('admin_logged_in') === true) {
            return redirect(admin_url('/dashboard'));
        }

        if (self::hasAnyConfiguredAdmin()) {
            return redirect(admin_url('/login'));
        }

        return view('admin.setup');
    }

    /**
     * Complete first-time secure admin setup cleanly without default passwords
     */
    public function completeSetup(Request $request)
    {
        if (self::hasAnyConfiguredAdmin()) {
            return redirect(admin_url('/login'))->with('error', 'Administrator credentials are already configured.');
        }

        $validated = $request->validate([
            'admin_username' => ['required', 'string', 'min:3', 'max:100'],
            'admin_allowed_email' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        if ($userErr = self::validateAdminUsername($validated['admin_username'])) {
            return back()->withInput($request->only('admin_username', 'admin_allowed_email'))->with('error', $userErr);
        }

        if ($pwErr = self::validateStrongPassword($validated['password'], $validated['admin_username'])) {
            return back()->withInput($request->only('admin_username', 'admin_allowed_email'))->with('error', $pwErr);
        }

        self::saveAdminCredentials(
            $validated['admin_username'],
            $validated['password'],
            (string) ($validated['admin_allowed_email'] ?? '')
        );

        $this->startAdminSession($request, [
            'user_id' => null,
            'username' => trim($validated['admin_username']),
            'email' => self::normalizeEmailList((string) ($validated['admin_allowed_email'] ?? '')),
            'role' => 'super_admin',
        ], 'credentials');

        return redirect(admin_url('/dashboard'))->with('success', 'Administrator credentials created securely!');
    }

    /**
     * Standard username/password login with rate limiting and zero credential leakage
     */
    public function login(Request $request)
    {
        $ip = $request->ip() ?: 'unknown';
        $ipThrottleKey = 'admin-login:' . $ip;
        $username = trim((string) $request->input('username', ''));
        $accountThrottleKey = 'admin-login:' . sha1(strtolower($username) . '|' . $ip);

        if (
            RateLimiter::tooManyAttempts($ipThrottleKey, self::MAX_LOGIN_ATTEMPTS)
            || ($username !== '' && RateLimiter::tooManyAttempts($accountThrottleKey, self::MAX_LOGIN_ATTEMPTS))
        ) {
            $seconds = max(
                RateLimiter::availableIn($ipThrottleKey),
                $username !== '' ? RateLimiter::availableIn($accountThrottleKey) : 0
            );
            return back()
                ->withInput($request->only('username'))
                ->with('error', "Too many failed login attempts. Please wait {$seconds} seconds before trying again.");
        }

        $password = (string) $request->input('password', '');

        if ($username === '' || trim($password) === '') {
            RateLimiter::hit($ipThrottleKey, self::LOCKOUT_SECONDS);
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Please enter both your username/ID and password.');
        }

        $verifiedAdmin = $this->verifyAdminCredentials($username, $password);

        if ($verifiedAdmin !== null) {
            RateLimiter::clear($ipThrottleKey);
            RateLimiter::clear($accountThrottleKey);

            $this->startAdminSession($request, $verifiedAdmin, 'credentials');

            return redirect(admin_url('/dashboard'))->with('success', 'Welcome back to the Admin Dashboard!');
        }

        RateLimiter::hit($ipThrottleKey, self::LOCKOUT_SECONDS);
        RateLimiter::hit($accountThrottleKey, self::LOCKOUT_SECONDS);
        Log::warning('Rejected unauthorized admin login attempt.', [
            'ip' => $ip,
            'user_agent' => substr((string) $request->userAgent(), 0, 150),
        ]);

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Invalid credentials. Username/ID or password is incorrect.');
    }

    /**
     * Firebase Google Authentication Gateway (Strictly Verified & Non-Leaking)
     */
    public function loginFirebase(Request $request)
    {
        $throttleKey = 'admin-firebase-login:' . ($request->ip() ?: 'unknown');
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'success' => false,
                'message' => "Too many failed attempts. Try again in {$seconds} seconds."
            ], 429);
        }

        $email = trim(strtolower((string) $request->input('email', '')));
        $name = trim((string) $request->input('name', 'Admin User'));
        $idToken = trim((string) $request->input('id_token', ''));

        if ($email === '' || $idToken === '') {
            RateLimiter::hit($throttleKey, self::LOCKOUT_SECONDS);
            return response()->json([
                'success' => false,
                'message' => 'Authentication failed. Verified token credentials are required.'
            ], 403);
        }

        $configuredEmail = trim(strtolower((string) self::getSetting('admin_allowed_email', '')));
        if ($configuredEmail === '') {
            RateLimiter::hit($throttleKey, self::LOCKOUT_SECONDS);
            return response()->json([
                'success' => false,
                'message' => 'Access Denied: Authorized administrator email is not configured.'
            ], 403);
        }

        // Verify the ID token directly with Google's tokeninfo endpoint
        $tokenVerified = false;
        $expectedAud = trim((string) env('FIREBASE_PROJECT_ID', ''));
        try {
            $resp = Http::timeout(6)->get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => $idToken,
            ]);
            if ($resp->ok()) {
                $payload = $resp->json();
                $tokenEmail = strtolower(trim((string) ($payload['email'] ?? '')));
                $emailVerified = filter_var($payload['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $tokenAud = trim((string) ($payload['aud'] ?? ''));
                $audValid = ($expectedAud === '') || ($tokenAud !== '' && hash_equals($expectedAud, $tokenAud));

                if ($emailVerified && $audValid && $tokenEmail !== '' && hash_equals($email, $tokenEmail)) {
                    $tokenVerified = true;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Firebase token verification error: ' . $e->getMessage());
        }

        $allowedList = array_filter(array_map('trim', explode(',', $configuredEmail)));

        if ($tokenVerified && in_array($email, $allowedList, true)) {
            RateLimiter::clear($throttleKey);

            $this->startAdminSession($request, [
                'user_id' => null,
                'username' => $name ?: 'Admin',
                'email' => $email,
                'role' => 'super_admin',
            ], 'google_firebase');

            return response()->json([
                'success' => true,
                'message' => 'Authorization verified successfully! Redirecting...',
                'redirect' => admin_url('/dashboard')
            ]);
        }

        RateLimiter::hit($throttleKey, self::LOCKOUT_SECONDS);
        return response()->json([
            'success' => false,
            'message' => 'Access Denied: Your account is not authorized for administrative access.'
        ], 403);
    }

    /**
     * Update Admin Allowed Emails Setting
     */
    public function updateSecuritySettings(Request $request)
    {
        $normalized = self::normalizeEmailList((string) $request->input('admin_allowed_email', ''));

        self::saveSetting('admin_allowed_email', $normalized);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Admin security settings updated successfully!'
            ]);
        }

        return back()->with('success', 'Admin security settings updated successfully!');
    }

    /**
     * Create / Update Secure Admin Username & Hashed Password
     */
    public function updateCredentials(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'admin_username' => ['required', 'string', 'min:3', 'max:100'],
            'new_password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        if ($userErr = self::validateAdminUsername($validated['admin_username'])) {
            return $this->credentialsErrorResponse($request, $userErr);
        }

        if ($pwErr = self::validateStrongPassword($validated['new_password'], $validated['admin_username'])) {
            return $this->credentialsErrorResponse($request, $pwErr);
        }

        $currentSessionUser = (string) session('admin_username', admin_prefix());
        $verified = $this->verifyAdminCredentials($currentSessionUser, $validated['current_password'])
            ?? $this->verifyAdminCredentials((string) session('admin_email', ''), $validated['current_password']);

        if ($verified === null && !empty(self::getSetting('admin_username'))) {
            $verified = $this->verifyAdminCredentials((string) self::getSetting('admin_username'), $validated['current_password']);
        }

        if ($verified === null) {
            return $this->credentialsErrorResponse($request, 'Current password verification failed.');
        }

        $newUsername = trim($validated['admin_username']);
        $newHash = self::saveAdminCredentials($newUsername, $validated['new_password']);

        // Sync super_admin DB record password if present
        try {
            if (!empty($verified['user_id']) && Schema::hasTable('users')) {
                User::where('id', $verified['user_id'])->update(['password' => $newHash]);
            }
        } catch (\Throwable $e) {
        }

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        session([
            'admin_username' => $newUsername,
            'admin_last_activity' => time(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Admin username and password updated securely!'
            ]);
        }

        return back()->with('success', 'Admin username and password updated securely!');
    }

    private function credentialsErrorResponse(Request $request, string $message)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return back()->with('error', $message);
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_logged_in',
            'admin_user_id',
            'admin_username',
            'admin_email',
            'admin_role',
            'admin_auth_method',
            'admin_login_ip',
            'admin_last_activity',
        ]);
        if ($request->hasSession()) {
            $request->session()->regenerateToken();
        }
        return redirect(admin_url('/login'))->with('success', 'Logged out successfully.');
    }
}

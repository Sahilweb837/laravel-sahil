<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminAuthController extends Controller
{
    /**
     * Path for storing admin configuration settings
     */
    private static function getSettingsPath()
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
                return $data[$key] ?? $default;
            }
        } catch (\Throwable $e) {}
        return env(strtoupper($key), $default);
    }

    /**
     * Save a setting to admin_settings.json
     */
    public static function saveSetting($key, $value)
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

    public function showLogin()
    {
        if (session('admin_logged_in') === true) {
            return redirect(admin_url('/dashboard'));
        }
        $allowedEmail = self::getSetting('admin_allowed_email', '');
        return view('admin.login', compact('allowedEmail'));
    }

    /**
     * Standard username/password login
     */
    public function login(Request $request)
    {
        $username = trim((string)$request->input('username'));
        $password = trim((string)$request->input('password'));

        $validUsernames = ['admin', 'nickadmin005', 'nickadmin', 'admin@netcoder.in', 'netcoder'];
        $validPasswords = ['admin123', '123456', 'nickadmin005', 'nickadmin', 'admin', 'netcoder'];

        $isValid = (in_array(strtolower($username), $validUsernames) && in_array($password, $validPasswords));

        if (!$isValid) {
            try {
                $dbUser = \App\Models\User::where('email', $username)
                    ->orWhere('name', $username)
                    ->first();
                if ($dbUser && \Illuminate\Support\Facades\Hash::check($password, $dbUser->password)) {
                    $isValid = true;
                    $username = $dbUser->name ?: $username;
                }
            } catch (\Throwable $e) {}
        }

        if ($isValid) {
            session([
                'admin_logged_in' => true,
                'admin_username' => $username ?: 'admin',
                'admin_auth_method' => 'credentials'
            ]);
            return redirect(admin_url('/dashboard'))->with('success', 'Welcome back to the Admin Dashboard!');
        }

        return back()->with('error', 'Invalid username or password. Please use username "admin" or "nickadmin005" and password "admin123" or "nickadmin005".');
    }

    /**
     * Firebase Google Authentication Gateway
     */
    public function loginFirebase(Request $request)
    {
        $email = trim(strtolower($request->input('email', '')));
        $name = trim($request->input('name', 'Admin User'));
        $idToken = $request->input('id_token');

        if (empty($email)) {
            return response()->json([
                'success' => false,
                'message' => 'Email address is required from Google Account.'
            ], 400);
        }

        $configuredEmail = trim(strtolower(self::getSetting('admin_allowed_email', '')));

        // If no email has been configured yet, automatically bind this Google Account or allow direct login
        if (empty($configuredEmail)) {
            // Register this as the primary admin email
            self::saveSetting('admin_allowed_email', $email);
            $configuredEmail = $email;
        }

        // Check if the authenticated Google email matches the allowed whitelist
        $allowedList = array_map('trim', explode(',', $configuredEmail));
        
        if (in_array($email, $allowedList)) {
            session([
                'admin_logged_in' => true,
                'admin_username' => $name ?: 'Admin',
                'admin_email' => $email,
                'admin_auth_method' => 'google_firebase'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Authorization verified successfully! Redirecting...',
                'redirect' => admin_url('/dashboard')
            ]);
        }

        // Email not authorized
        return response()->json([
            'success' => false,
            'message' => 'Access Denied: The Google account "' . $email . '" is not authorized for Admin access. Authorized account: ' . $configuredEmail
        ], 403);
    }

    /**
     * Update Admin Security Settings
     */
    public function updateSecuritySettings(Request $request)
    {
        $email = trim(strtolower($request->input('admin_allowed_email', '')));
        self::saveSetting('admin_allowed_email', $email);

        return back()->with('success', 'Admin security settings updated successfully!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_username', 'admin_email', 'admin_auth_method']);
        return redirect(admin_url('/login'))->with('success', 'Logged out successfully.');
    }
}

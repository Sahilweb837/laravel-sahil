<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class OtpAuthController extends Controller
{
    /**
     * Auto-ensure users table has required LMS columns (phone, role, status, avatar, firebase_uid)
     */
    private function ensureUserColumnsExist()
    {
        try {
            if (Schema::hasTable('users')) {
                Schema::table('users', function (Blueprint $table) {
                    if (!Schema::hasColumn('users', 'phone')) {
                        $table->string('phone', 30)->nullable();
                    }
                    if (!Schema::hasColumn('users', 'firebase_uid')) {
                        $table->string('firebase_uid')->nullable();
                    }
                    if (!Schema::hasColumn('users', 'role')) {
                        $table->string('role', 30)->default('student');
                    }
                    if (!Schema::hasColumn('users', 'status')) {
                        $table->string('status', 30)->default('active');
                    }
                    if (!Schema::hasColumn('users', 'avatar')) {
                        $table->string('avatar')->nullable();
                    }
                });
            }
        } catch (\Throwable $e) {
            Log::warning("Could not auto-add columns to users table: " . $e->getMessage());
        }
    }

    /**
     * Show OTP & Registration Login View
     */
    public function showLogin()
    {
        $this->ensureUserColumnsExist();
        return view('auth.login');
    }

    /**
     * Verify OTP + Register Student Details (Protected against unverified bypass & password overwrite)
     */
    public function verifyOtp(Request $request)
    {
        $this->ensureUserColumnsExist();

        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|digits:6',
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:255',
            'password' => 'nullable|string|min:6|max:255',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        if (strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }

        if (strlen($phone) < 10) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid 10-digit mobile number.'
            ], 422);
        }

        try {
            $otpValid = false;
            $submittedOtp = trim((string) $request->input('otp'));
            if (Schema::hasTable('scholarship_otp_verifications')) {
                $otpRecord = \Illuminate\Support\Facades\DB::table('scholarship_otp_verifications')
                    ->where('phone', $phone)
                    ->where('otp_code', $submittedOtp)
                    ->where('expires_at', '>=', now())
                    ->orderByDesc('id')
                    ->first();
                if ($otpRecord) {
                    $otpValid = true;
                    \Illuminate\Support\Facades\DB::table('scholarship_otp_verifications')
                        ->where('id', $otpRecord->id)
                        ->update(['is_verified' => true, 'verified_at' => now()]);
                }
            }

            $sessionOtp = (string) session('otp_code_' . $phone, '');
            if (!$otpValid && $sessionOtp !== '' && hash_equals($sessionOtp, $submittedOtp)) {
                $otpValid = true;
                session()->forget('otp_code_' . $phone);
            }

            if (!$otpValid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired OTP code. Please request a valid verification code.'
                ], 422);
            }

            $email = $request->email ?: 'student_' . $phone . '@netcoder.in';
            $name = $request->name ?: 'Student ' . substr($phone, -4);
            $password = $request->password ? bcrypt($request->password) : bcrypt(\Illuminate\Support\Str::random(24));

            $user = User::where('email', strtolower($email))->first();
            if (!$user && Schema::hasColumn('users', 'phone')) {
                $user = User::where('phone', $phone)->first();
            }

            if (!$user) {
                $userData = [
                    'name' => $name,
                    'email' => strtolower($email),
                    'password' => $password,
                ];
                if (Schema::hasColumn('users', 'phone')) $userData['phone'] = $phone;
                if (Schema::hasColumn('users', 'role')) $userData['role'] = 'student';
                if (Schema::hasColumn('users', 'status')) $userData['status'] = 'active';
                if (Schema::hasColumn('users', 'avatar')) $userData['avatar'] = 'images/abhishek.png';

                $user = User::create($userData);
            } else {
                // Never allow student OTP login to take over admin/instructor accounts or reset passwords silently
                if ((method_exists($user, 'isAdmin') && $user->isAdmin()) || (method_exists($user, 'isInstructor') && $user->isInstructor())) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This account cannot sign in via student OTP verification.'
                    ], 403);
                }
                if ($request->filled('name')) {
                    $user->name = $request->name;
                    $user->save();
                }
            }

            // Create/Update profile
            if (Schema::hasTable('user_profiles')) {
                try {
                    UserProfile::firstOrCreate(
                        ['user_id' => $user->id],
                        ['is_complete' => 1, 'city' => $request->city ?: 'Dharamshala', 'qualification' => $request->qualification ?: 'IT Student']
                    );
                } catch (\Throwable $err) {}
            }

            $request->session()->regenerate();
            Auth::login($user, true);

            return response()->json([
                'success' => true,
                'message' => 'Registration & OTP login verified successfully!',
                'redirect' => url('/student/dashboard')
            ]);
        } catch (\Throwable $e) {
            Log::error("OTP Login Exception: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to process OTP verification right now.'
            ], 500);
        }
    }

    /**
     * Disabled dummy login endpoint (prevents unauthenticated role/admin impersonation).
     */
    public function dummyLogin(Request $request)
    {
        Log::warning('Blocked attempt to access disabled dummyLogin endpoint.', [
            'ip' => $request->ip(),
            'role' => $request->get('role'),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Quick demo login is disabled for security.'
            ], 403);
        }

        abort(403, 'Quick demo login has been disabled for security.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('info', 'Logged out successfully.');
    }
}

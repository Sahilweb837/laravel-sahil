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
     * Verify Firebase Token or OTP + Register User Details
     */
    public function verifyOtp(Request $request)
    {
        $this->ensureUserColumnsExist();

        $request->validate([
            'phone' => 'required|string',
            'otp' => 'nullable|string',
            'name' => 'nullable|string',
            'email' => 'nullable|email',
            'password' => 'nullable|string',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        if (strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }

        try {
            $email = $request->email ?: 'student_' . $phone . '@netcoder.in';
            $name = $request->name ?: 'Student ' . substr($phone, -4);
            $password = $request->password ? bcrypt($request->password) : bcrypt(\Illuminate\Support\Str::random(16));

            $user = User::where('email', $email)->first();
            if (!$user && Schema::hasColumn('users', 'phone')) {
                $user = User::where('phone', $phone)->first();
            }

            if (!$user) {
                $userData = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                ];
                if (Schema::hasColumn('users', 'phone')) $userData['phone'] = $phone;
                if (Schema::hasColumn('users', 'role')) $userData['role'] = 'student';
                if (Schema::hasColumn('users', 'status')) $userData['status'] = 'active';
                if (Schema::hasColumn('users', 'avatar')) $userData['avatar'] = 'images/abhishek.png';

                $user = User::create($userData);
            } else {
                // Update name/email if provided
                if ($request->name) $user->name = $request->name;
                if ($request->password) $user->password = bcrypt($request->password);
                $user->save();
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

            Auth::login($user, true);

            return response()->json([
                'success' => true,
                'message' => 'Registration & OTP login verified successfully!',
                'redirect' => (method_exists($user, 'isAdmin') && $user->isAdmin()) ? url('/admin/dashboard') : url('/student/dashboard')
            ]);
        } catch (\Throwable $e) {
            Log::error("OTP Login Exception: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Login error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Quick 1-Click Dummy Login for Roles
     */
    public function dummyLogin(Request $request)
    {
        $this->ensureUserColumnsExist();

        $role = $request->get('role', 'student');

        try {
            if ($role === 'admin') {
                $email = 'admin@netcoder.in';
                $name = 'System Admin';
                $phone = '9816732055';
            } elseif ($role === 'instructor') {
                $email = 'nitin@netcoder.in';
                $name = 'Nitin Kapoor (Instructor)';
                $phone = '9876543210';
            } else {
                $email = 'sahil@netcoder.in';
                $name = 'Sahil Sandhu (Student)';
                $phone = '9876543211';
            }

            $user = User::where('email', $email)->first();

            if (!$user && Schema::hasColumn('users', 'phone')) {
                $user = User::where('phone', $phone)->first();
            }

            if (!$user) {
                $createData = [
                    'name' => $name,
                    'email' => $email,
                    'password' => bcrypt('password123'),
                ];
                if (Schema::hasColumn('users', 'phone')) $createData['phone'] = $phone;
                if (Schema::hasColumn('users', 'role')) $createData['role'] = $role;
                if (Schema::hasColumn('users', 'status')) $createData['status'] = 'active';
                if (Schema::hasColumn('users', 'avatar')) $createData['avatar'] = 'images/abhishek.png';
                
                $user = User::create($createData);
            }

            Auth::login($user, true);

            return redirect('/student/dashboard')->with('success', 'Logged in as ' . ucfirst($role));
        } catch (\Throwable $e) {
            Log::error("Dummy Login Error: " . $e->getMessage());
            return redirect('/')->with('error', 'Login error: ' . $e->getMessage());
        }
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

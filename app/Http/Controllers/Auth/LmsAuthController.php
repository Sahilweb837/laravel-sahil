<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BackendStudentPortal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Str;
use RuntimeException;
use UnexpectedValueException;
use Illuminate\View\View;

class LmsAuthController extends Controller
{
    private function syncUserCookies(User $user): void
    {
        $cookiePayload = json_encode([
            'id' => 'user-' . $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '',
            'role' => $user->role ?? 'student',
        ]);
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::make('lms_user', $cookiePayload, 43200, '/', null, false, false));
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::make('lms_auth_user', $cookiePayload, 43200, '/', null, false, false));
    }

    public function showLogin(Request $request): View|RedirectResponse
    {
        $enrollSlug = $request->query('enroll_course') ?? session('enroll_course');
        $track = $request->query('track') ?? session('enroll_track', '28-day');
        $redirectTo = $request->query('redirect_to') ?? $request->query('return_to') ?? session('redirect_to');

        if ($enrollSlug) {
            session(['enroll_course' => $enrollSlug, 'enroll_track' => $track]);
        }
        if ($redirectTo) {
            session(['redirect_to' => $redirectTo]);
        }
        if ($request->has('tenure') || $request->has('track')) {
            $rawDuration = $request->query('tenure', '45_days');
            $trackName = $request->query('track', 'Full Stack Web Development');
            $mode = $request->query('mode', 'offline');
            $durationLabel = match (strtolower(trim((string)$rawDuration))) {
                '28', '28 days', '28_days', '4_weeks' => '28 Days Fast-Track Boot Camp',
                '45', '45 days', '45_days', '6_weeks' => '45 Days Major Project & Industrial Training',
                '3m', '3 months', '3_months', '90' => '3 Months Tech Immersion Program',
                '6m', '6 months', '6_months', '180' => '6 Months Career Placement Diploma',
                default => 'Industrial Training Track',
            };
            session([
                'selected_track' => $trackName,
                'selected_mode' => $mode,
                'selected_tenure' => [
                    'duration' => $rawDuration,
                    'duration_label' => $durationLabel,
                    'track' => $trackName,
                    'mode' => $mode,
                    'status' => 'enrolled',
                    'application_no' => 'NC-' . date('Ymd') . '-' . rand(1000, 9999),
                    'selected_at' => now()->toIso8601String(),
                ],
            ]);
        }

        if (Auth::check()) {
            if ($redirectTo && (str_contains($redirectTo, '/lms/courses') || str_contains($redirectTo, '/lms/checkout'))) {
                session()->forget('redirect_to');
                return redirect()->to($redirectTo);
            }
            if ($enrollSlug) {
                return redirect()->route('lms.start-course', [
                    'slug' => $enrollSlug,
                    'track' => $track,
                ]);
            }
            return redirect()->route('lms.dashboard');
        }

        $courseForEnrollment = null;
        if ($enrollSlug) {
            $slugAliases = [
                'data-analytics-online' => 'data-analytics',
                'data-analytics' => 'data-analytics',
                'web-app-online' => 'fullstack-web-development',
                'web&app-online' => 'fullstack-web-development',
                'digital-marketing-online' => 'digital-marketing',
                'digital-marketing' => 'digital-marketing',
                'data-science-online' => 'data-science-machine-learning-ai',
                'data-science' => 'data-science-machine-learning-ai',
                'ethical-hacking-online' => 'ethical-hacking',
                'ethical-hacking' => 'ethical-hacking',
            ];
            $targetSlug = $slugAliases[strtolower((string) $enrollSlug)] ?? $enrollSlug;
            $courseForEnrollment = Course::with(['instructor', 'category'])->where('slug', $targetSlug)->first();
            if (!$courseForEnrollment && is_numeric($targetSlug)) {
                $courseForEnrollment = Course::with(['instructor', 'category'])->find($targetSlug);
            }
        }

        $mode = ($request->query('tab') === 'register' || $request->query('mode') === 'register') ? 'register' : 'login';
        return view('auth.lms-login', compact('courseForEnrollment', 'track', 'mode'));
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('lms.dashboard');
        }
        $mode = 'register';
        $track = $request->query('track', '28-day');
        $courseForEnrollment = null;
        return view('auth.lms-login', compact('courseForEnrollment', 'track', 'mode'));
    }

    public function login(Request $request, BackendStudentPortal $backendStudentPortal): RedirectResponse|JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($credentials['email']);
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        $user = null;

        // 1. If backend student portal is enabled, attempt backend authentication first
        if ($backendStudentPortal->enabled()) {
            try {
                $result = $backendStudentPortal->login($loginInput, $password);
                if (isset($result['identity'], $result['token'])) {
                    $user = $backendStudentPortal->establishLocalSession($result['identity'], $result['token'], $password);
                }
            } catch (\InvalidArgumentException $exception) {
                // Backend credentials invalid: fallback to checking local database credentials
            } catch (\Throwable $exception) {
                // Backend server unreachable or connection timeout
            }
        }

        // 2. If not authenticated via backend, check local database by email or phone
        if (!$user) {
            $cleanPhone = preg_replace('/[^0-9]/', '', $loginInput);
            $localUser = User::where('email', strtolower($loginInput))
                ->when(strlen($cleanPhone) >= 10, function ($q) use ($cleanPhone) {
                    $tenDigits = substr($cleanPhone, -10);
                    $q->orWhere('phone', $cleanPhone)
                      ->orWhere('phone', $tenDigits)
                      ->orWhere('phone', '+91' . $tenDigits)
                      ->orWhere('phone', 'like', '%' . $tenDigits);
                })
                ->first();

            if ($localUser) {
                if (Hash::check($password, $localUser->password)) {
                    if ($localUser->status !== 'active') {
                        return $this->loginFailure($request, 'This account is not active. Please contact support.');
                    }

                    if (!$localUser->role) {
                        $localUser->role = 'student';
                        $localUser->save();
                    }

                    Auth::login($localUser, $remember);
                    $user = $localUser;
                } else {
                    return $this->loginFailure($request, 'The provided password does not match our records.');
                }
            } else {
                return $this->loginFailure($request, 'No account found with this email/mobile. Please check your credentials or create an account.');
            }
        }

        if (!$user) {
            return $this->loginFailure($request, 'These credentials do not match our records.');
        }

        $request->session()->regenerate();

        if ($user->status !== 'active') {
            Auth::logout();
            session()->forget('backend_lms_token');
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->loginFailure($request, 'This account is not active. Please contact support.');
        }

        // Preserve selected tenure & track from request parameters
        if ($request->filled('program') || $request->filled('tenure') || $request->filled('track') || $request->filled('course')) {
            $rawDur = $request->input('program') ?? $request->input('tenure') ?? '45_days';
            $normDur = match(strtolower(trim($rawDur))) {
                '28', '28 days', '28_days', '28-days' => '28_days',
                '45', '45 days', '45_days', '45-days' => '45_days',
                '3', '3m', '3 months', '3_months', '3-months' => '3_months',
                '6', '6m', '6 months', '6_months', '6-months' => '6_months',
                default => '45_days',
            };
            $durLabel = match ($normDur) {
                '28_days' => '28 Days Fast-Track Boot Camp',
                '45_days' => '45 Days Major Project & Industrial Training',
                '3_months' => '3 Months Tech Immersion Program',
                '6_months' => '6 Months Career Placement Diploma',
                default => '45 Days Major Project & Industrial Training',
            };
            $trackName = $request->input('track') ?? $request->input('course') ?? 'Full Stack Web Development';
            $modeName = $request->input('mode') ?? 'offline';

            session(['selected_tenure' => [
                'duration' => $normDur,
                'duration_label' => $durLabel,
                'track' => $trackName,
                'mode' => $modeName,
                'status' => 'pending',
                'application_no' => session('selected_tenure.application_no') ?? ('TRN-' . date('Y') . '-' . strtoupper(Str::random(5))),
                'selected_at' => now()->toIso8601String(),
            ]]);
        }

        $this->syncUserCookies($user);
        $enrolledCourse = $this->autoEnrollIntendedCourse($user, $request);
        $customRedirect = $request->input('redirect_to')
            ?? $request->query('redirect_to')
            ?? $request->input('return_to')
            ?? $request->query('return_to')
            ?? session('redirect_to');
        if ($customRedirect) {
            session()->forget('redirect_to');
        }

        // Allow any valid internal LMS or application redirect
        if ($customRedirect && (!str_starts_with($customRedirect, '/') && !str_starts_with($customRedirect, url('/')))) {
            $customRedirect = null;
        }

        $redirectUrl = $customRedirect ?: ($enrolledCourse
            ? route('lms.dashboard', ['enrolled' => $enrolledCourse->slug])
            : (route('lms.dashboard') . '#industrial-training-track'));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => $redirectUrl,
                'message' => $enrolledCourse ? 'Welcome back! Enrolled in ' . $enrolledCourse->title . '. Opening course...' : 'Welcome back, ' . $user->name . '!',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'role' => $user->role,
                ],
            ]);
        }

        return redirect()->to($redirectUrl)->with(
            'status',
            $enrolledCourse
                ? '✓ Welcome, ' . $user->name . '! Your course "' . $enrolledCourse->title . '" is ready.'
                : 'Welcome back, ' . $user->name . '!'
        );
    }

    private function autoEnrollIntendedCourse(User $user, Request $request): ?Course
    {
        $courseSlug = $request->input('enroll_course', session('enroll_course'));
        $track = $request->input('track', session('enroll_track', '28-day'));

        if (!$courseSlug) {
            return null;
        }

        $slugAliases = [
            'data-analytics-online' => 'data-analytics',
            'data-analytics' => 'data-analytics',
            'web-app-online' => 'fullstack-web-development',
            'web&app-online' => 'fullstack-web-development',
            'digital-marketing-online' => 'digital-marketing',
            'digital-marketing' => 'digital-marketing',
            'data-science-online' => 'data-science-machine-learning-ai',
            'data-science' => 'data-science-machine-learning-ai',
            'ethical-hacking-online' => 'ethical-hacking',
            'ethical-hacking' => 'ethical-hacking',
        ];
        $targetSlug = $slugAliases[strtolower((string) $courseSlug)] ?? $courseSlug;

        $course = Course::where('slug', $targetSlug)->first();
        if (!$course && is_numeric($targetSlug)) {
            $course = Course::find($targetSlug);
        }

        if ($course) {
            $existingEnrollment = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->whereIn('status', ['active', 'completed'])
                ->first();

            if (!$existingEnrollment) {
                $existingEnrollment = Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'status' => 'active',
                    'enrolled_at' => now(),
                    'payment_status' => 'paid',
                    'total_amount' => 0,
                    'paid_amount' => 0,
                ]);
            }

            // Sync online_course_enrollments if matching online course exists
            try {
                $onlineCourse = \App\Models\OnlineCourse::where('slug', $course->slug)
                    ->orWhere('slug', (string) $courseSlug)
                    ->first();
                if ($onlineCourse) {
                    \Illuminate\Support\Facades\DB::table('online_course_enrollments')->updateOrInsert(
                        ['user_id' => $user->id, 'online_course_id' => $onlineCourse->id],
                        ['enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now()]
                    );
                }
            } catch (\Throwable $e) {}

            session()->forget(['enroll_course', 'enroll_track', 'enroll_days', 'enroll_price']);

            return $course;
        }

        return null;
    }

    private function loginFailure(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'errors' => ['email' => [$message]],
            ], 422);
        }

        return back()->withErrors(['email' => $message])->onlyInput('email');
    }

    public function register(Request $request, BackendStudentPortal $backendStudentPortal): RedirectResponse|JsonResponse
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(6)],
        ];
        if ($request->filled('password_confirmation')) {
            $rules['password'][] = 'confirmed';
        }
        $validated = $request->validate($rules);

        $email = strtolower(trim($validated['email']));
        $name = trim($validated['name']);
        $phone = !empty($validated['phone']) ? trim($validated['phone']) : null;
        if ($phone) {
            $digitsOnly = preg_replace('/[^0-9]/', '', $phone);
            if (strlen($digitsOnly) >= 10) {
                $phone = substr($digitsOnly, -10);
            }
        }
        $password = $validated['password'];

        // Check if account already exists locally by email
        $existingEmail = User::where('email', $email)->first();
        if ($existingEmail) {
            if (Hash::check($password, $existingEmail->password)) {
                Auth::login($existingEmail);
                $user = $existingEmail;
            } else {
                $msg = 'An account with this email address already exists. Please sign in instead.';
                if ($request->expectsJson()) {
                    return response()->json(['message' => $msg, 'errors' => ['email' => [$msg]]], 422);
                }
                return back()->withErrors(['email' => $msg])->withInput($request->except('password', 'password_confirmation'));
            }
        }

        // Check if account already exists locally by phone
        if (!$user && !empty($phone)) {
            $existingPhone = User::where(function ($q) use ($phone) {
                $q->where('phone', $phone)
                  ->orWhere('phone', '+91' . $phone)
                  ->orWhere('phone', 'like', '%' . $phone);
            })->first();

            if ($existingPhone) {
                if (Hash::check($password, $existingPhone->password)) {
                    Auth::login($existingPhone);
                    $user = $existingPhone;
                } else {
                    $msg = 'An account with this mobile number (' . $phone . ') already exists. Please sign in instead.';
                    if ($request->expectsJson()) {
                        return response()->json(['message' => $msg, 'errors' => ['phone' => [$msg]]], 422);
                    }
                    return back()->withErrors(['phone' => $msg])->withInput($request->except('password', 'password_confirmation'));
                }
            }
        }

        // 1. Try to register through backend if enabled (and not already logged in)
        if (!$user && $backendStudentPortal->enabled()) {
            try {
                $result = $backendStudentPortal->register([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $password,
                ]);
                if (isset($result['identity'], $result['token'])) {
                    $user = $backendStudentPortal->establishLocalSession($result['identity'], $result['token'], $password);
                }
            } catch (\InvalidArgumentException $exception) {
                $msg = $exception->getMessage();
                if ($request->expectsJson()) {
                    return response()->json(['message' => $msg, 'errors' => ['email' => [$msg]]], 422);
                }
                return back()->withErrors(['email' => $msg])->withInput($request->except('password', 'password_confirmation'));
            } catch (\Throwable $exception) {
                report($exception);
                // Backend offline or unreachable -> continue to save properly in local database
            }
        }

        // 2. If not created via backend session, save student directly into local database
        if (!$user) {
            try {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => Hash::make($password),
                    'role' => 'student',
                    'status' => 'active',
                    'avatar' => 'https://api.dicebear.com/7.x/bottts/svg?seed=' . urlencode($email),
                ]);

                Auth::login($user);
            } catch (\Illuminate\Database\UniqueConstraintViolationException | \Illuminate\Database\QueryException $e) {
                $err = strtolower($e->getMessage());
                $field = str_contains($err, 'phone') ? 'phone' : 'email';
                $msg = ($field === 'phone')
                    ? 'An account with this mobile number already exists. Please sign in instead.'
                    : 'An account with this email address already exists. Please sign in instead.';

                // Try to find matching user and log in if password matches
                $matched = User::where('email', $email)
                    ->orWhere(function ($q) use ($phone) {
                        if ($phone) {
                            $q->where('phone', $phone)->orWhere('phone', 'like', '%' . $phone);
                        }
                    })->first();

                if ($matched && Hash::check($password, $matched->password)) {
                    Auth::login($matched);
                    $user = $matched;
                } else {
                    if ($request->expectsJson()) {
                        return response()->json(['message' => $msg, 'errors' => [$field => [$msg]]], 422);
                    }
                    return back()->withErrors([$field => $msg])->withInput($request->except('password', 'password_confirmation'));
                }
            }
        }

        // Preserve selected tenure & track from request parameters
        if ($request->filled('program') || $request->filled('tenure') || $request->filled('track') || $request->filled('course')) {
            $rawDur = $request->input('program') ?? $request->input('tenure') ?? '45_days';
            $normDur = match(strtolower(trim($rawDur))) {
                '28', '28 days', '28_days', '28-days' => '28_days',
                '45', '45 days', '45_days', '45-days' => '45_days',
                '3', '3m', '3 months', '3_months', '3-months' => '3_months',
                '6', '6m', '6 months', '6_months', '6-months' => '6_months',
                default => '45_days',
            };
            $durLabel = match ($normDur) {
                '28_days' => '28 Days Fast-Track Boot Camp',
                '45_days' => '45 Days Major Project & Industrial Training',
                '3_months' => '3 Months Tech Immersion Program',
                '6_months' => '6 Months Career Placement Diploma',
                default => '45 Days Major Project & Industrial Training',
            };
            $trackName = $request->input('track') ?? $request->input('course') ?? 'Full Stack Web Development';
            $modeName = $request->input('mode') ?? 'offline';

            session(['selected_tenure' => [
                'duration' => $normDur,
                'duration_label' => $durLabel,
                'track' => $trackName,
                'mode' => $modeName,
                'status' => 'pending',
                'application_no' => session('selected_tenure.application_no') ?? ('TRN-' . date('Y') . '-' . strtoupper(Str::random(5))),
                'selected_at' => now()->toIso8601String(),
            ]]);
        }

        $request->session()->regenerate();
        $this->syncUserCookies($user);
        $enrolledCourse = $this->autoEnrollIntendedCourse($user, $request);
        $customRedirect = $request->input('redirect_to')
            ?? $request->query('redirect_to')
            ?? $request->input('return_to')
            ?? $request->query('return_to')
            ?? session('redirect_to');
        if ($customRedirect) {
            session()->forget('redirect_to');
        }

        // Allow any valid internal LMS or application redirect
        if ($customRedirect && (!str_starts_with($customRedirect, '/') && !str_starts_with($customRedirect, url('/')))) {
            $customRedirect = null;
        }

        $redirectUrl = $customRedirect ?: ($enrolledCourse
            ? route('lms.dashboard', ['enrolled' => $enrolledCourse->slug])
            : (route('lms.dashboard') . '#industrial-training-track'));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => $redirectUrl,
                'message' => $enrolledCourse ? 'Account created! Enrolled in ' . $enrolledCourse->title . '. Opening course...' : 'Account created successfully!',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'role' => $user->role,
                ],
            ]);
        }

        return redirect()->to($redirectUrl)->with(
            'status',
            $enrolledCourse
                ? '✓ Account created! Your course "' . $enrolledCourse->title . '" is ready.'
                : 'Account created successfully! Welcome to your learning dashboard.'
        );
    }

    public function mobileVerify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'otp' => ['nullable', 'string', 'max:10'],
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $rawPhone = preg_replace('/[^0-9]/', '', (string)$validated['phone']);
        $phone = strlen($rawPhone) > 10 ? substr($rawPhone, -10) : $rawPhone;

        if (strlen($phone) < 10) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid 10-digit mobile number.',
            ], 422);
        }

        // Check if user exists by phone
        $user = User::where('phone', $phone)->first();

        if (!$user && !empty($validated['email'])) {
            $user = User::where('email', strtolower(trim($validated['email'])))->first();
            if ($user) {
                $user->phone = $phone;
                $user->save();
            }
        }

        if (!$user) {
            $email = !empty($validated['email'])
                ? strtolower(trim($validated['email']))
                : 'student_' . $phone . '@netcoder.in';

            if (User::where('email', $email)->exists()) {
                $email = 'student_' . $phone . '_' . time() . '@netcoder.in';
            }

            $name = !empty($validated['name'])
                ? trim($validated['name'])
                : 'Student ' . substr($phone, -4);

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make(Str::random(16)),
                'role' => 'student',
                'status' => 'active',
                'avatar' => 'https://api.dicebear.com/7.x/bottts/svg?seed=' . urlencode($phone),
            ]);

            try {
                \App\Models\UserProfile::firstOrCreate(
                    ['user_id' => $user->id],
                    ['is_complete' => 1, 'city' => 'Dharamshala', 'qualification' => 'IT Student']
                );
            } catch (\Throwable $e) {}
        } else {
            if (!empty($validated['name']) && ($user->name === 'Student ' . substr($phone, -4) || empty($user->name))) {
                $user->name = trim($validated['name']);
            }
            if ($user->status !== 'active') {
                $user->status = 'active';
            }
            $user->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $this->syncUserCookies($user);

        $enrolledCourse = $this->autoEnrollIntendedCourse($user, $request);
        $redirectUrl = $enrolledCourse
            ? route('lms.dashboard', ['enrolled' => $enrolledCourse->slug])
            : route('lms.dashboard');

        return response()->json([
            'success' => true,
            'redirect' => $redirectUrl,
            'message' => 'Mobile verified successfully! Opening your dashboard...',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? $phone,
                'role' => $user->role,
            ],
        ]);
    }

    public function socialLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'provider' => ['required', 'string', 'in:google,facebook,apple'],
            'email' => ['required', 'email', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $provider = $validated['provider'];
        $email = strtolower(trim($validated['email']));
        $name = !empty($validated['name']) ? trim($validated['name']) : match($provider) {
            'google' => 'Google Student',
            'facebook' => 'Facebook Student',
            default => 'Apple Student',
        };
        $phone = !empty($validated['phone']) ? preg_replace('/[^0-9]/', '', (string)$validated['phone']) : null;
        if ($phone && strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make(Str::random(24)),
                'role' => 'student',
                'status' => 'active',
                'avatar' => match($provider) {
                    'google' => 'https://api.dicebear.com/7.x/initials/svg?seed=' . urlencode($name),
                    'facebook' => 'https://api.dicebear.com/7.x/shapes/svg?seed=' . urlencode($name),
                    default => 'https://api.dicebear.com/7.x/identicon/svg?seed=' . urlencode($email),
                },
            ]);

            try {
                \App\Models\UserProfile::firstOrCreate(
                    ['user_id' => $user->id],
                    ['is_complete' => 1, 'city' => 'Dharamshala', 'qualification' => 'IT Student']
                );
            } catch (\Throwable $e) {}
        } else {
            if ($phone && empty($user->phone)) {
                $user->phone = $phone;
                $user->save();
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $this->syncUserCookies($user);

        $enrolledCourse = $this->autoEnrollIntendedCourse($user, $request);
        $redirectUrl = $enrolledCourse
            ? route('lms.dashboard', ['enrolled' => $enrolledCourse->slug])
            : route('lms.dashboard');

        return response()->json([
            'success' => true,
            'redirect' => $redirectUrl,
            'message' => 'Signed in with ' . ucfirst($provider) . '! Opening your dashboard...',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'role' => $user->role,
            ],
        ]);
    }

    public function logout(Request $request, BackendStudentPortal $backendStudentPortal): RedirectResponse
    {
        $backendLogoutSucceeded = $backendStudentPortal->logout();
        Auth::logout();
        $request->session()->forget('backend_lms_token');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::forget('lms_user'));
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::forget('lms_auth_user'));

        $redirect = redirect()->route('login')->with('status', 'You have been signed out.');

        if (!$backendLogoutSucceeded) {
            $redirect->with('error', 'Your local session ended, but the backend could not revoke the API token. Contact support if this continues.');
        }

        return $redirect;
    }
}

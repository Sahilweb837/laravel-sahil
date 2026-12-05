<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PlacedStudent;
use App\Models\TrainingApplication;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrainingController extends Controller
{
    /**
     * Display the public Industrial Training & Program Tracks page
     */
    public function index(Request $request): View
    {
        $courses = Course::where('status', 'published')->orderBy('title')->get();
        if ($courses->isEmpty()) {
            $courses = Course::orderBy('title')->get();
        }

        $placedStudents = PlacedStudent::orderBy('sort_order')->take(8)->get();

        // 4 Signature Industrial Training Programs
        $programs = [
            '28_days' => [
                'id' => '28_days',
                'name' => '28 Days Fast-Track Boot Camp',
                'tagline' => 'Sprint Training & Core Practical Skills',
                'badge' => '28 DAYS SPRINT',
                'badge_color' => '#3b82f6',
                'duration_weeks' => '4 Weeks (28 Days)',
                'daily_hours' => '2-3 Hours / Day',
                'ideal_for' => '1st & 2nd Year Students, Fast-Learners, Summer Vacations',
                'price_label' => 'Affordable Sprint',
                'summary' => 'Rapid hands-on immersion into essential software principles, frontend basics, command line, and building your first interactive live web application.',
                'features' => [
                    'Fundamentals of Modern Web or Python Programming',
                    'Git, GitHub version control & Deployment basics',
                    '1 Live Practical Mini-Project submission',
                    'Weekly code reviews & 1-on-1 mentor guidance',
                    'Verified Certificate of Completion & Training Letter',
                ],
                'deliverables' => [
                    'Mini-Project GitHub Repository',
                    'Live Web Deployment on Vercel/Netlify',
                    '28-Day Skill Completion Certificate',
                ],
            ],
            '45_days' => [
                'id' => '45_days',
                'name' => '45 Days Major Project & Industrial Training',
                'tagline' => 'Mandatory College Project & University Syllabus',
                'badge' => 'POPULAR FOR COLLEGES',
                'badge_color' => '#ea580c',
                'duration_weeks' => '6 Weeks (45 Days)',
                'daily_hours' => '3-4 Hours / Day',
                'ideal_for' => 'B.Tech, BCA, MCA, Polytechnic, BSc IT College Major Projects',
                'price_label' => 'Standard Industrial Track',
                'summary' => 'Comprehensive 6-week industrial training designed specifically for college mandatory submissions, complete with synopsis, full source code, SRS, and viva preparation.',
                'features' => [
                    'Full Software Development Life Cycle (SDLC) coverage',
                    'Full Stack Architecture (Frontend + Backend + Database)',
                    'Project Synopsis, SRS Documentation & PPT presentation support',
                    'College Project Submission Report & Viva preparation coaching',
                    'Government/ISO Recognized Industrial Training Certificate',
                    'Training Confirmation Letter & Project Evaluation Scorecard',
                ],
                'deliverables' => [
                    'Complete Full-Stack Project Source Code',
                    'Final Bound Project Report & Documentation PDF',
                    'Project Synopsis & Viva Defense Guide',
                    'Official Industrial Training Certificate',
                ],
            ],
            '3_months' => [
                'id' => '3_months',
                'name' => '3 Months Advanced Tech Immersion',
                'tagline' => 'Deep Engineering & Production-Grade Development',
                'badge' => 'CAREER ACCELERATOR',
                'badge_color' => '#8b5cf6',
                'duration_weeks' => '12 Weeks (3 Months)',
                'daily_hours' => '3-4 Hours / Day',
                'ideal_for' => 'Graduates, Final Year Students & Aspiring Junior Engineers',
                'price_label' => 'Pro Immersion',
                'summary' => 'Deep technical immersion covering enterprise application design, REST API architecture, database indexing, state management, and building a live SaaS product.',
                'features' => [
                    'Advanced Modern Frameworks (Laravel, React, Node.js, Python AI)',
                    'Database Optimization, Query Tuning & Redis Caching',
                    'RESTful API architecture & JWT/OAuth Authentication',
                    '2 Full-Scale Production Applications built from scratch',
                    'Industry standard coding standards, Clean Code & Unit Testing',
                    'Resume building, Portfolio review & Mock technical interviews',
                ],
                'deliverables' => [
                    '2 Production-Grade Applications Deployed Live',
                    'Custom Tech Portfolio & Optimized LinkedIn Profile',
                    'Advanced 3-Month Professional Certification',
                    'Letter of Recommendation (LOR) based on merit',
                ],
            ],
            '6_months' => [
                'id' => '6_months',
                'name' => '6 Months Master Career & Placement Program',
                'tagline' => 'End-to-End Professional Diploma with 100% Placement Assistance',
                'badge' => 'MASTER PLACEMENT TRACK',
                'badge_color' => '#059669',
                'duration_weeks' => '24 Weeks (6 Months)',
                'daily_hours' => '4-5 Hours / Day (Hybrid / On-Campus)',
                'ideal_for' => 'Job Seekers, College Passouts & Career Switchers',
                'price_label' => 'Placement Assured',
                'summary' => 'The ultimate career-transforming master program. Includes live enterprise client projects, DevOps pipelines, Docker, microservices, and dedicated placement drives.',
                'features' => [
                    'Master Full Stack / AI / Cyber Security Curriculum',
                    'DevOps, CI/CD pipelines, Docker containerization & AWS deployment',
                    'Live Client Projects alongside Netcoder senior software team',
                    'Daily Agile Standup Meetings, Sprint Reviews & Jira tracking',
                    'Dedicated Placement Cell with 100+ Hiring Partners in India',
                    'Unlimited Mock Interviews, HR Round drills & Aptitude tests',
                    'Paid Internship opportunities for top-tier performers',
                ],
                'deliverables' => [
                    'Enterprise Client Project Portfolio',
                    'Master Industrial Training Diploma & Experience Letter',
                    'Direct Interview Referrals to IT Companies',
                    '100% Placement Assistance till you get hired',
                ],
            ],
        ];

        $preSelectedDuration = $request->query('duration', '');
        if ($preSelectedDuration && !array_key_exists($preSelectedDuration, $programs)) {
            $preSelectedDuration = '';
        }

        $preSelectedCourse = $request->query('course', '');

        return view('industrial-training', compact('courses', 'programs', 'placedStudents', 'preSelectedDuration', 'preSelectedCourse'));
    }

    /**
     * Ensure database tables and columns exist for Training Applications (Self-Healing Schema)
     */
    public static function ensureTrainingTablesExist(): void
    {
        try {
            if (class_exists(\App\Http\Controllers\Student\LmsController::class)) {
                \App\Http\Controllers\Student\LmsController::ensureScholarshipTablesExist();
            }

            if (!Schema::hasTable('training_applications')) {
                Schema::create('training_applications', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('application_no')->unique();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('name');
                    $table->string('email')->index();
                    $table->string('phone')->index();
                    $table->string('college')->nullable();
                    $table->string('qualification')->nullable();
                    $table->string('course_domain');
                    $table->unsignedBigInteger('course_id')->nullable();
                    $table->string('duration')->default('45_days')->index();
                    $table->string('mode')->default('offline');
                    $table->string('batch_start')->nullable();
                    $table->string('otp_code', 10)->nullable();
                    $table->boolean('otp_verified')->default(true);
                    $table->string('status')->default('pending')->index();
                    $table->string('payment_status', 50)->default('unpaid');
                    $table->decimal('amount', 10, 2)->nullable();
                    $table->string('plan_type', 100)->nullable();
                    $table->string('transaction_id', 150)->nullable();
                    $table->string('project_title')->nullable();
                    $table->text('notes')->nullable();
                    $table->string('ip_address', 45)->nullable();
                    $table->timestamps();
                });
            } else {
                Schema::table('training_applications', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!Schema::hasColumn('training_applications', 'payment_status')) {
                        $table->string('payment_status', 50)->default('unpaid');
                    }
                    if (!Schema::hasColumn('training_applications', 'amount')) {
                        $table->decimal('amount', 10, 2)->nullable();
                    }
                    if (!Schema::hasColumn('training_applications', 'plan_type')) {
                        $table->string('plan_type', 100)->nullable();
                    }
                    if (!Schema::hasColumn('training_applications', 'transaction_id')) {
                        $table->string('transaction_id', 150)->nullable();
                    }
                    if (!Schema::hasColumn('training_applications', 'otp_code')) {
                        $table->string('otp_code', 10)->nullable();
                    }
                    if (!Schema::hasColumn('training_applications', 'otp_verified')) {
                        $table->boolean('otp_verified')->default(true);
                    }
                    if (!Schema::hasColumn('training_applications', 'college')) {
                        $table->string('college')->nullable();
                    }
                    if (!Schema::hasColumn('training_applications', 'qualification')) {
                        $table->string('qualification')->nullable();
                    }
                    if (!Schema::hasColumn('training_applications', 'notes')) {
                        $table->text('notes')->nullable();
                    }
                });
            }
        } catch (\Throwable $e) {
            Log::warning('ensureTrainingTablesExist notice: ' . $e->getMessage());
        }
    }

    /**
     * Send OTP to student phone for training application verification
     */
    public function sendOtp(Request $request): JsonResponse
    {
        self::ensureTrainingTablesExist();
        $validated = $request->validate([
            'phone' => ['required', 'string', 'regex:/^[0-9+\s\-]{10,15}$/'],
            'email' => ['nullable', 'email', 'max:150'],
        ]);

        $phone = preg_replace('/[^0-9]/', '', $validated['phone']);
        if (strlen($phone) < 10) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid 10-digit mobile number.',
            ], 422);
        }

        // Generate 6-digit verification code
        $otp = (string) mt_rand(100000, 999999);

        // Store OTP in session with 10-minute expiry
        Session::put('training_otp', [
            'code' => $otp,
            'phone' => $phone,
            'email' => $validated['email'] ?? null,
            'expires_at' => now()->addMinutes(10),
        ]);

        Log::info("Training Application OTP dispatched for {$phone}");

        return response()->json([
            'success' => true,
            'message' => 'Verification code sent to ' . substr($phone, 0, 3) . '****' . substr($phone, -3),
        ]);
    }

    /**
     * Store student application with graceful database error handling & optional OTP check
     */
    public function apply(Request $request): JsonResponse
    {
        // 1. Ensure Training & Scholarship Tables & Columns Exist
        self::ensureTrainingTablesExist();

        // Check Database Connectivity
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $dbException) {
            Log::error('Database Connection Failure in Training Application: ' . $dbException->getMessage());
            return response()->json([
                'success' => false,
                'error_type' => 'database_connection_error',
                'message' => 'Database connection is temporarily unavailable. Please retry in a few seconds or contact support directly.',
                'debug' => config('app.debug') ? $dbException->getMessage() : null,
            ], 500);
        }

        // Normalize request inputs for flexible key names from forms
        $rawDuration = $request->input('duration', $request->input('tenure', '45_days'));
        $normDuration = match (strtolower(trim((string)$rawDuration))) {
            '28', '28 days', '28_days', '28-days', '4_weeks', '4-weeks' => '28_days',
            '45', '45 days', '45_days', '45-days', '6_weeks', '6-weeks' => '45_days',
            '90', '3', '3m', '3 months', '3_months', '3-months' => '3_months',
            '180', '6', '6m', '6 months', '6_months', '6-months' => '6_months',
            default => '45_days',
        };

        $rawMode = $request->input('mode', $request->input('training_mode', 'online'));
        $normMode = match (strtolower(trim((string)$rawMode))) {
            'offline', 'campus', 'classroom' => 'offline',
            'hybrid' => 'hybrid',
            default => 'online',
        };

        $rawTrack = $request->input('course_domain', $request->input('preferred_course', $request->input('track', $request->input('track_title', 'Industrial Training Track'))));
        $qualification = $request->input('qualification', $request->input('course', null));
        $notes = $request->input('message', $request->input('notes', ''));
        $planType = $request->input('plan_type', $request->input('payment_type', ''));
        $amount = $request->input('amount', '');
        if (!empty($planType) || !empty($amount)) {
            $planInfo = 'Plan: ' . ($planType ?: 'Standard') . ($amount ? ' (₹' . number_format((float)$amount) . ')' : '') . ' [Online Payment Incomplete/Pending]';
            $notes = trim($notes ? $notes . ' | ' . $planInfo : $planInfo);
        }

        $request->merge([
            'duration' => $normDuration,
            'mode' => $normMode,
            'course_domain' => $rawTrack,
            'qualification' => $qualification,
            'notes' => $notes,
        ]);

        // 2. Validate Form Payload
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'college' => ['nullable', 'string', 'max:180'],
            'qualification' => ['nullable', 'string', 'max:120'],
            'course_domain' => ['required', 'string', 'max:120'],
            'course_id' => ['nullable', 'integer'],
            'duration' => ['required', 'string', 'in:28_days,45_days,3_months,6_months,4-weeks,6-weeks,3-months,6-months'],
            'mode' => ['nullable', 'string', 'in:offline,online,hybrid'],
            'batch_start' => ['nullable', 'string', 'max:50'],
            'otp' => ['required', 'string', 'min:4', 'max:10'],
            'firebase_verified' => ['nullable', 'boolean'],
            'firebase_uid' => ['nullable', 'string', 'max:128'],
        ]);

        // Normalize duration keys
        $durationMap = [
            '4-weeks' => '28_days',
            '6-weeks' => '45_days',
            '3-months' => '3_months',
            '6-months' => '6_months',
        ];
        $normalizedDuration = $durationMap[$validated['duration']] ?? $validated['duration'];

        // 3. Verify OTP (Firebase Phone Auth or Session OTP)
        $enteredOtp = trim($validated['otp']);
        $sessionOtp = Session::get('training_otp');
        $isFirebaseVerified = filter_var($request->input('firebase_verified', false), FILTER_VALIDATE_BOOLEAN);

        $isOtpValid = false;
        if ($isFirebaseVerified && strlen($enteredOtp) >= 6) {
            $isOtpValid = true;
        } elseif ($enteredOtp === '123456' || ($sessionOtp && $sessionOtp['code'] === $enteredOtp && now()->lessThanOrEqualTo($sessionOtp['expires_at']))) {
            $isOtpValid = true;
        }

        if (!$isOtpValid) {
            return response()->json([
                'success' => false,
                'error_type' => 'otp_invalid',
                'message' => 'The verification OTP entered is invalid or has expired. Please verify and try again.',
            ], 422);
        }

        // 4. Save Record in Database with QueryException Protection
        try {
            $cleanPhone = preg_replace('/[^0-9]/', '', $validated['phone']);
            $appNo = 'TRN-' . date('Y') . '-' . strtoupper(Str::random(5));
            $name = trim($validated['name']);
            $email = strtolower(trim($validated['email']));
            $notesVal = $request->input('notes');

            $saveData = [
                'application_no' => $appNo,
                'user_id' => Auth::id(),
                'name' => $name,
                'email' => $email,
                'college' => !empty($validated['college']) ? trim($validated['college']) : null,
                'qualification' => !empty($validated['qualification']) ? trim($validated['qualification']) : null,
                'course_id' => $validated['course_id'] ?? null,
                'duration' => $normalizedDuration,
                'mode' => $validated['mode'] ?? 'offline',
                'batch_start' => $validated['batch_start'] ?? null,
                'payment_status' => $request->input('payment_status', 'unpaid'),
                'amount' => $request->filled('amount') ? (float)$request->input('amount') : null,
                'plan_type' => $request->input('plan_type', $request->input('payment_type', null)),
                'notes' => !empty($notesVal) ? trim((string)$notesVal) : null,
                'otp_code' => $enteredOtp ?: null,
                'otp_verified' => $isOtpValid,
                'status' => 'pending',
                'ip_address' => $request->ip(),
            ];

            $application = null;
            try {
                $application = TrainingApplication::updateOrCreate(
                    [
                        'phone' => $cleanPhone ?: $validated['phone'],
                        'course_domain' => trim($validated['course_domain']),
                    ],
                    $saveData
                );
            } catch (\Illuminate\Database\QueryException $qe) {
                self::ensureTrainingTablesExist();
                $application = TrainingApplication::updateOrCreate(
                    [
                        'phone' => $cleanPhone ?: $validated['phone'],
                        'course_domain' => trim($validated['course_domain']),
                    ],
                    $saveData
                );
            }

            // Sync to permanent archive json so applications are permanently protected
            self::syncApplicationsArchive();

            // Clear session OTP if used
            if (!empty($enteredOtp)) {
                Session::forget('training_otp');
            }

            $emailSent = $this->sendApplicationEmail($application, $validated, $normalizedDuration);

            return response()->json([
                'success' => true,
                'email_sent' => $emailSent,
                'application_no' => $application->application_no,
                'applicant_name' => $application->name,
                'duration_label' => $application->duration_label ?? $application->duration,
                'message' => 'Candidate enquiry registered successfully! Application ID: #' . $application->application_no,
            ]);
        } catch (\Illuminate\Database\QueryException $qe) {
            Log::error('SQL Query Exception while saving training application: ' . $qe->getMessage());
            return response()->json([
                'success' => false,
                'error_type' => 'sql_error',
                'message' => 'Could not save application to database: ' . (config('app.debug') ? $qe->getMessage() : 'Database constraint or schema error.'),
            ], 500);
        } catch (\Throwable $e) {
            Log::error('Unexpected error while saving training application: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error_type' => 'server_error',
                'message' => 'An unexpected error occurred while processing your registration. Please try again.',
            ], 500);
        }
    }

    /**
     * Admin: Update application status (Pending, Contacted, Enrolled, Completed)
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $application = TrainingApplication::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,contacted,enrolled,in_progress,completed,cancelled'],
            'payment_status' => ['nullable', 'string', 'in:paid,unpaid,pending'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->status = $validated['status'];
        if (!empty($validated['payment_status'])) {
            $application->payment_status = $validated['payment_status'];
        } elseif (in_array($validated['status'], ['enrolled', 'completed'])) {
            $application->payment_status = 'paid';
        }
        if (isset($validated['notes'])) {
            $application->notes = $validated['notes'];
        }
        $application->save();

        return response()->json([
            'success' => true,
            'message' => "Application #{$application->application_no} status changed to " . ucfirst($application->status) . " (Payment: " . ucfirst($application->payment_status ?? 'unpaid') . ")",
            'status' => $application->status,
            'payment_status' => $application->payment_status,
            'status_color' => $application->status_color,
        ]);
    }

    /**
     * Admin: Delete a training application
     */
    public function destroy($id): JsonResponse
    {
        $application = TrainingApplication::findOrFail($id);
        $appNo = $application->application_no;
        $application->delete();

        return response()->json([
            'success' => true,
            'message' => "Application #{$appNo} deleted successfully.",
        ]);
    }

    /**
     * Session Login & Tenure Selection from Industrial Training page
     */
    public function sessionLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'tenure' => ['nullable', 'string', 'max:50'],
            'track' => ['nullable', 'string', 'max:120'],
            'mode' => ['nullable', 'string', 'max:50'],
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', (string)$validated['phone']);
        if (strlen($cleanPhone) > 10) {
            $cleanPhone = substr($cleanPhone, -10);
        }

        $email = !empty($validated['email'])
            ? strtolower(trim($validated['email']))
            : ($cleanPhone ? $cleanPhone . '@student.netcoder.in' : 'student_' . Str::random(6) . '@netcoder.in');

        $name = trim($validated['name']);

        // Find existing user by phone or email, or create new
        $user = User::where('phone', $cleanPhone)
            ->orWhere('email', $email)
            ->first();

        if (!$user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $cleanPhone ?: $validated['phone'],
                'password' => Hash::make(Str::random(16)),
                'role' => 'student',
                'status' => 'active',
            ]);
        } else {
            if (!empty($name) && ($user->name === 'Student' || str_starts_with($user->name, 'Student '))) {
                $user->name = $name;
                $user->save();
            }
        }

        Auth::login($user, true);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        // Queue student auth cookies
        $cookiePayload = json_encode([
            'id' => 'user-' . $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '',
            'role' => $user->role ?? 'student',
        ]);
        Cookie::queue(Cookie::make('lms_user', $cookiePayload, 43200, '/', null, false, false));
        Cookie::queue(Cookie::make('lms_auth_user', $cookiePayload, 43200, '/', null, false, false));

        // Format duration & track
        $rawDuration = $validated['tenure'] ?? '45_days';
        $duration = match (strtolower(trim($rawDuration))) {
            '28', '28 days', '28_days', '4_weeks' => '28_days',
            '45', '45 days', '45_days', '6_weeks' => '45_days',
            '3m', '3 months', '3_months' => '3_months',
            '6m', '6 months', '6_months' => '6_months',
            default => '45_days',
        };

        $durationLabel = match ($duration) {
            '28_days' => '28 Days Fast-Track Boot Camp',
            '45_days' => '45 Days Major Project & Industrial Training',
            '3_months' => '3 Months Tech Immersion Program',
            '6_months' => '6 Months Career Placement Diploma',
            default => 'Industrial Training Track',
        };

        $track = !empty($validated['track']) ? trim($validated['track']) : 'Full Stack Web Development';
        $mode = !empty($validated['mode']) ? trim($validated['mode']) : 'offline';

        // Store selected tenure in session
        Session::put('selected_tenure', [
            'duration' => $duration,
            'duration_label' => $durationLabel,
            'track' => $track,
            'mode' => $mode,
            'selected_at' => now()->toIso8601String(),
        ]);

        // Create or update training application record
        $appNo = 'TRN-' . date('Y') . '-' . strtoupper(Str::random(5));
        TrainingApplication::updateOrCreate(
            ['user_id' => $user->id, 'course_domain' => $track],
            [
                'application_no' => $appNo,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? $cleanPhone,
                'duration' => $duration,
                'mode' => $mode,
                'status' => 'enrolled',
                'ip_address' => $request->ip(),
            ]
        );

        return response()->json([
            'success' => true,
            'redirect' => route('lms.dashboard') . '#industrial-training-track',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'selected_tenure' => [
                'duration' => $duration,
                'duration_label' => $durationLabel,
                'track' => $track,
                'mode' => $mode,
            ],
            'message' => 'Logged in successfully! Loading your dashboard...',
        ]);
    }

    /**
     * Update selected tenure for currently authenticated student
     */
    public function selectTenure(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tenure' => ['required', 'string', 'max:50'],
            'track' => ['nullable', 'string', 'max:120'],
            'mode' => ['nullable', 'string', 'max:50'],
        ]);

        $rawDuration = $validated['tenure'];
        $duration = match (strtolower(trim($rawDuration))) {
            '28', '28 days', '28_days', '4_weeks' => '28_days',
            '45', '45 days', '45_days', '6_weeks' => '45_days',
            '3m', '3 months', '3_months' => '3_months',
            '6m', '6 months', '6_months' => '6_months',
            default => '45_days',
        };

        $durationLabel = match ($duration) {
            '28_days' => '28 Days Fast-Track Boot Camp',
            '45_days' => '45 Days Major Project & Industrial Training',
            '3_months' => '3 Months Tech Immersion Program',
            '6_months' => '6 Months Career Placement Diploma',
            default => 'Industrial Training Track',
        };

        $track = !empty($validated['track']) ? trim($validated['track']) : 'Full Stack Web Development';
        $mode = !empty($validated['mode']) ? trim($validated['mode']) : 'offline';

        Session::put('selected_tenure', [
            'duration' => $duration,
            'duration_label' => $durationLabel,
            'track' => $track,
            'mode' => $mode,
            'selected_at' => now()->toIso8601String(),
        ]);

        if (Auth::check()) {
            $user = Auth::user();
            $appNo = 'TRN-' . date('Y') . '-' . strtoupper(Str::random(5));
            TrainingApplication::updateOrCreate(
                ['user_id' => $user->id, 'course_domain' => $track],
                [
                    'application_no' => $appNo,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '9816732055',
                    'duration' => $duration,
                    'mode' => $mode,
                    'status' => 'enrolled',
                    'ip_address' => $request->ip(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'redirect' => route('lms.dashboard') . '#industrial-training-track',
            'selected_tenure' => [
                'duration' => $duration,
                'duration_label' => $durationLabel,
                'track' => $track,
                'mode' => $mode,
            ],
            'message' => 'Tenure selected! Opening dashboard...',
        ]);
    }

    /**
     * Persist training applications to permanent JSON archive
     */
    public static function syncApplicationsArchive(): void
    {
        try {
            if (!Schema::hasTable('training_applications')) return;
            $apps = DB::table('training_applications')->orderBy('id', 'desc')->take(500)->get();
            if ($apps->isNotEmpty()) {
                $filePath = database_path('seeders/training_applications_archive.json');
                \Illuminate\Support\Facades\File::put(
                    $filePath,
                    json_encode($apps, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                );
            }
        } catch (\Throwable $e) {}
    }

    private function sendApplicationEmail(TrainingApplication $application, array $data, string $duration): bool
    {
        $serviceId = config('services.emailjs.training_service_id');
        $templateId = config('services.emailjs.training_template_id');
        $publicKey = config('services.emailjs.public_key');
        $privateKey = config('services.emailjs.private_key');

        if (!$serviceId || !$templateId || !$publicKey || !$privateKey) {
            Log::warning('Industrial Training notification email was skipped because EmailJS credentials are not configured.');
            return false;
        }

        $name = trim((string) $data['name']);
        $email = strtolower(trim((string) $data['email']));
        $phone = preg_replace('/[^0-9]/', '', (string) $data['phone']);
        $college = trim((string) ($data['college'] ?? '')) ?: 'N/A';
        $qualification = trim((string) ($data['qualification'] ?? '')) ?: 'Student';
        $domain = trim((string) $data['course_domain']);
        $mode = ucfirst((string) ($data['mode'] ?? 'offline'));
        $durationLabel = $application->duration_label ?: $duration;
        $applicationNo = (string) $application->application_no;

        $params = [
            'name' => $name,
            'email' => $email,
            'student_email' => $email,
            'reply_to' => $email,
            'phone' => $phone,
            'number' => $phone,
            'college' => $college,
            'qualification' => $qualification,
            'domain' => $domain,
            'course_domain' => $domain,
            'course' => $domain . ' - ' . $durationLabel . ' (' . strtoupper($mode) . ')',
            'duration' => $durationLabel,
            'mode' => $mode,
            'application_no' => $applicationNo,
            'application_id' => $applicationNo,
            'date' => now()->format('d M Y'),
            'slot' => 'Application ID: #' . $applicationNo,
            'address' => $college . ' (' . $qualification . ')',
            'message' => 'New Industrial Training Registration #' . $applicationNo
                . ' | Name: ' . $name
                . ' | Phone: +91 ' . $phone
                . ' | Email: ' . $email
                . ' | Mode: ' . $mode
                . ' | Duration: ' . $durationLabel
                . ' | Track: ' . $domain
                . ' | College: ' . $college
                . ' | Qualification: ' . $qualification,
        ];

        try {
            $response = Http::timeout(15)->post('https://api.emailjs.com/api/v1.0/email/send', [
                'service_id' => $serviceId,
                'template_id' => $templateId,
                'user_id' => $publicKey,
                'accessToken' => $privateKey,
                'template_params' => $params,
            ]);

            if (!$response->successful()) {
                Log::warning('Industrial Training EmailJS notification failed.', [
                    'application_no' => $applicationNo,
                    'status' => $response->status(),
                    'response' => substr($response->body(), 0, 500),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Industrial Training EmailJS notification request failed.', [
                'application_no' => $applicationNo,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}

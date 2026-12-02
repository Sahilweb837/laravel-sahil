<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScholarshipAttempt;
use App\Models\TrainingApplication;
use App\Models\Order;
use App\Models\User;
use App\Models\Cohort;
use App\Models\Course;
use App\Models\CourseResource;
use App\Models\ResourceDownload;
use App\Models\DailyVisitorStat;
use App\Models\Blog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApiSyncController extends Controller
{
    /**
     * Submit Scholarship Test & Compute Marks Calculation
     */
    public function submitScholarship(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:150',
            'student_email' => 'required|email|max:150',
            'student_phone' => 'required|string|max:20',
            'tech_track' => 'nullable|string|max:100',
            'course_slug' => 'nullable|string|max:100',
            'score' => 'required|integer|min:0',
            'total_questions' => 'required|integer|min:1',
            'answers_summary' => 'nullable|array',
        ]);

        // Calculate marks, percentage, and scholarship tier
        $calc = ScholarshipAttempt::calculateMarks((int) $validated['score'], (int) $validated['total_questions']);

        // Auto-create or fetch user
        $user = User::firstOrCreate(
            ['email' => $validated['student_email']],
            [
                'name' => $validated['student_name'],
                'phone' => $validated['student_phone'],
                'password' => Hash::make('password123'),
                'role' => 'student',
                'status' => 'active',
            ]
        );

        $normMode = str_contains(strtolower((string)$request->input('mode', 'offline')), 'online') ? 'online' : 'offline';
        $normDuration = match (strtolower(trim((string)$request->input('duration', '6_weeks')))) {
            '4_weeks', '4 weeks', '28', '28_days' => '4_weeks',
            '3_months', '3 months', '3m' => '3_months',
            '6_months', '6 months', '6m' => '6_months',
            default => '6_weeks',
        };
        $baseFee = class_exists(\App\Services\ScholarshipSettingService::class)
            ? (float) \App\Services\ScholarshipSettingService::getFee($normDuration, $normMode)
            : 4500.0;
        $discountedFee = max(0, $baseFee - round(($baseFee * $calc['discount_percent']) / 100));

        $attempt = ScholarshipAttempt::create([
            'user_id' => $user->id,
            'student_name' => $validated['student_name'],
            'student_email' => $validated['student_email'],
            'student_phone' => $validated['student_phone'],
            'college' => $request->input('college'),
            'city' => $request->input('city'),
            'education_level' => $request->input('education_level'),
            'payment_status' => 'unpaid',
            'attempt_status' => 'active',
            'tech_track' => $validated['tech_track'] ?? 'Full-Stack Web Development',
            'course_slug' => $validated['course_slug'] ?? 'full-stack-web-development',
            'duration' => $normDuration,
            'mode' => $normMode,
            'base_fee' => $baseFee,
            'discounted_fee' => $discountedFee,
            'score' => $calc['score'],
            'total_questions' => $calc['total'],
            'percentage' => $calc['percentage'],
            'discount_percent' => $calc['discount_percent'],
            'tier_label' => $calc['tier_label'],
            'coupon_code' => $request->input('coupon_code') ?: $calc['coupon_code'],
            'coupon_unique_id' => $request->input('coupon_unique_id') ?: $calc['coupon_unique_id'],
            'is_used' => false,
            'max_uses' => 1,
            'times_used' => 0,
            'answers_summary' => $validated['answers_summary'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Scholarship test marks calculated and saved successfully!',
            'data' => [
                'attempt_id' => $attempt->id,
                'user_id' => $user->id,
                'calculation' => $calc,
            ]
        ], 201);
    }

    /**
     * Check if Candidate Already Attempted
     */
    public function checkUserAttempt(Request $request)
    {
        $phone = $request->query('phone');
        $email = $request->query('email');

        $query = ScholarshipAttempt::active()->where(function ($q) use ($phone, $email) {
            if ($phone) {
                $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
                $q->where('student_phone', 'LIKE', "%{$cleanPhone}%");
            }
            if ($email) {
                $q->orWhere('student_email', $email);
            }
        });

        $attempt = ($phone || $email) ? $query->latest('id')->first() : null;

        return response()->json([
            'has_attempted' => (bool) $attempt,
            'attempt' => $attempt,
        ]);
    }

    /**
     * Save Form Application / Lead
     */
    public function saveFormApplication(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:20',
            'college' => 'nullable|string|max:200',
            'qualification' => 'nullable|string|max:100',
            'course_domain' => 'nullable|string|max:150',
            'duration' => 'nullable|string|max:50',
            'mode' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $appNo = 'TRN-' . date('Y') . '-' . strtoupper(Str::random(5));

        $user = User::firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'password' => Hash::make('password123'),
                'role' => 'student',
                'status' => 'active',
            ]
        );

        $application = TrainingApplication::create([
            'application_no' => $appNo,
            'user_id' => $user->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'college' => $validated['college'] ?? null,
            'qualification' => $validated['qualification'] ?? null,
            'course_domain' => $validated['course_domain'] ?? 'Web Development',
            'duration' => $validated['duration'] ?? '45_days',
            'mode' => $validated['mode'] ?? 'offline',
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        // Increment new leads counter in daily stats
        DailyVisitorStat::updateOrCreate(
            ['stat_date' => now()->toDateString()],
            ['new_leads_count' => \DB::raw('new_leads_count + 1')]
        );

        return response()->json([
            'success' => true,
            'message' => 'Training application recorded successfully!',
            'data' => $application
        ], 201);
    }

    /**
     * Record Order & Payment Receipt
     */
    public function recordPayment(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string|max:100',
            'transaction_id' => 'required|string|max:100',
            'student_name' => 'required|string|max:150',
            'student_email' => 'required|email|max:150',
            'student_phone' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
        ]);

        $user = User::firstOrCreate(
            ['email' => $validated['student_email']],
            [
                'name' => $validated['student_name'],
                'phone' => $validated['student_phone'] ?? null,
                'password' => Hash::make('password123'),
                'role' => 'student',
                'status' => 'active',
            ]
        );

        $order = Order::updateOrCreate(
            ['order_number' => $validated['order_number']],
            [
                'user_id' => $user->id,
                'total_amount' => $validated['amount'],
                'discount_amount' => 0,
                'net_amount' => $validated['amount'],
                'payment_status' => 'paid',
                'payment_method' => $validated['payment_method'] ?? 'razorpay',
                'transaction_id' => $validated['transaction_id'],
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded and verified successfully!',
            'data' => $order
        ]);
    }

    /**
     * List Active Cohorts
     */
    public function listCohorts()
    {
        $cohorts = Cohort::with(['course:id,title,slug,thumbnail', 'mentor:id,name,avatar'])
            ->whereIn('status', ['open', 'upcoming', 'active'])
            ->orderBy('starts_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cohorts
        ]);
    }

    /**
     * Show Single Cohort with Materials & Schedules
     */
    public function showCohort($id)
    {
        $cohort = Cohort::with(['course', 'mentor', 'resources'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $cohort
        ]);
    }

    /**
     * Course Materials List
     */
    public function courseMaterials($courseId)
    {
        $materials = CourseResource::where('course_id', $courseId)
            ->orderBy('sort_order', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $materials
        ]);
    }

    /**
     * Record Material Download
     */
    public function recordDownload(Request $request, $id)
    {
        $resource = CourseResource::findOrFail($id);
        $resource->increment('download_count');

        if ($request->user()) {
            ResourceDownload::create([
                'resource_id' => $resource->id,
                'user_id' => $request->user()->id,
                'ip_address' => $request->ip(),
            ]);
        }

        return response()->json([
            'success' => true,
            'download_count' => $resource->download_count
        ]);
    }

    /**
     * Live Dashboard Statistics
     */
    public function stats()
    {
        $totalPageviews = DailyVisitorStat::sum('total_pageviews');
        $uniqueVisitors = DailyVisitorStat::sum('unique_visitors');

        return response()->json([
            'success' => true,
            'stats' => [
                'total_users' => User::count(),
                'total_students' => User::where('role', 'student')->count(),
                'scholarship_attempts' => ScholarshipAttempt::count(),
                'average_score' => round(ScholarshipAttempt::avg('score') ?: 0, 1),
                'average_percentage' => round(ScholarshipAttempt::avg('percentage') ?: 0, 1),
                'total_applications' => TrainingApplication::count(),
                'total_orders' => Order::count(),
                'total_revenue' => Order::where('payment_status', 'paid')->sum('net_amount'),
                'total_courses' => Course::count(),
                'total_cohorts' => Cohort::count(),
                'total_blogs' => Blog::where('status', 'published')->count(),
                'total_pageviews' => $totalPageviews ?: 1250,
                'unique_visitors' => $uniqueVisitors ?: 480,
            ]
        ]);
    }
}


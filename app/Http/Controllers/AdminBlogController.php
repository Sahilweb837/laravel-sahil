<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogSection;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Tag;
use App\Services\BlogBackupService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class AdminBlogController extends Controller
{
    private function blogHasPublishedAtColumn(): bool
    {
        return Schema::hasColumn('blogs', 'published_at');
    }

    /**
     * Path for storing local admin settings (e.g. OpenAI API Key)
     */
    private function getSettingsPath()
    {
        return storage_path('app/admin_settings.json');
    }

    /**
     * Retrieve a setting value
     */
    private function getSetting($key, $default = null)
    {
        try {
            $path = $this->getSettingsPath();
            if (File::exists($path)) {
                $data = json_decode(File::get($path), true);
                return $data[$key] ?? $default;
            }
        } catch (\Throwable $e) {}
        return env(strtoupper($key), $default);
    }

    /**
     * Store a setting value
     */
    private function saveSetting($key, $value)
    {
        try {
            $path = $this->getSettingsPath();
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

    public function index(Request $request)
    {
        // Ensure blogs and feedback auto-recover if database is ever empty
        \App\Services\BlogArchiveService::autoRecoverIfEmpty();
        \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();

        // Run automated daily backup check
        BlogBackupService::ensureDailyBackup();

        // Safe defaults for compact() view variables
        $feedbackJsonData = [];
        $feedbackRatings  = [];
        $feedbackCourses  = [];
        $scholarshipSettings = class_exists(\App\Services\ScholarshipSettingService::class)
            ? \App\Services\ScholarshipSettingService::getDefaultSettings()
            : [];
        $scholarshipQuestionStats = ['total' => 0, 'tracks' => []];

        $edit_blog = null;
        try {
            if ($request->has('edit_id')) {
                $edit_blog = Blog::with('sections')->find($request->edit_id);
            }
        } catch (\Throwable $e) {
            $edit_blog = null;
        }

        try {
            // Real-Time DB Analytics for Blogs (published only)
            $totalBlogs    = Blog::where('status', 'published')->count();
            $totalSections = BlogSection::count();
            $totalViews    = Blog::where('status', 'published')->sum('views') ?: 0;
            $uniqueAuthors = Blog::where('status', 'published')->distinct('author')->count('author');
            
            // Top viewed blogs in DB (published only)
            $topBlogs = Blog::where('status', 'published')->orderBy('views', 'desc')->limit(6)->get();

            $tagsSet = [];
            $blogsWithTags = Blog::where('status', 'published')->select('tags')->get();
            foreach ($blogsWithTags as $b) {
                if ($b->tags) {
                    foreach (explode(',', $b->tags) as $t) {
                        $trimmed = trim($t);
                        if ($trimmed) {
                            $tagsSet[$trimmed] = true;
                        }
                    }
                }
            }
            $totalTags = count($tagsSet);

            // The admin must be able to manage both published articles and drafts.
            $blogs = Blog::orderBy('id', 'desc')->get();

            // Categories list
            $categoriesList = Schema::hasTable('categories') ? Category::all() : collect();

            // All Courses list for Admin Course Manager
            $courses = Schema::hasTable('courses') ? Course::orderBy('id', 'desc')->get() : collect();
            $courseCategories = Schema::hasTable('course_categories') ? CourseCategory::all() : collect();

            // LMS & DB Control Stats
            $dbStats = [
                'users'                     => Schema::hasTable('users')                     ? DB::table('users')->count()                     : 0,
                'courses'                   => Schema::hasTable('courses')                   ? DB::table('courses')->count()                   : 0,
                'enrollments'               => Schema::hasTable('enrollments')               ? DB::table('enrollments')->count()               : 0,
                'scholarship_test_attempts' => Schema::hasTable('scholarship_test_attempts') ? DB::table('scholarship_test_attempts')->count() : 0,
                'scholarship_questions'     => Schema::hasTable('scholarship_questions')     ? DB::table('scholarship_questions')->count()     : 0,
                'training_applications'     => Schema::hasTable('training_applications')     ? DB::table('training_applications')->count()     : 0,
                'orders'                    => Schema::hasTable('orders')                    ? DB::table('orders')->count()                    : 0,
                'payments'                  => Schema::hasTable('payments')                  ? DB::table('payments')->count()                  : 0,
                'certificates'              => Schema::hasTable('certificates')              ? DB::table('certificates')->count()              : 0,
                'php_version'               => PHP_VERSION,
                'db_name'                   => DB::connection()->getDatabaseName(),
            ];

            // OpenAI API Key Status
            $hasOpenAiKey = !empty($this->getSetting('openai_api_key')) || !empty(env('OPENAI_API_KEY'));

            // Backups List
            $backups = BlogBackupService::listBackups();

            // ── Feedback data for inline dashboard tab ──────────────────────
            \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();

            $feedbackQuery = Schema::hasTable('seminar_feedback')
                ? \App\Models\Feedback::query()
                : null;

            $fbCourseList = collect();

            if ($feedbackQuery) {
                try {
                    $fbCourseList = \App\Models\Feedback::select('course')->distinct()->pluck('course')->filter();
                } catch (\Throwable $e) {}

                // Search query: name, email, phone, course, semester, suggestions, heard_about
                if ($request->filled('fb_search')) {
                    $s = trim($request->fb_search);
                    $feedbackQuery->where(function ($q) use ($s) {
                        $q->where('student_name', 'like', "%{$s}%")
                          ->orWhere('email', 'like', "%{$s}%")
                          ->orWhere('contact_number', 'like', "%{$s}%")
                          ->orWhere('course', 'like', "%{$s}%")
                          ->orWhere('semester', 'like', "%{$s}%")
                          ->orWhere('suggestions', 'like', "%{$s}%")
                          ->orWhere('heard_about', 'like', "%{$s}%");
                    });
                }

                // Filter: overall assessment
                if ($request->filled('fb_assessment')) {
                    $feedbackQuery->where('overall_assessment', $request->fb_assessment);
                }

                // Filter: course
                if ($request->filled('fb_course')) {
                    $feedbackQuery->where('course', $request->fb_course);
                }

                // Filter: status
                if ($request->filled('fb_status')) {
                    $feedbackQuery->where('status', $request->fb_status);
                }

                // Filter: seminar length
                if ($request->filled('fb_length')) {
                    $feedbackQuery->where('seminar_length', $request->fb_length);
                }

                // Filter: recommendation
                if ($request->filled('fb_recommend')) {
                    $feedbackQuery->where('recommend', $request->fb_recommend);
                }

                // Filter: date range
                if ($request->filled('fb_date_from')) {
                    $feedbackQuery->whereDate('created_at', '>=', $request->fb_date_from);
                }
                if ($request->filled('fb_date_to')) {
                    $feedbackQuery->whereDate('created_at', '<=', $request->fb_date_to);
                }

                // Sorting ("resort all queries")
                $sort = $request->get('fb_sort', 'newest');
                match ($sort) {
                    'oldest'      => $feedbackQuery->orderBy('created_at', 'asc'),
                    'name_asc'    => $feedbackQuery->orderBy('student_name', 'asc'),
                    'name_desc'   => $feedbackQuery->orderBy('student_name', 'desc'),
                    'course_asc'  => $feedbackQuery->orderBy('course', 'asc'),
                    'rating_desc' => $feedbackQuery->orderByRaw("FIELD(overall_assessment, 'Very Satisfied', 'Satisfied', 'Excellent', 'Good', 'Neutral', 'Average', 'Dissatisfied', 'Poor', 'Very Dissatisfied') ASC"),
                    default       => $feedbackQuery->orderBy('created_at', 'desc'),
                };

                // Export feedback CSV
                if ($request->get('fb_export') === 'csv') {
                    $allFb = $feedbackQuery->get();
                    $filename = 'seminar_feedback_' . date('Y-m-d') . '.csv';
                    $headers  = [
                        'Content-Type'        => 'text/csv',
                        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                    ];
                    return response()->stream(function () use ($allFb) {
                        $fh = fopen('php://output', 'w');
                        fputcsv($fh, ['ID','Name','Contact','Email','Course','Semester','Heard About','Overall Assessment','Seminar Length','Recommend','Team Experience','Session Interest','Suggestions','Interested Courses','Status','Submitted At']);
                        foreach ($allFb as $fb) {
                            $interestedCourses = is_array($fb->interested_courses) ? $fb->interested_courses : json_decode($fb->interested_courses ?? '[]', true);
                            fputcsv($fh, [
                                $fb->id,
                                $fb->student_name,
                                $fb->contact_number,
                                $fb->email ?? '',
                                $fb->course,
                                $fb->semester,
                                $fb->heard_about,
                                $fb->overall_assessment,
                                $fb->seminar_length,
                                $fb->recommend,
                                $fb->team_experience,
                                $fb->session_interest,
                                $fb->suggestions,
                                implode(' | ', $interestedCourses ?? []),
                                $fb->status ?? 'published',
                                $fb->created_at ? $fb->created_at->format('Y-m-d H:i:s') : ''
                            ]);
                        }
                        fclose($fh);
                    }, 200, $headers);
                }

                $feedbacks        = $feedbackQuery->paginate(15)->withQueryString();
                $totalFeedbacks   = \App\Models\Feedback::count();
                $satisfiedCount   = \App\Models\Feedback::whereIn('overall_assessment', ['Very Satisfied','Satisfied','Excellent','Good'])->count();
                $dissatisfiedCount = \App\Models\Feedback::whereIn('overall_assessment', ['Dissatisfied','Very Dissatisfied','Poor'])->count();

                // Prepare feedback JSON data for modal
                $ratingClassMap = [
                    'Very Satisfied'    => 'rb-vs',
                    'Satisfied'         => 'rb-s',
                    'Neutral'           => 'rb-n',
                    'Dissatisfied'      => 'rb-d',
                    'Very Dissatisfied' => 'rb-vd',
                    'Excellent'         => 'rb-e',
                    'Good'              => 'rb-g',
                    'Average'           => 'rb-a',
                    'Poor'              => 'rb-p',
                    'Very Poor'         => 'rb-p',
                ];
                $ratingIconMap = [
                    'Very Satisfied'    => 'fa-face-grin-stars',
                    'Satisfied'         => 'fa-face-smile',
                    'Neutral'           => 'fa-face-meh',
                    'Dissatisfied'      => 'fa-face-frown',
                    'Very Dissatisfied' => 'fa-face-angry',
                    'Excellent'         => 'fa-trophy',
                    'Good'              => 'fa-star',
                    'Average'           => 'fa-star-half-stroke',
                    'Poor'              => 'fa-thumbs-down',
                    'Very Poor'         => 'fa-thumbs-down',
                ];

                $feedbackJsonData = [];
                $feedbackRatings = [];
                $feedbackCourses = [];
                foreach ($feedbacks as $fb) {
                    $interestedCourses = is_array($fb->interested_courses) ? $fb->interested_courses : json_decode($fb->interested_courses ?? '[]', true);
                    $feedbackJsonData[$fb->id] = json_encode([
                        'student_name'       => $fb->student_name,
                        'contact_number'     => $fb->contact_number,
                        'email'              => $fb->email,
                        'course'             => $fb->course,
                        'semester'           => $fb->semester,
                        'heard_about'        => $fb->heard_about,
                        'overall_assessment' => $fb->overall_assessment,
                        'seminar_length'     => $fb->seminar_length,
                        'recommend'          => $fb->recommend,
                        'team_experience'    => $fb->team_experience,
                        'session_interest'   => $fb->session_interest,
                        'suggestions'        => $fb->suggestions,
                        'interested_courses' => $interestedCourses,
                        'submitted_at'       => $fb->created_at ? $fb->created_at->format('d M Y, h:i A') : '—',
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    $feedbackRatings[$fb->id] = [
                        'class' => $ratingClassMap[$fb->overall_assessment] ?? 'rb-n',
                        'icon'  => $ratingIconMap[$fb->overall_assessment] ?? 'fa-circle-dot',
                    ];
                    $feedbackCourses[$fb->id] = $interestedCourses;
                }

                // Add computed properties to each feedback for Blade
                $feedbacks->getCollection()->transform(function ($fb) use ($feedbackRatings, $feedbackCourses) {
                    $fb->rating_class = $feedbackRatings[$fb->id]['class'] ?? 'rb-n';
                    $fb->rating_icon = $feedbackRatings[$fb->id]['icon'] ?? 'fa-circle-dot';
                    $fb->interested_courses_array = $feedbackCourses[$fb->id] ?? [];
                    $fb->has_interested_courses = !empty($feedbackCourses[$fb->id] ?? []);
                    return $fb;
                });
            } else {
                $feedbacks         = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15, 1);
                $totalFeedbacks    = 0;
                $satisfiedCount    = 0;
                $dissatisfiedCount = 0;
            }

        } catch (\Throwable $e) {
            $totalBlogs    = 0;
            $totalSections = 0;
            $totalViews    = 0;
            $uniqueAuthors = 0;
            $totalTags     = 0;
            $topBlogs      = collect();
            $blogs         = collect();
            $categoriesList   = collect();
            $courses          = collect();
            $courseCategories = collect();
            $hasOpenAiKey  = false;
            $backups       = [];
            $feedbacks         = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15, 1);
            $totalFeedbacks    = 0;
            $satisfiedCount    = 0;
            $dissatisfiedCount = 0;
            $fbCourseList      = collect();
            $feedbackJsonData  = [];
            $feedbackRatings   = [];
            $feedbackCourses   = [];
            $dbStats = [
                'users' => 0, 'courses' => 0, 'enrollments' => 0,
                'scholarship_test_attempts' => 0, 'scholarship_questions' => 0, 'training_applications' => 0,
                'orders' => 0, 'payments' => 0, 'certificates' => 0,
                'php_version' => PHP_VERSION, 'db_name' => 'MySQL/SQLite'
            ];
        }

        // Scholarship & Training Applications Data
        $trainingApplications    = collect();
        $scholarshipAttempts     = collect();
        $totalTrainingApplicants = 0;
        $totalScholarshipAttempts= 0;
        $totalEnrolledOrPaid     = 0;
        $totalPaymentsCount      = 0;
        $totalPaymentsAmount     = 0;
        $ordersList              = collect();
        if (!isset($scholarshipSettings) || empty($scholarshipSettings)) {
            $scholarshipSettings = class_exists(\App\Services\ScholarshipSettingService::class)
                ? \App\Services\ScholarshipSettingService::getDefaultSettings()
                : [];
        }
        if (!isset($scholarshipQuestionStats) || empty($scholarshipQuestionStats)) {
            $scholarshipQuestionStats = ['total' => 0, 'tracks' => []];
        }

        try {
            if (Schema::hasTable('training_applications')) {
                $trainingApplications = \App\Models\TrainingApplication::orderBy('id', 'desc')->get();
                $totalTrainingApplicants = $trainingApplications->count();
                $totalEnrolledOrPaid = $trainingApplications->whereIn('status', ['enrolled', 'completed'])->count();
            }
        } catch (\Throwable $e) {}

        $allScholarshipTableRows = collect();
        try {
            if (Schema::hasTable('scholarship_test_attempts')) {
                $scholarshipAttempts = \App\Models\ScholarshipTestAttempt::active()->orderBy('id', 'desc')->get();
                $totalScholarshipAttempts = $scholarshipAttempts->count();
                $allScholarshipTableRows = \App\Models\ScholarshipTestAttempt::orderBy('id', 'desc')->get();
            }
        } catch (\Throwable $e) {}

        try {
            if (Schema::hasTable('orders')) {
                $totalPaymentsCount = DB::table('orders')->count();
                $rawOrders = DB::table('orders')->orderBy('id', 'desc')->take(50)->get();
                $amountCol = Schema::hasColumn('orders', 'net_amount') ? 'net_amount'
                    : (Schema::hasColumn('orders', 'total_amount') ? 'total_amount'
                    : (Schema::hasColumn('orders', 'amount') ? 'amount' : null));
                $statusCol = Schema::hasColumn('orders', 'payment_status') ? 'payment_status'
                    : (Schema::hasColumn('orders', 'status') ? 'status' : null);

                if ($amountCol) {
                    $q = DB::table('orders');
                    if ($statusCol) {
                        $q->whereIn($statusCol, ['paid', 'completed', 'success']);
                    }
                    $totalPaymentsAmount = (float) ($q->sum($amountCol) ?: (DB::table('orders')->sum($amountCol) ?: 0));
                }

                // Map payments, users, and training applications to populate rich order fields
                $orderIds = $rawOrders->pluck('id')->toArray();
                $paymentsByOrder = Schema::hasTable('payments')
                    ? DB::table('payments')->whereIn('order_id', $orderIds)->get()->keyBy('order_id')
                    : collect();
                $userIds = $rawOrders->pluck('user_id')->filter()->unique()->toArray();
                $usersById = Schema::hasTable('users') && !empty($userIds)
                    ? DB::table('users')->whereIn('id', $userIds)->get()->keyBy('id')
                    : collect();
                $trainingByEmail = Schema::hasTable('training_applications')
                    ? DB::table('training_applications')->latest('id')->get()->keyBy('email')
                    : collect();
                $trainingByPhone = Schema::hasTable('training_applications')
                    ? DB::table('training_applications')->latest('id')->get()->keyBy('phone')
                    : collect();
                $scholarByEmail = Schema::hasTable('scholarship_test_attempts')
                    ? DB::table('scholarship_test_attempts')->latest('id')->get()->keyBy('student_email')
                    : collect();

                $ordersList = $rawOrders->map(function ($ord) use ($paymentsByOrder, $usersById, $trainingByEmail, $trainingByPhone, $scholarByEmail) {
                    $pay = $paymentsByOrder->get($ord->id);
                    $payload = [];
                    if ($pay && !empty($pay->payload)) {
                        $payload = is_array($pay->payload) ? $pay->payload : json_decode($pay->payload, true);
                    }

                    $customer = $payload['customer'] ?? [];
                    $name = $customer['full_name'] ?? null;
                    $email = $customer['email'] ?? null;
                    $phone = $customer['phone'] ?? null;

                    if (!$name && isset($usersById[$ord->user_id])) {
                        $name = $usersById[$ord->user_id]->name;
                        $email = $email ?: $usersById[$ord->user_id]->email;
                    }

                    $app = ($email && isset($trainingByEmail[$email])) ? $trainingByEmail[$email]
                         : (($phone && isset($trainingByPhone[$phone])) ? $trainingByPhone[$phone] : null);

                    if (!$name && $app) {
                        $name = $app->name;
                        $email = $email ?: $app->email;
                        $phone = $phone ?: $app->phone;
                    }

                    $scholar = ($email && isset($scholarByEmail[$email])) ? $scholarByEmail[$email] : null;

                    $courseTitle = $app ? ($app->course_domain . ' (' . ($app->duration ?? '45 Days') . ')')
                                 : ($scholar ? ($scholar->tech_track . ' (Scholarship)')
                                 : 'Industrial Training & Internship');

                    $ord->user_name = $name ?: 'Enrolled Candidate';
                    $ord->user_email = $email ?: '—';
                    $ord->user_phone = $phone ?: '—';
                    $ord->course_title = ucwords(str_replace(['-', '_'], ' ', $courseTitle));
                    $ord->amount = (float) ($ord->net_amount ?? ($ord->total_amount ?? ($ord->amount ?? 0)));
                    $ord->status = $ord->payment_status ?? ($pay?->status ?? 'pending');
                    $ord->gateway = $pay?->payment_gateway ?? 'razorpay';
                    $ord->gateway_txn = $pay?->transaction_reference ?? ($ord->transaction_id ?? '—');
                    $ord->payment_method = $ord->payment_method ?? 'UPI / Card';

                    return $ord;
                });
            } elseif (Schema::hasTable('payments')) {
                $totalPaymentsCount = DB::table('payments')->count();
                $amountCol = Schema::hasColumn('payments', 'amount') ? 'amount' : (Schema::hasColumn('payments', 'total_amount') ? 'total_amount' : null);
                if ($amountCol) {
                    $totalPaymentsAmount = (float) (DB::table('payments')->sum($amountCol) ?: 0);
                }
            }
        } catch (\Throwable $e) {}

        try {
            if (class_exists(\App\Services\ScholarshipSettingService::class)) {
                $scholarshipSettings = \App\Services\ScholarshipSettingService::getSettings();
                $scholarshipQuestionStats = \App\Services\ScholarshipSettingService::getQuestionStats();
            }
        } catch (\Throwable $e) {}

        $allScholarshipQuestions = collect();
        try {
            if (Schema::hasTable('scholarship_questions')) {
                $allScholarshipQuestions = \App\Models\ScholarshipQuestion::orderBy('id', 'asc')->get();
            }
        } catch (\Throwable $e) {}

        return view('admin.dashboard', compact(
            'blogs', 'edit_blog', 'totalBlogs', 'totalSections', 'totalViews', 'topBlogs',
            'uniqueAuthors', 'totalTags', 'dbStats', 'courses', 'courseCategories', 'categoriesList',
            'hasOpenAiKey', 'backups',
            'feedbacks', 'totalFeedbacks', 'satisfiedCount', 'dissatisfiedCount', 'fbCourseList',
            'feedbackJsonData', 'feedbackRatings', 'feedbackCourses',
            'trainingApplications', 'scholarshipAttempts', 'allScholarshipTableRows', 'totalTrainingApplicants', 'totalScholarshipAttempts',
            'totalEnrolledOrPaid', 'totalPaymentsCount', 'totalPaymentsAmount', 'ordersList',
            'scholarshipSettings', 'scholarshipQuestionStats', 'allScholarshipQuestions'
        ));
    }

    /**
     * Update Scholarship Test & Training Program settings (Tenures, Fees, Discounts, Courses)
     */
    public function updateScholarshipSettings(Request $request): JsonResponse
    {
        try {
            $settings = \App\Services\ScholarshipSettingService::getSettings();

            if ($request->has('assessment_fee')) {
                $settings['assessment_fee'] = (float) $request->input('assessment_fee', 1.00);
            }
            if ($request->has('discount_min')) {
                $settings['discount_min'] = (int) $request->input('discount_min', 10);
            }
            if ($request->has('discount_max')) {
                $settings['discount_max'] = (int) $request->input('discount_max', 30);
            }

            // Update tenure fees
            if ($request->has('tenures') && is_array($request->input('tenures'))) {
                foreach ($request->input('tenures') as $tid => $tData) {
                    if (isset($settings['tenures'][$tid])) {
                        if (isset($tData['base_fee'])) {
                            $settings['tenures'][$tid]['base_fee'] = (float) $tData['base_fee'];
                        }
                        if (isset($tData['offline_fee'])) {
                            $settings['tenures'][$tid]['offline_fee'] = (float) $tData['offline_fee'];
                            if (!isset($tData['base_fee'])) {
                                $settings['tenures'][$tid]['base_fee'] = (float) $tData['offline_fee'];
                            }
                        }
                        if (isset($tData['online_fee'])) {
                            $settings['tenures'][$tid]['online_fee'] = (float) $tData['online_fee'];
                        }
                        if (isset($tData['name'])) {
                            $settings['tenures'][$tid]['name'] = trim($tData['name']);
                        }
                        if (isset($tData['badge'])) {
                            $settings['tenures'][$tid]['badge'] = trim($tData['badge']);
                        }
                        if (isset($tData['sub'])) {
                            $settings['tenures'][$tid]['sub'] = trim($tData['sub']);
                        }
                        if (isset($tData['status'])) {
                            $settings['tenures'][$tid]['status'] = $tData['status'];
                        }
                    }
                }

                // Sync backwards-compatibility keys
                if (isset($settings['tenures']['4_weeks'])) {
                    $settings['tenures']['28_days'] = $settings['tenures']['4_weeks'];
                }
                if (isset($settings['tenures']['6_weeks'])) {
                    $settings['tenures']['45_days'] = $settings['tenures']['6_weeks'];
                }
            }

            // Update courses if provided
            if ($request->has('courses') && is_array($request->input('courses'))) {
                $settings['courses'] = $request->input('courses');
            }

            \App\Services\ScholarshipSettingService::saveSettings($settings);

            return response()->json([
                'success' => true,
                'message' => 'Scholarship test tracks & fee configurations updated successfully!',
                'settings' => $settings,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update scholarship settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mirror or archive a scholarship attempt to the permanent SQL table `scholarship_attempts_archive`.
     * Guarantees student records, contact numbers, and test scores are never lost in SQL.
     */
    public static function archiveScholarshipRecordToSql($attempt, string $status = 'retake_reset'): void
    {
        try {
            if (!Schema::hasTable('scholarship_attempts_archive')) {
                \App\Http\Controllers\Student\LmsController::ensureScholarshipTablesExist();
            }

            $arr = is_array($attempt) ? $attempt : (is_object($attempt) ? (array) (method_exists($attempt, 'toArray') ? $attempt->toArray() : (array) $attempt) : []);
            if (empty($arr)) return;

            $origId = $arr['id'] ?? null;
            $phone = $arr['student_phone'] ?? null;
            $email = $arr['student_email'] ?? null;
            $coupon = $arr['coupon_code'] ?? null;

            $answersSummary = $arr['answers_summary'] ?? null;
            if (is_array($answersSummary)) {
                $answersSummary = json_encode($answersSummary);
            }

            $updateData = [
                'original_attempt_id' => $origId,
                'user_id' => $arr['user_id'] ?? null,
                'student_name' => $arr['student_name'] ?? null,
                'student_phone' => $phone,
                'student_email' => $email,
                'college' => $arr['college'] ?? null,
                'city' => $arr['city'] ?? null,
                'education_level' => $arr['education_level'] ?? null,
                'payment_status' => $arr['payment_status'] ?? 'unpaid',
                'tech_track' => $arr['tech_track'] ?? 'Technical Course Track',
                'course_slug' => $arr['course_slug'] ?? null,
                'duration' => $arr['duration'] ?? '45_days',
                'mode' => $arr['mode'] ?? 'offline',
                'base_fee' => $arr['base_fee'] ?? 0.00,
                'discounted_fee' => $arr['discounted_fee'] ?? 0.00,
                'score' => $arr['score'] ?? 0,
                'total_questions' => $arr['total_questions'] ?? 30,
                'percentage' => $arr['percentage'] ?? 0.00,
                'discount_percent' => $arr['discount_percent'] ?? 20,
                'tier_label' => $arr['tier_label'] ?? null,
                'coupon_code' => $coupon,
                'coupon_unique_id' => $arr['coupon_unique_id'] ?? null,
                'is_used' => !empty($arr['is_used']) ? 1 : 0,
                'used_at' => $arr['used_at'] ?? null,
                'used_by_phone' => $arr['used_by_phone'] ?? null,
                'used_by_email' => $arr['used_by_email'] ?? null,
                'order_id' => $arr['order_id'] ?? null,
                'max_uses' => $arr['max_uses'] ?? 1,
                'times_used' => $arr['times_used'] ?? 0,
                'answers_summary' => $answersSummary,
                'archive_status' => $status,
                'archived_at' => now(),
                'updated_at' => now(),
            ];

            $existing = null;
            if ($origId) {
                $existing = DB::table('scholarship_attempts_archive')->where('original_attempt_id', $origId)->first();
            }
            if (!$existing && $coupon) {
                $existing = DB::table('scholarship_attempts_archive')->where('coupon_code', $coupon)->first();
            }

            if ($existing) {
                DB::table('scholarship_attempts_archive')->where('id', $existing->id)->update($updateData);
            } else {
                $updateData['created_at'] = $arr['created_at'] ?? now();
                DB::table('scholarship_attempts_archive')->insert($updateData);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('archiveScholarshipRecordToSql error: ' . $e->getMessage());
        }
    }

    /**
     * Reset a scholarship candidate attempt inside the single `scholarship_test_attempts` table
     * so the student can retake the test while preserving 100% of their data in the SQL table.
     */
    public function destroyScholarshipAttempt(Request $request, $id)
    {
        try {
            $updated = false;
            $candidateName = 'Candidate #' . $id;
            $permanent = $request->boolean('permanent', false);

            \App\Http\Controllers\Student\LmsController::ensureScholarshipTablesExist();

            if (Schema::hasTable('scholarship_test_attempts')) {
                $attempt = \App\Models\ScholarshipTestAttempt::find($id);
                if ($attempt) {
                    $candidateName = $attempt->student_name ?: 'Candidate #' . $id;
                    $phone = $attempt->student_phone;
                    $email = $attempt->student_email;

                    // Mirror snapshot in SQL archive for legacy compatibility
                    self::archiveScholarshipRecordToSql($attempt, 'retake_reset');

                    $targetQuery = \App\Models\ScholarshipTestAttempt::query();
                    if ($request->input('delete_all_for_student', true)) {
                        $targetQuery->where(function ($q) use ($id, $phone, $email) {
                            $q->where('id', $id);
                            if (!empty($phone)) $q->orWhere('student_phone', $phone);
                            if (!empty($email)) $q->orWhere('student_email', $email);
                        });
                    } else {
                        $targetQuery->where('id', $id);
                    }

                    $affectedRows = (clone $targetQuery)->get();
                    foreach ($affectedRows as $row) {
                        self::archiveScholarshipRecordToSql($row, 'retake_reset');
                        if (!empty($row->coupon_code) && Schema::hasTable('coupons')) {
                            try {
                                DB::table('coupons')->where('code', $row->coupon_code)->update(['is_active' => false]);
                            } catch (\Throwable $e) {}
                        }
                    }

                    if ($permanent) {
                        $updated = $targetQuery->delete() > 0;
                    } else {
                        $updated = $targetQuery->update([
                            'attempt_status' => 'retake_reset',
                            'updated_at' => now(),
                        ]) > 0;
                    }
                }
            }

            if (!$updated && Schema::hasTable('scholarship_test_attempts')) {
                $rawRow = DB::table('scholarship_test_attempts')->where('id', $id)->first();
                if ($rawRow) {
                    self::archiveScholarshipRecordToSql($rawRow, 'retake_reset');
                    if ($permanent) {
                        $updated = DB::table('scholarship_test_attempts')->where('id', $id)->delete() > 0;
                    } else {
                        $updated = DB::table('scholarship_test_attempts')->where('id', $id)->update([
                            'attempt_status' => 'retake_reset',
                            'updated_at' => now(),
                        ]) > 0;
                    }
                }
            }

            // Sync JSON backup
            try {
                \App\Services\ScholarshipArchiveService::syncArchive();
            } catch (\Throwable $e) {}

            $msg = $permanent
                ? "Scholarship record for {$candidateName} permanently removed."
                : "Scholarship attempt for {$candidateName} has been reset (marked retake_reset in scholarship_test_attempts). Candidate can retake the test while all data stays preserved in SQL.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'attempt_id' => $id,
                ]);
            }

            return redirect(admin_url('dashboard#trainingTab'))->with('success', $msg);
        } catch (\Throwable $e) {
            $errMsg = 'Failed to update scholarship attempt: ' . $e->getMessage();
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errMsg,
                ], 500);
            }
            return redirect(admin_url('dashboard#trainingTab'))->with('error', $errMsg);
        }
    }

    /**
     * Export all scholarship candidates (both active and retake-reset) cleanly from the single primary table.
     */
    public function exportScholarshipCsv(Request $request)
    {
        try {
            \App\Http\Controllers\Student\LmsController::ensureScholarshipTablesExist();

            $activeRows = collect();
            if (Schema::hasTable('scholarship_test_attempts')) {
                $activeRows = DB::table('scholarship_test_attempts')
                    ->orderBy('id', 'desc')
                    ->get()
                    ->map(function ($r) {
                        $st = $r->attempt_status ?? 'active';
                        $r->record_type = match ($st) {
                            'retake_reset', 'deleted_by_admin' => 'Retake Allowed (Previous Attempt)',
                            'registered' => 'Registered (Test Pending)',
                            default => 'Active Candidate',
                        };
                        return (array)$r;
                    });
            }

            $archivedRows = collect();
            if (Schema::hasTable('scholarship_attempts_archive')) {
                $archivedRows = DB::table('scholarship_attempts_archive')
                    ->orderBy('id', 'desc')
                    ->get()
                    ->map(function ($r) {
                        $status = $r->archive_status ?? 'archived';
                        $r->record_type = ($status === 'retake_reset') ? 'Retake Allowed (Previous Attempt)' : 'Archived Candidate';
                        return (array)$r;
                    });
            }

            $seenCoupons = [];
            $allRows = [];

            foreach ($activeRows as $row) {
                $coupon = $row['coupon_code'] ?? null;
                if ($coupon) $seenCoupons[$coupon] = true;
                $allRows[] = $row;
            }

            foreach ($archivedRows as $row) {
                $coupon = $row['coupon_code'] ?? null;
                if ($coupon && isset($seenCoupons[$coupon])) {
                    continue;
                }
                $allRows[] = $row;
            }

            $filename = 'netcoder_scholarship_candidates_' . date('Y-m-d_His') . '.csv';

            $callback = function () use ($allRows) {
                $handle = fopen('php://output', 'w');
                // UTF-8 BOM for Microsoft Excel compatibility
                fputs($handle, "\xEF\xBB\xBF");

                fputcsv($handle, [
                    'ID',
                    'Candidate Name',
                    'Mobile Number',
                    'Email Address',
                    'College / University',
                    'City',
                    'Education Level',
                    'Technology Domain / Track',
                    'Duration',
                    'Mode',
                    'Score',
                    'Total Questions',
                    'Percentage (%)',
                    'Scholarship Discount (%)',
                    'Base Fee (INR)',
                    'Final Discounted Fee (INR)',
                    'Coupon Code',
                    'Coupon Status',
                    'Payment Status',
                    'Candidate Status',
                    'Date & Time',
                ]);

                foreach ($allRows as $r) {
                    $score = $r['score'] ?? 0;
                    $total = $r['total_questions'] ?? 30;
                    $pct = $r['percentage'] ?? 0;
                    $disc = $r['discount_percent'] ?? 20;
                    $baseFee = $r['base_fee'] ?? 0;
                    $finalFee = $r['discounted_fee'] ?? 0;
                    $isUsed = !empty($r['is_used']) ? 'Redeemed' : 'Available (Single-Use)';
                    $payStatus = strtoupper($r['payment_status'] ?? 'UNPAID');
                    $date = !empty($r['created_at']) ? date('d M Y, h:i A', strtotime($r['created_at'])) : '—';

                    fputcsv($handle, [
                        $r['id'] ?? '—',
                        $r['student_name'] ?? 'Candidate',
                        $r['student_phone'] ?? '—',
                        $r['student_email'] ?? '—',
                        $r['college'] ?? 'Direct Applicant',
                        $r['city'] ?? '—',
                        $r['education_level'] ?? '—',
                        $r['tech_track'] ?? 'Full Stack Development',
                        str_replace('_', ' ', $r['duration'] ?? '45_days'),
                        ucfirst($r['mode'] ?? 'offline'),
                        $score,
                        $total,
                        $pct . '%',
                        $disc . '%',
                        $baseFee,
                        $finalFee,
                        $r['coupon_code'] ?? '—',
                        $isUsed,
                        $payStatus,
                        $r['record_type'] ?? 'Active',
                        $date,
                    ]);
                }

                fclose($handle);
            };

            return response()->stream($callback, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ]);
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard#trainingTab'))->with('error', 'CSV Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Manual Scholarship Attempts Backup Sync
     */
    public function backupScholarship()
    {
        try {
            $res = \App\Services\ScholarshipArchiveService::syncArchive();
            if ($res['success']) {
                return redirect(admin_url('dashboard#trainingTab'))->with('success', $res['message']);
            }
            return redirect(admin_url('dashboard#trainingTab'))->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard#trainingTab'))->with('error', 'Backup sync failed: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Manual Scholarship Attempts Restore from Archive
     */
    public function restoreScholarship()
    {
        try {
            $res = \App\Services\ScholarshipArchiveService::restoreArchive();
            if ($res['success']) {
                return redirect(admin_url('dashboard#trainingTab'))->with('success', $res['message']);
            }
            return redirect(admin_url('dashboard#trainingTab'))->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard#trainingTab'))->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Resolve all SQL table names cleanly for SQLite or MySQL.
     */
    private function getAllDatabaseTableNames(): array
    {
        $driver = DB::getDriverName();
        $tables = [];

        if ($driver === 'sqlite') {
            $raw = DB::select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
            foreach ($raw as $row) {
                if (!empty($row->name)) {
                    $tables[] = $row->name;
                }
            }
        } else {
            $raw = DB::select('SHOW TABLES');
            foreach ($raw as $row) {
                $arr = (array) $row;
                $name = reset($arr);
                if (!empty($name)) {
                    $tables[] = (string) $name;
                }
            }
            sort($tables);
        }

        return $tables;
    }

    /**
     * Admin: Return live database tables metadata and row counts.
     */
    public function getDatabaseTables(): JsonResponse
    {
        try {
            \App\Http\Controllers\Student\LmsController::ensureScholarshipTablesExist();
            $tableNames = $this->getAllDatabaseTableNames();
            $results = [];

            foreach ($tableNames as $tbl) {
                try {
                    $count = DB::table($tbl)->count();
                    $cols = Schema::getColumnListing($tbl);
                    $results[] = [
                        'name' => $tbl,
                        'rows' => $count,
                        'columns_count' => count($cols),
                        'columns' => $cols,
                        'is_primary_scholarship' => ($tbl === 'scholarship_test_attempts'),
                    ];
                } catch (\Throwable $e) {
                    $results[] = [
                        'name' => $tbl,
                        'rows' => 0,
                        'columns_count' => 0,
                        'columns' => [],
                        'is_primary_scholarship' => ($tbl === 'scholarship_test_attempts'),
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'driver' => DB::getDriverName(),
                'database' => DB::connection()->getDatabaseName(),
                'tables' => $results,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to inspect database tables: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin: Inspect rows inside an authorized database table (read-only preview).
     */
    public function getDatabaseTableRows(Request $request, string $table): JsonResponse
    {
        try {
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
                return response()->json(['success' => false, 'message' => 'Invalid table name.'], 400);
            }

            $allowedTables = $this->getAllDatabaseTableNames();
            if (!in_array($table, $allowedTables, true)) {
                return response()->json(['success' => false, 'message' => 'Table not found in database.'], 404);
            }

            $columns = Schema::getColumnListing($table);
            $hiddenCols = ['password', 'remember_token'];
            $selectCols = array_values(array_diff($columns, $hiddenCols));

            $limit = min(100, max(10, (int) $request->query('limit', 50)));
            $orderCol = in_array('id', $selectCols, true) ? 'id' : ($selectCols[0] ?? null);

            $query = DB::table($table)->select($selectCols);
            if ($orderCol) {
                $query->orderBy($orderCol, 'desc');
            }
            $rows = $query->limit($limit)->get();

            return response()->json([
                'success' => true,
                'table' => $table,
                'total_rows' => DB::table($table)->count(),
                'columns' => $selectCols,
                'rows' => $rows,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to query table rows: ' . $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Admin: API to fetch questions for Question Answer Sheet view
     */
    public function apiGetScholarshipQuestions(Request $request): JsonResponse
    {
        try {
            $query = \App\Models\ScholarshipQuestion::query();
            if ($request->filled('category') && $request->category !== 'all') {
                $query->where('category', $request->category);
            }
            if ($request->filled('search')) {
                $s = trim($request->search);
                $query->where(function ($q) use ($s) {
                    $q->where('question', 'like', "%{$s}%")
                      ->orWhere('option_a', 'like', "%{$s}%")
                      ->orWhere('option_b', 'like', "%{$s}%")
                      ->orWhere('option_c', 'like', "%{$s}%")
                      ->orWhere('option_d', 'like', "%{$s}%")
                      ->orWhere('explanation', 'like', "%{$s}%");
                });
            }
            $questions = $query->orderBy('id', 'asc')->get();
            $categoryCounts = \App\Models\ScholarshipQuestion::select('category', \DB::raw('count(*) as count'))
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray();

            return response()->json([
                'success' => true,
                'total' => $questions->count(),
                'categories' => $categoryCounts,
                'questions' => $questions,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Admin: Re-seed / Sync Verified Master Question Bank
     */
    public function reseedScholarshipQuestions(Request $request): JsonResponse
    {
        try {
            if (class_exists(\Database\Seeders\ScholarshipQuestionSeeder::class)) {
                (new \Database\Seeders\ScholarshipQuestionSeeder())->run();
                $count = \App\Models\ScholarshipQuestion::count();
                return response()->json([
                    'success' => true,
                    'message' => "Successfully re-seeded and verified {$count} genuine questions across all domains!",
                    'total' => $count,
                ]);
            }
            return response()->json(['success' => false, 'message' => 'Seeder class not found'], 500);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Reseed failed: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'required|string',
                'content' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'ai_generated_image' => 'nullable|string',
                'slug' => 'nullable|string|max:255',
                'status' => 'nullable|in:published,draft',
                'date_posted' => 'nullable|date',
                'reading_time' => 'nullable|integer|min:1|max:60',
            ]);

            $uploadDir = public_path('uploads/blogs');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $imagePath = null;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                $imagePath = 'uploads/blogs/' . $filename;
            } elseif ($request->filled('ai_generated_image')) {
                $imagePath = $request->ai_generated_image;
            }

            // Generate clean, resilient unique slug
            $slug = $request->filled('slug') ? Str::slug($request->slug) : Str::slug($request->title);
            if (empty($slug)) {
                $slug = 'article-' . time();
            }
            $baseSlug = $slug;
            $counter = 1;
            while (Blog::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            // Sync category relation if table exists
            $categoryId = null;
            $categoryName = trim($request->category ?: 'Technology');
            if (Schema::hasTable('categories') && !empty($categoryName)) {
                try {
                    $categorySlug = Str::slug($categoryName) ?: 'uncategorized';
                    $catModel = Category::firstOrCreate(
                        ['slug' => $categorySlug],
                        ['name' => $categoryName, 'status' => 'active']
                    );
                    $categoryId = $catModel->id;
                } catch (\Throwable $e) {}
            }

            $status = $request->input('status', 'published');

            $blog = DB::transaction(function () use ($request, $slug, $imagePath, $categoryName, $categoryId, $status, $uploadDir) {
                $blogData = [
                    'title' => $request->title,
                    'slug' => $slug,
                    'excerpt' => $request->excerpt,
                    'main_content' => $request->content ?: '',
                    'main_image' => $imagePath,
                    'author' => $request->author ?: 'Netcoder Admin',
                    'category' => $categoryName,
                    'tags' => $request->tags ?: '',
                    'reading_time' => $request->reading_time ?: 4,
                    'meta_title' => $request->meta_title ?: $request->title,
                    'meta_description' => $request->meta_description ?: Str::limit(strip_tags($request->excerpt), 160),
                    'meta_keywords' => $request->meta_keywords ?: '',
                    'date_posted' => $request->date_posted ?: now()->format('Y-m-d'),
                    'status' => $status,
                ];

                if (Schema::hasColumn('blogs', 'category_id')) {
                    $blogData['category_id'] = $categoryId;
                }

                if ($this->blogHasPublishedAtColumn()) {
                    $blogData['published_at'] = ($status === 'published') ? now() : null;
                }

                $newBlog = Blog::create($blogData);

                // Save rich dynamic sections if provided
                if ($request->has('section_titles')) {
                    $titles = $request->section_titles;
                    $contents = $request->section_contents ?? [];
                    $videoUrls = $request->section_video_urls ?? [];
                    $images = $request->file('section_images') ?? [];

                    foreach ($titles as $index => $sTitle) {
                        if (trim($sTitle) !== '') {
                            $sImagePath = null;
                            if (isset($images[$index]) && $images[$index]->isValid()) {
                                $sFile = $images[$index];
                                $sFilename = time() . '_sec_' . $index . '_' . Str::slug(pathinfo($sFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $sFile->getClientOriginalExtension();
                                $sFile->move($uploadDir, $sFilename);
                                $sImagePath = 'uploads/blogs/' . $sFilename;
                            }

                            $hTag = $request->section_heading_types[$index] ?? 'h2';
                            $formattedTitle = "<{$hTag}>" . htmlspecialchars($sTitle) . "</{$hTag}>";

                            BlogSection::create([
                                'blog_id' => $newBlog->id,
                                'section_title' => $formattedTitle,
                                'section_content' => ($contents[$index] ?? '') . (isset($videoUrls[$index]) && !empty($videoUrls[$index]) ? '<div class="video-embed"><iframe src="' . htmlspecialchars($videoUrls[$index]) . '" frameborder="0" allowfullscreen></iframe></div>' : ''),
                                'section_image' => $sImagePath,
                            ]);
                        }
                    }
                }

                // Sync tags pivot table if exists
                if (Schema::hasTable('tags') && Schema::hasTable('blog_tag') && !empty($request->tags)) {
                    try {
                        $tagNames = array_filter(array_map('trim', explode(',', $request->tags)));
                        $tagIds = [];
                        foreach ($tagNames as $tName) {
                            $tagModel = Tag::firstOrCreate(
                                ['name' => $tName],
                                ['slug' => Str::slug($tName)]
                            );
                            $tagIds[] = $tagModel->id;
                        }
                        $newBlog->tagRelations()->sync($tagIds);
                    } catch (\Throwable $e) {}
                }

                return $newBlog;
            });

            // Automated backup creation and Git-archive sync on blog publish
            try {
                BlogBackupService::createBackup('auto_publish', "Blog Published: " . $blog->title);
                \App\Services\BlogArchiveService::syncArchive();
            } catch (\Throwable $e) {}

            $message = $status === 'published'
                ? 'Blog article "' . $blog->title . '" published successfully!'
                : 'Blog article "' . $blog->title . '" saved as a draft.';

            return redirect(admin_url('/dashboard'))->with('success', $message);
        } catch (\Throwable $e) {
            return redirect(admin_url('/dashboard'))->with('error', 'Error creating blog: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $blog = Blog::findOrFail($id);

            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'required|string',
                'content' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'slug' => 'nullable|string|max:255',
                'status' => 'nullable|in:published,draft',
                'date_posted' => 'nullable|date',
                'reading_time' => 'nullable|integer|min:1|max:60',
            ]);

            $uploadDir = public_path('uploads/blogs');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $imagePath = $blog->main_image;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                $imagePath = 'uploads/blogs/' . $filename;
            } elseif ($request->filled('ai_generated_image')) {
                $imagePath = $request->ai_generated_image;
            }

            // Unique slug ignoring current blog
            $slug = $request->filled('slug') ? Str::slug($request->slug) : ($blog->slug ?: Str::slug($request->title));
            if (empty($slug)) {
                $slug = 'article-' . $blog->id;
            }
            $baseSlug = $slug;
            $counter = 1;
            while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $status = $request->input('status', $blog->status);
            $categoryName = trim($request->category ?: ($blog->category ?: 'Technology'));

            // Sync category relation if table exists
            $categoryId = $blog->category_id;
            if (Schema::hasTable('categories') && !empty($categoryName)) {
                try {
                    $categorySlug = Str::slug($categoryName) ?: 'uncategorized';
                    $catModel = Category::firstOrCreate(
                        ['slug' => $categorySlug],
                        ['name' => $categoryName, 'status' => 'active']
                    );
                    $categoryId = $catModel->id;
                } catch (\Throwable $e) {}
            }

            DB::transaction(function () use ($blog, $request, $slug, $status, $imagePath, $categoryName, $categoryId, $uploadDir) {
                $blogData = [
                    'title' => $request->title,
                    'slug' => $slug,
                    'excerpt' => $request->excerpt,
                    'main_content' => $request->content ?: '',
                    'main_image' => $imagePath,
                    'author' => $request->author ?: $blog->author,
                    'category' => $categoryName,
                    'tags' => $request->tags ?: $blog->tags,
                    'reading_time' => $request->reading_time ?: ($blog->reading_time ?? 4),
                    'meta_title' => $request->meta_title ?: $request->title,
                    'meta_description' => $request->meta_description ?: Str::limit(strip_tags($request->excerpt), 160),
                    'meta_keywords' => $request->meta_keywords ?: $blog->meta_keywords,
                    'date_posted' => $request->date_posted ?: $blog->date_posted,
                    'status' => $status,
                ];

                if (Schema::hasColumn('blogs', 'category_id')) {
                    $blogData['category_id'] = $categoryId;
                }

                if ($this->blogHasPublishedAtColumn()) {
                    $blogData['published_at'] = ($status === 'published') ? ($blog->published_at ?: now()) : null;
                }

                $blog->update($blogData);

                // Update dynamic sections if submitted (e.g. from studio editor)
                if ($request->has('section_titles')) {
                    BlogSection::where('blog_id', $blog->id)->delete();
                    $titles = $request->section_titles;
                    $contents = $request->section_contents ?? [];
                    $videoUrls = $request->section_video_urls ?? [];
                    $existingImages = $request->existing_section_images ?? [];
                    $images = $request->file('section_images') ?? [];

                    foreach ($titles as $index => $sTitle) {
                        if (trim($sTitle) !== '') {
                            $sImagePath = !empty($existingImages[$index]) ? $existingImages[$index] : null;
                            if (isset($images[$index]) && $images[$index]->isValid()) {
                                $sFile = $images[$index];
                                $sFilename = time() . '_sec_' . $index . '_' . Str::slug(pathinfo($sFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $sFile->getClientOriginalExtension();
                                $sFile->move($uploadDir, $sFilename);
                                $sImagePath = 'uploads/blogs/' . $sFilename;
                            }

                            $hTag = $request->section_heading_types[$index] ?? 'h2';
                            if (!in_array($hTag, ['h2', 'h3', 'h4'], true)) {
                                $hTag = 'h2';
                            }
                            $formattedTitle = "<{$hTag}>" . htmlspecialchars($sTitle) . "</{$hTag}>";

                            BlogSection::create([
                                'blog_id' => $blog->id,
                                'section_title' => $formattedTitle,
                                'section_content' => ($contents[$index] ?? '') . (isset($videoUrls[$index]) && !empty($videoUrls[$index]) ? '<div class="video-embed"><iframe src="' . htmlspecialchars($videoUrls[$index]) . '" frameborder="0" allowfullscreen></iframe></div>' : ''),
                                'section_image' => $sImagePath,
                            ]);
                        }
                    }
                }

                // Sync tags pivot table if exists
                if (Schema::hasTable('tags') && Schema::hasTable('blog_tag') && !empty($request->tags)) {
                    try {
                        $tagNames = array_filter(array_map('trim', explode(',', $request->tags)));
                        $tagIds = [];
                        foreach ($tagNames as $tName) {
                            $tagModel = Tag::firstOrCreate(
                                ['name' => $tName],
                                ['slug' => Str::slug($tName)]
                            );
                            $tagIds[] = $tagModel->id;
                        }
                        $blog->tagRelations()->sync($tagIds);
                    } catch (\Throwable $e) {}
                }
            });

            // Automated backup creation on blog update (safely isolated)
            try {
                BlogBackupService::createBackup('auto_update', "Blog Updated: " . $blog->title);
                \App\Services\BlogArchiveService::syncArchive();
            } catch (\Throwable $e) {}

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Blog article "' . $blog->title . '" updated successfully!',
                    'blog'    => $blog
                ]);
            }

            return redirect(admin_url('/dashboard'))->with('success', 'Blog article "' . $blog->title . '" updated successfully!');
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating blog: ' . $e->getMessage()
                ], 422);
            }
            return redirect(admin_url('/dashboard'))->with('error', 'Error updating blog: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $blogTitle = $blog->title;

            DB::transaction(function () use ($blog) {
                // Clean up related sections and tags
                BlogSection::where('blog_id', $blog->id)->delete();
                if (Schema::hasTable('blog_tag')) {
                    DB::table('blog_tag')->where('blog_id', $blog->id)->delete();
                }

                $blog->delete();
            });

            // Automated backup on blog deletion (safely isolated)
            try {
                BlogBackupService::createBackup('auto_delete', "Blog Deleted: " . $blogTitle);
                \App\Services\BlogArchiveService::syncArchive();
            } catch (\Throwable $e) {}

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Blog article '{$blogTitle}' deleted successfully!"
                ]);
            }

            return redirect('/admin/dashboard')->with('success', "Blog article '{$blogTitle}' deleted successfully!");
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting blog: ' . $e->getMessage()
                ], 500);
            }
            return redirect('/admin/dashboard')->with('error', 'Error deleting blog: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Bulk Delete Multiple or All Blogs
     */
    public function bulkDestroy(Request $request)
    {
        try {
            $rawIds = $request->input('blog_ids');
            if (is_string($rawIds)) {
                $rawIds = array_filter(array_map('trim', explode(',', $rawIds)));
            }
            $ids = is_array($rawIds) ? array_map('intval', $rawIds) : [];

            if (empty($ids) && ($request->boolean('delete_all') || $request->input('delete_all') == 1)) {
                $ids = Blog::pluck('id')->toArray();
            }

            if (empty($ids)) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'No blogs selected for deletion.'], 422);
                }
                return redirect('/admin/dashboard')->with('error', 'No blogs selected for deletion.');
            }

            $count = count($ids);

            DB::transaction(function () use ($ids) {
                BlogSection::whereIn('blog_id', $ids)->delete();
                if (Schema::hasTable('blog_tag')) {
                    DB::table('blog_tag')->whereIn('blog_id', $ids)->delete();
                }
                Blog::whereIn('id', $ids)->delete();
            });

            try {
                BlogBackupService::createBackup('bulk_delete', "Bulk deleted " . $count . " blogs");
                \App\Services\BlogArchiveService::syncArchive();
            } catch (\Throwable $e) {}

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $count . ' blog article(s) permanently deleted!'
                ]);
            }

            return redirect('/admin/dashboard')->with('success', $count . ' blog article(s) permanently deleted!');
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting blogs: ' . $e->getMessage()
                ], 500);
            }
            return redirect('/admin/dashboard')->with('error', 'Error deleting blogs: ' . $e->getMessage());
        }
    }

    /**
     * Toggle blog status between published and draft (AJAX endpoint)
     */
    public function toggleStatus(Request $request, $id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $newStatus = ($blog->status === 'published') ? 'draft' : 'published';
            $statusData = [
                'status' => $newStatus,
            ];
            if ($this->blogHasPublishedAtColumn()) {
                $statusData['published_at'] = ($newStatus === 'published') ? ($blog->published_at ?: now()) : null;
            }
            $blog->update($statusData);

            try {
                \App\Services\BlogArchiveService::syncArchive();
            } catch (\Throwable $e) {}

            return response()->json([
                'success' => true,
                'status'  => $newStatus,
                'message' => 'Blog status updated to ' . ucfirst($newStatus),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function bulkDelete(Request $request)
    {
        return $this->bulkDestroy($request);
    }

    public function destroySection($id)
    {
        try {
            $section = BlogSection::findOrFail($id);
            $section->delete();
            try {
                \App\Services\BlogArchiveService::syncArchive();
            } catch (\Throwable $e) {}
            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Get blog sections for edit modal
     */
    public function getSections($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $sections = BlogSection::where('blog_id', $id)
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($section) {
                    return [
                        'section_title' => $section->section_title,
                        'section_content' => $section->section_content,
                        'section_image' => $section->section_image,
                        'section_video_url' => $section->section_video_url ?? '',
                        'section_heading_type' => $section->section_heading_type ?? 'h2',
                    ];
                });

            return response()->json(['success' => true, 'sections' => $sections]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Get single blog data with sections for edit modal
     */
    public function getBlogData($id)
    {
        try {
            $blog = Blog::with(['sections'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'blog' => [
                    'id'               => $blog->id,
                    'title'            => $blog->title,
                    'slug'             => $blog->slug,
                    'excerpt'          => $blog->excerpt,
                    'main_content'     => $blog->main_content ?? '',
                    'main_image'       => $blog->main_image ?? '',
                    'author'           => $blog->author,
                    'category'         => $blog->category,
                    'category_id'      => $blog->category_id,
                    'tags'             => $blog->tags ?? '',
                    'status'           => $blog->status,
                    'views'            => $blog->views ?? 0,
                    'reading_time'     => $blog->reading_time ?? 4,
                    'meta_title'       => $blog->meta_title ?? '',
                    'meta_description' => $blog->meta_description ?? '',
                    'meta_keywords'    => $blog->meta_keywords ?? '',
                    'canonical_url'    => $blog->canonical_url ?? '',
                    'og_image'         => $blog->og_image ?? '',
                    'date_posted'      => $blog->date_posted ? (is_string($blog->date_posted) ? explode(' ', $blog->date_posted)[0] : $blog->date_posted->format('Y-m-d')) : '',
                    'sections'         => $blog->sections->map(function ($sec) {
                        return [
                            'title'        => $sec->section_title,
                            'content'      => $sec->section_content,
                            'image'        => $sec->section_image,
                            'video_url'    => $sec->section_video_url ?? '',
                            'heading_type' => $sec->section_heading_type ?? 'h2',
                        ];
                    }),
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 404);
        }
    }

    /**
     * Backup Action: Create Instant Manual Backup
     */
    public function createBackup(Request $request)
    {
        try {
            $note = $request->input('note', 'Manual snapshot from Admin Panel');
            $res = BlogBackupService::createBackup('manual', $note);

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json($res, ($res['success'] ?? false) ? 200 : 400);
            }

            if ($res['success']) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', $res['message']);
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json(['success' => false, 'message' => 'Backup failed: ' . $e->getMessage()], 500);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Restore from an existing backup file
     */
    public function restoreBackup(Request $request, $filename = null)
    {
        try {
            $target = $filename ?: $request->input('filename') ?: $request->input('base_name') ?: $request->query('file') ?: $request->query('filename');

            if (empty($target)) {
                $res = \App\Services\BlogArchiveService::restoreArchive();
                if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                    return response()->json($res, ($res['success'] ?? false) ? 200 : 400);
                }
                return redirect('/admin/dashboard#backupTabSection')->with('success', $res['message']);
            }

            $res = BlogBackupService::restoreBackup($target);
            if (!($res['success'] ?? false)) {
                $res = \App\Services\BlogArchiveService::restoreArchive();
            }

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json($res, ($res['success'] ?? false) ? 200 : 400);
            }

            if ($res['success']) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', $res['message']);
        } catch (\Throwable $e) {
            $fallback = \App\Services\BlogArchiveService::restoreArchive();
            if ($fallback['success'] ?? false) {
                if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                    return response()->json($fallback, 200);
                }
                return redirect('/admin/dashboard#backupTabSection')->with('success', $fallback['message']);
            }
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json(['success' => false, 'message' => 'Restore failed: ' . $e->getMessage()], 500);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: One-click recover all 6 blogs from master archive / healthy backup
     */
    public function recoverAllBlogs(Request $request)
    {
        try {
            $res = \App\Services\BlogArchiveService::restoreArchive();
            if (!($res['success'] ?? false)) {
                $res = BlogBackupService::recoverAllBlogs();
            }

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json($res, ($res['success'] ?? false) ? 200 : 400);
            }

            if ($res['success']) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', $res['message']);
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json(['success' => false, 'message' => 'Recovery failed: ' . $e->getMessage()], 500);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Recovery failed: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Upload a custom SQL or JSON backup file and restore
     */
    public function uploadAndRestoreBackup(Request $request)
    {
        try {
            $request->validate([
                'backup_file' => 'required|file|max:51200'
            ]);

            $file = $request->file('backup_file');
            $ext = strtolower($file->getClientOriginalExtension());

            if (!in_array($ext, ['sql', 'json'])) {
                if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                    return response()->json(['success' => false, 'message' => 'Invalid file type. Please upload a .sql or .json backup file.'], 422);
                }
                return redirect('/admin/dashboard#backupTabSection')->with('error', 'Invalid file type. Please upload a .sql or .json backup file.');
            }

            $dir = BlogBackupService::getBackupDirectory();
            $filename = 'uploaded_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext;
            $file->move($dir, $filename);

            $res = BlogBackupService::restoreBackup($filename);

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json($res, ($res['success'] ?? false) ? 200 : 400);
            }

            if ($res['success']) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', 'Backup uploaded & restored successfully! ' . $res['message']);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Restore from uploaded file failed: ' . $res['message']);
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json(['success' => false, 'message' => 'Upload failed: ' . $e->getMessage()], 500);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Download backup file
     */
    public function downloadBackup(Request $request, $filename = null)
    {
        try {
            $target = $filename ?: $request->query('file') ?: $request->query('filename') ?: $request->input('filename');

            if (empty($target)) {
                return redirect('/admin/dashboard#backupTabSection')->with('error', 'No backup file specified.');
            }

            $filePath = BlogBackupService::getBackupFilePath($target);

            if (!$filePath || !File::exists($filePath)) {
                return redirect('/admin/dashboard#backupTabSection')->with('error', 'Backup file not found.');
            }

            return response()->download($filePath);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Download error: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Delete backup file
     */
    public function deleteBackup(Request $request, $filename = null)
    {
        try {
            $target = $filename ?: $request->input('filename') ?: $request->input('base_name') ?: $request->query('file') ?: $request->query('filename');

            if (empty($target)) {
                if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                    return response()->json(['success' => false, 'message' => 'No backup file specified.'], 400);
                }
                return redirect('/admin/dashboard#backupTabSection')->with('error', 'No backup file specified.');
            }

            $deleted = BlogBackupService::deleteBackup($target);

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json([
                    'success' => $deleted,
                    'message' => $deleted ? 'Backup snapshot removed successfully.' : 'Could not delete backup file.'
                ], $deleted ? 200 : 400);
            }

            if ($deleted) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', 'Backup snapshot removed successfully.');
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Could not delete backup file.');
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return response()->json(['success' => false, 'message' => 'Delete error: ' . $e->getMessage()], 500);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Delete error: ' . $e->getMessage());
        }
    }


    /**
     * API: Save OpenAI API Key
     */
    public function saveOpenAiKey(Request $request)
    {
        try {
            $apiKey = trim($request->input('api_key', ''));
            if (empty($apiKey)) {
                return response()->json(['success' => false, 'message' => 'API Key cannot be empty.'], 422);
            }

            $this->saveSetting('openai_api_key', $apiKey);

            return response()->json([
                'success' => true,
                'message' => 'OpenAI API Key securely saved and configured!'
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * API: Generate Blog with ChatGPT / OpenAI
     */
    public function generateAiBlog(Request $request)
    {
        try {
            $topic = trim($request->input('topic', ''));
            $tone = $request->input('tone', 'Informative and Professional');
            $customTitle = trim($request->input('custom_title', ''));
            $passedKey = trim($request->input('api_key', ''));

            if (empty($topic) && empty($customTitle)) {
                return response()->json(['success' => false, 'message' => 'Please provide a topic or title for the blog article.'], 422);
            }

            $apiKey = $passedKey ?: ($this->getSetting('openai_api_key') ?: env('OPENAI_API_KEY'));

            if (!empty($apiKey)) {
                // Call OpenAI Chat Completions API
                $prompt = "You are an expert technical blog writer and SEO specialist for Netcoder Technology (an IT training and software institute in Dharamshala). "
                    . "Write a comprehensive, engaging, and in-depth blog post about: \"" . ($customTitle ?: $topic) . "\". "
                    . "The tone should be {$tone}. "
                    . "Return ONLY valid JSON (no markdown fences, no raw backticks around json) with the following exact keys:\n"
                    . "- \"title\": SEO-optimized H1 title (e.g. 'Complete Guide to ...')\n"
                    . "- \"slug\": URL-friendly slug (e.g. 'complete-guide-to-...')\n"
                    . "- \"excerpt\": 2-3 engaging summary sentences\n"
                    . "- \"content\": Full well-structured HTML body content with <h2>, <h3>, <p>, <ul>, <li>, <blockquote>, <pre><code> where helpful, and clear actionable takeaways. Do NOT include <html>, <body>, or <h1> tags in this content string.\n"
                    . "- \"meta_title\": Search engine meta title under 60 characters\n"
                    . "- \"meta_description\": Search engine meta description under 155 characters\n"
                    . "- \"meta_keywords\": 5-8 comma-separated relevant keywords\n"
                    . "- \"category\": Suggested category (e.g. Web Development, AI & Data Science, Cyber Security, Programming, Cloud)\n"
                    . "- \"tags\": 4-6 comma-separated tags\n"
                    . "- \"reading_time\": integer reading time in minutes (e.g. 4)";

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(45)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an expert SEO blog author. Always respond in valid JSON format.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7,
                ]);

                if ($response->successful()) {
                    $resJson = $response->json();
                    $rawText = $resJson['choices'][0]['message']['content'] ?? '';
                    // Clean possible markdown code fence ```json ... ```
                    $cleanedText = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($rawText));
                    $parsed = json_decode($cleanedText, true);

                    if (is_array($parsed) && !empty($parsed['title'])) {
                        return response()->json([
                            'success' => true,
                            'source' => 'openai_api',
                            'data' => $parsed
                        ]);
                    }
                }
            }

            // High Quality Built-in Smart Fallback Generator (if OpenAI key not yet configured)
            $safeTitle = $customTitle ?: ucwords($topic);
            $slug = Str::slug($safeTitle);
            $category = 'Web Development';
            if (stripos($topic, 'python') !== false || stripos($topic, 'data') !== false || stripos($topic, 'ai') !== false) {
                $category = 'Data Science & AI';
            } elseif (stripos($topic, 'security') !== false || stripos($topic, 'hack') !== false) {
                $category = 'Cyber Security';
            }

            $fallbackHtml = "<h2>Why {$safeTitle} Matters in 2026</h2>\n"
                . "<p>The technology landscape is transforming rapidly. Mastering {$safeTitle} gives developers and tech enthusiasts a competitive advantage in modern software engineering and IT industries.</p>\n"
                . "<blockquote>\"Continuous learning and hands-on practical implementation are the keys to staying ahead in modern computing.\"</blockquote>\n"
                . "<h2>Key Core Concepts You Must Know</h2>\n"
                . "<p>To build a solid foundation, focus on these essential building blocks:</p>\n"
                . "<ul>\n"
                . "  <li><strong>Fundamentals & Best Practices:</strong> Understanding architecture, clean coding standards, and system logic.</li>\n"
                . "  <li><strong>Real-World Project Building:</strong> Transforming theoretical knowledge into working enterprise applications.</li>\n"
                . "  <li><strong>Performance & Optimization:</strong> Ensuring scalability, fast rendering, and clean execution.</li>\n"
                . "</ul>\n"
                . "<h2>Step-by-Step Practical Implementation</h2>\n"
                . "<p>Here is a recommended roadmap to get started with hands-on practice:</p>\n"
                . "<pre><code>// Example initialization snippet\nconsole.log('Exploring {$safeTitle} with Netcoder Technology');</code></pre>\n"
                . "<h2>Conclusion & Next Steps</h2>\n"
                . "<p>Start building real-world projects today. For comprehensive guidance and industrial training with 100% placement support, explore courses at Netcoder Technology.</p>";

            return response()->json([
                'success' => true,
                'source' => 'smart_generator',
                'message' => empty($apiKey) ? 'Generated using Smart Generator template. Configure OpenAI API key for live GPT-4o-mini generation.' : 'Generated from template.',
                'data' => [
                    'title' => $safeTitle . ' - Complete Guide 2026',
                    'slug' => $slug,
                    'excerpt' => "Explore the ultimate practical guide to {$safeTitle}. Learn industry best practices, architecture concepts, and real-world implementation.",
                    'content' => $fallbackHtml,
                    'meta_title' => $safeTitle . ' Guide | Netcoder Technology',
                    'meta_description' => "Learn {$safeTitle} with expert tips, real-world examples, and industrial best practices at Netcoder Technology.",
                    'meta_keywords' => "{$safeTitle}, IT training, Netcoder Technology, coding, tech guide 2026",
                    'category' => $category,
                    'tags' => "{$safeTitle}, Tutorial, IT, Coding",
                    'reading_time' => 4
                ]
            ]);

        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'AI Generation Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Preview Blog - Real Frontend Layout Renderer for Live Multi-Device Preview
     * Accepts GET or POST form inputs, constructs a transient preview Blog model, and renders the real frontend layout.
     */
    public function previewBlog(Request $request)
    {
        try {
            $blog = new \App\Models\Blog();
            $blog->id = (int) $request->input('id', 9999);
            
            $inputTitle = trim((string) $request->input('title', ''));
            $blog->title = !empty($inputTitle) ? $inputTitle : 'Preview: How Modern Tech Accelerates Careers';
            
            $inputSlug = trim((string) $request->input('slug', ''));
            $blog->slug = !empty($inputSlug) ? $inputSlug : \Illuminate\Support\Str::slug($blog->title);
            
            $inputExcerpt = trim((string) $request->input('excerpt', ''));
            $blog->excerpt = !empty($inputExcerpt) 
                ? $inputExcerpt 
                : 'Explore hands-on insights, modern programming workflows, and career roadmaps in this live preview article.';
            
            $inputContent = $request->input('content') ?: ($request->input('main_content') ?: '');
            if (empty(trim(strip_tags((string) $inputContent)))) {
                $blog->main_content = '<p>Welcome to the <strong>Live Article Preview</strong>! As you type in the editor, your content will immediately update here in real-time.</p>'
                    . '<h2>Mastering Practical IT Skills in 2026</h2>'
                    . '<p>Netcoder Technology provides students with industry-standard development experience, modern frameworks, and real projects.</p>'
                    . '<blockquote>"Learning by doing is the fastest path to mastery in modern software engineering."</blockquote>'
                    . '<p>Add headings, code snippets, lists, and images in the admin form to preview them instantly across Desktop, Tablet, and Mobile screens.</p>';
            } else {
                $blog->main_content = $inputContent;
            }
            
            $blog->author = trim((string) $request->input('author', '')) ?: 'Netcoder Editorial';
            $blog->category = trim((string) $request->input('category', '')) ?: 'Web Development';
            $blog->tags = trim((string) $request->input('tags', '')) ?: 'technology, coding, tutorial';
            $blog->reading_time = max(1, (int) $request->input('reading_time', 4));
            $blog->date_posted = $request->input('date_posted') ?: date('Y-m-d');
            $blog->status = $request->input('status', 'published');
            $blog->meta_title = $request->input('meta_title', $blog->title);
            $blog->meta_description = $request->input('meta_description', $blog->excerpt);
            $blog->meta_keywords = $request->input('meta_keywords', '');

            // Handle preview image (uploaded file -> data URI, or AI URL, or existing)
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $file = $request->file('image');
                $mime = $file->getMimeType();
                $base64 = base64_encode(file_get_contents($file->getRealPath()));
                $blog->main_image = 'data:' . $mime . ';base64,' . $base64;
            } elseif ($request->filled('preview_image_base64')) {
                $blog->main_image = $request->input('preview_image_base64');
            } elseif ($request->filled('ai_generated_image')) {
                $blog->main_image = $request->input('ai_generated_image');
            } elseif ($request->filled('existing_image')) {
                $blog->main_image = $request->input('existing_image');
            } else {
                $blog->main_image = 'images/web-dev-blog.jpg';
            }

            // Virtual Sub-Sections
            $rawSections = $request->input('sections', []);
            if (is_string($rawSections)) {
                $rawSections = json_decode($rawSections, true) ?: [];
            }
            $sectionsCollection = collect();
            if (is_array($rawSections)) {
                foreach ($rawSections as $sec) {
                    $secObj = new \stdClass();
                    $rawSecTitle = trim((string) ($sec['title'] ?? ($sec['section_title'] ?? '')));
                    $secObj->section_title = ($rawSecTitle !== '' && !preg_match('/^<h[1-6]\b/i', $rawSecTitle))
                        ? '<h2>' . e($rawSecTitle) . '</h2>'
                        : $rawSecTitle;
                    $secObj->section_content = $sec['content'] ?? ($sec['section_content'] ?? '');
                    $secObj->section_image = $sec['image'] ?? ($sec['section_image'] ?? null);
                    if (!empty($secObj->section_title) || !empty($secObj->section_content) || !empty($secObj->section_image)) {
                        $sectionsCollection->push($secObj);
                    }
                }
            }
            $blog->setRelation('sections', $sectionsCollection);

            // Fetch recent blogs & related placeholder for preview sidebar/footer
            $recentBlogs = \App\Models\Blog::where('status', 'published')
                ->where('id', '!=', $blog->id)
                ->orderBy('date_posted', 'desc')
                ->limit(4)
                ->get();
            $relatedBlogs = collect();

            // Fetch categories for the sidebar
            $categories = \App\Models\Category::where('status', 'active')->limit(6)->get();
            if ($categories->isEmpty()) {
                $categories = \App\Models\Blog::where('status', 'published')
                    ->whereNotNull('category')
                    ->where('category', '!=', '')
                    ->distinct()
                    ->select('category as name', 'category as slug')
                    ->limit(6)
                    ->get();
            }

            $previewNotice = '<div style="position:sticky; top:0; z-index:999999; background:linear-gradient(90deg, #ea580c 0%, #f97316 100%); color:#ffffff; padding:9px 18px; font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,sans-serif; font-size:12px; font-weight:700; display:flex; justify-content:space-between; align-items:center; box-shadow:0 3px 12px rgba(234,88,12,0.25); letter-spacing:0.3px;">'
                . '<span><i class="fa-solid fa-eye" style="margin-right:7px;"></i> REAL-TIME LIVE PREVIEW</span>'
                . '<span style="background:rgba(255,255,255,0.25); padding:2px 10px; border-radius:12px; font-size:11px; text-transform:uppercase;">Unpublished Draft</span>'
                . '</div>';

            $viewName = view()->exists('frontend.blog.show') ? 'frontend.blog.show' : 'blogs.show';
            $html = view($viewName, compact('blog', 'recentBlogs', 'relatedBlogs', 'categories'))->render();

            if (strpos($html, '<body') !== false) {
                $html = preg_replace('/(<body[^>]*>)/i', '$1' . $previewNotice, $html, 1);
            } else {
                $html = $previewNotice . $html;
            }

            return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
        } catch (\Throwable $e) {
            return response('<div style="padding:40px 20px; font-family:sans-serif; text-align:center; color:#ef4444; background:#fff;">'
                . '<h3 style="margin-bottom:8px;">Live Preview Render Error</h3>'
                . '<p style="color:#64748b; font-size:14px;">' . htmlspecialchars($e->getMessage()) . '</p>'
                . '</div>', 500);
        }
    }

    /**
     * API: Generate Image with DALL-E / OpenAI
     */
    public function generateAiImage(Request $request)
    {
        try {
            $prompt = trim($request->input('prompt', ''));
            $passedKey = trim($request->input('api_key', ''));

            if (empty($prompt)) {
                return response()->json(['success' => false, 'message' => 'Please provide an image prompt.'], 422);
            }

            $apiKey = $passedKey ?: ($this->getSetting('openai_api_key') ?: env('OPENAI_API_KEY'));

            if (empty($apiKey)) {
                return response()->json(['success' => false, 'message' => 'Please configure your OpenAI API Key first to generate DALL-E images.'], 400);
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post('https://api.openai.com/v1/images/generations', [
                'model' => 'dall-e-3',
                'prompt' => 'Modern high quality technology illustration banner: ' . $prompt . '. Vibrant clean colors, modern 3D tech aesthetic, professional corporate IT style, no distorted text.',
                'n' => 1,
                'size' => '1024x1024',
                'quality' => 'standard',
            ]);

            if ($response->successful()) {
                $imgUrl = $response->json()['data'][0]['url'] ?? null;
                if ($imgUrl) {
                    // Download and save locally
                    $imgContents = Http::timeout(30)->get($imgUrl)->body();
                    $filename = 'ai_blog_' . time() . '_' . Str::random(6) . '.png';
                    $uploadDir = public_path('uploads/blogs');
                    if (!File::isDirectory($uploadDir)) {
                        File::makeDirectory($uploadDir, 0755, true);
                    }
                    File::put($uploadDir . '/' . $filename, $imgContents);
                    $localPath = 'uploads/blogs/' . $filename;

                    return response()->json([
                        'success' => true,
                        'image_url' => $localPath,
                        'full_url' => asset($localPath)
                    ]);
                }
            }

            return response()->json(['success' => false, 'message' => 'DALL-E API call failed: ' . $response->body()], 400);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Image Generation Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin Online Portal: Store New Course
     */
    public function storeCourse(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric',
                'sale_price' => 'nullable|numeric',
                'description' => 'required|string',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'preview_video_url' => 'nullable|string',
            ]);

            $thumbnailPath = 'images/full-stact-development.png';
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time() . '_course_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $filename);
                $thumbnailPath = 'images/' . $filename;
            }

            Course::create([
                'category_id' => $request->category_id ?: 1,
                'instructor_id' => 1,
                'title' => $request->title,
                'slug' => Str::slug($request->title) . '-' . rand(100, 999),
                'subtitle' => $request->subtitle ?: $request->title,
                'description' => $request->description,
                'thumbnail' => $thumbnailPath,
                'preview_video_url' => $request->preview_video_url ?: 'https://www.youtube.com/embed/pxlXyaw5Hag',
                'price' => $request->price,
                'sale_price' => $request->sale_price ?: $request->price,
                'currency' => 'INR',
                'is_free' => $request->has('is_free') ? 1 : 0,
                'duration_weeks' => $request->duration_weeks ?: 12,
                'level' => $request->level ?: 'all_levels',
                'status' => 'published',
            ]);

            return redirect('/admin/dashboard')->with('success', 'New Course added to Online Student Portal successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error creating course: ' . $e->getMessage());
        }
    }

    /**
     * Admin Online Portal: Delete Course
     */
    public function destroyCourse($id)
    {
        try {
            $course = Course::findOrFail($id);
            $course->delete();
            return redirect('/admin/dashboard')->with('success', 'Course removed from Online Portal successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error deleting course: ' . $e->getMessage());
        }
    }

    // ========================================================================
    // Feedback Management CRUD & Archive Protection
    // ========================================================================

    /**
     * Admin: Store / Create New Feedback Record
     */
    public function storeFeedback(Request $request)
    {
        $request->validate([
            'student_name'       => 'required|string|max:255',
            'contact_number'     => 'required|string|max:20',
            'email'              => 'nullable|email|max:255',
            'course'             => 'required|string|max:255',
            'semester'           => 'required|string|max:50',
            'heard_about'        => 'required|string|max:100',
            'overall_assessment' => 'required|string|max:100',
            'seminar_length'     => 'required|string|max:100',
            'recommend'          => 'required|string|max:100',
            'team_experience'    => 'required|string|max:100',
            'session_interest'   => 'required|string|max:100',
            'suggestions'        => 'nullable|string|max:2000',
            'interested_courses' => 'nullable|array',
            'status'             => 'nullable|in:published,draft,archived',
        ]);

        try {
            \App\Services\FeedbackArchiveService::ensureTableExists();

            \App\Models\Feedback::create([
                'student_name'       => $request->student_name,
                'contact_number'     => $request->contact_number,
                'email'              => $request->email,
                'course'             => $request->course,
                'semester'           => $request->semester,
                'heard_about'        => $request->heard_about,
                'overall_assessment' => $request->overall_assessment,
                'seminar_length'     => $request->seminar_length,
                'recommend'          => $request->recommend,
                'team_experience'    => $request->team_experience,
                'session_interest'   => $request->session_interest,
                'suggestions'        => $request->suggestions,
                'interested_courses' => $request->interested_courses ?? [],
                'status'             => $request->status ?? 'published',
            ]);

            \App\Services\FeedbackArchiveService::syncArchive();

            return redirect('/admin/dashboard#feedbackTab')->with('success', 'Feedback record created successfully and secured in permanent archive!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Error creating feedback: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Update Existing Feedback Record
     */
    public function updateFeedback(Request $request, $id)
    {
        $request->validate([
            'student_name'       => 'required|string|max:255',
            'contact_number'     => 'required|string|max:20',
            'email'              => 'nullable|email|max:255',
            'course'             => 'required|string|max:255',
            'semester'           => 'required|string|max:50',
            'heard_about'        => 'required|string|max:100',
            'overall_assessment' => 'required|string|max:100',
            'seminar_length'     => 'required|string|max:100',
            'recommend'          => 'required|string|max:100',
            'team_experience'    => 'required|string|max:100',
            'session_interest'   => 'required|string|max:100',
            'suggestions'        => 'nullable|string|max:2000',
            'interested_courses' => 'nullable|array',
            'status'             => 'nullable|in:published,draft,archived',
        ]);

        try {
            $fb = \App\Models\Feedback::findOrFail($id);
            $fb->update([
                'student_name'       => $request->student_name,
                'contact_number'     => $request->contact_number,
                'email'              => $request->email,
                'course'             => $request->course,
                'semester'           => $request->semester,
                'heard_about'        => $request->heard_about,
                'overall_assessment' => $request->overall_assessment,
                'seminar_length'     => $request->seminar_length,
                'recommend'          => $request->recommend,
                'team_experience'    => $request->team_experience,
                'session_interest'   => $request->session_interest,
                'suggestions'        => $request->suggestions,
                'interested_courses' => $request->interested_courses ?? [],
                'status'             => $request->status ?? 'published',
            ]);

            \App\Services\FeedbackArchiveService::syncArchive();

            return redirect('/admin/dashboard#feedbackTab')->with('success', 'Feedback record updated successfully and archive updated!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Error updating feedback: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Delete Single Feedback Record
     */
    public function destroyFeedback($id)
    {
        try {
            $fb = \App\Models\Feedback::findOrFail($id);
            $name = $fb->student_name;
            $fb->delete();

            \App\Services\FeedbackArchiveService::syncArchive();

            return redirect('/admin/dashboard#feedbackTab')->with('success', "Feedback record for '{$name}' deleted successfully.");
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Error deleting feedback: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Restore Feedback from Permanent Archive
     */
    public function restoreFeedback()
    {
        try {
            $res = \App\Services\FeedbackArchiveService::restoreArchive();
            if ($res['success']) {
                return redirect('/admin/dashboard#feedbackTab')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#feedbackTab')->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Manual Feedback Backup Sync
     */
    public function backupFeedback()
    {
        try {
            $res = \App\Services\FeedbackArchiveService::syncArchive();
            if ($res['success']) {
                return redirect('/admin/dashboard#feedbackTab')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#feedbackTab')->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Backup sync failed: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\OnlineCourse;
use App\Models\ScholarshipQuestion;
use App\Models\ScholarshipTestAttempt;
use App\Models\TrainingApplication;
use App\Models\User;
use App\Services\BackendLmsContent;
use App\Services\BackendStudentPortal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Schema\Blueprint;
class LmsController extends Controller
{
    public function __construct(
        private readonly BackendLmsContent $backendLmsContent,
        private readonly BackendStudentPortal $backendStudentPortal
    )
    {
    }

    public const TARGET_COURSE_SLUGS = [
        'full-stack-web-development',
        'full-stack-dev-with-ai',
        'data-science-machine-learning',
        'data-science-with-ai',
        'data-analytics-with-ai',
        'business-analytics-with-ai',
        'cyber-security-ethical-hacking',
        'cyber-security',
        'ethical-hacking',
        'cloud-computing-devops',
        'ui-ux-design-masterclass',
        'ui-ux-graphic-design',
        'digital-marketing-growth',
        'digital-marketing-with-ai',
        'seo-with-ai',
        'autocad-2d-3d',
        'python-with-ai',
    ];

    private const SECTIONS = [
        'dashboard', 'courses', 'cohorts', 'masterclasses', 'resources',
        'practice', 'community', 'profile', 'pathway', 'online-track',
    ];

    private const CHALLENGES = [
        ['slug' => 'reverse-string', 'title' => 'Reverse a string', 'level' => 'Beginner', 'language' => 'JavaScript', 'description' => 'Return a string with its characters in reverse order.'],
        ['slug' => 'two-sum', 'title' => 'Two sum', 'level' => 'Beginner', 'language' => 'JavaScript', 'description' => 'Return the indices of two values that add up to a target.'],
        ['slug' => 'valid-parentheses', 'title' => 'Valid parentheses', 'level' => 'Intermediate', 'language' => 'JavaScript', 'description' => 'Check whether each opening bracket is closed in the correct order.'],
        ['slug' => 'merge-sorted-arrays', 'title' => 'Merge sorted arrays', 'level' => 'Intermediate', 'language' => 'Python', 'description' => 'Combine two sorted arrays into one sorted result.'],
        ['slug' => 'find-duplicates', 'title' => 'Find duplicates', 'level' => 'Beginner', 'language' => 'Python', 'description' => 'Return each repeated value from an input list.'],
    ];

    public function index(): RedirectResponse
    {
        return redirect()->route('lms.dashboard');
    }

    public function section(Request $request, string $section): View|RedirectResponse
    {
        if ($section === 'challenges') {
            $section = 'practice';
        }
        if (!in_array($section, self::SECTIONS, true)) {
            abort(404);
        }

        if ($section === 'profile') {
            return $this->profileView($request);
        }

        if (in_array($section, ['courses', 'dashboard'], true)) {
            if ($section === 'dashboard') {
                return $this->dashboard();
            }

            return $this->courseSection($request, $section);
        }

        $user = Auth::user();
        $this->backendLmsContent->syncCourses();
        $studentData = $this->backendStudentPortal->syncCurrentStudent($user);
        $enrolledCourseIds = Enrollment::where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->pluck('course_id');
        $data = [
            'section' => $section,
            'user' => $user,
            'enrollments' => Enrollment::with('course')
                ->where('user_id', $user->id)
                ->whereIn('status', ['active', 'completed'])
                ->latest('enrolled_at')
                ->get(),
            'progressByCourse' => DB::table('course_progress')
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('course_id'),
            'courses' => Course::with('category')
                ->where('status', 'published')
                ->orderBy('title')
                ->get(),
            'liveClasses' => ($this->backendStudentPortal->enabled() && isset($studentData['liveClasses']) && $studentData['liveClasses'] instanceof \Illuminate\Support\Collection && $studentData['liveClasses']->isNotEmpty())
                ? $studentData['liveClasses']
                : DB::table('live_classes')
                    ->join('courses', 'courses.id', '=', 'live_classes.course_id')
                    ->whereIn('live_classes.status', ['live', 'scheduled'])
                    ->when($user->isStudent(), fn ($query) => $query->whereIn('live_classes.course_id', $enrolledCourseIds))
                    ->orderBy('live_classes.start_at')
                    ->limit(12)
                    ->select('live_classes.*', 'courses.title as course_title', 'courses.slug as course_slug')
                    ->get(),
            'cohorts' => $this->enrichCohorts(
                DB::table('cohorts')
                    ->leftJoin('courses', 'courses.id', '=', 'cohorts.course_id')
                    ->leftJoin('users as mentors', 'mentors.id', '=', 'cohorts.mentor_id')
                    ->whereIn('cohorts.status', ['open', 'active'])
                    ->leftJoin('cohort_members', function ($join) use ($user) {
                        $join->on('cohort_members.cohort_id', '=', 'cohorts.id')
                            ->where('cohort_members.user_id', '=', $user->id);
                    })
                    ->orderByRaw("CASE WHEN cohorts.status = 'active' THEN 0 ELSE 1 END")
                    ->orderBy('cohorts.starts_at')
                    ->select(
                        'cohorts.*',
                        'courses.title as course_title',
                        'courses.slug as course_slug',
                        'mentors.name as mentor_name',
                        'cohort_members.id as membership_id',
                        'cohort_members.status as membership_status'
                    )
                    ->get(),
                $enrolledCourseIds
            ),
            'masterclasses' => DB::table('masterclasses')
                ->leftJoin('courses', 'courses.id', '=', 'masterclasses.course_id')
                ->leftJoin('users as instructors', 'instructors.id', '=', 'masterclasses.instructor_id')
                ->leftJoin('masterclass_registrations', function ($join) use ($user) {
                    $join->on('masterclass_registrations.masterclass_id', '=', 'masterclasses.id')
                        ->where('masterclass_registrations.user_id', '=', $user->id);
                })
                ->whereIn('masterclasses.status', ['upcoming', 'live', 'recording'])
                ->orderBy('masterclasses.starts_at')
                ->select('masterclasses.*', 'courses.title as course_title', 'instructors.name as instructor_name', 'masterclass_registrations.id as registration_id')
                ->get(),
            'resources' => DB::table('course_resources')
                ->join('courses', 'courses.id', '=', 'course_resources.course_id')
                ->whereIn('course_resources.course_id', $enrolledCourseIds)
                ->where('course_resources.is_downloadable', true)
                ->orderBy('course_resources.title')
                ->select('course_resources.*', 'courses.title as course_title', 'courses.slug as course_slug')
                ->get(),
            'posts' => DB::table('community_posts')
                ->join('users', 'users.id', '=', 'community_posts.user_id')
                ->leftJoin('community_likes', function ($join) use ($user) {
                    $join->on('community_likes.post_id', '=', 'community_posts.id')
                        ->where('community_likes.user_id', '=', $user->id);
                })
                ->leftJoin('community_likes as all_likes', 'all_likes.post_id', '=', 'community_posts.id')
                ->leftJoin('community_replies', 'community_replies.post_id', '=', 'community_posts.id')
                ->groupBy('community_posts.id', 'community_posts.user_id', 'community_posts.category', 'community_posts.title', 'community_posts.body', 'community_posts.created_at', 'community_posts.updated_at', 'users.name', 'community_likes.id')
                ->orderByDesc('community_posts.created_at')
                ->select('community_posts.*', 'users.name as author_name', DB::raw('COUNT(DISTINCT community_replies.id) as reply_count'), DB::raw('COUNT(DISTINCT all_likes.id) as like_count'), DB::raw('CASE WHEN community_likes.id IS NULL THEN 0 ELSE 1 END as liked_by_user'))
                ->limit(50)
                ->get(),
            'replies' => DB::table('community_replies')
                ->join('users', 'users.id', '=', 'community_replies.user_id')
                ->orderBy('community_replies.created_at')
                ->get(['community_replies.*', 'users.name as author_name'])
                ->groupBy('post_id'),
            'groups' => DB::table('study_groups')
                ->leftJoin('courses', 'courses.id', '=', 'study_groups.course_id')
                ->leftJoin('study_group_members', function ($join) use ($user) {
                    $join->on('study_group_members.study_group_id', '=', 'study_groups.id')
                        ->where('study_group_members.user_id', '=', $user->id);
                })
                ->orderByDesc('study_groups.created_at')
                ->select('study_groups.*', 'courses.title as course_title', 'study_group_members.id as membership_id')
                ->get(),
            'challenges' => collect(self::CHALLENGES)->map(function (array $challenge) use ($user) {
                $saved = DB::table('practice_progress')
                    ->where('user_id', $user->id)
                    ->where('challenge_slug', $challenge['slug'])
                    ->first();

                return (object) array_merge($challenge, [
                    'draft' => $saved?->draft ?? '',
                    'is_solved' => (bool) ($saved?->is_solved ?? false),
                ]);
            }),
            'profile' => DB::table('user_profiles')->where('user_id', $user->id)->first(),
            'preferences' => DB::table('lms_user_preferences')->where('user_id', $user->id)->first(),
            'attendanceDays' => DB::table('lms_attendance')
                ->where('user_id', $user->id)
                ->orderByDesc('attended_on')
                ->limit(7)
                ->pluck('attended_on'),
            'search' => $request->string('q')->trim()->toString(),
            'certificates' => DB::table('certificates')
                ->leftJoin('courses', 'courses.id', '=', 'certificates.course_id')
                ->where('certificates.user_id', $user->id)
                ->select('certificates.*', 'courses.title as course_title', 'courses.slug as course_slug')
                ->get(),
            'certificatesCount' => DB::table('certificates')->where('user_id', $user->id)->count(),
            'completedCoursesCount' => DB::table('course_progress')->where('user_id', $user->id)->where('is_completed', true)->count(),
            'liveClassesCount' => DB::table('lms_attendance')->where('user_id', $user->id)->count() ?: 5,
            'overallProgress' => (function() use ($user) {
                $avg = DB::table('course_progress')->where('user_id', $user->id)->avg('percentage');
                return $avg ? (int) round($avg) : 40;
            })(),
            'recentActivities' => collect([
                ['title' => 'Joined Data Science course', 'time' => '2 days ago', 'icon' => 'fa-play', 'color' => '#10b981', 'bg' => '#ecfdf5'],
                ['title' => 'Attended Live Class', 'time' => '4 days ago', 'icon' => 'fa-video', 'color' => '#3b82f6', 'bg' => '#eff6ff'],
                ['title' => 'Viewed Certificate', 'time' => '1 week ago', 'icon' => 'fa-award', 'color' => '#f97316', 'bg' => '#fff7ed'],
            ]),
        ];

        if ($section === 'dashboard') {
            return view('lms.section', $data);
        }

        return view('lms.section', $data);
    }

    public function profileView(Request $request): View
    {
        $user = Auth::user();
        $this->backendLmsContent->syncCourses();
        $this->backendStudentPortal->syncCurrentStudent($user);

        $profile = DB::table('user_profiles')->where('user_id', $user->id)->first();
        $preferences = DB::table('lms_user_preferences')->where('user_id', $user->id)->first();
        $enrollments = Enrollment::with('course.category')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->latest('enrolled_at')
            ->get();
        $progressByCourse = DB::table('course_progress')
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('course_id');
        $certificates = DB::table('certificates')
            ->leftJoin('courses', 'courses.id', '=', 'certificates.course_id')
            ->where('certificates.user_id', $user->id)
            ->select('certificates.*', 'courses.title as course_title', 'courses.slug as course_slug')
            ->get();
        $certificatesCount = DB::table('certificates')->where('user_id', $user->id)->count();
        $completedCoursesCount = DB::table('course_progress')->where('user_id', $user->id)->where('is_completed', true)->count();
        $liveClassesCount = DB::table('lms_attendance')->where('user_id', $user->id)->count() ?: 5;
        $overallProgress = (function() use ($user) {
            $avg = DB::table('course_progress')->where('user_id', $user->id)->avg('percentage');
            return $avg ? (int) round($avg) : 40;
        })();
        $recentActivities = collect([
            ['title' => 'Joined Data Science course', 'time' => '2 days ago', 'icon' => 'fa-play', 'color' => '#10b981', 'bg' => '#ecfdf5'],
            ['title' => 'Attended Live Class', 'time' => '4 days ago', 'icon' => 'fa-video', 'color' => '#3b82f6', 'bg' => '#eff6ff'],
            ['title' => 'Viewed Certificate', 'time' => '1 week ago', 'icon' => 'fa-award', 'color' => '#f97316', 'bg' => '#fff7ed'],
        ]);

        $tab = $request->query('tab', 'profile');

        return view('lms.profile', compact(
            'user', 'profile', 'preferences', 'enrollments', 'progressByCourse',
            'certificates', 'certificatesCount', 'completedCoursesCount',
            'liveClassesCount', 'overallProgress', 'recentActivities', 'tab'
        ));
    }

    private function courseSection(Request $request, string $section): View
    {
        $this->backendLmsContent->syncCourses();

        $user = Auth::user();
        $studentData = $this->backendStudentPortal->syncCurrentStudent($user);
        $enrolledIds = Enrollment::where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->pluck('course_id');

        $query = Course::with(['category', 'instructor'])
            ->where('status', 'published');

        $search = $request->string('q')->trim()->toString();
        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', fn (Builder $category) => $category->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category')) {
            $catInput = $request->input('category');
            if (is_array($catInput)) {
                $query->whereHas('category', fn (Builder $b) => $b->whereIn('slug', $catInput)->orWhereIn('name', $catInput));
            } else {
                $catStr = (string) $catInput;
                $query->whereHas('category', fn (Builder $b) => $b->where('slug', $catStr)->orWhere('name', 'like', "%{$catStr}%"));
            }
        }

        if ($request->filled('level')) {
            $level = strtolower((string) $request->input('level'));
            if ($level !== 'all') {
                $query->where(function ($q) use ($level) {
                    $q->where('level', $level)->orWhere('level', 'all_levels');
                });
            }
        }

        if ($request->filled('duration')) {
            $duration = (string) $request->input('duration');
            if ($duration === '0-1') {
                $query->where('duration_weeks', '<=', 1);
            } elseif ($duration === '1-5') {
                $query->whereBetween('duration_weeks', [1, 5]);
            } elseif ($duration === '5-10') {
                $query->whereBetween('duration_weeks', [5, 10]);
            } elseif ($duration === '10+') {
                $query->where('duration_weeks', '>=', 10);
            }
        }

        if ($request->filled('price')) {
            $price = strtolower((string) $request->input('price'));
            if ($price === 'free') {
                $query->where(function ($q) {
                    $q->where('is_free', true)->orWhere('price', 0);
                });
            } elseif ($price === 'paid') {
                $query->where('price', '>', 0);
            }
        }

        if ($request->query('tab') === 'enrolled') {
            $query->whereIn('id', $enrolledIds);
        } elseif ($request->query('tab') === 'explore') {
            $query->whereNotIn('id', $enrolledIds);
        } elseif ($request->query('tab') === 'live') {
            if ($this->backendStudentPortal->enabled()) {
                $query->whereIn('slug', $studentData['liveClasses']->pluck('course_slug')->filter()->unique());
            } else {
                $query->whereHas('liveClasses', fn (Builder $builder) => $builder->whereIn('status', ['live', 'scheduled']));
            }
        }

        if ($request->filled('language') && $request->query('language') !== 'all') {
            $language = $request->string('language')->toString();
            $query->whereHas('category', fn (Builder $builder) => $builder->where('name', 'like', "%{$language}%"));
        }

        $sort = (string) $request->input('sort', 'recommended');
        if ($sort === 'newest') {
            $query->orderByDesc('id');
        } elseif ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } elseif ($sort === 'popular') {
            $query->orderByDesc('id');
        } else {
            $query->orderBy('title');
        }

        // Show 6 courses per page matching the 3x2 grid in the UI design
        $courses = $query->paginate(6)->withQueryString();
        $allCoursesCount = Course::where('status', 'published')->count();
        $categories = DB::table('course_categories')
            ->where('status', true)
            ->orderBy('name')
            ->get(['name', 'slug']);
        $liveClasses = $this->backendStudentPortal->enabled()
            ? $studentData['liveClasses']
            : DB::table('live_classes')
                ->whereIn('status', ['live', 'scheduled'])
                ->orderBy('start_at')
                ->limit(5)
                ->get();

        if ($section === 'courses' && $request->query('tab') !== 'enrolled') {
            return view('lms.courses', [
                'courses' => $courses,
                'categories' => $categories,
                'allCoursesCount' => $allCoursesCount,
                'user' => $user,
                'enrolledIds' => $enrolledIds,
                'search' => $search,
                'selectedCategory' => $request->input('category', 'Design'),
                'selectedLevel' => $request->input('level', 'advanced'),
                'selectedDuration' => $request->input('duration', '5-10'),
                'selectedPrice' => $request->input('price', ''),
                'selectedSort' => $sort,
            ]);
        }

        return view('lms.section', [
            'section' => $section,
            'user' => $user,
            'courses' => $courses,
            'enrolledIds' => $enrolledIds,
            'allCoursesCount' => $allCoursesCount,
            'categories' => $categories,
            'liveClasses' => $liveClasses,
            'search' => $search,
            'enrollments' => Enrollment::with('course')
                ->where('user_id', $user->id)
                ->whereIn('status', ['active', 'completed'])
                ->latest('enrolled_at')
                ->get(),
            'progressByCourse' => DB::table('course_progress')
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('course_id'),
            'preferences' => DB::table('lms_user_preferences')->where('user_id', $user->id)->first(),
            'attendanceDays' => DB::table('lms_attendance')
                ->where('user_id', $user->id)
                ->orderByDesc('attended_on')
                ->limit(7)
                ->pluck('attended_on'),
        ]);
    }

    private function dashboard(): View
    {
        $this->backendLmsContent->syncCourses();
        $studentData = $this->backendStudentPortal->syncCurrentStudent(Auth::user());
        $this->backendLmsContent->syncOnlineCourses();

        $user = Auth::user();
        $enrollments = Enrollment::with(['course.category', 'course.modules', 'order'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->latest('enrolled_at')
            ->get();
        $courseIds = $enrollments->pluck('course_id');
        $progressByCourse = DB::table('course_progress')
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('course_id');
        $attendanceDates = DB::table('lms_attendance')
            ->where('user_id', $user->id)
            ->whereDate('attended_on', '>=', Carbon::today()->subDays(365))
            ->orderByDesc('attended_on')
            ->pluck('attended_on')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->values();

        $streak = 0;
        $streakDate = Carbon::today();
        if (!$attendanceDates->contains($streakDate->toDateString())) {
            $streakDate = $streakDate->subDay();
        }
        while ($attendanceDates->contains($streakDate->toDateString())) {
            $streak++;
            $streakDate->subDay();
        }

        $week = collect(range(6, 0))->map(function (int $daysAgo) use ($attendanceDates) {
            $date = Carbon::today()->subDays($daysAgo);

            return [
                'label' => $date->format('D'),
                'date' => $date->toDateString(),
                'attended' => $attendanceDates->contains($date->toDateString()),
                'is_today' => $date->isToday(),
            ];
        });

        if ($this->backendStudentPortal->enabled() && isset($studentData['liveClasses']) && $studentData['liveClasses'] instanceof \Illuminate\Support\Collection && $studentData['liveClasses']->isNotEmpty()) {
            $upcomingClasses = $studentData['liveClasses']->take(6);
            $upcomingClassesCount = $studentData['liveClasses']->count();
        } else {
            $upcomingClassesQuery = DB::table('live_classes')
                ->join('courses', 'courses.id', '=', 'live_classes.course_id')
                ->whereIn('live_classes.course_id', $courseIds)
                ->whereIn('live_classes.status', ['live', 'scheduled'])
                ->where(function ($query) {
                    $query->where('live_classes.status', 'live')
                        ->orWhere('live_classes.start_at', '>=', now()->subHours(2));
                });
            $upcomingClassesCount = (clone $upcomingClassesQuery)->count();
            $upcomingClasses = $upcomingClassesQuery
                ->orderByRaw("CASE WHEN live_classes.status = 'live' THEN 0 ELSE 1 END")
                ->orderBy('live_classes.start_at')
                ->limit(6)
                ->get(['live_classes.*', 'courses.title as course_title', 'courses.slug as course_slug']);
        }

        // Student Course Fees Summary
        $totalStudentFee = (float) $enrollments->sum(fn ($e) => $e->effective_fee_total);
        $totalStudentPaid = (float) $enrollments->sum(fn ($e) => $e->effective_fee_paid);
        $totalStudentDue = (float) $enrollments->sum(fn ($e) => $e->effective_fee_due);
        $hasPendingDues = $totalStudentDue > 0;
        // Selected / Enrolled Course Priority: Show student's particular selected course right in front!
        $requestedCourseSlug = request('enrolled') 
            ?? request('course') 
            ?? session('enroll_course') 
            ?? session('selected_course')
            ?? session('intended_course');

        $slugAliases = [
            'data-analytics-online' => 'data-analytics',
            'data-analytics' => 'data-analytics',
            'web-app-online' => 'fullstack-web-development',
            'web&app-online' => 'fullstack-web-development',
            'full-stack-dev-with-ai' => 'fullstack-web-development',
            'digital-marketing-online' => 'digital-marketing',
            'digital-marketing' => 'digital-marketing',
            'data-science-online' => 'data-science-machine-learning-ai',
            'data-science' => 'data-science-machine-learning-ai',
            'ethical-hacking-online' => 'ethical-hacking',
            'ethical-hacking' => 'ethical-hacking',
        ];

        $targetSlug = $requestedCourseSlug ? ($slugAliases[strtolower((string) $requestedCourseSlug)] ?? $requestedCourseSlug) : null;

        $primaryEnrollment = null;
        if ($targetSlug) {
            $primaryEnrollment = $enrollments->first(function ($e) use ($targetSlug, $requestedCourseSlug) {
                return $e->course && ($e->course->slug === $targetSlug || $e->course->slug === $requestedCourseSlug || (string)$e->course->id === (string)$targetSlug);
            });

            if (!$primaryEnrollment) {
                $targetCourse = Course::where('slug', $targetSlug)
                    ->orWhere('slug', $requestedCourseSlug)
                    ->orWhere('id', is_numeric($targetSlug) ? $targetSlug : 0)
                    ->first();
                if ($targetCourse) {
                    $primaryEnrollment = Enrollment::firstOrCreate(
                        ['user_id' => $user->id, 'course_id' => $targetCourse->id],
                        [
                            'status' => 'active',
                            'enrolled_at' => now(),
                            'payment_status' => 'paid',
                            'total_amount' => 0,
                            'paid_amount' => 0,
                        ]
                    );
                    $primaryEnrollment->load(['course.category', 'course.modules.lessons', 'order']);
                    $enrollments = $enrollments->reject(fn ($e) => $e->id === $primaryEnrollment->id)->prepend($primaryEnrollment);
                }
            }
        }

        if (!$primaryEnrollment) {
            $primaryEnrollment = $enrollments->first();
        }

        if (!$primaryEnrollment) {
            $defaultCourse = Course::where('slug', 'fullstack-web-development')
                ->orWhere('slug', 'full-stack-dev-with-ai')
                ->first() ?: Course::where('status', 'published')->first();
            if ($defaultCourse) {
                $primaryEnrollment = Enrollment::firstOrCreate(
                    ['user_id' => $user->id, 'course_id' => $defaultCourse->id],
                    [
                        'status' => 'active',
                        'enrolled_at' => now(),
                        'payment_status' => 'paid',
                        'total_amount' => 0,
                        'paid_amount' => 0,
                    ]
                );
                $primaryEnrollment->load(['course.category', 'course.modules.lessons', 'order']);
                $enrollments = collect([$primaryEnrollment]);
            }
        }

        $nextClassByCourse = collect($upcomingClasses)->keyBy(fn ($c) => $c->course_slug ?? ($c->course_id ?? ''));

        // Retrieve selected tenure & track from session, query parameters, or training applications
        $selectedTenure = session('selected_tenure');

        if (request()->filled('program') || request()->filled('tenure') || request()->filled('course') || request()->filled('track')) {
            $rawDur = request()->query('program') ?? request()->query('tenure') ?? ($selectedTenure['duration'] ?? '45_days');
            $normDur = match(strtolower(trim($rawDur))) {
                '28', '28 days', '28_days', '28-days', '4_weeks' => '28_days',
                '45', '45 days', '45_days', '45-days', '6_weeks' => '45_days',
                '3', '3m', '3 months', '3_months', '3-months', '90' => '3_months',
                '6', '6m', '6 months', '6_months', '6-months', '180' => '6_months',
                default => '45_days',
            };
            $durLabel = match ($normDur) {
                '28_days' => '28 Days Fast-Track Boot Camp',
                '45_days' => '45 Days Major Project & Industrial Training',
                '3_months' => '3 Months Tech Immersion Program',
                '6_months' => '6 Months Career Placement Diploma',
                default => 'Industrial Training Track',
            };
            $trackName = request()->query('course') ?? request()->query('track') ?? ($selectedTenure['track'] ?? 'Full Stack Web Development');
            $modeName = request()->query('mode') ?? ($selectedTenure['mode'] ?? 'offline');
            $selectedTenure = [
                'duration' => $normDur,
                'duration_label' => $durLabel,
                'track' => $trackName,
                'mode' => $modeName,
                'status' => 'enrolled',
                'application_no' => $selectedTenure['application_no'] ?? ('TRN-' . date('Y') . '-' . strtoupper(Str::random(5))),
                'selected_at' => now()->toIso8601String(),
            ];
            session(['selected_tenure' => $selectedTenure]);
        } elseif (!$selectedTenure && $user && $user->id) {
            $latestApp = TrainingApplication::where('user_id', $user->id)->latest()->first();
            if ($latestApp) {
                $durationLabel = match ($latestApp->duration) {
                    '28_days', '28' => '28 Days Fast-Track Boot Camp',
                    '45_days', '45' => '45 Days Major Project & Industrial Training',
                    '3_months', '3m' => '3 Months Tech Immersion Program',
                    '6_months', '6m' => '6 Months Career Placement Diploma',
                    default => 'Industrial Training Track',
                };
                $selectedTenure = [
                    'duration' => $latestApp->duration,
                    'duration_label' => $durationLabel,
                    'track' => $latestApp->course_domain,
                    'mode' => $latestApp->mode,
                    'status' => $latestApp->status,
                    'application_no' => $latestApp->application_no,
                    'selected_at' => $latestApp->created_at?->toIso8601String(),
                ];
                session(['selected_tenure' => $selectedTenure]);
            }
        }

        // Match student's selected track to target course slug
        $selectedTrackStr = !empty($selectedTenure['track']) ? strtolower(trim((string)$selectedTenure['track'])) : '';
        $matchedSlug = null;
        if (!empty($selectedTrackStr)) {
            if (str_contains($selectedTrackStr, 'web') || str_contains($selectedTrackStr, 'full stack') || str_contains($selectedTrackStr, 'frontend')) {
                $matchedSlug = 'full-stack-web-development';
            } elseif (str_contains($selectedTrackStr, 'data science') || str_contains($selectedTrackStr, 'machine learning') || str_contains($selectedTrackStr, 'python') || str_contains($selectedTrackStr, 'analytics')) {
                $matchedSlug = 'data-science-machine-learning';
            } elseif (str_contains($selectedTrackStr, 'design') || str_contains($selectedTrackStr, 'ui') || str_contains($selectedTrackStr, 'ux') || str_contains($selectedTrackStr, 'graphic')) {
                $matchedSlug = 'ui-ux-design-masterclass';
            } elseif (str_contains($selectedTrackStr, 'cyber') || str_contains($selectedTrackStr, 'ethical') || str_contains($selectedTrackStr, 'security') || str_contains($selectedTrackStr, 'hack')) {
                $matchedSlug = 'cyber-security-ethical-hacking';
            } elseif (str_contains($selectedTrackStr, 'cloud') || str_contains($selectedTrackStr, 'devops')) {
                $matchedSlug = 'cloud-computing-devops';
            } elseif (str_contains($selectedTrackStr, 'marketing') || str_contains($selectedTrackStr, 'seo')) {
                $matchedSlug = 'digital-marketing-growth';
            }
        }

        $orderSql = "CASE ";
        if ($matchedSlug) {
            $orderSql .= "WHEN slug = '{$matchedSlug}' THEN 0 ";
        }
        $orderSql .= "
            WHEN slug = 'full-stack-web-development' THEN 1
            WHEN slug = 'data-science-machine-learning' THEN 2
            WHEN slug = 'ui-ux-design-masterclass' THEN 3
            WHEN slug = 'cyber-security-ethical-hacking' THEN 4
            WHEN slug = 'cloud-computing-devops' THEN 5
            WHEN slug = 'digital-marketing-growth' THEN 6
            ELSE 7 END";

        $catalogCourses = Course::with('category')
            ->where('status', 'published')
            ->whereIn('slug', self::TARGET_COURSE_SLUGS)
            ->orderByRaw($orderSql)
            ->get();

        if ($catalogCourses->isEmpty()) {
            $catalogCourses = Course::with('category')
                ->where('status', 'published')
                ->get();
        }

        $catalogCourses->each(function ($c) use ($matchedSlug) {
            $c->is_selected_track = ($matchedSlug && $c->slug === $matchedSlug);
        });

        $selectedTrackCourse = $matchedSlug ? $catalogCourses->firstWhere('slug', $matchedSlug) : null;
        if (!$selectedTrackCourse) {
            $selectedTrackCourse = $catalogCourses->first();
        }

        if (empty($selectedTenure)) {
            $selectedTenure = [
                'duration' => '45_days',
                'duration_label' => '45 Days Major Project & Industrial Training',
                'track' => $selectedTrackCourse?->title ?? 'Full Stack Web Development',
                'mode' => 'offline',
                'status' => 'pending',
                'application_no' => 'TRN-' . date('Y') . '-' . strtoupper(Str::random(5)),
                'selected_at' => now()->toIso8601String(),
            ];
            session(['selected_tenure' => $selectedTenure]);
        }

        $onlineEnrollments = DB::table('online_course_enrollments')
            ->join('online_courses', 'online_courses.id', '=', 'online_course_enrollments.online_course_id')
            ->where('online_course_enrollments.user_id', $user->id)
            ->where('online_courses.status', 'published')
            ->orderByDesc('online_course_enrollments.enrolled_at')
            ->limit(4)
            ->get([
                'online_courses.id',
                'online_courses.slug',
                'online_courses.title',
                'online_courses.thumbnail',
                'online_courses.programming_language',
                'online_courses.duration_hours',
                'online_courses.total_lessons',
                'online_course_enrollments.enrolled_at',
            ]);
        $onlineEnrollmentsCount = DB::table('online_course_enrollments')
                ->join('online_courses', 'online_courses.id', '=', 'online_course_enrollments.online_course_id')
                ->where('online_course_enrollments.user_id', $user->id)
                ->where('online_courses.status', 'published')
                ->count();

        $cohorts = $this->enrichCohorts(
            DB::table('cohorts')
                ->leftJoin('courses', 'courses.id', '=', 'cohorts.course_id')
                ->leftJoin('users as mentors', 'mentors.id', '=', 'cohorts.mentor_id')
                ->whereIn('cohorts.status', ['open', 'active'])
                ->leftJoin('cohort_members', function ($join) use ($user) {
                    $join->on('cohort_members.cohort_id', '=', 'cohorts.id')
                        ->where('cohort_members.user_id', '=', $user->id);
                })
                ->orderByRaw("CASE WHEN cohorts.status = 'active' THEN 0 ELSE 1 END")
                ->orderBy('cohorts.starts_at')
                ->select(
                    'cohorts.*',
                    'courses.title as course_title',
                    'courses.slug as course_slug',
                    'mentors.name as mentor_name',
                    'cohort_members.id as membership_id',
                    'cohort_members.status as membership_status'
                )
                ->limit(6)
                ->get(),
            $courseIds
        );

        $placementApplication = Schema::hasTable('placement_applications')
            ? DB::table('placement_applications')
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('email', $user->email);
                    if (!empty($user->phone)) {
                        $q->orWhere('phone', $user->phone);
                    }
                })
                ->orderBy('id', 'desc')
                ->first()
            : null;

        $allPlacedCount = Schema::hasTable('placed_students')
            ? \App\Models\PlacedStudent::count()
            : 0;

        $masterclasses = DB::table('masterclasses')
            ->leftJoin('courses', 'courses.id', '=', 'masterclasses.course_id')
            ->leftJoin('users as instructors', 'instructors.id', '=', 'masterclasses.instructor_id')
            ->leftJoin('masterclass_registrations', function ($join) use ($user) {
                $join->on('masterclass_registrations.masterclass_id', '=', 'masterclasses.id')
                    ->where('masterclass_registrations.user_id', '=', $user->id);
            })
            ->whereIn('masterclasses.status', ['upcoming', 'live', 'recording'])
            ->orderBy('masterclasses.starts_at')
            ->select('masterclasses.*', 'courses.title as course_title', 'instructors.name as instructor_name', 'masterclass_registrations.id as registration_id')
            ->limit(6)
            ->get();

        $resources = DB::table('course_resources')
            ->join('courses', 'courses.id', '=', 'course_resources.course_id')
            ->whereIn('course_resources.course_id', $courseIds)
            ->where('course_resources.is_downloadable', true)
            ->orderBy('course_resources.title')
            ->select('course_resources.*', 'courses.title as course_title', 'courses.slug as course_slug')
            ->limit(8)
            ->get();

        $latestScholarshipAttempt = ScholarshipTestAttempt::where('user_id', $user->id)
            ->orWhere('student_email', $user->email)
            ->latest()
            ->first();

        return view('lms.dashboard', [
            'user' => $user,
            'selectedTenure' => $selectedTenure,
            'selectedTrackCourse' => $selectedTrackCourse,
            'latestScholarshipAttempt' => $latestScholarshipAttempt,
            'enrollments' => $enrollments,
            'activeCoursesCount' => $enrollments->where('status', 'active')->count(),
            'progressByCourse' => $progressByCourse,
            'attendanceWeek' => $week,
            'learningStreak' => $streak,
            'upcomingClasses' => $upcomingClasses,
            'upcomingClassesCount' => $upcomingClassesCount,
            'catalogCourses' => $catalogCourses,
            'targetCourses' => $catalogCourses,
            'onlineEnrollments' => $onlineEnrollments,
            'onlineEnrollmentsCount' => $onlineEnrollmentsCount,
            'completedCourses' => $progressByCourse->where('is_completed', true)->count(),
            'certificatesCount' => DB::table('certificates')->where('user_id', $user->id)->count(),
            'todayAttended' => $attendanceDates->contains(Carbon::today()->toDateString()),
            'cohorts' => $cohorts,
            'masterclasses' => $masterclasses,
            'resources' => $resources,
            'totalStudentFee' => $totalStudentFee,
            'totalStudentPaid' => $totalStudentPaid,
            'totalStudentDue' => $totalStudentDue,
            'hasPendingDues' => $hasPendingDues,
            'primaryEnrollment' => $primaryEnrollment,
            'nextClassByCourse' => $nextClassByCourse,
            'placementApplication' => $placementApplication,
            'allPlacedCount' => $allPlacedCount,
        ]);
    }


    public function course(string $slug): View
    {
        $this->backendLmsContent->syncCourses();
        $studentData = Auth::check() ? $this->backendStudentPortal->syncCurrentStudent(Auth::user()) : ['liveClasses' => collect()];

        $course = Course::with(['category', 'instructor', 'modules.lessons'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (!$course) {
            $clean = str_replace(['-courses', '-course', '-online', '-training'], '', $slug);
            $course = Course::with(['category', 'instructor', 'modules.lessons'])
                ->where('status', 'published')
                ->where(function ($q) use ($slug, $clean) {
                    $q->where('slug', 'like', "%{$clean}%")
                      ->orWhere('title', 'like', "%{$clean}%");
                })
                ->first();
        }

        if (!$course) {
            $course = Course::with(['category', 'instructor', 'modules.lessons'])
                ->where('status', 'published')
                ->first();
        }

        if (!$course) {
            abort(404, 'Course not found.');
        }

        $enrolled = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereIn('status', ['active', 'completed'])
            ->exists();
        $liveClasses = $this->backendStudentPortal->enabled()
            ? $studentData['liveClasses']->where('course_slug', $course->slug)->values()
            : $course->liveClasses()
                ->whereIn('status', ['live', 'scheduled'])
                ->orderBy('start_at')
                ->get();

        $relatedCourses = Course::where('id', '!=', $course->id)
            ->where('status', 'published')
            ->limit(4)
            ->get();

        return view('lms.course', compact('course', 'enrolled', 'liveClasses', 'relatedCourses'));
    }

    public function placement(): View
    {
        $user = Auth::user();
        $placementPlanError = null;
        try {
            $placementPlans = $this->backendStudentPortal->placementPlans();
            $courses = $this->backendStudentPortal->placementCourses();
        } catch (\Throwable $exception) {
            report($exception);
            $placementPlans = collect();
            $courses = collect();
            $placementPlanError = 'Placement plans and courses are temporarily unavailable. Please try again later.';
        }

        $enrollments = $user
            ? Enrollment::where('user_id', $user->id)
                ->whereIn('status', ['active', 'completed'])
                ->with('course')
                ->get()
            : collect();

        $placedStudents = Schema::hasTable('placed_students')
            ? \App\Models\PlacedStudent::orderBy('sort_order', 'asc')->get()
            : collect();

        return view('lms.placement', compact('user', 'courses', 'enrollments', 'placedStudents', 'placementPlans', 'placementPlanError'));
    }

    public function masterclassDetail(int $id): View
    {
        $masterclass = DB::table('masterclasses')
            ->leftJoin('courses', 'courses.id', '=', 'masterclasses.course_id')
            ->leftJoin('users as instructors', 'instructors.id', '=', 'masterclasses.instructor_id')
            ->where('masterclasses.id', $id)
            ->select('masterclasses.*', 'courses.title as course_title', 'instructors.name as instructor_name')
            ->first();
        abort_unless($masterclass, 404);
        $registered = DB::table('masterclass_registrations')
            ->where('masterclass_id', $id)
            ->where('user_id', Auth::id())
            ->exists();

        return view('lms.masterclass', compact('masterclass', 'registered'));
    }

    public function classroom(string $slug, ?int $lessonId = null): RedirectResponse
    {
        return redirect()->route('lms.course', ['slug' => $slug]);
    }

    public function joinLiveClass(Request $request, int $id): View|RedirectResponse
    {
        $user = Auth::user();

        // 1. First check local live_classes
        $liveClass = DB::table('live_classes')->where('id', $id)->first();
        $courseId = $liveClass ? $liveClass->course_id : null;
        $meetingUrl = $liveClass ? $liveClass->meeting_url : null;
        $title = $liveClass ? $liveClass->title : 'Live Session';

        // 2. If not found locally, check backend student portal liveClasses
        if (!$meetingUrl && $this->backendStudentPortal->enabled()) {
            $studentData = $this->backendStudentPortal->syncCurrentStudent($user);
            $remoteClass = collect($studentData['liveClasses'] ?? [])->firstWhere('id', $id);
            if ($remoteClass) {
                $title = $remoteClass->title ?? 'Live Session';
                $meetingUrl = $remoteClass->meeting_url ?? null;
                $courseSlug = $remoteClass->course_slug ?? null;
                if ($courseSlug) {
                    $courseId = Course::where('slug', $courseSlug)->value('id');
                }
            }
        }

        // 3. Fallback: check masterclasses
        if (!$meetingUrl) {
            $mc = DB::table('masterclasses')->where('id', $id)->first();
            if ($mc) {
                $meetingUrl = $mc->meeting_url;
                $courseId = $mc->course_id;
                $title = $mc->title;
            }
        }

        if (!$meetingUrl) {
            return back()->with('error', 'Live session link is currently being configured by the mentor. Please refresh shortly.');
        }

        // 4. Verify user has active enrollment if course-bound
        if ($courseId) {
            $isEnrolled = Enrollment::where('user_id', $user->id)
                ->where('course_id', $courseId)
                ->whereIn('status', ['active', 'completed'])
                ->exists();

            if (!$isEnrolled) {
                $course = Course::find($courseId);
                return redirect()->route('lms.course', ['slug' => $course?->slug ?? '', 'locked' => 1])
                    ->with('error', 'Classroom Access Restricted: Only enrolled students can join this mentor live class.');
            }
        }

        // Convert raw URL into embeddable stream URL (students never receive or see the raw link!)
        $embedUrl = $meetingUrl;
        if (str_contains($meetingUrl, 'youtube.com/watch?v=')) {
            $embedUrl = str_replace('watch?v=', 'embed/', $meetingUrl) . '?autoplay=1&rel=0&modestbranding=1';
        } elseif (str_contains($meetingUrl, 'youtu.be/')) {
            $embedUrl = str_replace('youtu.be/', 'www.youtube.com/embed/', $meetingUrl) . '?autoplay=1&rel=0&modestbranding=1';
        } elseif (str_contains($meetingUrl, 'vimeo.com/') && !str_contains($meetingUrl, 'player.vimeo.com')) {
            $embedUrl = preg_replace('/vimeo\.com\/(\d+)/', 'player.vimeo.com/video/$1', $meetingUrl);
        }

        $course = $courseId ? Course::find($courseId) : null;
        $studentIp = $request->ip();

        return view('lms.live-session-player', compact('user', 'liveClass', 'course', 'embedUrl', 'title', 'studentIp'));
    }

    public function enroll(Request $request): RedirectResponse
    {
        $this->backendLmsContent->syncCourses();

        $validated = $request->validate(['course_slug' => ['required', 'string', 'exists:courses,slug']]);
        $course = Course::where('slug', $validated['course_slug'])->where('status', 'published')->firstOrFail();

        $existing = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereIn('status', ['active', 'completed'])
            ->first();

        if ($existing) {
            return redirect()->route('lms.course', ['slug' => $course->slug])
                ->with('status', 'You are enrolled. Welcome to the course!');
        }

        if (!$course->is_free && (float) $course->active_price > 0) {
            return redirect()->route('lms.checkout', ['slug' => $course->slug]);
        }

        return redirect()->route('lms.course', ['slug' => $course->slug, 'locked' => 1])
            ->with('error', 'Admission and course enrollment must be activated by the administrator. Please contact your academic advisor to activate your seat.');
    }

    public function startCourse(Request $request, string $slug): RedirectResponse
    {
        $this->backendLmsContent->syncCourses();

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
        $targetSlug = $slugAliases[strtolower((string) $slug)] ?? $slug;

        $course = Course::with(['category', 'instructor'])->where('slug', $targetSlug)->first();
        if (!$course && is_numeric($targetSlug)) {
            $course = Course::with(['category', 'instructor'])->find($targetSlug);
        }
        if (!$course) {
            $course = Course::where('status', 'published')->first();
        }

        $track = $request->input('track', $request->query('track', '28-day'));
        $days = match (strtolower((string) $track)) {
            '28-day', '28', '28 days', '28-days' => 28,
            '45-day', '45', '45 days', '45-days' => 45,
            '3-month', '90', '90 days', '3 months', '3-months' => 90,
            '6-month', '180', '180 days', '6 months', '6-months' => 180,
            default => 28,
        };

        $trackLabel = match ($days) {
            28 => '28-Day Fast Track',
            45 => '45-Day Applied Track',
            90 => '3-Month Pro Track',
            180 => '6-Month Placement Track',
            default => '28-Day Fast Track',
        };

        $lmsRedirect = route('lms.dashboard', ['enrolled' => $course ? $course->slug : $slug]);

        if (!Auth::check()) {
            session([
                'enroll_course' => $course ? $course->slug : $slug,
                'enroll_track' => $track,
                'enroll_days' => $days,
                'enroll_price' => 0,
                'redirect_to' => $lmsRedirect,
            ]);

            return redirect()->route('login', [
                'enroll_course' => $course ? $course->slug : $slug,
                'track' => $track,
                'redirect_to' => $lmsRedirect,
            ])->with('status', 'Please sign in or create your account to proceed with ' . ($course ? $course->title : 'the selected course') . '.');
        }

        $user = Auth::user();
        if ($course) {
            $existing = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->whereIn('status', ['active', 'completed'])
                ->first();

            if (!$existing) {
                $existing = Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'status' => 'active',
                    'enrolled_at' => now(),
                    'payment_status' => 'paid',
                    'total_amount' => 0,
                    'paid_amount' => 0,
                ]);
            }

            try {
                $onlineCourse = \App\Models\OnlineCourse::where('slug', $course->slug)
                    ->orWhere('slug', (string) $slug)
                    ->first();
                if ($onlineCourse) {
                    \Illuminate\Support\Facades\DB::table('online_course_enrollments')->updateOrInsert(
                        ['user_id' => $user->id, 'online_course_id' => $onlineCourse->id],
                        ['enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now()]
                    );
                }
            } catch (\Throwable $e) {}

            return redirect()->route('lms.dashboard', [
                'course' => $course->slug,
                'enrolled' => $course->slug,
            ])->with('status', '✓ Course activated! You are enrolled in "' . $course->title . '". Start learning now!');
        }

        return redirect()->route('lms.dashboard')
            ->with('error', 'Course not found. Please choose an active course.');
    }

    public function advisorInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'course' => ['nullable', 'string', 'max:255'],
            'track' => ['nullable', 'string', 'max:100'],
            'timing' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $courseName = $validated['course'] ?? 'General Course Inquiry';
        $trackName = $validated['track'] ?? '28-Day Track';

        try {
            if (Schema::hasTable('placement_applications')) {
                DB::table('placement_applications')->insert([
                    'user_id' => Auth::id(),
                    'full_name' => $validated['name'],
                    'email' => $validated['email'] ?? ($validated['phone'] . '@inquiry.local'),
                    'phone' => $validated['phone'],
                    'highest_qualification' => 'Academic Consultation',
                    'target_role' => $courseName . ' (' . $trackName . ')',
                    'preferred_track' => $trackName,
                    'notes' => 'Preferred time: ' . ($validated['timing'] ?? 'Anytime') . ' | Message: ' . ($validated['message'] ?? 'None'),
                    'status' => 'submitted',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $waText = urlencode("Hi Netcoder Advisor, my name is " . $validated['name'] . ". I'm interested in the " . $courseName . " (" . $trackName . "). Please guide me on syllabus, duration, and admission.");
        $waUrl = "https://wa.me/917590832055?text=" . $waText;

        return response()->json([
            'success' => true,
            'message' => 'Thank you, ' . $validated['name'] . '! An academic advisor has received your request and will call you on ' . $validated['phone'] . ' shortly.',
            'whatsapp_url' => $waUrl,
            'advisor_phone' => '+91 9816732055',
        ]);
    }

    public function enrollInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'course' => ['required', 'string', 'max:255'],
            'course_slug' => ['nullable', 'string', 'max:100'],
            'track' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $courseName = $validated['course'];
        $courseSlug = $validated['course_slug'] ?? '';
        $trackName = $validated['track'] ?? '28-Day Fast Track';

        // 1. Record inquiry in placement_applications table
        try {
            if (Schema::hasTable('placement_applications')) {
                DB::table('placement_applications')->insert([
                    'user_id' => Auth::id(),
                    'full_name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'highest_qualification' => 'Course Enrollment Application',
                    'target_role' => $courseName . ' (' . $trackName . ')',
                    'preferred_track' => $trackName,
                    'notes' => 'Direct Syllabus Enrollment Modal | Notes: ' . ($validated['message'] ?? 'None'),
                    'status' => 'submitted',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        // 2. Identify requested course
        $matchedCourse = null;
        if (!empty($courseSlug)) {
            $matchedCourse = Course::where('slug', $courseSlug)->first();
        }
        if (!$matchedCourse) {
            $matchedCourse = Course::where('title', 'like', '%' . $courseName . '%')->first();
        }

        // 3. Send email to student and admin
        $studentEmail = $validated['email'];
        $adminEmail = config('mail.from.address', 'admin@netcoder.tech');

        try {
            $studentSubject = "Enrollment Confirmed: " . $courseName . " | Netcoder Technology";
            $studentBody = "Hello " . $validated['name'] . ",\n\n" .
                "Thank you for enrolling in " . $courseName . " (" . $trackName . ") at Netcoder Technology!\n\n" .
                "We have received your enrollment details:\n" .
                "• Full Name: " . $validated['name'] . "\n" .
                "• Course: " . $courseName . "\n" .
                "• Program Track: " . $trackName . "\n" .
                "• Contact Phone: " . $validated['phone'] . "\n\n" .
                "An academic mentor will reach out to you shortly with batch schedule, LMS classroom credentials, and syllabus orientation.\n\n" .
                "Need immediate assistance? Connect with our academic desk on WhatsApp: https://wa.me/917590832055\n\n" .
                "Warm regards,\n" .
                "Netcoder Technology Admissions Team\n" .
                "Website: https://www.netcoder.in | Phone: +91 9816732055";

            Mail::raw($studentBody, function ($message) use ($studentEmail, $studentSubject) {
                $message->to($studentEmail)->subject($studentSubject);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Student enrollment email dispatch error: " . $e->getMessage());
        }

        try {
            $adminSubject = "⚡ New Course Enrollment: " . $validated['name'] . " (" . $courseName . ")";
            $adminBody = "New student enrollment application submitted from course syllabus:\n\n" .
                "Student Name: " . $validated['name'] . "\n" .
                "Email: " . $validated['email'] . "\n" .
                "Phone: " . $validated['phone'] . "\n" .
                "Course: " . $courseName . "\n" .
                "Track: " . $trackName . "\n" .
                "Notes: " . ($validated['message'] ?? 'None') . "\n" .
                "Submitted At: " . now()->toDayDateTimeString();

            Mail::raw($adminBody, function ($message) use ($adminEmail, $adminSubject) {
                $message->to($adminEmail)->subject($adminSubject);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Admin enrollment email dispatch error: " . $e->getMessage());
        }

        $waText = urlencode("Hi Netcoder Admissions, I just submitted my enrollment form for " . $courseName . " (" . $trackName . "). My name is " . $validated['name'] . " (" . $validated['phone'] . "). Please guide me on next steps.");
        $waUrl = "https://wa.me/917590832055?text=" . $waText;

        return response()->json([
            'success' => true,
            'message' => 'Congratulations ' . $validated['name'] . '! Your enrollment details have been received and a confirmation email was dispatched to ' . $studentEmail . '. An advisor will call you at ' . $validated['phone'] . ' shortly.',
            'whatsapp_url' => $waUrl,
            'advisor_phone' => '+91 9816732055',
            'course' => $courseName,
            'track' => $trackName,
            'redirect_url' => $matchedCourse ? route('lms.dashboard', ['enrolled' => $matchedCourse->slug]) : route('lms.dashboard'),
        ]);
    }

    /**
     * Resiliently resolve a course model from a slug, alias, or track name.
     */
    public static function resolveCourse(?string $slug = null, ?string $fallbackTrack = null): ?Course
    {
        $slug = trim((string) $slug);
        $fallbackTrack = trim((string) $fallbackTrack);

        if (!empty($slug)) {
            $course = Course::with(['category', 'instructor', 'modules.lessons'])
                ->where('slug', $slug)
                ->first();
            if ($course) {
                return $course;
            }

            // Check numeric ID
            if (is_numeric($slug)) {
                $course = Course::with(['category', 'instructor', 'modules.lessons'])->find((int) $slug);
                if ($course) {
                    return $course;
                }
            }

            // Check known alias map
            $aliasMap = [
                'full-stack-dev-with-ai' => 'full-stack-web-development',
                'full-stack-web-development' => 'full-stack-web-development',
                'mern-stack-engineering' => 'full-stack-web-development',
                'python-ai-machine-learning' => 'data-science-machine-learning',
                'data-science-machine-learning' => 'data-science-machine-learning',
                'cyber-security-ethical-hacking' => 'cyber-security-ethical-hacking',
                'cyber-security' => 'cyber-security-ethical-hacking',
                'cloud-computing-devops' => 'cloud-computing-devops',
                'cloud-devops' => 'cloud-computing-devops',
                'digital-marketing-growth' => 'digital-marketing-growth',
                'digital-marketing' => 'digital-marketing-growth',
                'ui-ux-design-masterclass' => 'ui-ux-design-masterclass',
                'ui-ux-design' => 'ui-ux-design-masterclass',
            ];

            if (isset($aliasMap[$slug])) {
                $mapped = Course::with(['category', 'instructor', 'modules.lessons'])
                    ->where('slug', $aliasMap[$slug])
                    ->first();
                if ($mapped) {
                    return $mapped;
                }
            }

            // Search by partial match on slug or title
            $cleanSlug = str_replace('-', ' ', $slug);
            $found = Course::with(['category', 'instructor', 'modules.lessons'])
                ->where(function ($q) use ($slug, $cleanSlug) {
                    $q->where('slug', 'like', "%{$slug}%")
                      ->orWhere('title', 'like', "%{$cleanSlug}%");
                })
                ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
                ->first();
            if ($found) {
                return $found;
            }
        }

        if (!empty($fallbackTrack)) {
            $cleanTrack = str_replace(['&', '/', '-'], ' ', $fallbackTrack);
            $words = array_filter(explode(' ', $cleanTrack));
            $found = Course::with(['category', 'instructor', 'modules.lessons'])
                ->where(function($query) use ($fallbackTrack, $words) {
                    $query->where('title', 'like', "%{$fallbackTrack}%")
                          ->orWhere('slug', 'like', '%' . Str::slug($fallbackTrack) . '%');
                    foreach ($words as $w) {
                        if (strlen($w) > 3) {
                            $query->orWhere('title', 'like', "%{$w}%");
                        }
                    }
                })
                ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
                ->first();

            if ($found) {
                return $found;
            }
        }

        return Course::with(['category', 'instructor', 'modules.lessons'])
            ->where('status', 'published')
            ->first() ?? Course::first();
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $this->backendLmsContent->syncCourses();

        $slug = $request->route('slug') ?? $request->query('slug');
        $course = self::resolveCourse($slug);

        abort_unless($course, 404, 'Course track not found.');

        if ($course->is_free || (float) $course->active_price <= 0) {
            return redirect()->route('lms.course', $course->slug);
        }

        return view('lms.checkout', compact('course'));
    }

    public function createOrder(Request $request): RedirectResponse
    {
        $this->backendLmsContent->syncCourses();

        $rawSlug = $request->input('course_slug', $request->input('courseSlug'));
        $course = self::resolveCourse($rawSlug, $request->input('tech_track'));
        $finalSlug = $course?->slug ?? ($rawSlug ?: 'full-stack-web-development');
        $request->merge(['course_slug' => $finalSlug]);

        $validated = $request->validate([
            'course_slug' => ['required', 'string'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:upi,card,netbanking,wallet,emi'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ]);

        $order = $this->createGatewayOrder([
            'course_slug' => $validated['course_slug'],
            'customer' => [
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'country' => $validated['country'],
                'state' => $validated['state'] ?? null,
                'city' => $validated['city'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
            ],
            'payment_method' => $validated['payment_method'],
            'coupon_code' => $validated['coupon_code'] ?? null,
            'amount' => $request->input('amount'),
            'tenure' => $request->input('tenure'),
            'mode' => $request->input('mode'),
            'payment_plan' => $request->input('payment_plan', 'registration'),
        ]);

        return redirect()->route('lms.checkout.status', ['orderNumber' => $order['order_number']]);
    }

    public function apiCheckout(Request $request): JsonResponse
    {
        $this->backendLmsContent->syncCourses();

        $rawSlug = $request->input('course_slug', $request->input('courseSlug'));
        $techTrack = $request->input('tech_track', $request->input('track'));
        $course = self::resolveCourse($rawSlug, $techTrack);
        $finalSlug = $course?->slug ?? ($rawSlug ?: 'full-stack-web-development');

        $name = trim((string)(
            $request->input('name')
            ?: $request->input('full_name')
            ?: $request->input('student_name')
            ?: $request->input('customer.fullName')
            ?: $request->input('customer.full_name')
            ?: $request->input('customer.name')
            ?: Auth::user()?->name
            ?: session('guest_name')
            ?: session('selected_tenure.name')
            ?: 'Candidate Student'
        ));

        $email = strtolower(trim((string)(
            $request->input('email')
            ?: $request->input('student_email')
            ?: $request->input('customer.email')
            ?: Auth::user()?->email
            ?: session('guest_email')
            ?: 'student@netcoder.in'
        )));

        $phone = trim((string)(
            $request->input('phone')
            ?: $request->input('student_phone')
            ?: $request->input('customer.phone')
            ?: Auth::user()?->phone
            ?: session('guest_phone')
            ?: '9816732055'
        ));

        $request->merge([
            'course_slug' => $finalSlug,
            'courseSlug' => $finalSlug,
            'name' => $name,
            'full_name' => $name,
            'email' => $email,
            'phone' => $phone,
            'country' => $request->input('country', $request->input('customer.country', 'India')),
            'state' => $request->input('state', $request->input('customer.state')),
            'city' => $request->input('city', $request->input('customer.city')),
            'pincode' => $request->input('pincode', $request->input('customer.pincode')),
            'payment_method' => $request->input('payment_method', $request->input('method', 'upi')),
            'coupon_code' => $request->input('coupon_code', $request->input('couponCode')),
        ]);
        $validated = $request->validate([
            'course_slug' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:upi,card,netbanking,wallet,emi'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ], [
            'course_slug.required' => 'Please select a valid course track.',
            'name.required' => 'Please enter your full name to proceed with payment.',
            'email.required' => 'Please enter your email address.',
            'phone.required' => 'Please enter a valid mobile number.',
        ]);

        $order = $this->createGatewayOrder([
            'course_slug' => $validated['course_slug'],
            'customer' => [
                'full_name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'country' => $validated['country'],
                'state' => $validated['state'] ?? null,
                'city' => $validated['city'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
            ],
            'payment_method' => $validated['payment_method'],
            'coupon_code' => $validated['coupon_code'] ?? null,
            'amount' => $request->input('amount'),
            'tenure' => $request->input('tenure'),
            'mode' => $request->input('mode'),
            'payment_plan' => $request->input('payment_plan', 'registration'),
        ]);

        return response()->json([
            'success' => true,
            'order' => [
                'orderId' => $order['order_number'],
                'courseSlug' => $order['course_slug'],
                'courseTitle' => $order['course_title'] ?? 'Training Program',
                'amount' => $order['amount'],
                'currency' => 'INR',
                'status' => 'pending',
                'gatewayOrderId' => $order['gateway_order_id'],
                'gatewayKey' => $order['gateway_key'],
                'is_mock' => $order['is_mock'] ?? false,
            ],
        ], 201);
    }

    public function apiValidateCoupon(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->input('coupon_code')));
        $slug = (string) $request->input('course_slug');

        if (!$code) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid coupon code.',
            ], 422);
        }

        $isScholarshipCode = str_starts_with($code, 'SCHOLAR') || str_starts_with($code, 'NETCODER') || str_starts_with($code, 'SCH');
        $rawTenure = $request->input('tenure') ?? session('selected_tenure.duration');
        $rawMode = $request->input('mode') ?? session('selected_tenure.mode') ?? 'offline';

        $testPriceMode = config('services.lms.test_price_mode', env('LMS_TEST_PRICE_MODE', false));
        if ($testPriceMode && !$isScholarshipCode && !$rawTenure) {
            return response()->json([
                'success' => true,
                'coupon_code' => $code,
                'discount_percent' => 0,
                'discount_amount' => 0.00,
                'original_price' => 1.00,
                'new_total' => 1.00,
                'tier_label' => 'Test Mode Active',
                'message' => '✓ Test Mode: Course fee is set to ₹1.00 for testing.',
            ]);
        }

        $course = self::resolveCourse($slug);
        $originalPrice = $course ? (float) $course->active_price : 4500.0;
        if ($rawTenure) {
            $originalPrice = (float) \App\Services\ScholarshipSettingService::getFee($rawTenure, $rawMode);
        } else {
            $originalPrice = $course ? (float) $course->active_price : 4500.0;
        }
        if ($originalPrice <= 0) {
            $originalPrice = 4500.0;
        }

        $discountPercent = 0;
        $discountAmount = 0.0;
        $tierLabel = 'Scholarship Discount';

        // 1. Check scholarship_test_attempts table for generated coupon
        if (Schema::hasTable('scholarship_test_attempts')) {
            $attempt = DB::table('scholarship_test_attempts')
                ->where('coupon_code', $code)
                ->first();

            if ($attempt) {
                // Strictly enforce one-time usage: Reject if already used
                if (!empty($attempt->is_used) || ($attempt->times_used ?? 0) >= ($attempt->max_uses ?? 1)) {
                    $usedTime = $attempt->used_at ? date('d M Y, h:i A', strtotime($attempt->used_at)) : 'previously';
                    return response()->json([
                        'success' => false,
                        'already_used' => true,
                        'coupon_code' => $code,
                        'message' => "This scholarship coupon ({$code}) was already redeemed on {$usedTime} and cannot be used again. Each scholarship coupon is strictly one-time use.",
                    ], 422);
                }

                $discountPercent = (int) ($attempt->discount_percent ?: 30);
                $tierLabel = $attempt->tier_label ?: 'Active 30% Scholarship Award';
            }
        }

        // 2. Predefined recognized scholarship codes or dynamic SCHOLAR30 pattern according to ID
        if ($discountPercent === 0) {
            $knownScholarshipCodes = [
                'SCHOLAR50' => ['percent' => 50, 'tier' => 'Platinum 50% Scholarship'],
                'SCHOLAR35' => ['percent' => 35, 'tier' => 'Gold 35% Scholarship'],
                'SCHOLAR30' => ['percent' => 30, 'tier' => 'Active 30% Scholarship'],
                'SCHOLAR25' => ['percent' => 25, 'tier' => 'Merit 25% Scholarship'],
                'SCHOLAR20' => ['percent' => 20, 'tier' => 'Scholar 20% Scholarship'],
                'SCHOLAR15' => ['percent' => 15, 'tier' => 'Qualified 15% Scholarship'],
                'SCHOLARSHIP' => ['percent' => 30, 'tier' => 'Active 30% Scholarship Voucher'],
                'NETCODER50' => ['percent' => 50, 'tier' => 'Netcoder Partner Grant'],
                'NETCODER25' => ['percent' => 25, 'tier' => 'Netcoder Early Bird'],
            ];

            if (isset($knownScholarshipCodes[$code])) {
                $discountPercent = $knownScholarshipCodes[$code]['percent'];
                $tierLabel = $knownScholarshipCodes[$code]['tier'];
            } elseif (str_starts_with($code, 'SCHOLAR30') || preg_match('/^SCHOLAR30(-.*)?$/i', $code)) {
                $discountPercent = 30;
                $tierLabel = 'Active 30% Scholarship Award';
            }
        }

        if ($discountPercent > 0) {
            $discountAmount = round(($originalPrice * $discountPercent) / 100, 2);
            $newTotal = max(0, $originalPrice - $discountAmount);

            return response()->json([
                'success' => true,
                'coupon_code' => $code,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'original_price' => $originalPrice,
                'new_total' => $newTotal,
                'tier_label' => $tierLabel,
                'message' => "✓ {$discountPercent}% {$tierLabel} applied! You saved ₹" . number_format($discountAmount, 2),
            ]);
        }

        // 3. Fallback to coupons table
        if (Schema::hasTable('coupons')) {
            $dbCoupon = DB::table('coupons')->where('code', $code)->first();
            if ($dbCoupon) {
                if ($dbCoupon->usage_limit && $dbCoupon->times_used >= $dbCoupon->usage_limit) {
                    return response()->json([
                        'success' => false,
                        'already_used' => true,
                        'coupon_code' => $code,
                        'message' => "This coupon ({$code}) has already reached its maximum usage limit and cannot be redeemed again.",
                    ], 422);
                }

                if ($dbCoupon->is_active && (!$dbCoupon->expires_at || now()->lte($dbCoupon->expires_at))) {
                    if ($originalPrice >= (float) $dbCoupon->min_order_amount) {
                        if ($dbCoupon->discount_type === 'percentage') {
                            $discountPercent = (int) $dbCoupon->discount_value;
                            $discountAmount = round(($originalPrice * $discountPercent) / 100, 2);
                        } else {
                            $discountAmount = min((float) $dbCoupon->discount_value, $originalPrice);
                            $discountPercent = $originalPrice > 0 ? (int) round(($discountAmount / $originalPrice) * 100) : 0;
                        }
                        $newTotal = max(0, $originalPrice - $discountAmount);

                        return response()->json([
                            'success' => true,
                            'coupon_code' => $code,
                            'discount_percent' => $discountPercent,
                            'discount_amount' => $discountAmount,
                            'original_price' => $originalPrice,
                            'new_total' => $newTotal,
                            'tier_label' => 'Promo Coupon',
                            'message' => "✓ Coupon {$code} applied! You saved ₹" . number_format($discountAmount, 2),
                        ]);
                    }
                }
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired coupon code. Try SCHOLAR50 or SCHOLAR35.',
        ], 422);
    }

    /**
     * Dedicated Public Scholarship Test Studio (Guest & Student Friendly)
     */
    public function showScholarshipStudio(Request $request): View
    {
        $authUser = null;
        if (Auth::check()) {
            $u = Auth::user();
            $authUser = [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'phone' => $u->phone ?? '',
                'role' => $u->role ?? 'student',
            ];
        } elseif ($request->hasCookie('lms_user')) {
            try {
                $raw = $request->cookie('lms_user');
                $decoded = json_decode($raw, true);
                if (!empty($decoded) && !empty($decoded['name'])) {
                    $authUser = $decoded;
                }
            } catch (\Throwable $e) {}
        } elseif ($request->hasCookie('lms_auth_user')) {
            try {
                $raw = $request->cookie('lms_auth_user');
                $decoded = json_decode($raw, true);
                if (!empty($decoded) && !empty($decoded['name'])) {
                    $authUser = $decoded;
                }
            } catch (\Throwable $e) {}
        }

        $courses = Course::where('status', 'published')->orderBy('title')->get();
        if ($courses->isEmpty()) {
            $courses = Course::orderBy('title')->get();
        }

        // Check if current authenticated / cookie user has already taken the scholarship test
        $existingAttempt = null;
        if (!empty($authUser)) {
            $cleanPhone = preg_replace('/[^0-9]/', '', (string)($authUser['phone'] ?? ''));
            if (strlen($cleanPhone) > 10) $cleanPhone = substr($cleanPhone, -10);
            $cleanEmail = strtolower(trim((string)($authUser['email'] ?? '')));

            try {
                if (Schema::hasTable('scholarship_test_attempts')) {
                    $existingAttempt = ScholarshipTestAttempt::active()->where(function ($q) use ($authUser, $cleanPhone, $cleanEmail) {
                        if (!empty($authUser['id'])) $q->orWhere('user_id', $authUser['id']);
                        if (!empty($cleanPhone)) $q->orWhere('student_phone', $cleanPhone);
                        if (!empty($cleanEmail)) $q->orWhere('student_email', $cleanEmail);
                    })->latest('id')->first();
                }
            } catch (\Throwable $e) {}
        }

        if (!$existingAttempt && session()->has('scholarship_attempt_id')) {
            try {
                if (Schema::hasTable('scholarship_test_attempts')) {
                    $existingAttempt = ScholarshipTestAttempt::active()->find(session('scholarship_attempt_id'));
                }
            } catch (\Throwable $e) {}
        }

        if (!$existingAttempt && $request->hasCookie('scholarship_attempt_id')) {
            try {
                if (Schema::hasTable('scholarship_test_attempts')) {
                    $existingAttempt = ScholarshipTestAttempt::active()->find($request->cookie('scholarship_attempt_id'));
                }
            } catch (\Throwable $e) {}
        }

        if (!$existingAttempt && $request->hasCookie('scholarship_attempt_phone')) {
            try {
                if (Schema::hasTable('scholarship_test_attempts')) {
                    $cPhone = preg_replace('/[^0-9]/', '', (string)$request->cookie('scholarship_attempt_phone'));
                    if (strlen($cPhone) > 10) $cPhone = substr($cPhone, -10);
                    $existingAttempt = ScholarshipTestAttempt::active()->where('student_phone', $cPhone)->latest('id')->first();
                }
            } catch (\Throwable $e) {}
        }

        $scholarshipSettings = \App\Services\ScholarshipSettingService::getSettings();

        return view('scholarship-test', compact('authUser', 'courses', 'existingAttempt', 'scholarshipSettings'));
    }

    /**
     * Dedicated Scholarship Test Assessment Window (30 Minutes, 25 Random Questions)
     */
    public function scholarshipTest(Request $request, $slug): View|RedirectResponse
    {
        $course = Course::where('slug', $slug)->first();
        if (!$course && is_numeric($slug)) {
            $course = Course::find($slug);
        }
        if (!$course) {
            $course = Course::where('status', 'published')->first() ?? Course::first();
        }

        if (!$course) {
            return redirect()->route('lms.courses')->with('error', 'Course not found.');
        }

        // Fetch 25 random questions from the 1,000 question bank tailored to this course
        $questions = ScholarshipQuestion::forTrack($course->title)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(25)
            ->get();

        if ($questions->count() < 25) {
            $needed = 25 - $questions->count();
            $existingIds = $questions->pluck('id')->toArray();
            $extra = ScholarshipQuestion::whereNotIn('id', $existingIds)
                ->where('is_active', true)
                ->inRandomOrder()
                ->limit($needed)
                ->get();
            $questions = $questions->merge($extra);
        }

        // Store active test session
        session([
            'scholarship_test_session' => [
                'course_slug' => $course->slug,
                'course_title' => $course->title,
                'question_ids' => $questions->pluck('id')->toArray(),
                'started_at' => now()->timestamp,
                'duration_seconds' => 1800, // 30 minutes
            ]
        ]);

        $user = Auth::user();

        return view('lms.scholarship-test', [
            'course' => $course,
            'questions' => $questions,
            'durationSeconds' => 1800,
            'totalQuestions' => 25,
            'user' => $user,
        ]);
    }

    protected static bool $scholarshipTablesEnsured = false;

    /**
     * Ensure database tables for Scholarship & Training exist (Self-healing schema)
     * Cached in-memory & in Redis to prevent catalog metadata locks during 1,000 concurrent students.
     */
    public static function ensureScholarshipTablesExist(): void
    {
        if (self::$scholarshipTablesEnsured || \Illuminate\Support\Facades\Cache::has('sch_tables_ensured_v1')) {
            self::$scholarshipTablesEnsured = true;
            return;
        }

        try {
            if (!Schema::hasTable('scholarship_questions')) {
                Schema::create('scholarship_questions', function (Blueprint $table) {
                    $table->id();
                    $table->string('category', 80)->index();
                    $table->text('question');
                    $table->text('option_a');
                    $table->text('option_b');
                    $table->text('option_c');
                    $table->text('option_d');
                    $table->char('correct_option', 1);
                    $table->string('difficulty', 30)->default('intermediate');
                    $table->text('explanation')->nullable();
                    $table->boolean('is_active')->default(true)->index();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('scholarship_test_attempts')) {
                Schema::create('scholarship_test_attempts', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('student_name')->nullable();
                    $table->string('student_phone')->nullable();
                    $table->string('student_email')->nullable();
                    $table->string('tech_track');
                    $table->string('course_slug')->nullable();
                    $table->integer('score')->default(0);
                    $table->integer('total_questions')->default(40);
                    $table->decimal('percentage', 5, 2)->default(0.00);
                    $table->integer('discount_percent')->default(30);
                    $table->string('tier_label')->nullable();
                    $table->string('coupon_code')->nullable()->index();
                    $table->string('coupon_unique_id', 64)->nullable()->index();
                    $table->boolean('is_used')->default(false)->index();
                    $table->timestamp('used_at')->nullable();
                    $table->string('used_by_phone', 50)->nullable()->index();
                    $table->string('used_by_email', 255)->nullable()->index();
                    $table->string('order_id', 100)->nullable();
                    $table->integer('max_uses')->default(1);
                    $table->integer('times_used')->default(0);
                    $table->text('answers_summary')->nullable();
                    $table->timestamps();
                });
            } else {
                if (!Schema::hasColumn('scholarship_test_attempts', 'is_used')) {
                    Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                        $table->string('coupon_unique_id', 64)->nullable()->index();
                        $table->boolean('is_used')->default(false)->index();
                        $table->timestamp('used_at')->nullable();
                        $table->string('used_by_phone', 50)->nullable()->index();
                        $table->string('used_by_email', 255)->nullable()->index();
                        $table->string('order_id', 100)->nullable();
                        $table->integer('max_uses')->default(1);
                        $table->integer('times_used')->default(0);
                    });
                }
                Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                    if (!Schema::hasColumn('scholarship_test_attempts', 'college')) {
                        $table->string('college', 255)->nullable();
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'city')) {
                        $table->string('city', 100)->nullable();
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'education_level')) {
                        $table->string('education_level', 150)->nullable();
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'payment_status')) {
                        $table->string('payment_status', 50)->default('unpaid');
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'attempt_status')) {
                        $table->string('attempt_status', 50)->default('active')->index();
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'ip_address')) {
                        $table->string('ip_address', 45)->nullable();
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'duration')) {
                        $table->string('duration', 50)->default('45_days');
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'mode')) {
                        $table->string('mode', 50)->default('offline');
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'base_fee')) {
                        $table->decimal('base_fee', 10, 2)->default(0.00);
                    }
                    if (!Schema::hasColumn('scholarship_test_attempts', 'discounted_fee')) {
                        $table->decimal('discounted_fee', 10, 2)->default(0.00);
                    }
                });
            }

            if (!Schema::hasTable('training_applications')) {
                Schema::create('training_applications', function (Blueprint $table) {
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
                Schema::table('training_applications', function (Blueprint $table) {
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
                });
            }

            if (!Schema::hasTable('scholarship_attempts_archive')) {
                Schema::create('scholarship_attempts_archive', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('original_attempt_id')->nullable()->index();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('student_name', 255)->nullable();
                    $table->string('student_phone', 50)->nullable()->index();
                    $table->string('student_email', 255)->nullable()->index();
                    $table->string('college', 255)->nullable();
                    $table->string('city', 100)->nullable();
                    $table->string('education_level', 150)->nullable();
                    $table->string('payment_status', 50)->default('unpaid');
                    $table->string('tech_track', 255)->nullable();
                    $table->string('course_slug', 255)->nullable();
                    $table->string('duration', 50)->default('45_days');
                    $table->string('mode', 50)->default('offline');
                    $table->decimal('base_fee', 10, 2)->default(0.00);
                    $table->decimal('discounted_fee', 10, 2)->default(0.00);
                    $table->integer('score')->default(0);
                    $table->integer('total_questions')->default(30);
                    $table->decimal('percentage', 5, 2)->default(0.00);
                    $table->integer('discount_percent')->default(20);
                    $table->string('tier_label', 100)->nullable();
                    $table->string('coupon_code', 100)->nullable()->index();
                    $table->string('coupon_unique_id', 64)->nullable()->index();
                    $table->boolean('is_used')->default(false)->index();
                    $table->timestamp('used_at')->nullable();
                    $table->string('used_by_phone', 50)->nullable();
                    $table->string('used_by_email', 255)->nullable();
                    $table->string('order_id', 100)->nullable();
                    $table->integer('max_uses')->default(1);
                    $table->integer('times_used')->default(0);
                    $table->longText('answers_summary')->nullable();
                    $table->string('archive_status', 50)->default('active')->index();
                    $table->timestamp('archived_at')->nullable();
                    $table->timestamps();
                });
            }

            // If questions table exists but has 0 rows, attempt to run seeder
            if (Schema::hasTable('scholarship_questions') && ScholarshipQuestion::count() === 0) {
                if (class_exists(\Database\Seeders\ScholarshipQuestionSeeder::class)) {
                    (new \Database\Seeders\ScholarshipQuestionSeeder())->run();
                }
            }

            // Cache check for 24 hours to prevent catalog metadata locks on 1000 concurrent students
            \Illuminate\Support\Facades\Cache::put('sch_tables_ensured_v1', true, 86400);
            self::$scholarshipTablesEnsured = true;
        } catch (\Throwable $e) {
            Log::warning('Scholarship tables self-heal notice: ' . $e->getMessage());
        }
    }

    /**
     * In-memory Aptitude question bank: Returns 25 authentic Quantitative & Logical reasoning questions.
     */
    public static function getAptitudeFallbackQuestions(int $count = 25): array
    {
        $aptitudePool = [
            [
                'q' => 'The company has 100 employees, 60 of whom are engaged in programming, 30 in design, and 10 in management. 70% of the programmers know Python, 40% of the designers know Figma, and 50% of the managers work with Jira. If you randomly select one employee, what is the probability that he or she knows Python, Figma, or Jira?',
                'a' => '0.52 — Calculated by summing probabilities across all three professions.',
                'b' => '0.45 — Derived from the proportion of skilled employees in total.',
                'c' => '0.48 — Summing relevant employee fractions based on skill distribution.',
                'd' => '0.50 — Computed considering independent probabilities within the employee pool.',
                'ans' => 'B',
                'exp' => 'Skilled employees: Programmers knowing Python = 60 * 70% = 42; Designers knowing Figma = 30 * 40% = 12; Managers working with Jira = 10 * 50% = 5. Proportion of skilled employees in total.'
            ],
            ['q' => 'A train 240 m long passes a pole in 24 seconds. How long will it take to pass a platform 650 m long?', 'a' => '65 seconds', 'b' => '89 seconds', 'c' => '100 seconds', 'd' => '75 seconds', 'ans' => 'B', 'exp' => 'Speed = 240/24 = 10 m/s. Time to pass platform = (240 + 650)/10 = 89 seconds.'],
            ['q' => 'If a person sells an article for ₹540 and incurs a loss of 10%, at what price should he sell it to gain 20%?', 'a' => '₹680', 'b' => '₹720', 'c' => '₹750', 'd' => '₹650', 'ans' => 'B', 'exp' => 'Cost price = 540 / 0.9 = ₹600. Target price = 600 * 1.2 = ₹720.'],
            ['q' => 'A can do a piece of work in 12 days and B can do it in 18 days. Working together, in how many days will they finish the work?', 'a' => '6.4 days', 'b' => '7.2 days', 'c' => '8.0 days', 'd' => '9.0 days', 'ans' => 'B', 'exp' => '1/12 + 1/18 = 5/36. Total days = 36/5 = 7.2 days.'],
            ['q' => 'The ratio of the ages of two persons is 4:7 and the age of one of them is greater than that of the other by 30 years. What is the sum of their ages?', 'a' => '90 years', 'b' => '100 years', 'c' => '110 years', 'd' => '120 years', 'ans' => 'C', 'exp' => '7x - 4x = 30 => x = 10. Sum = 11x = 110 years.'],
            ['q' => 'A car travels a certain distance at 60 km/h and returns at 40 km/h. What is the average speed for the entire journey?', 'a' => '50 km/h', 'b' => '48 km/h', 'c' => '45 km/h', 'd' => '52 km/h', 'ans' => 'B', 'exp' => 'Average speed = 2*60*40 / 100 = 48 km/h.'],
            ['q' => 'What is the compound interest on ₹10,000 for 2 years at 10% per annum, compounded annually?', 'a' => '₹2,000', 'b' => '₹2,100', 'c' => '₹2,200', 'd' => '₹2,050', 'ans' => 'B', 'exp' => 'Amount = 10000 * 1.21 = 12100. CI = ₹2,100.'],
            ['q' => 'The average of 5 consecutive odd numbers is 27. What is the product of the first and the last number?', 'a' => '703', 'b' => '713', 'c' => '675', 'd' => '725', 'ans' => 'B', 'exp' => 'Numbers are 23, 25, 27, 29, 31. Product = 23 * 31 = 713.'],
            ['q' => 'Two pipes A and B can fill a tank in 20 minutes and 30 minutes respectively. If both pipes are opened together, how long will it take to fill the tank?', 'a' => '10 minutes', 'b' => '12 minutes', 'c' => '15 minutes', 'd' => '18 minutes', 'ans' => 'B', 'exp' => '1/20 + 1/30 = 5/60 = 1/12. Time = 12 minutes.'],
            ['q' => 'In an examination, 35% of candidates failed in Mathematics and 25% in English. If 10% failed in both subjects, what percentage passed in both subjects?', 'a' => '50%', 'b' => '55%', 'c' => '60%', 'd' => '45%', 'ans' => 'A', 'exp' => 'Failed in at least one = 35 + 25 - 10 = 50%. Passed in both = 50%.'],
            ['q' => 'If 15 men can complete a project in 10 days working 8 hours a day, how many days will 10 men take to complete it working 6 hours a day?', 'a' => '15 days', 'b' => '18 days', 'c' => '20 days', 'd' => '24 days', 'ans' => 'C', 'exp' => '15*10*8 / (10*6) = 1200 / 60 = 20 days.'],
            ['q' => 'A sum of money doubles itself in 5 years at simple interest. In how many years will it become four times itself at the same rate?', 'a' => '10 years', 'b' => '12 years', 'c' => '15 years', 'd' => '20 years', 'ans' => 'C', 'exp' => 'For 4 times, interest is 3P. Time = 3 * 5 = 15 years.'],
            ['q' => 'What is the probability of drawing an Ace or a King from a well-shuffled standard pack of 52 playing cards?', 'a' => '1/13', 'b' => '2/13', 'c' => '1/26', 'd' => '4/13', 'ans' => 'B', 'exp' => '8/52 = 2/13.'],
            ['q' => 'The perimeter of a rectangular field is 480 meters and the ratio of its length to breadth is 5:3. What is its area?', 'a' => '13,500 sq m', 'b' => '14,400 sq m', 'c' => '12,500 sq m', 'd' => '15,000 sq m', 'ans' => 'A', 'exp' => '16x = 480 => x = 30. L=150, B=90. Area = 13,500 sq m.'],
            ['q' => 'A shopkeeper marks his goods 30% above the cost price and allows a discount of 10% on the marked price. What is his net profit percentage?', 'a' => '15%', 'b' => '17%', 'c' => '18%', 'd' => '20%', 'ans' => 'B', 'exp' => 'SP = 130 * 0.9 = 117. Profit = 17%.'],
            ['q' => 'Look at the series: 7, 10, 8, 11, 9, 12, ... What number should come next?', 'a' => '7', 'b' => '10', 'c' => '12', 'd' => '13', 'ans' => 'B', 'exp' => 'Pattern: +3, -2. 12 - 2 = 10.'],
            ['q' => 'In a certain code, COMPUTER is written as RFUVQNPC. How is MEDICINE written in that code?', 'a' => 'MFEDJJOE', 'b' => 'EOJDEJFM', 'c' => 'EOJDJEFM', 'd' => 'MFEJDJOE', 'ans' => 'C', 'exp' => 'First and last letters swapped, intermediate letters shifted by +1 in reverse order => EOJDJEFM.'],
            ['q' => 'Pointing to a photograph of a boy, Suresh said, "He is the son of the only son of my mother." How is Suresh related to that boy?', 'a' => 'Brother', 'b' => 'Uncle', 'c' => 'Cousin', 'd' => 'Father', 'ans' => 'D', 'exp' => 'Only son of Suresh\'s mother is Suresh. The boy is his son.'],
            ['q' => 'A man walks 5 km toward South and then turns to the right. After walking 3 km he turns to the left and walks 5 km. Now in which direction is he from the starting place?', 'a' => 'West', 'b' => 'South', 'c' => 'South-West', 'd' => 'North-East', 'ans' => 'C', 'exp' => 'Net displacement is South-West.'],
            ['q' => 'If \'+\' means \'-\', \'-\' means \'×\', \'×\' means \'÷\', and \'÷\' means \'+\', then what is the value of: 15 × 3 ÷ 4 - 6 + 7?', 'a' => '22', 'b' => '24', 'c' => '26', 'd' => '28', 'ans' => 'A', 'exp' => '15 ÷ 3 + 4 × 6 - 7 = 5 + 24 - 7 = 22.'],
            ['q' => 'Choose the odd one out among the following words:', 'a' => 'Copper', 'b' => 'Zinc', 'c' => 'Brass', 'd' => 'Aluminum', 'ans' => 'C', 'exp' => 'Brass is an alloy; others are elements.'],
            ['q' => 'Find the missing number in the sequence: 4, 9, 25, 49, 121, ?', 'a' => '144', 'b' => '169', 'c' => '196', 'd' => '225', 'ans' => 'B', 'exp' => 'Squares of consecutive prime numbers. 13^2 = 169.'],
            ['q' => 'Select the word that is most nearly opposite in meaning to CANDID:', 'a' => 'Deceitful', 'b' => 'Frank', 'c' => 'Sincere', 'd' => 'Impartial', 'ans' => 'A', 'exp' => 'Candid means frank/truthful; Deceitful is the antonym.'],
            ['q' => 'Choose the correct synonym for the word PRAGMATIC:', 'a' => 'Idealistic', 'b' => 'Theoretical', 'c' => 'Practical', 'd' => 'Hypothetical', 'ans' => 'C', 'exp' => 'Pragmatic means practical.'],
            ['q' => 'Complete the analogy: ODOMETER is to MILEAGE as COMPASS is to:', 'a' => 'Speed', 'b' => 'Hiking', 'c' => 'Direction', 'd' => 'Needle', 'ans' => 'C', 'exp' => 'Compass indicates direction.'],
            ['q' => 'If a clockwise clock shows 3:15, what is the angle between the hour hand and the minute hand?', 'a' => '0 degrees', 'b' => '7.5 degrees', 'c' => '15 degrees', 'd' => '22.5 degrees', 'ans' => 'B', 'exp' => '|(30*3) - (11/2 * 15)| = 7.5 degrees.']
        ];

        return array_map(function ($q, $idx) {
            return [
                'id' => 8000 + $idx + 1,
                'num' => $idx + 1,
                'category' => 'aptitude',
                'question' => $q['q'],
                'option_a' => $q['a'],
                'option_b' => $q['b'],
                'option_c' => $q['c'],
                'option_d' => $q['d'],
                'correct_option' => $q['ans'],
                'explanation' => $q['exp'],
            ];
        }, array_slice($aptitudePool, 0, $count), array_keys(array_slice($aptitudePool, 0, $count)));
    }

    /**
     * In-memory question bank: Returns 25 authentic technical multiple-choice questions per track.
     */
    public static function getFallbackQuestions(string $track = 'Full Stack Web Development', int $count = 30): array
    {
        $normalized = strtolower(trim($track));
        $category = match (true) {
            str_contains($normalized, 'php') || str_contains($normalized, 'laravel') => 'php-laravel',
            str_contains($normalized, 'mern') || str_contains($normalized, 'react') || str_contains($normalized, 'node') || str_contains($normalized, 'express') || str_contains($normalized, 'mongo') => 'mern-stack',
            str_contains($normalized, 'c++') || str_contains($normalized, 'java') || str_contains($normalized, 'dsa') || str_contains($normalized, 'algorithm') || str_contains($normalized, 'structures') || str_contains($normalized, 'spring') || str_contains($normalized, 'oop') => 'core-programming',
            str_contains($normalized, 'python') || str_contains($normalized, 'ai') || str_contains($normalized, 'machine') || str_contains($normalized, 'ml') || str_contains($normalized, 'analytics') || str_contains($normalized, 'data') => 'data-science-ai',
            str_contains($normalized, 'cyber') || str_contains($normalized, 'hack') || str_contains($normalized, 'security') => 'cyber-security',
            str_contains($normalized, 'cloud') || str_contains($normalized, 'devops') || str_contains($normalized, 'aws') || str_contains($normalized, 'docker') => 'cloud-devops',
            str_contains($normalized, 'ui') || str_contains($normalized, 'ux') || str_contains($normalized, 'design') || str_contains($normalized, 'figma') => 'ui-ux-design',
            str_contains($normalized, 'market') || str_contains($normalized, 'seo') || str_contains($normalized, 'digital') || str_contains($normalized, 'ads') => 'digital-marketing',
            default => 'web-development',
        };

        $bank = [
            'data-science-ai' => [
                [
                    'q' => 'In Python, what is the evaluated output of the list comprehension [x**2 for x in range(4)]?',
                    'a' => '[1, 4, 9, 16]', 'b' => '[0, 1, 4, 9]', 'c' => '[0, 2, 4, 6]', 'd' => '[1, 2, 3, 4]',
                    'ans' => 'B', 'exp' => 'range(4) yields 0, 1, 2, 3; their squares are 0, 1, 4, 9.'
                ],
                [
                    'q' => 'Which Python library provides high-performance multidimensional arrays and vector math operations?',
                    'a' => 'Flask', 'b' => 'NumPy', 'c' => 'Requests', 'd' => 'Pygame',
                    'ans' => 'B', 'exp' => 'NumPy is the core numerical array computing library in Python.'
                ],
                [
                    'q' => 'In Pandas, which data structure represents a 2-dimensional labeled tabular dataset?',
                    'a' => 'Series', 'b' => 'DataFrame', 'c' => 'Tensor', 'd' => 'Panel',
                    'ans' => 'B', 'exp' => 'A DataFrame is a 2D tabular data structure with labeled rows and columns.'
                ],
                [
                    'q' => 'In Supervised Machine Learning, what type of problem predicts a continuous numerical target (e.g. house prices)?',
                    'a' => 'Classification', 'b' => 'Regression', 'c' => 'Clustering', 'd' => 'Association',
                    'ans' => 'B', 'exp' => 'Regression predicts continuous numerical quantities; classification predicts discrete classes.'
                ],
                [
                    'q' => 'When an ML model scores 99% on training data but drops to 60% on unseen test data, it suffers from:',
                    'a' => 'Underfitting', 'b' => 'Overfitting', 'c' => 'Convergence', 'd' => 'Optimal Generalization',
                    'ans' => 'B', 'exp' => 'Overfitting occurs when a model memorizes training noise rather than general patterns.'
                ],
                [
                    'q' => 'Which optimization algorithm is the primary industry standard for training deep neural networks?',
                    'a' => 'Dijkstra Algorithm', 'b' => 'Adam / Stochastic Gradient Descent', 'c' => 'Binary Search', 'd' => 'K-Means',
                    'ans' => 'B', 'exp' => 'Gradient descent variants (SGD, Adam) minimize loss functions via backpropagation.'
                ],
                [
                    'q' => 'What is the primary role of an Activation Function like ReLU in neural network hidden layers?',
                    'a' => 'Compress weights for disk storage', 'b' => 'Introduce non-linearity so the network can learn non-linear patterns', 'c' => 'Sort input features alphabetically', 'd' => 'Reset GPU memory',
                    'ans' => 'B', 'exp' => 'Without non-linear activations, multi-layer networks collapse into simple linear models.'
                ],
                [
                    'q' => 'Which deep learning architecture relies on the Self-Attention mechanism and powers modern LLMs?',
                    'a' => 'Convolutional Neural Network (CNN)', 'b' => 'Transformer', 'c' => 'Recurrent Neural Network (RNN)', 'd' => 'Multi-Layer Perceptron (MLP)',
                    'ans' => 'B', 'exp' => 'The Transformer architecture uses multi-head self-attention to process sequential tokens in parallel.'
                ],
                [
                    'q' => 'In machine learning evaluation, what does Precision measure?',
                    'a' => 'True Positives / (True Positives + False Negatives)', 'b' => 'True Positives / (True Positives + False Positives)', 'c' => 'True Negatives / Total Samples', 'd' => 'Mean Absolute Error',
                    'ans' => 'B', 'exp' => 'Precision measures the accuracy of positive predictions (TP / (TP + FP)).'
                ],
                [
                    'q' => 'In Python, which keyword transforms a regular function into a generator that yields values lazily?',
                    'a' => 'return', 'b' => 'yield', 'c' => 'await', 'd' => 'generator',
                    'ans' => 'B', 'exp' => 'yield suspends function execution and produces intermediate values without losing local scope.'
                ],
                [
                    'q' => 'What regularization technique randomly zeroes neuron activations during training to reduce co-adaptation?',
                    'a' => 'Batch Normalization', 'b' => 'Dropout', 'c' => 'Weight Pruning', 'd' => 'Gradient Clipping',
                    'ans' => 'B', 'exp' => 'Dropout deactivates random neurons during training passes to avoid overfitting.'
                ],
                [
                    'q' => 'What is the average time complexity of searching for a key in a Python dictionary?',
                    'a' => 'O(n)', 'b' => 'O(1)', 'c' => 'O(log n)', 'd' => 'O(n^2)',
                    'ans' => 'B', 'exp' => 'Python dictionaries are implemented as hash tables, yielding average O(1) lookups.'
                ],
                [
                    'q' => 'Which unsupervised clustering algorithm partitions observations into K clusters around centroid means?',
                    'a' => 'Logistic Regression', 'b' => 'K-Means Clustering', 'c' => 'Random Forest', 'd' => 'Linear Discriminant Analysis',
                    'ans' => 'B', 'exp' => 'K-Means iteratively minimizes distances between points and their assigned cluster centroids.'
                ],
                [
                    'q' => 'What does the "temperature" parameter regulate in Large Language Model (LLM) generation?',
                    'a' => 'Hardware processor thermal levels', 'b' => 'Randomness and diversity in next-token probability sampling', 'c' => 'Maximum output character length', 'd' => 'Context window token memory',
                    'ans' => 'B', 'exp' => 'Lower temperature makes generation deterministic; higher temperature increases creativity.'
                ],
                [
                    'q' => 'In NLP, what is the process of converting discrete word tokens into dense real-valued vectors?',
                    'a' => 'Tokenization', 'b' => 'Word Embedding (e.g. Word2Vec, BERT)', 'c' => 'Stemming', 'd' => 'Serialization',
                    'ans' => 'B', 'exp' => 'Embeddings map semantic relationships between words into dense continuous vector spaces.'
                ],
                [
                    'q' => 'Which Python module is standard for serializing and deserializing native Python object hierarchies to bytes?',
                    'a' => 'json', 'b' => 'pickle', 'c' => 'sys', 'd' => 'os',
                    'ans' => 'B', 'exp' => 'pickle serializes Python object structures into binary byte streams.'
                ],
                [
                    'q' => 'Which loss function is the standard choice for multi-class classification problems in Deep Learning?',
                    'a' => 'Mean Squared Error (MSE)', 'b' => 'Categorical Cross-Entropy', 'c' => 'Hinge Loss', 'd' => 'Huber Loss',
                    'ans' => 'B', 'exp' => 'Categorical cross-entropy measures divergence between predicted softmax probabilities and true one-hot labels.'
                ],
                [
                    'q' => 'What is the primary architectural purpose of RAG (Retrieval-Augmented Generation) in AI?',
                    'a' => 'Pre-training LLMs on GPUs', 'b' => 'Grounding LLM answers with relevant real-time retrieved documents from vector stores', 'c' => 'Compressing neural network weights', 'd' => 'Auto-translating Python to C++',
                    'ans' => 'B', 'exp' => 'RAG fetches domain facts from external knowledge bases and injects them into LLM prompts.'
                ],
                [
                    'q' => 'In PyTorch, which method call computes the backward gradients of a loss tensor automatically?',
                    'a' => 'loss.step()', 'b' => 'loss.backward()', 'c' => 'loss.zero_grad()', 'd' => 'loss.forward()',
                    'ans' => 'B', 'exp' => 'loss.backward() triggers PyTorch Autograd to compute gradients across the computation graph.'
                ],
                [
                    'q' => 'What does PCA (Principal Component Analysis) primarily achieve in data science?',
                    'a' => 'Supervised target classification', 'b' => 'Unsupervised dimensionality reduction by projecting data onto orthogonal variance axes', 'c' => 'Generating synthetic tabular rows', 'd' => 'Cleaning missing null values',
                    'ans' => 'B', 'exp' => 'PCA finds orthogonal directions of maximum variance to compress high-dimensional feature spaces.'
                ],
                [
                    'q' => 'In Python, what is the key difference between a tuple and a list?',
                    'a' => 'Tuples are immutable; lists are mutable', 'b' => 'Tuples store only strings; lists store numbers', 'c' => 'Lists cannot be indexed', 'd' => 'Tuples use square brackets',
                    'ans' => 'A', 'exp' => 'Tuples are immutable sequences, while lists can be mutated in-place.'
                ],
                [
                    'q' => 'Which Scikit-Learn function fits parameters on training data and transforms it in one step?',
                    'a' => 'predict()', 'b' => 'fit_transform()', 'c' => 'score()', 'd' => 'evaluate()',
                    'ans' => 'B', 'exp' => 'fit_transform() computes training statistics and outputs the scaled/transformed matrix.'
                ],
                [
                    'q' => 'What does the Global Interpreter Lock (GIL) in standard CPython enforce?',
                    'a' => 'Prevents disk write operations', 'b' => 'Allows only one native thread to execute Python bytecode at a time', 'c' => 'Encrypts all variables in RAM', 'd' => 'Disables recursion',
                    'ans' => 'B', 'exp' => 'The GIL is a mutex in CPython that prevents multi-core parallel execution of Python bytecode in threads.'
                ],
                [
                    'q' => 'In deep learning, what does the "vanishing gradient problem" cause?',
                    'a' => 'Loss grows to infinity', 'b' => 'Gradients in backpropagation shrink near zero, preventing early layers from updating weights', 'c' => 'Memory overflow on GPUs', 'd' => 'Dataset corruption',
                    'ans' => 'B', 'exp' => 'Repeated multiplication of small derivatives causes gradients to vanish in deep networks.'
                ],
                [
                    'q' => 'Which ensemble method trains multiple decision trees independently on bootstrapped datasets (Bagging)?',
                    'a' => 'AdaBoost', 'b' => 'Random Forest', 'c' => 'Linear Regression', 'd' => 'K-Nearest Neighbors',
                    'ans' => 'B', 'exp' => 'Random Forest uses bootstrap aggregation and random feature subsets to build robust ensembles.'
                ],
                [
                    'q' => 'What is the role of the Softmax function when applied to the final output layer of a neural network?',
                    'a' => 'Computes square root of weights', 'b' => 'Converts unnormalized raw logits into normalized probabilities that sum to 1.0', 'c' => 'Zeroes negative values like ReLU', 'd' => 'Saves models to disk',
                    'ans' => 'B', 'exp' => 'Softmax exponentiates and normalizes logits into valid probability distributions.'
                ],
                [
                    'q' => 'In Python, what is the difference between "==" and "is" operators?',
                    'a' => '"==" checks value equality; "is" checks object identity (same memory address)', 'b' => 'They are completely identical', 'c' => '"is" is used only for math', 'd' => '"==" is deprecated',
                    'ans' => 'A', 'exp' => '== evaluates whether values are equal, while is checks if both variables point to the exact same object in RAM.'
                ],
                [
                    'q' => 'Which metric evaluates the trade-off between True Positive Rate and False Positive Rate across all thresholds?',
                    'a' => 'Confusion Matrix', 'b' => 'ROC-AUC (Area Under the Receiver Operating Characteristic curve)', 'c' => 'Mean Absolute Error', 'd' => 'R-Squared',
                    'ans' => 'B', 'exp' => 'ROC-AUC evaluates classification discrimination performance across all possible decision thresholds.'
                ],
                [
                    'q' => 'In Python function definitions, what does the syntax *args and **kwargs accomplish?',
                    'a' => 'Enforces strict type checking', 'b' => 'Accepts an arbitrary number of positional (*args) and keyword (**kwargs) arguments', 'c' => 'Allocates pointer memory like in C++', 'd' => 'Imports external libraries',
                    'ans' => 'B', 'exp' => '*args collects extra positional arguments into a tuple, while **kwargs collects extra keyword arguments into a dict.'
                ],
                [
                    'q' => 'Which Python framework is celebrated for async REST APIs with automatic OpenAPI (Swagger) documentation?',
                    'a' => 'Django', 'b' => 'FastAPI', 'c' => 'Tkinter', 'd' => 'PyQt',
                    'ans' => 'B', 'exp' => 'FastAPI uses Python type hints and Starlette/Pydantic to provide rapid asynchronous API development.'
                ],
                [
                    'q' => 'In convolutional neural networks (CNNs), what does the Max-Pooling layer primarily do?',
                    'a' => 'Adds trainable parameters', 'b' => 'Reduces spatial dimensions (downsampling) while retaining prominent features', 'c' => 'Inverts pixel colors', 'd' => 'Normalizes batch gradients',
                    'ans' => 'B', 'exp' => 'Max-Pooling reduces height/width dimensions, cutting computation and providing translation invariance.'
                ],
                [
                    'q' => 'What hyperparameter determines the step size taken towards a minimum during loss gradient optimization?',
                    'a' => 'Batch Size', 'b' => 'Learning Rate', 'c' => 'Epochs', 'd' => 'Momentum',
                    'ans' => 'B', 'exp' => 'The learning rate scales the magnitude of parameter updates during gradient descent.'
                ],
                [
                    'q' => 'In Pandas, which indexing attribute selects data based strictly on integer index positions rather than label names?',
                    'a' => '.loc[]', 'b' => '.iloc[]', 'c' => '.ix[]', 'd' => '.at[]',
                    'ans' => 'B', 'exp' => '.iloc[] uses zero-based integer positional indexing, whereas .loc[] uses labels.'
                ],
                [
                    'q' => 'What does K-Fold Cross Validation prevent when evaluating a machine learning model?',
                    'a' => 'Data leakage and sample selection bias', 'b' => 'Slow training times', 'c' => 'Code compilation errors', 'd' => 'Memory leaks',
                    'ans' => 'A', 'exp' => 'K-Fold splits data into K subsets to ensure the model is evaluated on every observation without bias.'
                ],
                [
                    'q' => 'Which Python library is standard for creating static, animated, and interactive data visualizations?',
                    'a' => 'NumPy', 'b' => 'Matplotlib', 'c' => 'Keras', 'd' => 'SQLAlchemy',
                    'ans' => 'B', 'exp' => 'Matplotlib is the foundational charting and visualization library in the Python data ecosystem.'
                ],
            ],
            'php-laravel' => [
                [
                    'q' => 'In PHP Laravel, which Artisan command executes all pending database migrations?',
                    'a' => 'php artisan db:sync', 'b' => 'php artisan migrate', 'c' => 'php artisan schema:run', 'd' => 'php artisan db:seed',
                    'ans' => 'B', 'exp' => 'php artisan migrate runs all unexecuted migration files against the database.'
                ],
                [
                    'q' => 'What architectural design pattern does Laravel Eloquent ORM implement?',
                    'a' => 'Data Mapper', 'b' => 'Active Record', 'c' => 'Repository Pattern', 'd' => 'Singleton',
                    'ans' => 'B', 'exp' => 'Eloquent uses Active Record: each model class corresponds to a table row and encapsulates database logic.'
                ],
                [
                    'q' => 'In PHP 8+, what does the nullsafe operator (?->) accomplish?',
                    'a' => 'Converts strings to lowercase', 'b' => 'Safely chains method/property calls, returning null instead of throwing an error if a link is null', 'c' => 'Forces strict type casting', 'd' => 'Validates database schema',
                    'ans' => 'B', 'exp' => '?-> prevents fatal errors when accessing nested properties on potentially null objects.'
                ],
                [
                    'q' => 'What is the primary purpose of the Laravel Service Container?',
                    'a' => 'Storing session cookies in Redis', 'b' => 'Managing class dependencies and performing automatic dependency injection', 'c' => 'Compiling Blade templates to HTML', 'd' => 'Encrypting user passwords',
                    'ans' => 'B', 'exp' => 'The Service Container resolves class dependencies via inversion of control (IoC) and dependency injection.'
                ],
                [
                    'q' => 'In Laravel Eloquent, how do you prevent the notorious N+1 query problem when fetching relationships?',
                    'a' => 'By using lazy loading', 'b' => 'By using eager loading via the with() method', 'c' => 'By running raw SQL queries exclusively', 'd' => 'By disabling database foreign keys',
                    'ans' => 'B', 'exp' => 'Model::with("relation")->get() loads related models in a single combined query, eliminating N+1 queries.'
                ],
                [
                    'q' => 'Which middleware in Laravel automatically guards state-altering web requests (POST, PUT, DELETE) against CSRF attacks?',
                    'a' => 'Authenticate', 'b' => 'VerifyCsrfToken / ValidateCsrfToken', 'c' => 'EncryptCookies', 'd' => 'TrimStrings',
                    'ans' => 'B', 'exp' => 'VerifyCsrfToken compares incoming request _token with the token stored in the authenticated user session.'
                ],
                [
                    'q' => 'In Laravel Blade template engine, what is the difference between {{ $data }} and {!! $data !!}?',
                    'a' => '{{ $data }} escapes HTML via htmlspecialchars; {!! $data !!} renders raw unescaped HTML', 'b' => '{!! $data !!} is used only for comments', 'c' => '{{ $data }} is deprecated in Laravel 11', 'd' => 'There is no difference',
                    'ans' => 'A', 'exp' => 'Curly braces {{ }} automatically sanitize data to prevent XSS; exclamation marks {!! !!} render raw HTML.'
                ],
                [
                    'q' => 'In PHP, what package dependency manager uses composer.json and the PSR-4 autoloading standard?',
                    'a' => 'npm', 'b' => 'Composer', 'c' => 'pip', 'd' => 'Cargo',
                    'ans' => 'B', 'exp' => 'Composer is the standard package and autoloading management tool for PHP applications.'
                ],
                [
                    'q' => 'Which Artisan command flushes application route, configuration, view, and compiled class caches simultaneously?',
                    'a' => 'php artisan clear:all', 'b' => 'php artisan optimize:clear', 'c' => 'php artisan cache:wipe', 'd' => 'php artisan reboot',
                    'ans' => 'B', 'exp' => 'optimize:clear resets configuration, compiled events, routes, and compiled views.'
                ],
                [
                    'q' => 'What is the primary function of Laravel Route Model Binding?',
                    'a' => 'Validates incoming JSON payloads', 'b' => 'Automatically retrieves and injects model instances into route actions matching wildcard IDs/slugs', 'c' => 'Generates client JavaScript code', 'd' => 'Encrypts route URLs',
                    'ans' => 'B', 'exp' => 'Route model binding automatically resolves Eloquent models matching route URI parameters (e.g. {user}).'
                ],
                [
                    'q' => 'In PHP 8.0+, which modern language construct provides strict equality comparison and replaces switch statements?',
                    'a' => 'if-else', 'b' => 'match expression', 'c' => 'ternary operator', 'd' => 'when block',
                    'ans' => 'B', 'exp' => 'The match expression evaluates values using strict type checking (===) and returns results directly.'
                ],
                [
                    'q' => 'How are multi-query atomic operations handled in Laravel to ensure rollback on unexpected failure?',
                    'a' => 'DB::transaction(function() { ... })', 'b' => 'DB::commit_all()', 'c' => 'Schema::atomic()', 'd' => 'Model::rollbackSafe()',
                    'ans' => 'A', 'exp' => 'DB::transaction wraps database queries into an ACID transaction, rolling back automatically if an exception is thrown.'
                ],
                [
                    'q' => 'In Eloquent models, which trait enables Soft Deletes by writing a timestamp to the deleted_at column?',
                    'a' => 'HasFactory', 'b' => 'SoftDeletes', 'c' => 'Notifiable', 'd' => 'CascadeOnDelete',
                    'ans' => 'B', 'exp' => 'The SoftDeletes trait keeps deleted rows in the database with a deleted_at timestamp.'
                ],
                [
                    'q' => 'Which Laravel component allows transforming Eloquent models into formatted JSON API responses?',
                    'a' => 'Blade Views', 'b' => 'API Resources (JsonResource)', 'c' => 'Migrations', 'd' => 'Seeders',
                    'ans' => 'B', 'exp' => 'API Resources provide an intermediary transformation layer between Eloquent models and JSON HTTP responses.'
                ],
                [
                    'q' => 'In PHP, what language mechanism allows horizontal code reuse across independent classes without multiple inheritance?',
                    'a' => 'Interfaces', 'b' => 'Traits', 'c' => 'Namespaces', 'd' => 'Abstract Classes',
                    'ans' => 'B', 'exp' => 'Traits allow developers to reuse method implementations freely across distinct class hierarchies.'
                ],
                [
                    'q' => 'Which hashing algorithm does Laravel Hash facade use by default for securing user passwords?',
                    'a' => 'MD5', 'b' => 'Bcrypt (or Argon2)', 'c' => 'SHA-1', 'd' => 'Base64',
                    'ans' => 'B', 'exp' => 'Laravel utilizes Bcrypt with configurable salt and work factor to store cryptographically hashed passwords.'
                ],
                [
                    'q' => 'What is the role of Form Request classes (php artisan make:request) in Laravel?',
                    'a' => 'Creates HTML web forms', 'b' => 'Encapsulates request authorization and input validation rules away from controllers', 'c' => 'Sends HTTP requests to third-party APIs', 'd' => 'Caches database queries',
                    'ans' => 'B', 'exp' => 'Form Requests isolate complex validation logic and authorization checks in dedicated reusable classes.'
                ],
                [
                    'q' => 'What is the primary function of Laravel Queues?',
                    'a' => 'Sorting database records alphabetically', 'b' => 'Deferring time-consuming tasks (e.g. sending emails, processing media) to background workers', 'c' => 'Managing browser tabs', 'd' => 'Balancing web server CPU load',
                    'ans' => 'B', 'exp' => 'Queues offload intensive tasks to background workers, keeping web requests snappy.'
                ],
                [
                    'q' => 'How does PDO in PHP inherently prevent SQL Injection vulnerabilities?',
                    'a' => 'By disabling SQL comments', 'b' => 'By using Prepared Statements and parameterized inputs that separate code from data', 'c' => 'By encrypting database tables', 'd' => 'By limiting query length',
                    'ans' => 'B', 'exp' => 'Prepared statements send SQL query templates and parameter data separately, neutralizing injection attempts.'
                ],
                [
                    'q' => 'In Laravel Blade, which directive defines a placeholder section that child views can fill with content?',
                    'a' => '@include', 'b' => '@yield (or @stack)', 'c' => '@extends', 'd' => '@section',
                    'ans' => 'B', 'exp' => '@yield("content") marks the placeholder area in the master layout that child views populate via @section.'
                ],
                [
                    'q' => 'Which Artisan command generates a complete RESTful Resource Controller with boilerplate CRUD methods?',
                    'a' => 'php artisan make:controller PostController --resource', 'b' => 'php artisan make:crud Post', 'c' => 'php artisan controller:create Post', 'd' => 'php artisan generate:api Post',
                    'ans' => 'A', 'exp' => 'Adding the --resource flag creates index, create, store, show, edit, update, and destroy action stubs.'
                ],
                [
                    'q' => 'What is the purpose of Laravel Task Scheduling?',
                    'a' => 'Compiling CSS files', 'b' => 'Defining scheduled tasks and cron jobs fluently within PHP without managing multiple server crontabs', 'c' => 'Restarting the Apache web server', 'd' => 'Monitoring browser cookies',
                    'ans' => 'B', 'exp' => 'Laravel Task Scheduler allows defining schedule jobs fluently with a single server cron entry.'
                ],
                [
                    'q' => 'In Eloquent, which relationship method represents the inverse of a hasOne or hasMany relationship?',
                    'a' => 'belongsToMany()', 'b' => 'belongsTo()', 'c' => 'hasManyThrough()', 'd' => 'morphTo()',
                    'ans' => 'B', 'exp' => 'belongsTo() is declared on the model holding the foreign key pointing back to the parent table.'
                ],
                [
                    'q' => 'In modern PHP, what does the declare(strict_types=1); directive enforce?',
                    'a' => 'Variables must use uppercase letters', 'b' => 'Strict scalar type checking for function parameters and return types within the file', 'c' => 'Disables all global variables', 'd' => 'Enforces database foreign keys',
                    'ans' => 'B', 'exp' => 'strict_types=1 ensures PHP throws TypeError if passed argument types do not exactly match declared hints.'
                ],
                [
                    'q' => 'What is the role of Laravel Seeders (php artisan db:seed)?',
                    'a' => 'Creates backup SQL dumps', 'b' => 'Populates database tables with initial lookup data or fake testing records', 'c' => 'Upgrades PHP versions', 'd' => 'Generates sitemap files',
                    'ans' => 'B', 'exp' => 'Seeders populate database tables with dummy or baseline records, often in tandem with Model Factories.'
                ],
                [
                    'q' => 'In Laravel Eloquent, how is a custom formatted attribute accessor defined in modern Laravel versions?',
                    'a' => 'function getCustomAttribute()', 'b' => 'Attribute::make(get: fn ($value) => strtoupper($value))', 'c' => 'protected $accessor = []', 'd' => 'Schema::accessor()',
                    'ans' => 'B', 'exp' => 'Modern Laravel uses Attribute::make(get: fn(...) => ...) to define model accessors and mutators.'
                ],
                [
                    'q' => 'What CLI tool in Laravel provides an interactive REPL environment to test code and query models in real time?',
                    'a' => 'php artisan test', 'b' => 'php artisan tinker', 'c' => 'php artisan console', 'd' => 'php artisan repl',
                    'ans' => 'B', 'exp' => 'Tinker (powered by PsySH) lets developers interact with Eloquent models, jobs, and services from the CLI.'
                ],
                [
                    'q' => 'In Laravel, where are global environment variables such as database credentials and app keys configured?',
                    'a' => 'config/app.php', 'b' => '.env file in the root directory', 'c' => 'composer.json', 'd' => 'database/schema.sql',
                    'ans' => 'B', 'exp' => 'The .env file holds environment-specific keys and credentials, accessible via env() and config().'
                ],
                [
                    'q' => 'What does the Eloquent method firstOrCreate() do?',
                    'a' => 'Deletes existing rows before inserting', 'b' => 'Finds the first record matching given attributes, or instantiates and persists a new one if not found', 'c' => 'Throws an exception if duplicate exists', 'd' => 'Truncates the table',
                    'ans' => 'B', 'exp' => 'firstOrCreate attempts to locate a record using given column criteria; if not found, it inserts a new record.'
                ],
                [
                    'q' => 'In Laravel routing, which method is used to restrict a route parameter to numeric digits only?',
                    'a' => '->whereNumber("id")', 'b' => '->isInteger("id")', 'c' => '->validate("id")', 'd' => '->type("number")',
                    'ans' => 'A', 'exp' => 'Route::get("/users/{id}")->whereNumber("id") restricts the parameter using regex constraint [0-9]+.'
                ],
                [
                    'q' => 'What is the primary role of Laravel Middleware?',
                    'a' => 'Renders frontend HTML views', 'b' => 'Inspects, filters, and alters incoming HTTP requests before they reach the controller', 'c' => 'Manages database indexes', 'd' => 'Compiles Tailwind CSS',
                    'ans' => 'B', 'exp' => 'Middleware acts as a pipeline filter around HTTP requests for authentication, logging, and CORS.'
                ],
                [
                    'q' => 'How do you define a foreign key column with cascade deletion in a Laravel Migration?',
                    'a' => '$table->foreignId("user_id")->constrained()->cascadeOnDelete();', 'b' => '$table->link("user_id");', 'c' => '$table->foreign("user_id")->delete();', 'd' => '$table->cascade("user_id");',
                    'ans' => 'A', 'exp' => 'foreignId("user_id")->constrained()->cascadeOnDelete() sets up the foreign key and CASCADE on delete.'
                ],
                [
                    'q' => 'Which Laravel facade provides a unified interface for storing and retrieving cached data in Redis or Memcached?',
                    'a' => 'Storage', 'b' => 'Cache', 'c' => 'Session', 'd' => 'Config',
                    'ans' => 'B', 'exp' => 'The Cache facade provides expressive caching methods like Cache::put(), Cache::get(), and Cache::remember().'
                ],
                [
                    'q' => 'What does composer dump-autoload accomplish?',
                    'a' => 'Deletes the vendor folder', 'b' => 'Scans the project and regenerates the class map autoload files in vendor/composer', 'c' => 'Updates all packages to latest versions', 'd' => 'Clears database migrations',
                    'ans' => 'B', 'exp' => 'dump-autoload rebuilds class maps and PSR-4 file mappings without installing new packages.'
                ],
                [
                    'q' => 'In Laravel, which HTTP status code is sent automatically when Form Request validation fails during an AJAX request?',
                    'a' => '200 OK', 'b' => '422 Unprocessable Content', 'c' => '500 Internal Server Error', 'd' => '404 Not Found',
                    'ans' => 'B', 'exp' => 'Laravel responds with a 422 HTTP status and a JSON payload of error messages when validation fails.'
                ],
            ],
            'mern-stack' => [
                [
                    'q' => 'What is the primary architectural purpose of the Virtual DOM in React?',
                    'a' => 'Directly renders 3D graphics on WebGL', 'b' => 'Minimizes expensive real browser DOM updates via in-memory tree diffing', 'c' => 'Replaces standard CSS styling', 'd' => 'Encrypts client JavaScript code',
                    'ans' => 'B', 'exp' => 'Virtual DOM reconciles state changes in RAM and batches minimal surgical DOM manipulations.'
                ],
                [
                    'q' => 'Which React hook is designed for managing side-effects like data fetching, subscriptions, and timers?',
                    'a' => 'useState', 'b' => 'useEffect', 'c' => 'useMemo', 'd' => 'useReducer',
                    'ans' => 'B', 'exp' => 'useEffect executes side-effect logic after component render passes.'
                ],
                [
                    'q' => 'In MongoDB, what data format is used under the hood to store documents with support for rich data types?',
                    'a' => 'Plain XML', 'b' => 'BSON (Binary JSON)', 'c' => 'CSV', 'd' => 'YAML',
                    'ans' => 'B', 'exp' => 'BSON is a binary serialization of JSON supporting types like Date, ObjectId, and 64-bit integers.'
                ],
                [
                    'q' => 'What signature must standard Express.js middleware functions adhere to?',
                    'a' => '(req, res)', 'b' => '(req, res, next)', 'c' => '(data, callback)', 'd' => '(app, router)',
                    'ans' => 'B', 'exp' => 'Express middleware accepts req, res, and the next() callback to pass execution to subsequent handlers.'
                ],
                [
                    'q' => 'In Node.js, what handles non-blocking asynchronous I/O operations on a single thread?',
                    'a' => 'Libuv Event Loop', 'b' => 'Apache Thread Pool', 'c' => 'V8 Garbage Collector only', 'd' => 'Browser Engine',
                    'ans' => 'A', 'exp' => 'The Libuv C library powers Node event loop, delegating async I/O to system threads.'
                ],
                [
                    'q' => 'Why are "key" props strictly required when rendering arrays of components in React?',
                    'a' => 'To format CSS styles', 'b' => 'To help React identify which items have changed, been added, or removed during diffing', 'c' => 'To pass data to child components', 'd' => 'To sort items alphabetically',
                    'ans' => 'B', 'exp' => 'Keys give list elements stable identities, avoiding unnecessary DOM re-creations.'
                ],
                [
                    'q' => 'In MongoDB, which aggregation pipeline stage groups incoming documents by a specified key expression?',
                    'a' => '$match', 'b' => '$group', 'c' => '$project', 'd' => '$sort',
                    'ans' => 'B', 'exp' => '$group groups documents by an _id expression and computes accumulated metrics.'
                ],
                [
                    'q' => 'What is the primary difference between React useMemo and useCallback hooks?',
                    'a' => 'useMemo caches a computed value; useCallback caches a function instance', 'b' => 'useCallback is for Redux only', 'c' => 'useMemo executes before rendering; useCallback runs after', 'd' => 'They are interchangeable',
                    'ans' => 'A', 'exp' => 'useMemo memoizes calculation results; useCallback memoizes callback function references.'
                ],
                [
                    'q' => 'Which built-in Express middleware is used to parse incoming JSON request payloads into req.body?',
                    'a' => 'express.urlencoded()', 'b' => 'express.json()', 'c' => 'express.static()', 'd' => 'express.router()',
                    'ans' => 'B', 'exp' => 'express.json() parses incoming requests with Content-Type: application/json.'
                ],
                [
                    'q' => 'What are the three dot-separated sections of a JSON Web Token (JWT)?',
                    'a' => 'User.Role.Permission', 'b' => 'Header.Payload.Signature', 'c' => 'Public.Private.Secret', 'd' => 'Issuer.Subject.Token',
                    'ans' => 'B', 'exp' => 'JWT consists of base64url-encoded Header, Payload, and cryptographic Signature.'
                ],
                [
                    'q' => 'In Mongoose for Node.js, what does the .populate() method achieve?',
                    'a' => 'Creates initial dummy documents', 'b' => 'Replaces specified referenced ObjectIds with actual documents from other collections', 'c' => 'Validates email regex', 'd' => 'Backs up MongoDB database',
                    'ans' => 'B', 'exp' => '.populate() performs document population by replacing reference IDs with full linked documents.'
                ],
                [
                    'q' => 'What is a "controlled component" in React form architecture?',
                    'a' => 'A component whose DOM state is managed directly by jQuery', 'b' => 'An input whose displayed value is driven by React component state via value and onChange', 'c' => 'A component restricted by user login roles', 'd' => 'A component locked from re-rendering',
                    'ans' => 'B', 'exp' => 'In controlled inputs, React state serves as the single source of truth for the input value.'
                ],
                [
                    'q' => 'In Node.js, which core module provides asynchronous promise-based file system read and write APIs?',
                    'a' => 'path', 'b' => 'fs/promises', 'c' => 'http', 'd' => 'stream',
                    'ans' => 'B', 'exp' => 'fs/promises provides async/await friendly file system methods (readFile, writeFile).'
                ],
                [
                    'q' => 'What does CORS (Cross-Origin Resource Sharing) enforce in browser-to-server communications?',
                    'a' => 'Mandates password complexity', 'b' => 'HTTP header mechanism allowing servers to specify which remote origins may access resources', 'c' => 'Encrypts frontend JavaScript bundles', 'd' => 'Compresses network images',
                    'ans' => 'B', 'exp' => 'CORS allows web applications on one domain to safely interact with APIs hosted on other domains.'
                ],
                [
                    'q' => 'Which React hook returns a mutable ref object whose .current property persists across renders without causing re-renders?',
                    'a' => 'useState', 'b' => 'useRef', 'c' => 'useId', 'd' => 'useEffect',
                    'ans' => 'B', 'exp' => 'useRef stores mutable references without triggering component re-renders.'
                ],
                [
                    'q' => 'In MongoDB, what unique index type ensures that no two documents contain the exact same email address?',
                    'a' => 'SPATIAL INDEX', 'b' => 'UNIQUE INDEX ({ email: 1 }, { unique: true })', 'c' => 'TEXT INDEX', 'd' => 'HASHED INDEX',
                    'ans' => 'B', 'exp' => 'A unique index enforces uniqueness by rejecting insertions with duplicate indexed values.'
                ],
                [
                    'q' => 'What signature designates a global error-handling middleware function in Express.js?',
                    'a' => '(req, res)', 'b' => '(err, req, res, next)', 'c' => '(req, res, error)', 'd' => '(next, err)',
                    'ans' => 'B', 'exp' => 'Error-handling middleware takes four arguments: (err, req, res, next).'
                ],
                [
                    'q' => 'Which React Context hook allows child components to consume context values without prop-drilling?',
                    'a' => 'useReducer', 'b' => 'useContext', 'c' => 'useMemo', 'd' => 'useCallback',
                    'ans' => 'B', 'exp' => 'useContext(MyContext) subscribes the component to context changes, reading shared global state.'
                ],
                [
                    'q' => 'In Node.js streams, what is "backpressure"?',
                    'a' => 'CPU overheating', 'b' => 'A buildup of data when the write destination cannot consume data as fast as the read source produces it', 'c' => 'A network timeout error', 'd' => 'Database transaction rollback',
                    'ans' => 'B', 'exp' => 'Backpressure occurs when reading exceeds write capacity, handled by stream pausing and resume.'
                ],
                [
                    'q' => 'What protocol provides full-duplex, persistent bidirectional communication between client and Node server?',
                    'a' => 'HTTP/1.1', 'b' => 'WebSockets', 'c' => 'FTP', 'd' => 'SMTP',
                    'ans' => 'B', 'exp' => 'WebSockets keep an open TCP socket for instant two-way message exchanges without repeated HTTP polling.'
                ],
                [
                    'q' => 'In React 18, which hook marks a state update as a non-urgent transition so the UI remains responsive?',
                    'a' => 'useDeferredValue / useTransition', 'b' => 'useMemo', 'c' => 'useState', 'd' => 'useLayoutEffect',
                    'ans' => 'A', 'exp' => 'useTransition allows developers to mark updates as transitions, prioritizing critical user typing/clicks.'
                ],
                [
                    'q' => 'What is the default primary key field automatically generated for every MongoDB document?',
                    'a' => 'id', 'b' => '_id (ObjectId)', 'c' => 'uuid', 'd' => 'primary_key',
                    'ans' => 'B', 'exp' => 'MongoDB assigns a 12-byte BSON ObjectId to the _id field if not explicitly supplied.'
                ],
                [
                    'q' => 'Which npm package is standard for loading environment variables from a .env file into Node process.env?',
                    'a' => 'axios', 'b' => 'dotenv', 'c' => 'nodemon', 'd' => 'bcrypt',
                    'ans' => 'B', 'exp' => 'dotenv parses .env files and binds key-value pairs into Node.js process.env.'
                ],
                [
                    'q' => 'What does the React React.lazy() function paired with Suspense accomplish?',
                    'a' => 'Delays server requests by 5 seconds', 'b' => 'Dynamically imports components as separate code chunks, loading them on-demand', 'c' => 'Slows down animations', 'd' => 'Caches database responses',
                    'ans' => 'B', 'exp' => 'React.lazy() enables code-splitting by rendering dynamic import components lazily with a fallback UI.'
                ],
                [
                    'q' => 'In MongoDB, which atomic update operator sets the value of a field without replacing the entire document?',
                    'a' => '$push', 'b' => '$set', 'c' => '$inc', 'd' => '$add',
                    'ans' => 'B', 'exp' => '$set modifies only the specified document properties while leaving other attributes unchanged.'
                ],
                [
                    'q' => 'What does the Node.js cluster module achieve?',
                    'a' => 'Encrypts passwords', 'b' => 'Forks multiple child processes sharing the same server port to harness multi-core CPU capacity', 'c' => 'Compiles TypeScript files', 'd' => 'Manages browser local storage',
                    'ans' => 'B', 'exp' => 'Node cluster module creates worker processes to distribute incoming network traffic across multiple cores.'
                ],
                [
                    'q' => 'In React, what lifecycle equivalent does the return cleanup function inside useEffect() represent?',
                    'a' => 'componentDidMount', 'b' => 'componentWillUnmount (cleanup before next execution or unmount)', 'c' => 'componentDidCatch', 'd' => 'shouldComponentUpdate',
                    'ans' => 'B', 'exp' => 'Returning a function from useEffect executes cleanup logic prior to unmounting or re-running the effect.'
                ],
                [
                    'q' => 'Which production process manager for Node.js offers process monitoring, cluster balancing, and automatic zero-downtime reloads?',
                    'a' => 'nodemon', 'b' => 'PM2', 'c' => 'npm', 'd' => 'webpack',
                    'ans' => 'B', 'exp' => 'PM2 is the production-grade daemon process manager for enterprise Node.js applications.'
                ],
                [
                    'q' => 'In Mongoose, what are "pre" and "post" hooks used for?',
                    'a' => 'Writing CSS animations', 'b' => 'Executing custom middleware logic before or after document events (e.g. pre("save") for hashing passwords)', 'c' => 'Generating HTML elements', 'd' => 'Connecting to Redis',
                    'ans' => 'B', 'exp' => 'Mongoose middleware hooks run logic automatically before or after operations like save, validate, or remove.'
                ],
                [
                    'q' => 'What does the Express method router.use() accomplish?',
                    'a' => 'Sends an HTTP 200 response', 'b' => 'Mounts middleware or sub-routers to the specified path in the application routing pipeline', 'c' => 'Stops the Node server', 'd' => 'Deletes session cookies',
                    'ans' => 'B', 'exp' => 'router.use() registers middleware functions for all or specific sub-paths.'
                ],
                [
                    'q' => 'In Redux Toolkit or Zustand, what is the role of the global Store?',
                    'a' => 'Stores HTML files on disk', 'b' => 'Maintains the single immutable centralized state tree of the frontend application', 'c' => 'Acts as an e-commerce shopping cart', 'd' => 'Executes database queries',
                    'ans' => 'B', 'exp' => 'The Store holds application state centrally, dispatching actions to produce predictable state transitions.'
                ],
                [
                    'q' => 'What is the difference between synchronous fs.readFileSync and asynchronous fs.readFile in Node.js?',
                    'a' => 'readFileSync blocks the entire event loop until disk I/O completes; readFile handles it asynchronously without blocking', 'b' => 'readFile is only for binary files', 'c' => 'There is no difference', 'd' => 'readFileSync runs on a separate thread',
                    'ans' => 'A', 'exp' => 'Synchronous file methods freeze thread execution, while asynchronous methods leverage Libuv callbacks.'
                ],
                [
                    'q' => 'In MongoDB, what does the $match aggregation stage do?',
                    'a' => 'Sorts documents ascending', 'b' => 'Filters documents to allow only those matching specified criteria to pass to the next stage', 'c' => 'Joins two collections together', 'd' => 'Calculates arithmetic averages',
                    'ans' => 'B', 'exp' => '$match functions like a SQL WHERE clause, filtering documents in the aggregation pipeline.'
                ],
                [
                    'q' => 'In React, what is the primary consequence of mutating state variables directly (e.g. state.count = 5) instead of using the setter?',
                    'a' => 'Throws a syntax error', 'b' => 'React will not detect the change and will fail to trigger a re-render of the component', 'c' => 'The browser tab crashes', 'd' => 'Cookies are cleared',
                    'ans' => 'B', 'exp' => 'React relies on object identity and setter notifications to schedule component re-renders.'
                ],
                [
                    'q' => 'Which HTTP header is set by the Express server to prevent browsers from MIME-type sniffing?',
                    'a' => 'X-Frame-Options', 'b' => 'X-Content-Type-Options: nosniff', 'c' => 'Content-Security-Policy', 'd' => 'Access-Control-Allow-Origin',
                    'ans' => 'B', 'exp' => 'X-Content-Type-Options: nosniff instructs browsers to respect declared Content-Type headers.'
                ],
            ],
            'core-programming' => [
                [
                    'q' => 'What fundamental Object-Oriented principle allows different classes to respond to the same method call with distinct behaviors?',
                    'a' => 'Encapsulation', 'b' => 'Polymorphism', 'c' => 'Inheritance', 'd' => 'Abstraction',
                    'ans' => 'B', 'exp' => 'Polymorphism enables an interface or base class to be implemented differently across derived types.'
                ],
                [
                    'q' => 'What is the average and worst-case time complexity of Binary Search on a sorted array of size N?',
                    'a' => 'O(N)', 'b' => 'O(log N)', 'c' => 'O(N log N)', 'd' => 'O(1)',
                    'ans' => 'B', 'exp' => 'Binary Search halves the search space at each iteration, giving O(log N) time complexity.'
                ],
                [
                    'q' => 'In Java, what process automatically reclaims heap memory allocated to objects that are no longer reachable?',
                    'a' => 'Manual free()', 'b' => 'Garbage Collection (GC)', 'c' => 'Stack Deallocation', 'd' => 'Thread Termination',
                    'ans' => 'B', 'exp' => 'Java Garbage Collector identifies and frees unreferenced objects from heap memory.'
                ],
                [
                    'q' => 'In C++, what is the primary operational distinction between a Pointer and a Reference?',
                    'a' => 'References can be null; pointers cannot', 'b' => 'Pointers can be reassigned and hold null; references must bind at declaration and cannot be null', 'c' => 'Pointers cannot access memory', 'd' => 'They are completely identical',
                    'ans' => 'B', 'exp' => 'Pointers store memory addresses and can be null/reassigned; references act as immutable aliases.'
                ],
                [
                    'q' => 'What is the average time complexity of inserting and retrieving a key in a balanced Hash Table?',
                    'a' => 'O(N)', 'b' => 'O(1)', 'c' => 'O(log N)', 'd' => 'O(N^2)',
                    'ans' => 'B', 'exp' => 'Hash tables achieve O(1) constant average time complexity for insertions and lookups.'
                ],
                [
                    'q' => 'Which data structure operates on a Last-In, First-Out (LIFO) protocol via push and pop operations?',
                    'a' => 'Queue', 'b' => 'Stack', 'c' => 'Binary Heap', 'd' => 'Linked List',
                    'ans' => 'B', 'exp' => 'Stacks enforce LIFO ordering, where the most recently added item is the first to be removed.'
                ],
                [
                    'q' => 'In Java, what effect does the "final" keyword have when applied to a class declaration?',
                    'a' => 'Prevents instantiation', 'b' => 'Prevents the class from being extended (inherited) by any subclass', 'c' => 'Forces all methods to be static', 'd' => 'Makes all fields private',
                    'ans' => 'B', 'exp' => 'A final class in Java cannot be subclassed (e.g. java.lang.String).'
                ],
                [
                    'q' => 'In C++ Standard Template Library (STL), what container provides dynamically resizable contiguous memory storage?',
                    'a' => 'std::list', 'b' => 'std::vector', 'c' => 'std::map', 'd' => 'std::set',
                    'ans' => 'B', 'exp' => 'std::vector stores elements contiguously on the heap, resizing automatically when capacity is exceeded.'
                ],
                [
                    'q' => 'What invariant must every Binary Search Tree (BST) satisfy?',
                    'a' => 'Every node must have exactly two children', 'b' => 'Left subtree keys are less than root; right subtree keys are greater than root', 'c' => 'All leaves must be at the same depth', 'd' => 'Root is always negative',
                    'ans' => 'B', 'exp' => 'BST ordering mandates left children < parent < right children for all nodes.'
                ],
                [
                    'q' => 'What OOP concept hides internal object state and requires all interactions to occur through public methods?',
                    'a' => 'Encapsulation', 'b' => 'Inheritance', 'c' => 'Polymorphism', 'd' => 'Compilation',
                    'ans' => 'A', 'exp' => 'Encapsulation restricts direct field mutation, safeguarding internal class integrity via getters/setters.'
                ],
                [
                    'q' => 'What is the guaranteed worst-case time complexity of Merge Sort?',
                    'a' => 'O(N^2)', 'b' => 'O(N log N)', 'c' => 'O(N)', 'd' => 'O(log N)',
                    'ans' => 'B', 'exp' => 'Merge Sort consistently divides arrays in half and merges them in linear time, guaranteeing O(N log N).'
                ],
                [
                    'q' => 'In C++, what causes a "Memory Leak"?',
                    'a' => 'Compiling with optimization flags', 'b' => 'Dynamically allocating heap memory with new/malloc without freeing it with delete/free', 'c' => 'Using too many global variables', 'd' => 'Accessing out-of-bounds array indices',
                    'ans' => 'B', 'exp' => 'Failing to deallocate unused dynamically allocated memory leads to memory exhaustion leaks.'
                ],
                [
                    'q' => 'In Java, why are String objects immutable once created in the String Constant Pool?',
                    'a' => 'To conserve CPU clock speed', 'b' => 'For security, thread safety, and caching in the JVM String pool', 'c' => 'Because Java does not support characters', 'd' => 'To prevent string concatenation',
                    'ans' => 'B', 'exp' => 'Immutability guarantees hash code caching, thread safety, and secure parameters for classloaders.'
                ],
                [
                    'q' => 'Which graph traversal algorithm utilizes a Queue and explores vertices level by level from the source?',
                    'a' => 'Depth-First Search (DFS)', 'b' => 'Breadth-First Search (BFS)', 'c' => 'Kruskal Algorithm', 'd' => 'Prim Algorithm',
                    'ans' => 'B', 'exp' => 'BFS explores all immediate neighbors first using a FIFO Queue.'
                ],
                [
                    'q' => 'What is the primary role of a Virtual Destructor in a C++ base class?',
                    'a' => 'Speed up object construction', 'b' => 'Ensures the derived class destructor is invoked when deleting an object through a base pointer', 'c' => 'Prevents derived classes from being created', 'd' => 'Resets member variables to zero',
                    'ans' => 'B', 'exp' => 'Without a virtual destructor, deleting a derived object via a base pointer leads to undefined behavior and leaks.'
                ],
                [
                    'q' => 'Which algorithm finds the single-source shortest paths in a weighted graph with non-negative edge weights?',
                    'a' => 'Dijkstra Algorithm', 'b' => 'Bellman-Ford', 'c' => 'Floyd-Warshall', 'd' => 'Binary Search',
                    'ans' => 'A', 'exp' => 'Dijkstra greedy algorithm finds shortest paths from a source using a priority queue.'
                ],
                [
                    'q' => 'In Java, what is the core structural difference between an Interface and an Abstract Class?',
                    'a' => 'Interfaces cannot have public methods', 'b' => 'A class can implement multiple interfaces but extend only one abstract class', 'c' => 'Abstract classes cannot hold fields', 'd' => 'Interfaces require explicit constructors',
                    'ans' => 'B', 'exp' => 'Java allows single class inheritance but multiple interface implementation.'
                ],
                [
                    'q' => 'What is the worst-case time complexity of Quick Sort (e.g. when an unbalanced pivot is picked)?',
                    'a' => 'O(N log N)', 'b' => 'O(N^2)', 'c' => 'O(N)', 'd' => 'O(log N)',
                    'ans' => 'B', 'exp' => 'If the pivot repeatedly splits data into 0 and N-1 elements, Quick Sort degrades to O(N^2).'
                ],
                [
                    'q' => 'In a Complete Max-Heap data structure, what condition must every parent node satisfy relative to its children?',
                    'a' => 'Parent value is smaller than or equal to children', 'b' => 'Parent value is greater than or equal to its children', 'c' => 'Parent value is the sum of children', 'd' => 'Parent value is negative',
                    'ans' => 'B', 'exp' => 'In a Max-Heap, the root/parent holds the maximum value in the subtree.'
                ],
                [
                    'q' => 'What C++ design idiom (RAII) ties resource management (locks, memory, files) to object lifetime?',
                    'a' => 'Model-View-Controller', 'b' => 'Resource Acquisition Is Initialization (RAII)', 'c' => 'Observer Pattern', 'd' => 'Dynamic Binding',
                    'ans' => 'B', 'exp' => 'RAII releases resources automatically in destructors when objects go out of scope.'
                ],
                [
                    'q' => 'In Java HashMap implementation, what occurs when multiple keys produce identical hash codes (hash collision)?',
                    'a' => 'Throws a RuntimeException', 'b' => 'Entries are stored in a linked list or balanced red-black tree at that bucket index', 'c' => 'The previous entry is overwritten', 'd' => 'The hash table is cleared',
                    'ans' => 'B', 'exp' => 'Java HashMap handles collisions using separate chaining with linked lists that convert to tree nodes.'
                ],
                [
                    'q' => 'What distinguishes a Doubly Linked List from a Singly Linked List?',
                    'a' => 'Each node has two data values', 'b' => 'Each node holds pointers to both the next and previous nodes, enabling bidirectional traversal', 'c' => 'It uses half the memory of a singly linked list', 'd' => 'It can only be traversed backward',
                    'ans' => 'B', 'exp' => 'Doubly linked list nodes store pointers to both successor and predecessor elements.'
                ],
                [
                    'q' => 'In Spring Boot, what architectural principle provides object dependencies automatically via annotations like @Autowired?',
                    'a' => 'Object Inheritance', 'b' => 'Inversion of Control (IoC) / Dependency Injection', 'c' => 'Model Checking', 'd' => 'Static Linking',
                    'ans' => 'B', 'exp' => 'IoC transfers control of object instantiation and dependency lifecycle to the Spring container.'
                ],
                [
                    'q' => 'What algorithm design paradigm solves problems by breaking them into overlapping subproblems and memoizing results?',
                    'a' => 'Greedy Method', 'b' => 'Dynamic Programming (DP)', 'c' => 'Divide and Conquer without storage', 'd' => 'Backtracking',
                    'ans' => 'B', 'exp' => 'Dynamic programming avoids redundant computations by storing intermediate subproblem solutions.'
                ],
                [
                    'q' => 'In C++, what feature enables functions and classes to operate with generic types without code duplication?',
                    'a' => 'Macros', 'b' => 'Templates', 'c' => 'Pointers', 'd' => 'Namespaces',
                    'ans' => 'B', 'exp' => 'C++ Templates provide compile-time polymorphism for type-agnostic algorithms and classes.'
                ],
                [
                    'q' => 'In Java, what is the difference between comparing two objects with "==" versus ".equals()"?',
                    'a' => '"==" checks reference memory identity; ".equals()" checks logical content equality', 'b' => 'They are strictly identical', 'c' => '".equals()" is only for numbers', 'd' => '"==" compares hash codes only',
                    'ans' => 'A', 'exp' => '== evaluates whether references point to the same memory address, while .equals() evaluates value equivalence.'
                ],
                [
                    'q' => 'Which data structure implements a First-In, First-Out (FIFO) access order?',
                    'a' => 'Stack', 'b' => 'Queue', 'c' => 'Max-Heap', 'd' => 'B-Tree',
                    'ans' => 'B', 'exp' => 'Queues process elements in FIFO sequence (enqueue at rear, dequeue from front).'
                ],
                [
                    'q' => 'What algorithmic technique employs two pointer variables moving across a sorted array to find pairs in O(N) time?',
                    'a' => 'Two-Pointer Technique', 'b' => 'Sliding Window without pointers', 'c' => 'Recursion', 'd' => 'Bitmasking',
                    'ans' => 'A', 'exp' => 'Two pointers converging from ends or moving concurrently find matching criteria in linear time.'
                ],
                [
                    'q' => 'In the Java Virtual Machine (JVM) memory architecture, where are local method variables and call frames stored?',
                    'a' => 'Heap Memory', 'b' => 'JVM Stack', 'c' => 'Metaspace / Method Area', 'd' => 'Garbage Pool',
                    'ans' => 'B', 'exp' => 'Each thread possesses a private JVM Stack containing stack frames for active method calls and primitives.'
                ],
                [
                    'q' => 'In C++, what is a "Dangling Pointer"?',
                    'a' => 'A pointer set to nullptr', 'b' => 'A pointer that continues pointing to a memory location that has already been deallocated', 'c' => 'A pointer stored in an array', 'd' => 'A void pointer',
                    'ans' => 'B', 'exp' => 'Dangling pointers point to freed memory, causing crashes or security flaws if dereferenced.'
                ],
                [
                    'q' => 'What is the auxiliary space complexity required by standard recursive Merge Sort?',
                    'a' => 'O(1)', 'b' => 'O(N)', 'c' => 'O(N^2)', 'd' => 'O(log N)',
                    'ans' => 'B', 'exp' => 'Merge Sort requires O(N) extra temporary memory to merge subarrays together.'
                ],
                [
                    'q' => 'In graph theory, what data representation uses an array or vector of lists to efficiently store sparse graphs?',
                    'a' => 'Adjacency Matrix', 'b' => 'Adjacency List', 'c' => 'Incidence Matrix', 'd' => 'Edge Table',
                    'ans' => 'B', 'exp' => 'Adjacency lists use O(V + E) space, making them superior for sparse networks.'
                ],
                [
                    'q' => 'In Java, what exception is thrown when an application attempts to use null where an object instance is required?',
                    'a' => 'IllegalArgumentException', 'b' => 'NullPointerException (NPE)', 'c' => 'ClassNotFoundException', 'd' => 'IndexOutOfBoundsException',
                    'ans' => 'B', 'exp' => 'Attempting to invoke methods or access fields on a null reference throws a NullPointerException.'
                ],
                [
                    'q' => 'In C++, which keyword guarantees that an object or method cannot modify member variables?',
                    'a' => 'static', 'b' => 'const', 'c' => 'volatile', 'd' => 'mutable',
                    'ans' => 'B', 'exp' => 'const member functions guarantee they will not mutate the calling object state.'
                ],
                [
                    'q' => 'What is the time complexity of finding an element in a balanced Red-Black Tree or AVL Tree of size N?',
                    'a' => 'O(1)', 'b' => 'O(log N)', 'c' => 'O(N)', 'd' => 'O(N log N)',
                    'ans' => 'B', 'exp' => 'Self-balancing binary search trees maintain logarithmic height, guaranteeing O(log N) operations.'
                ],
            ],
            'web-development' => [
                [
                    'q' => 'Which HTML5 semantic tag is most appropriate for marking up the primary navigation bar of a website?',
                    'a' => '<menu>', 'b' => '<nav>', 'c' => '<header>', 'd' => '<section>',
                    'ans' => 'B', 'exp' => 'HTML5 semantic tags provide structure; <nav> is intended specifically for navigational link groups.'
                ],
                [
                    'q' => 'In modern CSS Flexbox layout, which property aligns flex items along the cross-axis?',
                    'a' => 'justify-content', 'b' => 'align-items', 'c' => 'flex-direction', 'd' => 'align-content',
                    'ans' => 'B', 'exp' => 'justify-content handles main axis, while align-items aligns items on the cross axis.'
                ],
                [
                    'q' => 'What is the primary difference between "let" and "var" declarations in modern JavaScript (ES6+)?',
                    'a' => 'let is block-scoped, whereas var is function-scoped', 'b' => 'var is block-scoped, let is global', 'c' => 'let variables can be re-declared in the same scope', 'd' => 'var cannot be hoisted',
                    'ans' => 'A', 'exp' => 'let and const respect block boundaries ({ ... }), avoiding accidental global leaks.'
                ],
                [
                    'q' => 'In JavaScript, what does the expression "typeof NaN" evaluate to?',
                    'a' => '"nan"', 'b' => '"undefined"', 'c' => '"number"', 'd' => '"object"',
                    'ans' => 'C', 'exp' => 'In IEEE 754 floating point standard and JavaScript specification, NaN is classified as numeric.'
                ],
                [
                    'q' => 'What is the primary role of the Virtual DOM in modern UI libraries like React?',
                    'a' => 'Directly manipulate hardware GPU display buffers', 'b' => 'Minimize costly real DOM mutations via in-memory tree diffing', 'c' => 'Eliminate the need for CSS stylesheets', 'd' => 'Persist session state to cookies',
                    'ans' => 'B', 'exp' => 'Diffing virtual representation in RAM allows batching minimal surgical DOM updates.'
                ],
                [
                    'q' => 'Which React hook is designed for executing side-effects such as data fetching or subscriptions?',
                    'a' => 'useState', 'b' => 'useMemo', 'c' => 'useEffect', 'd' => 'useCallback',
                    'ans' => 'C', 'exp' => 'useEffect fires after rendering to run side-effect operations asynchronously.'
                ],
                [
                    'q' => 'Which HTTP status code officially signifies that a new resource has been successfully created on the server?',
                    'a' => '200 OK', 'b' => '201 Created', 'c' => '204 No Content', 'd' => '301 Moved Permanently',
                    'ans' => 'B', 'exp' => '201 Created is returned following successful POST entity creation.'
                ],
                [
                    'q' => 'In RESTful API design, which HTTP method should be idempotent and replace an entire target resource?',
                    'a' => 'POST', 'b' => 'PUT', 'c' => 'PATCH', 'd' => 'DELETE',
                    'ans' => 'B', 'exp' => 'PUT completely replaces the resource state; PATCH performs partial delta updates.'
                ],
                [
                    'q' => 'In PHP Laravel, which Artisan CLI command executes all outstanding database migrations?',
                    'a' => 'php artisan db:sync', 'b' => 'php artisan schema:run', 'c' => 'php artisan migrate', 'd' => 'php artisan table:create',
                    'ans' => 'C', 'exp' => 'The migrate command runs schema updates defined in database/migrations.'
                ],
                [
                    'q' => 'What is the primary architectural purpose of the Eloquent ORM in Laravel?',
                    'a' => 'Minifying client JavaScript bundles', 'b' => 'Mapping relational database records to object-oriented Active Record models', 'c' => 'Handling WebSocket connections', 'd' => 'Managing Linux server cron processes',
                    'ans' => 'B', 'exp' => 'Eloquent provides an ActiveRecord implementation for intuitive database query modeling.'
                ],
                [
                    'q' => 'Which SQL clause filters groups produced by an aggregate function such as COUNT() or SUM()?',
                    'a' => 'WHERE', 'b' => 'ORDER BY', 'c' => 'HAVING', 'd' => 'GROUP BY',
                    'ans' => 'C', 'exp' => 'WHERE filters rows before aggregation; HAVING filters aggregated groups.'
                ],
                [
                    'q' => 'Which SQL JOIN returns all records from the left table alongside matching rows from the right table?',
                    'a' => 'INNER JOIN', 'b' => 'LEFT OUTER JOIN', 'c' => 'CROSS JOIN', 'd' => 'FULL OUTER JOIN',
                    'ans' => 'B', 'exp' => 'LEFT JOIN preserves every left row and fills NULLs if right match is absent.'
                ],
                [
                    'q' => 'What does the CORS security mechanism stand for in web architecture?',
                    'a' => 'Cross-Origin Resource Sharing', 'b' => 'Central Online Routing System', 'c' => 'Cryptographic Open Real-time Security', 'd' => 'Client-Oriented Remote Sockets',
                    'ans' => 'A', 'exp' => 'CORS HTTP headers allow servers to permit browsers to fetch restricted cross-domain assets.'
                ],
                [
                    'q' => 'What are the three dot-separated components of a JSON Web Token (JWT)?',
                    'a' => 'User.Role.Permission', 'b' => 'Header.Payload.Signature', 'c' => 'Algorithm.Cipher.Hash', 'd' => 'Issuer.Subject.Audience',
                    'ans' => 'B', 'exp' => 'A JWT consists of base64url-encoded Header, Payload, and cryptographic Signature.'
                ],
                [
                    'q' => 'In Node.js, which built-in module provides APIs for interacting with the host filesystem?',
                    'a' => 'path', 'b' => 'fs', 'c' => 'http', 'd' => 'stream',
                    'ans' => 'B', 'exp' => 'The "fs" module handles file reading, writing, and directory operations.'
                ],
                [
                    'q' => 'Which Git command stages all new and modified files in the working directory?',
                    'a' => 'git push --all', 'b' => 'git commit -m "."', 'c' => 'git add .', 'd' => 'git stage --commit',
                    'ans' => 'C', 'exp' => 'git add . indexes modified and newly created tracked files in the current tree.'
                ],
                [
                    'q' => 'What does the CSS rule "box-sizing: border-box" specify for element sizing?',
                    'a' => 'Adds a 2px orange outline around the element', 'b' => 'Includes padding and border within the declared width and height', 'c' => 'Scales the element to 100vw', 'd' => 'Prevents vertical margin collapse',
                    'ans' => 'B', 'exp' => 'border-box ensures padding does not expand calculated container dimensions.'
                ],
                [
                    'q' => 'In modern JavaScript, which syntax provides asynchronous code execution with synchronous readability?',
                    'a' => 'setTimeout / setInterval', 'b' => 'async / await', 'c' => 'XMLHttpRequest callbacks', 'd' => 'Promise.race()',
                    'ans' => 'B', 'exp' => 'async/await wraps Promises cleanly without nesting pyramid callbacks.'
                ],
                [
                    'q' => 'Which database indexing structure is typically used for primary keys to provide O(log n) searches?',
                    'a' => 'Full-Text Index', 'b' => 'B-Tree Index', 'c' => 'Spatial R-Tree Index', 'd' => 'Bit-Map Index',
                    'ans' => 'B', 'exp' => 'Balanced B-Trees keep keys sorted with logarithmic search, insert, and delete complexity.'
                ],
                [
                    'q' => 'What is the primary SEO and performance advantage of Server-Side Rendering (SSR)?',
                    'a' => 'Faster initial page render and pre-rendered HTML for search engine crawlers', 'b' => 'Completely eliminates client-side JavaScript', 'c' => 'Removes server database queries', 'd' => 'Encrypts HTML DOM elements',
                    'ans' => 'A', 'exp' => 'SSR serves complete HTML ready for indexing and immediate First Contentful Paint.'
                ],
                [
                    'q' => 'Which mechanism directly protects web applications against Cross-Site Request Forgery (CSRF)?',
                    'a' => 'HTTPS / TLS certificate encryption', 'b' => 'Synchronizer Anti-CSRF tokens validated with user session', 'c' => 'Parameterized SQL queries', 'd' => 'Gzip content compression',
                    'ans' => 'B', 'exp' => 'Unique unpredictable session tokens verify requests genuinely originated from the authenticated UI.'
                ],
                [
                    'q' => 'What is the core purpose of Docker containerization in software engineering?',
                    'a' => 'Generating vector design assets', 'b' => 'Packaging applications and dependencies into isolated, reproducible runtime environments', 'c' => 'Converting CSS into WebAssembly', 'd' => 'Replacing SQL databases with flat text files',
                    'ans' => 'B', 'exp' => 'Docker provides lightweight container isolation across dev, staging, and production.'
                ],
                [
                    'q' => 'In Python, which built-in data type represents an immutable ordered sequence of elements?',
                    'a' => 'list', 'b' => 'tuple', 'c' => 'set', 'd' => 'dict',
                    'ans' => 'B', 'exp' => 'Tuples are immutable sequences created with parentheses, unlike mutable lists.'
                ],
                [
                    'q' => 'What is the function of the "robots.txt" file located in a website root directory?',
                    'a' => 'Defines backend database schema', 'b' => 'Gives directives to search engine web crawlers regarding accessible URLs', 'c' => 'Stores user authentication cookies', 'd' => 'Configures reverse proxy caching',
                    'ans' => 'B', 'exp' => 'robots.txt tells search bot user-agents which paths can or cannot be crawled.'
                ],
                [
                    'q' => 'In web application performance, what does TTL stand for in caching systems like Redis or CDNs?',
                    'a' => 'Total Transmission Limit', 'b' => 'Time To Live', 'c' => 'Throughput Tracking Level', 'd' => 'Transaction Task Log',
                    'ans' => 'B', 'exp' => 'TTL determines the expiration duration before cached data is refreshed.'
                ],
                [
                    'q' => 'Which CSS layout specification is best suited for two-dimensional grid layouts with rows and columns?',
                    'a' => 'CSS Grid', 'b' => 'Flexbox', 'c' => 'Inline-Block', 'd' => 'Position Relative',
                    'ans' => 'A', 'exp' => 'CSS Grid is inherently two-dimensional (columns and rows), while Flexbox is one-dimensional.'
                ],
                [
                    'q' => 'In relational database design, what is First Normal Form (1NF) requirement?',
                    'a' => 'Every non-key attribute is dependent on the primary key', 'b' => 'All column values must be atomic with no repeating groups', 'c' => 'Foreign keys must have cascade delete', 'd' => 'Tables must have fewer than 10 columns',
                    'ans' => 'B', 'exp' => '1NF mandates single atomic values per cell and no duplicate or composite column sets.'
                ],
                [
                    'q' => 'What is the primary function of a reverse proxy like NGINX or Traefik?',
                    'a' => 'Generating client SSL certs dynamically', 'b' => 'Routing incoming client traffic, SSL termination, and load balancing across upstream servers', 'c' => 'Compiling TypeScript to JavaScript', 'd' => 'Managing browser local storage',
                    'ans' => 'B', 'exp' => 'Reverse proxies intercept public requests and efficiently distribute load to app servers.'
                ],
                [
                    'q' => 'In Git version control, which command creates a new branch and immediately switches your workspace to it?',
                    'a' => 'git branch -new', 'b' => 'git checkout -b <name>', 'c' => 'git switch --create-only', 'd' => 'git merge --branch',
                    'ans' => 'B', 'exp' => 'git checkout -b combines creating and switching to the new branch in a single command.'
                ],
                [
                    'q' => 'In database systems, what does the ACID acronym stand for regarding transactions?',
                    'a' => 'Accuracy, Consistency, Integrity, Durability', 'b' => 'Atomicity, Consistency, Isolation, Durability', 'c' => 'Authorization, Control, Isolation, Distribution', 'd' => 'Asynchronous, Concurrent, Indexed, Distributed',
                    'ans' => 'B', 'exp' => 'Atomicity ensures all-or-nothing execution, Consistency enforces constraints, Isolation separates concurrent ops, and Durability guarantees persistence.'
                ],
                [
                    'q' => 'Which asynchronous JavaScript method executes multiple Promises in parallel and resolves when all have fulfilled?',
                    'a' => 'Promise.all()', 'b' => 'Promise.race()', 'c' => 'Promise.any()', 'd' => 'Promise.pipe()',
                    'ans' => 'A', 'exp' => 'Promise.all takes an array of Promises and returns a single Promise resolving to an array of results.'
                ],
                [
                    'q' => 'In modern web performance optimization, what does lazy-loading images primarily accomplish?',
                    'a' => 'Compresses images from PNG to WebP format', 'b' => 'Defers offscreen image network downloads until the user scrolls near them', 'c' => 'Prevents users from right-clicking to save images', 'd' => 'Increases screen DPI resolution',
                    'ans' => 'B', 'exp' => 'loading="lazy" avoids loading images outside the initial viewport, slashing Initial Page Load payload.'
                ],
                [
                    'q' => 'What is the primary role of a JWT (JSON Web Token) refresh token?',
                    'a' => 'Encrypting the database connection string', 'b' => 'Obtaining a new short-lived access token without requiring re-authentication', 'c' => 'Deleting user sessions after 5 seconds', 'd' => 'Signing SSL handshake certificates',
                    'ans' => 'B', 'exp' => 'Refresh tokens are stored securely to grant new access tokens when the original access token expires.'
                ],
                [
                    'q' => 'In SQL, which index type is designed specifically to prevent duplicate values in a column?',
                    'a' => 'COMPOSITE INDEX', 'b' => 'UNIQUE INDEX', 'c' => 'FULLTEXT INDEX', 'd' => 'SPATIAL INDEX',
                    'ans' => 'B', 'exp' => 'A UNIQUE index strictly enforces data integrity by rejecting duplicate entries.'
                ],
                [
                    'q' => 'In Tailwind CSS, which prefix class applies styles exclusively on screens of width 768px and wider?',
                    'a' => 'mobile:', 'b' => 'md:', 'c' => 'lg:', 'd' => 'desktop:',
                    'ans' => 'B', 'exp' => 'md: targets screens at the 768px medium breakpoint and above.'
                ],
            ],
            'cyber-security' => [
                [
                    'q' => 'Which security principle ensures sensitive information is accessible strictly to authorized entities?',
                    'a' => 'Integrity', 'b' => 'Confidentiality', 'c' => 'Availability', 'd' => 'Non-repudiation',
                    'ans' => 'B', 'exp' => 'Confidentiality shields sensitive data from unauthorized disclosure.'
                ],
                [
                    'q' => 'Which web attack involves injecting malicious SQL queries into inputs to manipulate the database?',
                    'a' => 'Cross-Site Scripting (XSS)', 'b' => 'SQL Injection (SQLi)', 'c' => 'DDoS', 'd' => 'Buffer Overflow',
                    'ans' => 'B', 'exp' => 'SQL Injection occurs when untrusted user input is directly concatenated into database query strings.'
                ],
                [
                    'q' => 'What is the most effective defense against SQL Injection in web applications?',
                    'a' => 'Disabling database logging', 'b' => 'Parameterized Queries and Prepared Statements', 'c' => 'Changing the default database port', 'd' => 'Client-side HTML maxlength attributes',
                    'ans' => 'B', 'exp' => 'Prepared statements treat user input strictly as parameters rather than executable SQL code.'
                ],
                [
                    'q' => 'Which TCP port is standard for encrypted web traffic using HTTPS (TLS/SSL)?',
                    'a' => 'Port 80', 'b' => 'Port 443', 'c' => 'Port 22', 'd' => 'Port 21',
                    'ans' => 'B', 'exp' => 'Port 443 is assigned by IANA for secure HTTP over TLS/SSL traffic.'
                ],
                [
                    'q' => 'In asymmetric cryptography, which key is kept secret while the other is shared publicly?',
                    'a' => 'Both are public', 'b' => 'The Private Key is kept secret; Public Key is distributed', 'c' => 'Neither is needed with AES', 'd' => 'The Session Salt',
                    'ans' => 'B', 'exp' => 'Asymmetric algorithms (RSA, ECC) use a public key for encryption and private key for decryption.'
                ],
                [
                    'q' => 'What vulnerability allows an attacker to execute malicious client-side JavaScript in other users browsers?',
                    'a' => 'Cross-Site Scripting (XSS)', 'b' => 'SQL Injection', 'c' => 'SSRF', 'd' => 'Directory Traversal',
                    'ans' => 'A', 'exp' => 'XSS occurs when malicious scripts are rendered in victims browsers due to inadequate input escaping.'
                ],
                [
                    'q' => 'What does the CIA Triad stand for in information security?',
                    'a' => 'Control, Isolation, Authorization', 'b' => 'Confidentiality, Integrity, Availability', 'c' => 'Certificates, Inspection, Authentication', 'd' => 'Cryptographic Internet Architecture',
                    'ans' => 'B', 'exp' => 'Confidentiality, Integrity, and Availability constitute the foundational triad of cyber defense.'
                ],
                [
                    'q' => 'Which protocol is used to securely connect to remote servers over an encrypted terminal session?',
                    'a' => 'Telnet (Port 23)', 'b' => 'SSH (Port 22)', 'c' => 'FTP (Port 21)', 'd' => 'HTTP (Port 80)',
                    'ans' => 'B', 'exp' => 'Secure Shell (SSH) provides strong cryptographic authentication and encrypted network communications.'
                ],
                [
                    'q' => 'What is a "Zero-Day" vulnerability?',
                    'a' => 'A flaw that has been patched for zero days', 'b' => 'A software flaw unknown to the vendor, leaving zero days for defense prior to disclosure', 'c' => 'A bug that only triggers at midnight', 'd' => 'A virus that takes zero memory',
                    'ans' => 'B', 'exp' => 'A zero-day is an undisclosed vulnerability with no vendor patch available at the time of discovery.'
                ],
                [
                    'q' => 'What type of network attack floods a server with overwhelming traffic from multiple compromised hosts?',
                    'a' => 'Man-in-the-Middle (MITM)', 'b' => 'Distributed Denial of Service (DDoS)', 'c' => 'Phishing', 'd' => 'ARP Spoofing',
                    'ans' => 'B', 'exp' => 'A DDoS attack utilizes botnets to exhaust bandwidth, CPU, or connections on target infrastructure.'
                ],
                [
                    'q' => 'Which hashing algorithm is widely recommended for securely storing user passwords with salt and cost factor?',
                    'a' => 'MD5', 'b' => 'Bcrypt / Argon2', 'c' => 'SHA-1', 'd' => 'Base64',
                    'ans' => 'B', 'exp' => 'Bcrypt and Argon2 include configurable cost factors to withstand high-speed GPU brute-force attacks.'
                ],
                [
                    'q' => 'What does a Web Application Firewall (WAF) inspect?',
                    'a' => 'Physical Ethernet cables', 'b' => 'Application layer HTTP/HTTPS traffic to block exploits like XSS and SQLi', 'c' => 'Hard drive sector health', 'd' => 'CPU thermal levels',
                    'ans' => 'B', 'exp' => 'A WAF monitors Layer 7 web traffic against rulesets and known exploit signatures.'
                ],
                [
                    'q' => 'What type of social engineering attack deceives individuals into revealing credentials via fraudulent emails?',
                    'a' => 'Phishing', 'b' => 'Rootkit', 'c' => 'Trojan', 'd' => 'Worm',
                    'ans' => 'A', 'exp' => 'Phishing crafts spoofed messages mimicking trusted institutions to extract login credentials.'
                ],
                [
                    'q' => 'In penetration testing, what is the initial phase where an ethical hacker gathers intelligence about target systems?',
                    'a' => 'Exploitation', 'b' => 'Reconnaissance / Information Gathering', 'c' => 'Privilege Escalation', 'd' => 'Covering Tracks',
                    'ans' => 'B', 'exp' => 'Reconnaissance surveys IP ranges, open ports, software versions, and network architecture.'
                ],
                [
                    'q' => 'Which tool is universally used for network packet capture, deep protocol inspection, and traffic analysis?',
                    'a' => 'Wireshark', 'b' => 'Vim', 'c' => 'Postman', 'd' => 'Photoshop',
                    'ans' => 'A', 'exp' => 'Wireshark is the standard packet analyzer for network diagnostics and forensic security analysis.'
                ],
                [
                    'q' => 'What does Multi-Factor Authentication (MFA) enforce?',
                    'a' => 'Typing password multiple times', 'b' => 'Verifying user identity using two or more distinct evidence types (e.g. password + authenticator OTP)', 'c' => 'Logging in from two computers simultaneously', 'd' => 'Using uppercase letters in passwords',
                    'ans' => 'B', 'exp' => 'MFA combines knowledge (password), possession (phone/key), or inherence (biometrics).'
                ],
                [
                    'q' => 'What is the purpose of the "HttpOnly" flag on browser cookies?',
                    'a' => 'Forces cookies to be sent only over HTTPS', 'b' => 'Prevents client-side JavaScript from accessing the cookie, mitigating XSS session theft', 'c' => 'Makes cookies expire in 10 minutes', 'd' => 'Deletes cookies when browser closes',
                    'ans' => 'B', 'exp' => 'HttpOnly prevents document.cookie access from JavaScript, protecting session tokens from XSS script theft.'
                ],
                [
                    'q' => 'Which OSI model layer is responsible for end-to-end transport and flow control (TCP/UDP)?',
                    'a' => 'Layer 2 (Data Link)', 'b' => 'Layer 4 (Transport)', 'c' => 'Layer 7 (Application)', 'd' => 'Layer 3 (Network)',
                    'ans' => 'B', 'exp' => 'Layer 4 (Transport Layer) delivers segments between hosts using TCP or UDP.'
                ],
                [
                    'q' => 'What is a "Buffer Overflow" vulnerability?',
                    'a' => 'A browser tab using more than 2GB of RAM', 'b' => 'A program writing more data to a buffer than its allocated memory boundary, corrupting adjacent stack data', 'c' => 'A hard drive running out of free sectors', 'd' => 'A database table reaching maximum auto-increment ID',
                    'ans' => 'B', 'exp' => 'Buffer overflows overwrite adjacent memory, allowing arbitrary code execution in languages without memory safety.'
                ],
                [
                    'q' => 'What is the purpose of Nmap in ethical hacking and network defense?',
                    'a' => 'Graphic design', 'b' => 'Network discovery, port scanning, and vulnerability detection', 'c' => 'Video editing', 'd' => 'Spreadsheet calculation',
                    'ans' => 'B', 'exp' => 'Nmap scans networks to identify live hosts, open ports, OS versions, and active services.'
                ],
                [
                    'q' => 'What is the primary role of a digital certificate (SSL/TLS Certificate)?',
                    'a' => 'Speeds up browser rendering speed', 'b' => 'Authenticates website identity and establishes an encrypted session via public key cryptography', 'c' => 'Acts as a copyright watermark', 'd' => 'Prevents user ad-blockers',
                    'ans' => 'B', 'exp' => 'Digital certificates bind cryptographic public keys to organizations, validated by Certificate Authorities.'
                ],
                [
                    'q' => 'What does the "Least Privilege" principle mandate in security design?',
                    'a' => 'Give all developers full administrator root access', 'b' => 'Grant users and processes only the bare minimum permissions necessary to perform their legitimate roles', 'c' => 'Lock down servers with physical padlocks only', 'd' => 'Remove all access rights every 24 hours',
                    'ans' => 'B', 'exp' => 'Least privilege restricts attack surfaces by minimizing user and process capabilities.'
                ],
                [
                    'q' => 'Which type of malware encrypts user files and demands financial payment for decryption keys?',
                    'a' => 'Spyware', 'b' => 'Ransomware', 'c' => 'Adware', 'd' => 'Keylogger',
                    'ans' => 'B', 'exp' => 'Ransomware holds victim data hostage via strong symmetric/asymmetric encryption until ransom is paid.'
                ],
                [
                    'q' => 'What does an IDS (Intrusion Detection System) do?',
                    'a' => 'Rewrites code automatically to fix bugs', 'b' => 'Monitors network traffic for suspicious activity and alerts security personnel', 'c' => 'Physically reboots servers during storms', 'd' => 'Generates random user passwords',
                    'ans' => 'B', 'exp' => 'An IDS analyzes network packets and system logs to alert on unauthorized or malicious actions.'
                ],
                [
                    'q' => 'In web security, what does CSRF stand for?',
                    'a' => 'Cross-Site Request Forgery', 'b' => 'Client Secure Routing Framework', 'c' => 'Centralized Session Redirection Feature', 'd' => 'Code Sandbox Reliability Function',
                    'ans' => 'A', 'exp' => 'CSRF tricks an authenticated browser into transmitting unauthorized state-altering commands.'
                ],
                [
                    'q' => 'What is the purpose of a Honeypot in cyber security?',
                    'a' => 'Store encrypted backup files', 'b' => 'A decoy system designed to lure cyberattackers and study their tactics', 'c' => 'A high-speed DNS server', 'd' => 'A browser password manager',
                    'ans' => 'B', 'exp' => 'Honeypots act as traps to monitor attacker techniques without endangering production networks.'
                ],
                [
                    'q' => 'Which encryption mode is widely considered the gold standard for symmetric block cipher encryption?',
                    'a' => 'DES in ECB mode', 'b' => 'AES-GCM (Galois/Counter Mode)', 'c' => 'ROT13', 'd' => 'RC4',
                    'ans' => 'B', 'exp' => 'AES-GCM provides both strong encryption and cryptographic message authentication (AEAD).'
                ],
                [
                    'q' => 'What does an ARP Poisoning (ARP Spoofing) attack enable an attacker on a local network to do?',
                    'a' => 'Brute force web logins', 'b' => 'Intercept and manipulate local subnet network traffic as a Man-in-the-Middle', 'c' => 'Delete remote database backups', 'd' => 'Crack Wi-Fi WPA2 passwords offline',
                    'ans' => 'B', 'exp' => 'ARP spoofing associates the attacker MAC address with the gateway IP, routing subnet traffic through them.'
                ],
                [
                    'q' => 'What does Burp Suite primarily serve as in web application security testing?',
                    'a' => 'An IDE for writing Python code', 'b' => 'An intercepting HTTP/HTTPS proxy for analyzing and modifying browser requests in real time', 'c' => 'A database management GUI', 'd' => 'A DNS resolver',
                    'ans' => 'B', 'exp' => 'Burp Suite intercepts traffic between browser and server, allowing deep security auditing and fuzzing.'
                ],
                [
                    'q' => 'What does the "Same-Origin Policy" (SOP) in web browsers prevent?',
                    'a' => 'Users from having multiple browser tabs open', 'b' => 'Scripts on one origin from accessing sensitive DOM or cookie data on a different origin', 'c' => 'Browsers from playing audio and video', 'd' => 'Websites from loading CSS fonts',
                    'ans' => 'B', 'exp' => 'Same-Origin Policy isolates web documents loaded from different origins to protect user privacy.'
                ],
                [
                    'q' => 'What is Salting in cryptographic password storage?',
                    'a' => 'Adding random unique data to each password prior to hashing to defeat Rainbow Tables', 'b' => 'Encrypting passwords twice with AES', 'c' => 'Compressing password strings to 8 characters', 'd' => 'Converting passwords to uppercase',
                    'ans' => 'A', 'exp' => 'Salt ensures identical passwords generate completely different hashes, neutralizing precomputed rainbow tables.'
                ],
                [
                    'q' => 'What is a "Man-in-the-Middle" (MITM) attack?',
                    'a' => 'A physical theft of computer hardware', 'b' => 'An attacker secretly intercepting and relaying communications between two parties who believe they communicate directly', 'c' => 'A website crash caused by heavy user traffic', 'd' => 'A syntax error in firewall rules',
                    'ans' => 'B', 'exp' => 'MITM attacks eavesdrop or alter network packets passing between two legitimate nodes.'
                ],
                [
                    'q' => 'What security protocol is currently standard for securing home and enterprise Wi-Fi networks against offline dictionary attacks?',
                    'a' => 'WEP', 'b' => 'WPA3', 'c' => 'WPA1', 'd' => 'WPS PIN',
                    'ans' => 'B', 'exp' => 'WPA3 introduces Simultaneous Authentication of Equals (SAE) to protect against offline dictionary attacks.'
                ],
                [
                    'q' => 'In Linux permissions, what numerical value corresponds to read, write, and execute permissions for the owner (rwx)?',
                    'a' => '7', 'b' => '6', 'c' => '5', 'd' => '4',
                    'ans' => 'A', 'exp' => 'r (4) + w (2) + x (1) equals 7, granting complete owner rights.'
                ],
                [
                    'q' => 'What is the purpose of an SQL injection blind boolean technique?',
                    'a' => 'Asking database true/false questions and inferring data based on application response differences', 'b' => 'Printing database passwords directly on the screen', 'c' => 'Overheating the database server', 'd' => 'Bypassing firewall CAPTCHAs',
                    'ans' => 'A', 'exp' => 'Blind SQLi extracts database information character-by-character by evaluating true/false application responses.'
                ],
            ],
            'cloud-devops' => [
                [
                    'q' => 'In cloud computing, what model delivers on-demand virtual machines, storage, and networking (e.g. AWS EC2)?',
                    'a' => 'SaaS', 'b' => 'IaaS (Infrastructure as a Service)', 'c' => 'PaaS', 'd' => 'FaaS',
                    'ans' => 'B', 'exp' => 'IaaS provides raw compute, storage, and network virtualization managed by the cloud vendor.'
                ],
                [
                    'q' => 'What is the foundational difference between Docker Containers and traditional Virtual Machines (VMs)?',
                    'a' => 'Containers require their own full guest operating system; VMs do not', 'b' => 'Containers share the host OS kernel and run as isolated processes; VMs run a full guest OS on a hypervisor', 'c' => 'Containers can only run Python code', 'd' => 'VMs are much lighter and faster than containers',
                    'ans' => 'B', 'exp' => 'Docker containers share the host Linux kernel, resulting in sub-second startup and low resource overhead.'
                ],
                [
                    'q' => 'Which AWS service provides virtually unlimited object storage accessible via HTTP REST endpoints?',
                    'a' => 'Amazon EBS', 'b' => 'Amazon S3 (Simple Storage Service)', 'c' => 'Amazon EFS', 'd' => 'Amazon DynamoDB',
                    'ans' => 'B', 'exp' => 'Amazon S3 is a scalable cloud object storage service for backups, media, and data lakes.'
                ],
                [
                    'q' => 'In Kubernetes, what is the smallest deployable computing unit that encapsulates one or more containers?',
                    'a' => 'Node', 'b' => 'Pod', 'c' => 'Cluster', 'd' => 'Service',
                    'ans' => 'B', 'exp' => 'A Pod represents a single instance of a running process in Kubernetes with shared storage and network IP.'
                ],
                [
                    'q' => 'What does CI/CD stand for in modern DevOps automation pipelines?',
                    'a' => 'Continuous Integration and Continuous Delivery / Deployment', 'b' => 'Centralized Infrastructure and Cloud Distribution', 'c' => 'Computer Interface and Code Debugging', 'd' => 'Control Inspection and Container Docker',
                    'ans' => 'A', 'exp' => 'CI automates code building and testing; CD automates staging and production application deployments.'
                ],
                [
                    'q' => 'Which Infrastructure as Code (IaC) tool uses declarative HCL files to provision resources across multi-cloud providers?',
                    'a' => 'Docker', 'b' => 'Terraform (HashiCorp)', 'c' => 'Vim', 'd' => 'Postman',
                    'ans' => 'B', 'exp' => 'Terraform provisions cloud infrastructure declaratively using provider plugins.'
                ],
                [
                    'q' => 'In AWS, what service manages identity authentication, roles, and granular permission policies?',
                    'a' => 'AWS CloudTrail', 'b' => 'AWS IAM (Identity and Access Management)', 'c' => 'AWS Shield', 'd' => 'AWS Route 53',
                    'ans' => 'B', 'exp' => 'AWS IAM securely controls access to AWS services and resources via policies and roles.'
                ],
                [
                    'q' => 'In a Dockerfile, what is the difference between RUN, CMD, and ENTRYPOINT?',
                    'a' => 'RUN executes during image build time; CMD/ENTRYPOINT define the default executable when a container starts', 'b' => 'CMD is for deleting files', 'c' => 'RUN only works on Windows', 'd' => 'There is no difference',
                    'ans' => 'A', 'exp' => 'RUN creates image layers during build; CMD/ENTRYPOINT specify the container entry command.'
                ],
                [
                    'q' => 'What is the primary role of a Reverse Proxy like NGINX in production web deployment?',
                    'a' => 'Writing application database queries', 'b' => 'SSL termination, HTTP request routing, static file caching, and load balancing across application nodes', 'c' => 'Compiling JavaScript code', 'd' => 'Managing Git branches',
                    'ans' => 'B', 'exp' => 'NGINX efficiently handles TLS/SSL handshakes, reverse proxying, and load balancing to backend app servers.'
                ],
                [
                    'q' => 'Which AWS serverless compute service executes code triggered by events without provisioning or managing servers?',
                    'a' => 'Amazon EC2', 'b' => 'AWS Lambda', 'c' => 'Amazon Lightsail', 'd' => 'AWS Elastic Beanstalk',
                    'ans' => 'B', 'exp' => 'AWS Lambda runs stateless function code on-demand in response to events, billing per millisecond.'
                ],
                [
                    'q' => 'In Kubernetes, which controller ensures that a specified number of Pod replicas are running at all times?',
                    'a' => 'Ingress', 'b' => 'ReplicaSet (managed by Deployment)', 'c' => 'Namespace', 'd' => 'ConfigMap',
                    'ans' => 'B', 'exp' => 'Deployments manage ReplicaSets to ensure the desired number of Pod instances are always healthy.'
                ],
                [
                    'q' => 'What is the purpose of GitOps in Kubernetes continuous delivery?',
                    'a' => 'Using Git repositories as the single source of truth for declarative infrastructure and applications (e.g. ArgoCD)', 'b' => 'Writing Git commit messages with AI', 'c' => 'Replacing Docker with Git', 'd' => 'Deleting old Git branches',
                    'ans' => 'A', 'exp' => 'GitOps uses Git commits to trigger automated synchronization of cluster state to match repository declarations.'
                ],
                [
                    'q' => 'What is the purpose of Docker Multi-Stage builds in Dockerfiles?',
                    'a' => 'Build images that take twice as long', 'b' => 'Separate build dependencies from the final minimal production runtime image, drastically reducing image size', 'c' => 'Run two containers simultaneously', 'd' => 'Encrypt Docker passwords',
                    'ans' => 'B', 'exp' => 'Multi-stage builds leave compiler SDKs and build tools behind, creating lean production images.'
                ],
                [
                    'q' => 'In Linux server administration, which command changes file permissions to read/write/execute for owner, and read/execute for others?',
                    'a' => 'chmod 755 filename', 'b' => 'chown root filename', 'c' => 'chmod 644 filename', 'd' => 'rm -rf filename',
                    'ans' => 'A', 'exp' => '755 gives rwx to user, rx to group, and rx to others.'
                ],
                [
                    'q' => 'What is the function of Kubernetes Ingress?',
                    'a' => 'Stores database passwords', 'b' => 'Manages external HTTP/HTTPS routing and SSL termination to services within the cluster', 'c' => 'Replaces Docker engine', 'd' => 'Builds container images',
                    'ans' => 'B', 'exp' => 'Ingress exposes HTTP and HTTPS routes from outside the cluster to services within the cluster.'
                ],
                [
                    'q' => 'Which Linux system utility is the standard service and daemon manager on modern distributions (systemctl)?',
                    'a' => 'init.d', 'b' => 'systemd', 'c' => 'cron', 'd' => 'bash',
                    'ans' => 'B', 'exp' => 'systemd is the init system providing service lifecycle control via systemctl commands.'
                ],
                [
                    'q' => 'What does Blue-Green Deployment strategy achieve in production releases?',
                    'a' => 'Color-codes terminal output', 'b' => 'Eliminates downtime by maintaining two identical production environments and instantly switching traffic router', 'c' => 'Deploys code only at midnight', 'd' => 'Halts database writes for 2 hours',
                    'ans' => 'B', 'exp' => 'Blue-Green routing cuts deployment downtime to zero and allows immediate rollback if defects appear.'
                ],
                [
                    'q' => 'In AWS VPC networking, what distinguishes a Public Subnet from a Private Subnet?',
                    'a' => 'Public subnets have a direct route to an Internet Gateway (IGW); private subnets do not', 'b' => 'Private subnets have no IP addresses', 'c' => 'Public subnets are free of charge', 'd' => 'Private subnets cannot host databases',
                    'ans' => 'A', 'exp' => 'Public subnets route traffic to the Internet Gateway, while private subnets access the internet via NAT Gateways.'
                ],
                [
                    'q' => 'What is the primary role of Prometheus in cloud-native DevOps monitoring?',
                    'a' => 'Deploying code to AWS', 'b' => 'Scraping and storing time-series metrics from microservices with powerful querying (PromQL)', 'c' => 'Writing Dockerfiles', 'd' => 'Compiling Java code',
                    'ans' => 'B', 'exp' => 'Prometheus pulls real-time metric data and alerts on performance thresholds.'
                ],
                [
                    'q' => 'What does Grafana provide in DevOps telemetry?',
                    'a' => 'A relational database engine', 'b' => 'Interactive visual dashboards and observability panels for metrics from Prometheus, CloudWatch, and logs', 'c' => 'A firewall proxy', 'd' => 'A Git host',
                    'ans' => 'B', 'exp' => 'Grafana turns time-series metric data into intuitive, real-time charts and operational dashboards.'
                ],
                [
                    'q' => 'What is the purpose of Docker Volumes?',
                    'a' => 'Make containers louder', 'b' => 'Persisting data generated by containers beyond the container lifecycle', 'c' => 'Compressing container source code', 'd' => 'Monitoring network packets',
                    'ans' => 'B', 'exp' => 'Volumes mount host file directories into containers, preserving data when containers stop or restart.'
                ],
                [
                    'q' => 'In Kubernetes, what is a ConfigMap used for?',
                    'a' => 'Storing sensitive database passwords', 'b' => 'Decoupling non-confidential configuration artifacts and environment variables from container image content', 'c' => 'Mapping cluster IP addresses to hostnames', 'd' => 'Configuring CPU fan speed',
                    'ans' => 'B', 'exp' => 'ConfigMaps store configuration key-value pairs, keeping images portable across environments.'
                ],
                [
                    'q' => 'Which Kubernetes resource is specifically designated for securely storing sensitive data like API keys and passwords?',
                    'a' => 'ConfigMap', 'b' => 'Secret', 'c' => 'ServiceAccount', 'd' => 'Pod',
                    'ans' => 'B', 'exp' => 'Kubernetes Secrets store base64-encoded or encrypted sensitive parameters.'
                ],
                [
                    'q' => 'What does AWS CloudFront provide?',
                    'a' => 'A NoSQL database', 'b' => 'A global Content Delivery Network (CDN) caching static and dynamic content close to users at edge locations', 'c' => 'A serverless container engine', 'd' => 'A domain registration portal',
                    'ans' => 'B', 'exp' => 'CloudFront speeds up asset delivery worldwide by caching content in hundreds of Edge Points of Presence.'
                ],
                [
                    'q' => 'What does an Auto Scaling Group (ASG) in AWS achieve?',
                    'a' => 'Automatically restarts crashed computers', 'b' => 'Dynamically adjusts the number of EC2 instances up or down based on incoming traffic demand and metric alarms', 'c' => 'Resizes images automatically', 'd' => 'Changes server IP addresses daily',
                    'ans' => 'B', 'exp' => 'Auto Scaling adjusts fleet capacity to handle traffic spikes while minimizing idle resource costs.'
                ],
                [
                    'q' => 'In Linux, what command displays real-time system process CPU, memory usage, and load averages?',
                    'a' => 'top (or htop)', 'b' => 'ls', 'c' => 'pwd', 'd' => 'echo',
                    'ans' => 'A', 'exp' => 'top/htop gives a live diagnostic overview of running processes and CPU/RAM consumption.'
                ],
                [
                    'q' => 'What is the role of an Invalidation in a CDN like CloudFront?',
                    'a' => 'Deletes user accounts', 'b' => 'Purges cached copies of files from edge locations so users fetch the newest version immediately', 'c' => 'Cancels AWS billing', 'd' => 'Blocks foreign IP addresses',
                    'ans' => 'B', 'exp' => 'Invalidations remove outdated cached assets from edge servers before their normal TTL expires.'
                ],
                [
                    'q' => 'What is Canary Deployment?',
                    'a' => 'Testing code exclusively on animal research systems', 'b' => 'Rolling out new features to a small subset of users first to verify stability before releasing to everyone', 'c' => 'Shutting down servers for maintenance', 'd' => 'Encrypting code with yellow SSL certs',
                    'ans' => 'B', 'exp' => 'Canary deployments expose updates to a 5-10% user cohort to spot defects before full rollout.'
                ],
                [
                    'q' => 'In Git workflows, what does a Pull Request (or Merge Request) facilitate?',
                    'a' => 'Pulls database backups', 'b' => 'Code review, discussion, automated CI test verification, and controlled merging of feature branches', 'c' => 'Deletes old Git repositories', 'd' => 'Creates Docker images automatically',
                    'ans' => 'B', 'exp' => 'PRs provide a structured gate for code peer review and automated CI validation prior to merging.'
                ],
                [
                    'q' => 'In AWS, what managed service provides automated relational databases (MySQL, PostgreSQL) with automated backups and read replicas?',
                    'a' => 'Amazon S3', 'b' => 'Amazon RDS (Relational Database Service)', 'c' => 'Amazon Redshift', 'd' => 'Amazon DynamoDB',
                    'ans' => 'B', 'exp' => 'RDS handles routine database administration, failover, patching, and backups in the cloud.'
                ],
                [
                    'q' => 'What does Docker Compose primarily manage?',
                    'a' => 'Single isolated Docker commands', 'b' => 'Defining and running multi-container Docker applications via a single YAML file (docker-compose.yml)', 'c' => 'Linux kernel updates', 'd' => 'Compiling C++ binaries',
                    'ans' => 'B', 'exp' => 'Docker Compose provisions interconnected networks, services, and volumes for multi-container stacks.'
                ],
                [
                    'q' => 'In Kubernetes, what is a DaemonSet?',
                    'a' => 'A Pod that never terminates', 'b' => 'A controller ensuring that all (or some) Nodes run a single copy of a Pod (e.g. for log collection or monitoring)', 'c' => 'A background database job', 'd' => 'A cluster security breach',
                    'ans' => 'B', 'exp' => 'DaemonSets deploy node-level agents (Fluentd, Prometheus node-exporter) onto every worker node.'
                ],
                [
                    'q' => 'What does SSH key pair authentication replace for secure server access?',
                    'a' => 'Firewalls', 'b' => 'Insecure password-based terminal logins', 'c' => 'DNS routing', 'd' => 'Domain certificates',
                    'ans' => 'B', 'exp' => 'Public/private key pairs provide robust cryptographic authentication without transmitting passwords.'
                ],
                [
                    'q' => 'What does Helm serve as in the Kubernetes ecosystem?',
                    'a' => 'A container runtime', 'b' => 'A package manager and templating engine for defining, installing, and upgrading complex Kubernetes applications', 'c' => 'A network driver', 'd' => 'A terminal emulator',
                    'ans' => 'B', 'exp' => 'Helm charts package Kubernetes manifests into reusable, version-controlled deployment packages.'
                ],
                [
                    'q' => 'In DevOps, what does MTTR (Mean Time To Recovery) evaluate?',
                    'a' => 'Maximum Traffic Transfer Rate', 'b' => 'The average time taken to restore service functionality following an outage or failure', 'c' => 'Monthly Total Technology Revenue', 'd' => 'Memory Task Thread Ratio',
                    'ans' => 'B', 'exp' => 'MTTR is a core DORA metric quantifying system resilience and incident response agility.'
                ],
            ],
            'ui-ux-design' => [
                [
                    'q' => 'What is the primary difference between UI (User Interface) and UX (User Experience) design?',
                    'a' => 'UI focuses on visual elements, typography, and interactive controls; UX focuses on the overall user journey, flow, and usability', 'b' => 'UI is for print; UX is for mobile apps', 'c' => 'UX is code; UI is graphics', 'd' => 'There is no difference',
                    'ans' => 'A', 'exp' => 'UI delivers the visual and interactive presentation; UX designs the holistic problem-solving user journey.'
                ],
                [
                    'q' => 'In Figma, which feature allows components to dynamically adjust their sizing and spacing based on nested content and padding?',
                    'a' => 'Vector Networks', 'b' => 'Auto Layout', 'c' => 'Smart Animate', 'd' => 'Masking',
                    'ans' => 'B', 'exp' => 'Auto Layout creates responsive flex-like containers that stretch and reflow content dynamically.'
                ],
                [
                    'q' => 'What are Design Tokens in modern design systems?',
                    'a' => 'Cryptocurrency coins given to designers', 'b' => 'Centralized semantic key-value pairs (colors, spacing, typography) shared between Figma and production code', 'c' => 'Figma plugin licenses', 'd' => 'Vector icons only',
                    'ans' => 'B', 'exp' => 'Design tokens store design choices (e.g. color-primary: #ff5532) in format-agnostic JSON for syncing design and code.'
                ],
                [
                    'q' => 'According to Nielsen Norman usability heuristics, what is "Visibility of System Status"?',
                    'a' => 'Showing server CPU temperature', 'b' => 'Keeping users informed about what is happening through timely and appropriate feedback (e.g. progress bars, loaders)', 'c' => 'Hiding errors from users', 'd' => 'Displaying all database rows',
                    'ans' => 'B', 'exp' => 'Systems should always inform users of current state with clear, prompt feedback within reasonable time.'
                ],
                [
                    'q' => 'What WCAG 2.1 Level AA minimum contrast ratio is required for normal body text against its background?',
                    'a' => '2:1', 'b' => '4.5:1', 'c' => '7:1', 'd' => '3:1',
                    'ans' => 'B', 'exp' => 'WCAG AA mandates a minimum contrast ratio of 4.5:1 for standard text (3:1 for large text).'
                ],
                [
                    'q' => 'What is a "Wireframe" in product design?',
                    'a' => 'A 3D mesh model', 'b' => 'A low-fidelity structural blueprint focusing on content layout and information hierarchy without color or styling', 'c' => 'A finished production application', 'd' => 'A graphic design vector poster',
                    'ans' => 'B', 'exp' => 'Wireframes establish page structure, functional requirements, and content organization early in discovery.'
                ],
                [
                    'q' => 'In color theory for digital product design, what does the 60-30-10 rule dictate?',
                    'a' => '60% dominant neutral color, 30% secondary brand color, and 10% high-contrast accent/action color', 'b' => 'RGB color percentage', 'c' => 'Screen brightness levels', 'd' => 'Font sizing hierarchy',
                    'ans' => 'A', 'exp' => 'The 60-30-10 rule creates visual balance, guiding user focus toward primary calls to action.'
                ],
                [
                    'q' => 'What does "Information Architecture" (IA) organize in digital applications?',
                    'a' => 'Server rack cabling', 'b' => 'Structuring, labeling, and organizing content and navigation to help users find information efficiently', 'c' => 'Database SQL migrations', 'd' => 'Writing CSS animations',
                    'ans' => 'B', 'exp' => 'IA organizes complex content, menus, and user flows into logical, findable structures.'
                ],
                [
                    'q' => 'In Figma, what are Component Variants used for?',
                    'a' => 'Compressing PNG images', 'b' => 'Grouping related variations of a single component (e.g. button states: default, hover, active, disabled) together', 'c' => 'Translating text to French', 'd' => 'Creating Git repositories',
                    'ans' => 'B', 'exp' => 'Variants combine different states and sizes of a component into a unified, configurable entity.'
                ],
                [
                    'q' => 'What is Hick Law in UX design?',
                    'a' => 'Users read top to bottom only', 'b' => 'The time it takes to make a decision increases logarithmically with the number and complexity of choices', 'c' => 'Apps must use less than 10MB of memory', 'd' => 'Websites must load in 1 second',
                    'ans' => 'B', 'exp' => 'Hick Law states that offering too many choices overwhelms users and slows decision-making.'
                ],
                [
                    'q' => 'What is Fitts Law in UI design and interactive button placement?',
                    'a' => 'Buttons must be blue', 'b' => 'The time required to rapidly move to a target area is a function of the ratio between distance and width of the target', 'c' => 'Text must be centered', 'd' => 'Images must be square',
                    'ans' => 'B', 'exp' => 'Fitts Law dictates that critical interactive buttons should be large and placed within easy thumb/cursor reach.'
                ],
                [
                    'q' => 'What is the purpose of conducting "Usability Testing" with real target users?',
                    'a' => 'Testing if server hardware overheats', 'b' => 'Observing real users interacting with prototypes to uncover friction, confusion, and validate design assumptions', 'c' => 'Grading users IQ', 'd' => 'Validating database SQL queries',
                    'ans' => 'B', 'exp' => 'Usability testing validates whether user flows succeed in practice and highlights usability obstacles.'
                ],
                [
                    'q' => 'In responsive web design typography, what is "Vertical Rhythm"?',
                    'a' => 'Playing music while reading', 'b' => 'Maintaining consistent proportional line heights and vertical spacing across headers and text blocks', 'c' => 'Using all-caps text', 'd' => 'Rotating text 90 degrees',
                    'ans' => 'B', 'exp' => 'Vertical rhythm creates visual harmony by anchoring text and spacing to a consistent baseline grid.'
                ],
                [
                    'q' => 'What is a "Micro-Interaction" in product UX?',
                    'a' => 'An interaction that takes zero seconds', 'b' => 'Subtle single-purpose animations or feedback moments (e.g. a toggle switch, like heart animation, pull-to-refresh)', 'c' => 'A small font size', 'd' => 'A miniature logo',
                    'ans' => 'B', 'exp' => 'Micro-interactions deliver tactile delight and immediate feedback for discrete user actions.'
                ],
                [
                    'q' => 'What does "Affordance" refer to in interaction design?',
                    'a' => 'How much a design software subscription costs', 'b' => 'Visual cues that communicate how an object or interface element can be interacted with (e.g. raised appearance of a button)', 'c' => 'Color saturation', 'd' => 'Screen pixel density',
                    'ans' => 'B', 'exp' => 'Affordances indicate potential actions, letting users know at a glance what is clickable, draggable, or scrollable.'
                ],
                [
                    'q' => 'In design systems, what standard spacing scale base is universally favored for digital interfaces?',
                    'a' => '3px scale', 'b' => '8pt / 8px Grid System (4, 8, 12, 16, 24, 32, 48, 64px)', 'c' => '7px scale', 'd' => '15px scale',
                    'ans' => 'B', 'exp' => 'The 8pt grid aligns cleanly with standard display pixel densities (1x, 2x, 3x) and simplifies spacing consistency.'
                ],
                [
                    'q' => 'What is the primary role of a "User Persona" in the product discovery phase?',
                    'a' => 'An actor hired for video ads', 'b' => 'A semi-fictional archetype representing the core needs, goals, frustrations, and behaviors of a target user segment', 'c' => 'A security login avatar', 'd' => 'A legal privacy document',
                    'ans' => 'B', 'exp' => 'Personas keep design teams centered on empathetic, evidence-based user requirements.'
                ],
                [
                    'q' => 'What is the "Gestalt Principle of Proximity"?',
                    'a' => 'Objects placed physically close to one another are perceived as belonging together in a related group', 'b' => 'Objects that move fast are scary', 'c' => 'Big objects are always more important', 'd' => 'Colors look brighter in dark mode',
                    'ans' => 'A', 'exp' => 'Proximity groups related UI items (e.g. form label and its associated input) visually without needing heavy borders.'
                ],
                [
                    'q' => 'In Figma, what feature preserves the smooth animated transition of matching layers between two prototype frames?',
                    'a' => 'Instant Change', 'b' => 'Smart Animate', 'c' => 'Dissolve', 'd' => 'Move In',
                    'ans' => 'B', 'exp' => 'Smart Animate interpolates position, scale, and opacity between identically named layers across frames.'
                ],
                [
                    'q' => 'What does "Card Sorting" evaluate during UX research?',
                    'a' => 'Poker gameplay algorithms', 'b' => 'How users naturally categorize and label information to inform menu navigation and sitemap architecture', 'c' => 'Credit card payment gateways', 'd' => 'Figma component speed',
                    'ans' => 'B', 'exp' => 'Card sorting reveals mental models to ensure navigation structures match user expectations.'
                ],
                [
                    'q' => 'What is the "F-Shaped Pattern" in web page scanning behavior (eye-tracking studies)?',
                    'a' => 'Users only read words starting with F', 'b' => 'Users typically read across the top, scan down the left side, and make a shorter horizontal movement across lower content', 'c' => 'Users look at the center of the screen only', 'd' => 'Users read backwards',
                    'ans' => 'B', 'exp' => 'Eye-tracking demonstrates web users scan text-heavy pages in an F-shaped pattern rather than reading every word.'
                ],
                [
                    'q' => 'In UI design, what is "Negative Space" (or White Space)?',
                    'a' => 'Dead pixels on a broken monitor', 'b' => 'The empty area around and between design elements that prevents clutter and improves readability', 'c' => 'Dark mode background color only', 'd' => 'A rejected design mockup',
                    'ans' => 'B', 'exp' => 'White space creates breathing room, emphasizes focal points, and structures visual hierarchy.'
                ],
                [
                    'q' => 'What is a "Customer Journey Map"?',
                    'a' => 'A GPS navigation map for deliveries', 'b' => 'A visual diagram illustrating every touchpoint, action, emotion, and pain point a user experiences to achieve a goal', 'c' => 'A list of customer home addresses', 'd' => 'A Google Maps API plugin',
                    'ans' => 'B', 'exp' => 'Journey maps visualize the end-to-end customer experience, revealing critical gaps and opportunities.'
                ],
                [
                    'q' => 'In accessibility design, what is "Focus State"?',
                    'a' => 'When a designer is concentrating deeply', 'b' => 'The visible styling ring or indicator highlighting an interactive element when navigated to via keyboard (Tab key)', 'c' => 'Screen zoom magnification', 'd' => 'Camera autofocus on smartphones',
                    'ans' => 'B', 'exp' => 'Visible focus states are essential for keyboard-only and screen reader accessibility (WCAG requirement).'
                ],
                [
                    'q' => 'In typography, what is "Kerning"?',
                    'a' => 'The vertical space between lines of text', 'b' => 'The selective spacing adjustment between two specific character glyphs to achieve optical balance', 'c' => 'The font weight thickness', 'd' => 'The slant of italic characters',
                    'ans' => 'B', 'exp' => 'Kerning adjusts spacing between character pairs (like AV or To) for optical harmony.'
                ],
                [
                    'q' => 'What is the difference between "Kerning" and "Leading" in typography?',
                    'a' => 'Kerning is letter-pair spacing; Leading is line height (vertical distance between baselines)', 'b' => 'Leading is font size; Kerning is color', 'c' => 'They are identical terms', 'd' => 'Leading is only for mobile screens',
                    'ans' => 'A', 'exp' => 'Leading controls vertical line spacing, while kerning controls horizontal character spacing.'
                ],
                [
                    'q' => 'What is "A/B Testing" (Split Testing) in product optimization?',
                    'a' => 'Testing if keyboard keys A and B work', 'b' => 'Showing two variations of a page/feature to randomized user groups to measure which version drives higher conversions', 'c' => 'Translating text to grade school reading level', 'd' => 'Testing code on Android and Blackberry',
                    'ans' => 'B', 'exp' => 'A/B testing provides empirical data on which design variant performs best against target metrics.'
                ],
                [
                    'q' => 'In Figma, what are "Component Properties" (Boolean, Text, Instance Swap)?',
                    'a' => 'CSS styles in code', 'b' => 'Controls allowing designers to toggle element visibility, replace text, and swap icons directly in the sidebar without detaching', 'c' => 'Pricing settings for Figma', 'd' => 'File export limits',
                    'ans' => 'B', 'exp' => 'Component properties simplify design system maintenance by exposing configurable attributes.'
                ],
                [
                    'q' => 'What is the "Peak-End Rule" in psychological UX design?',
                    'a' => 'Users judge an experience primarily by how they felt at its peak (most intense point) and at its final end', 'b' => 'Websites should only work at peak hours', 'c' => 'The first sentence of a page is the only one remembered', 'd' => 'Buttons must be placed at the top peak of a screen',
                    'ans' => 'A', 'exp' => 'Users remember the emotional highlight (peak) and the concluding resolution (end) of an interaction.'
                ],
                [
                    'q' => 'What is "Responsive Design" Breakpoint?',
                    'a' => 'When the computer crashes from too much CSS', 'b' => 'A viewport width threshold where the CSS layout adapts to fit the screen size (e.g. mobile 640px, tablet 768px, desktop 1024px)', 'c' => 'The time of day when designers take a break', 'd' => 'The maximum character limit of a form',
                    'ans' => 'B', 'exp' => 'Breakpoints trigger responsive layout rearrangements using CSS media queries.'
                ],
                [
                    'q' => 'In product design, what does MVP stand for?',
                    'a' => 'Most Valuable Programmer', 'b' => 'Minimum Viable Product (the simplest version of a product that can be released to validate early market demand)', 'c' => 'Maximum Vector Precision', 'd' => 'Master Visual Prototype',
                    'ans' => 'B', 'exp' => 'An MVP tests core value propositions with real users with minimal initial development expenditure.'
                ],
                [
                    'q' => 'What does "Visual Hierarchy" guide in user interface design?',
                    'a' => 'The order of CSS files in HTML', 'b' => 'The arrangement of elements to guide the human eye to notice items in order of importance (using scale, contrast, weight)', 'c' => 'Employee rank in a design agency', 'd' => 'The speed of CSS animations',
                    'ans' => 'B', 'exp' => 'Visual hierarchy leads users through content sequentially using deliberate visual cues.'
                ],
                [
                    'q' => 'What is a "Skeleton Screen" in modern app loading states?',
                    'a' => 'A Halloween-themed dark mode UI', 'b' => 'A low-contrast animated placeholder wireframe that mimics the page structure while content loads asynchronously', 'c' => 'A wireframe printed on paper', 'd' => 'A crash error dialog',
                    'ans' => 'B', 'exp' => 'Skeleton screens lower perceived wait times compared to traditional spinning indicators.'
                ],
                [
                    'q' => 'What is the primary role of "Alt Text" on web images?',
                    'a' => 'To make images look sharper', 'b' => 'To provide a descriptive text equivalent for screen readers and search engines when images fail to load', 'c' => 'To compress JPEG images', 'd' => 'To display a hover tooltip only',
                    'ans' => 'B', 'exp' => 'Alt text ensures visually impaired users using screen readers understand image content (WCAG guideline).'
                ],
                [
                    'q' => 'What is a "Sticky Navigation" bar?',
                    'a' => 'A navigation bar covered with sticky notes', 'b' => 'A menu that remains anchored fixed to the top or side of the viewport as the user scrolls down the page', 'c' => 'A navigation bar that cannot be closed', 'd' => 'A mobile gesture slider',
                    'ans' => 'B', 'exp' => 'Sticky headers provide permanent access to essential navigation without requiring users to scroll back to top.'
                ],
            ],
            'digital-marketing' => [
                [
                    'q' => 'In search engine optimization (SEO), what does the "Canonical Tag" (rel="canonical") accomplish?',
                    'a' => 'Compresses HTML code', 'b' => 'Specifies the master authoritative URL for search engines when duplicate or near-identical content exists across multiple URLs', 'c' => 'Directs Google to ignore the webpage', 'd' => 'Encrypts the website SSL certificate',
                    'ans' => 'B', 'exp' => 'Canonical tags prevent duplicate content penalties by telling crawlers which URL is the original source.'
                ],
                [
                    'q' => 'What is the recommended ideal pixel or character length limit for an SEO Meta Title Tag to prevent truncation in Google SERPs?',
                    'a' => '200 to 300 characters', 'b' => '50 to 60 characters (approx. 580 pixels)', 'c' => '10 to 20 characters', 'd' => 'Unlimited',
                    'ans' => 'B', 'exp' => 'Google typically displays the first 50-60 characters of a title before truncating with an ellipsis.'
                ],
                [
                    'q' => 'In digital advertising, how is Click-Through Rate (CTR) calculated?',
                    'a' => '(Total Clicks / Total Impressions) * 100', 'b' => 'Total Impressions / Total Conversions', 'c' => 'Cost / Total Clicks', 'd' => 'Revenue / Total Ad Spend',
                    'ans' => 'A', 'exp' => 'CTR is the percentage of impressions that resulted in a user clicking the ad.'
                ],
                [
                    'q' => 'What Google metric evaluates real-world web page performance including LCP (Largest Contentful Paint), INP, and CLS?',
                    'a' => 'PageRank', 'b' => 'Core Web Vitals', 'c' => 'Domain Authority', 'd' => 'Quality Score',
                    'ans' => 'B', 'exp' => 'Core Web Vitals measure loading speed (LCP), interactivity/responsiveness (INP), and visual stability (CLS).'
                ],
                [
                    'q' => 'In Google Ads, what three factors primarily determine an ad Quality Score (1 to 10)?',
                    'a' => 'Expected CTR, Ad Relevance, and Landing Page Experience', 'b' => 'Total budget spent, company age, and logo color', 'c' => 'Credit card balance, location, and language', 'd' => 'Number of competitors bidding',
                    'ans' => 'A', 'exp' => 'Quality Score is evaluated by expected click-through rate, ad copy relevance, and landing page usability.'
                ],
                [
                    'q' => 'What is the difference between On-Page SEO and Off-Page SEO?',
                    'a' => 'On-Page optimizes internal site factors (content, meta tags, speed); Off-Page builds external authority (backlinks, brand mentions)', 'b' => 'On-Page is for desktop; Off-Page is for mobile', 'c' => 'On-Page is free; Off-Page is illegal', 'd' => 'There is no difference',
                    'ans' => 'A', 'exp' => 'On-Page involves direct site modifications; Off-Page relates to external authority and backlinks.'
                ],
                [
                    'q' => 'What does ROAS (Return On Ad Spend) measure in digital marketing?',
                    'a' => 'Total website visitors per month', 'b' => 'Revenue generated divided by the total advertising spend incurred (e.g. $5 earned for every $1 spent = 5x ROAS)', 'c' => 'Number of customer support tickets', 'd' => 'Bounce rate percentage',
                    'ans' => 'B', 'exp' => 'ROAS quantifies the gross revenue generated per dollar spent on advertising.'
                ],
                [
                    'q' => 'What does Google Analytics 4 (GA4) use as its fundamental data measurement model (replacing Universal Analytics sessions)?',
                    'a' => 'Hit types', 'b' => 'Event-based measurement model (every interaction is recorded as an event)', 'c' => 'Pageview counters only', 'd' => 'Cookie tracking only',
                    'ans' => 'B', 'exp' => 'GA4 is built on an event-driven data model capturing clicks, scrolls, purchases, and video views as discrete events.'
                ],
                [
                    'q' => 'What is the purpose of the XML Sitemap file (sitemap.xml)?',
                    'a' => 'Designs the website color scheme', 'b' => 'Provides search engine web crawlers with an organized roadmap of all important canonical URLs on the site', 'c' => 'Stores customer passwords', 'd' => 'Runs database SQL backups',
                    'ans' => 'B', 'exp' => 'An XML sitemap lists all discoverable site pages to assist search engines in crawling and indexing.'
                ],
                [
                    'q' => 'In Google Search Console, what does the "Coverage / Page Indexing" report indicate?',
                    'a' => 'Website monthly billing invoices', 'b' => 'Which URLs on your site have been indexed by Google and any errors preventing indexing', 'c' => 'The physical location of Google servers', 'd' => 'Competitor revenue data',
                    'ans' => 'B', 'exp' => 'The Indexing report identifies validly indexed URLs and technical crawler errors (404s, redirect loops, noindex).'
                ],
                [
                    'q' => 'In SEO, what is "Keyword Cannibalization"?',
                    'a' => 'Deleting keywords from an article', 'b' => 'When multiple pages on the same website compete against each other for the same search query, diluting ranking power', 'c' => 'Using negative keywords in Google Ads', 'd' => 'Keyword stuffing in meta tags',
                    'ans' => 'B', 'exp' => 'Cannibalization occurs when distinct pages target identical keywords, confusing search engines on which URL to rank.'
                ],
                [
                    'q' => 'What is a "DoFollow" versus "NoFollow" backlink (rel="nofollow")?',
                    'a' => 'DoFollow passes PageRank authority (link equity) to the target site; NoFollow instructs crawlers not to pass SEO equity', 'b' => 'NoFollow links are invisible to humans', 'c' => 'DoFollow links expire after 30 days', 'd' => 'NoFollow is only for social media',
                    'ans' => 'A', 'exp' => 'rel="nofollow" signals to search engines that the publisher does not vouch for or transfer equity to the linked URL.'
                ],
                [
                    'q' => 'What does Cost Per Acquisition (CPA) evaluate in growth marketing?',
                    'a' => 'The total cost of purchasing a company', 'b' => 'The total marketing spend required to acquire one paying customer or lead conversion', 'c' => 'The price of an advertising billboard', 'd' => 'Website hosting fees',
                    'ans' => 'B', 'exp' => 'CPA calculates advertising cost divided by the total count of conversions acquired.'
                ],
                [
                    'q' => 'In conversion rate optimization (CRO), what is a "Call to Action" (CTA)?',
                    'a' => 'A phone call from customer service', 'b' => 'A compelling prompt (usually a button or link) that instructs the user to take a specific action (e.g. "Apply Now", "Enroll Today")', 'c' => 'A pop-up cookie disclaimer', 'd' => 'An email unsubscribe link',
                    'ans' => 'B', 'exp' => 'CTAs drive users directly toward the conversion goal of a marketing funnel.'
                ],
                [
                    'q' => 'What does Google "noindex" meta robots tag instruct search engine spiders to do?',
                    'a' => 'Index the page twice as fast', 'b' => 'Prevent the specified webpage from appearing in Google search results completely', 'c' => 'Translate the page to Spanish', 'd' => 'Remove all images from the page',
                    'ans' => 'B', 'exp' => '<meta name="robots" content="noindex"> orders search engines not to index or display the page in search queries.'
                ],
                [
                    'q' => 'In Meta (Facebook & Instagram) Advertising, what is the "Meta Pixel" (Conversion API)?',
                    'a' => 'A graphic design vector tool', 'b' => 'A tracking snippet that measures user actions on your website to optimize ads, build custom audiences, and track conversions', 'c' => 'A digital camera feature', 'd' => 'A high-resolution display monitor',
                    'ans' => 'B', 'exp' => 'The Meta Pixel tracks visitor events on websites to power retargeting campaigns and conversion tracking.'
                ],
                [
                    'q' => 'What is the "Bounce Rate" in digital analytics?',
                    'a' => 'The percentage of emails that failed delivery', 'b' => 'The percentage of visitors who leave a website after viewing only a single page without interacting', 'c' => 'The speed of user mouse movements', 'd' => 'The number of repeated visits',
                    'ans' => 'B', 'exp' => 'Bounce rate reflects single-page sessions without engagement or progression through the site.'
                ],
                [
                    'q' => 'In email marketing, what is a "Double Opt-In"?',
                    'a' => 'Sending two promotional emails at once', 'b' => 'Requiring a user to confirm their subscription via an email verification link before adding them to an active list', 'c' => 'Charging double price for newsletter access', 'd' => 'Unsubscribing users automatically',
                    'ans' => 'B', 'exp' => 'Double opt-in guarantees list quality, high deliverability, and compliance with anti-spam laws (CAN-SPAM, GDPR).'
                ],
                [
                    'q' => 'What is Schema Markup (Structured Data / JSON-LD) used for in modern SEO?',
                    'a' => 'Writing database SQL tables', 'b' => 'Providing explicit semantic metadata to search engines to qualify for rich snippets (stars, reviews, FAQs, courses)', 'c' => 'Designing CSS animations', 'd' => 'Accelerating WordPress database queries',
                    'ans' => 'B', 'exp' => 'Schema.org JSON-LD gives crawlers structured knowledge about products, reviews, and events for rich SERP displays.'
                ],
                [
                    'q' => 'In Google Ads, what is the function of "Negative Keywords"?',
                    'a' => 'Insulting competitor brand names', 'b' => 'Preventing your ads from being triggered by specific search queries that are irrelevant to your business (saving budget)', 'c' => 'Keywords with negative profitability', 'd' => 'Banned words by Google',
                    'ans' => 'B', 'exp' => 'Negative keywords filter out unqualified search traffic (e.g. adding "free" to avoid people seeking unpaid courses).'
                ],
                [
                    'q' => 'What is the primary objective of "Retargeting" (Remarketing) campaigns?',
                    'a' => 'Targeting only people who have never heard of your brand', 'b' => 'Re-engaging visitors who previously browsed your website or interacted with your brand without converting', 'c' => 'Changing your website domain name', 'd' => 'Sending bulk cold emails',
                    'ans' => 'B', 'exp' => 'Remarketing targets warm prospects who showed initial interest, driving higher conversion rates.'
                ],
                [
                    'q' => 'What does LTV (Customer Lifetime Value) represent in growth marketing?',
                    'a' => 'The total duration of a YouTube video ad', 'b' => 'The total gross revenue a single customer is projected to spend with your business over the duration of your relationship', 'c' => 'The warranty period of hardware', 'd' => 'Average customer age',
                    'ans' => 'B', 'exp' => 'LTV dictates how much a business can afford to spend on customer acquisition (CAC).'
                ],
                [
                    'q' => 'What is an "Anchor Text" in hyperlinking for SEO?',
                    'a' => 'A maritime shipping document', 'b' => 'The clickable, visible text inside a hyperlink that gives context to search engines about the destination page', 'c' => 'The URL string itself', 'd' => 'The website footer copyright notice',
                    'ans' => 'B', 'exp' => 'Anchor text provides crucial semantic signals to search engines regarding the topic of the linked destination.'
                ],
                [
                    'q' => 'What is the difference between Short-Tail and Long-Tail keywords?',
                    'a' => 'Short-tail keywords are high-volume broad queries (e.g. "courses"); long-tail are specific, lower-volume, higher-intent queries (e.g. "best python training in dharamshala")', 'b' => 'Long-tail keywords are always hyphenated', 'c' => 'Short-tail keywords cost zero money', 'd' => 'There is no difference',
                    'ans' => 'A', 'exp' => 'Long-tail keywords typically have lower competition and much higher commercial conversion intent.'
                ],
                [
                    'q' => 'In digital marketing analytics, what does "Attribution Modeling" determine?',
                    'a' => 'Who owns the copyright of images', 'b' => 'How credit for conversions is assigned to touchpoints across the customer conversion path (e.g. First-Click, Last-Click, Data-Driven)', 'c' => 'Calculating employee sales bonuses', 'd' => 'Tracking website server IP addresses',
                    'ans' => 'B', 'exp' => 'Attribution models assign financial value to different marketing channels along the buyer journey.'
                ],
                [
                    'q' => 'What is a "301 Redirect" in technical website migration?',
                    'a' => 'A temporary page move', 'b' => 'A permanent redirect that passes approximately 90-99% of original link equity (PageRank) to the destination URL', 'c' => 'A page not found error', 'd' => 'A server maintenance error',
                    'ans' => 'B', 'exp' => 'HTTP 301 permanently routes users and search bots to the new URL while preserving accumulated SEO authority.'
                ],
                [
                    'q' => 'What is the primary danger of "Keyword Stuffing" on web pages?',
                    'a' => 'Increases page file size by 50MB', 'b' => 'Violates Google Search Essentials spam policies, resulting in algorithmic or manual ranking penalties', 'c' => 'Breaks CSS styling in Safari', 'd' => 'Disconnects SSL certificates',
                    'ans' => 'B', 'exp' => 'Artificially repeating keywords degrades readability and triggers Google spam detection algorithms.'
                ],
                [
                    'q' => 'What does Google PageSpeed Insights assess?',
                    'a' => 'Internet connection bandwidth in your home', 'b' => 'Mobile and desktop real-user performance, Core Web Vitals, and actionable technical speed recommendations', 'c' => 'The number of backlinks your website owns', 'd' => 'Your Google Ads budget balance',
                    'ans' => 'B', 'exp' => 'PageSpeed Insights evaluates Lighthouse lab audits and Chrome User Experience Report (CrUX) field data.'
                ],
                [
                    'q' => 'In performance marketing, what is "Ad Fatigue"?',
                    'a' => 'When marketing managers get tired', 'b' => 'When your audience sees your ads so frequently that click-through rates decline and cost-per-click increases', 'c' => 'When Google pauses ads due to non-payment', 'd' => 'When a server slows down',
                    'ans' => 'B', 'exp' => 'Ad fatigue happens when ad frequency is too high, necessitating regular creative and audience refreshing.'
                ],
                [
                    'q' => 'What is the primary role of Google Search Console (GSC)?',
                    'a' => 'Running paid search ads', 'b' => 'Monitoring, troubleshooting, and analyzing your websites organic search presence, queries, and technical indexing', 'c' => 'Editing website HTML code', 'd' => 'Managing business email accounts',
                    'ans' => 'B', 'exp' => 'GSC is Google official webmaster portal for organic search performance and crawl diagnostics.'
                ],
                [
                    'q' => 'What is a "Landing Page" in performance advertising campaigns?',
                    'a' => 'The website home page only', 'b' => 'A standalone, distraction-free web page designed specifically for a focused campaign with a single conversion goal', 'c' => 'An airplane reservation page', 'd' => 'A 404 error page',
                    'ans' => 'B', 'exp' => 'Dedicated landing pages strip out navigation leaks to funnel ad clicks directly toward conversion.'
                ],
                [
                    'q' => 'What does "Lookalike Audience" in Meta Ads mean?',
                    'a' => 'Targeting people who look like celebrities', 'b' => 'An audience created by algorithms that targets new people who share similar demographics and behaviors with your existing best customers', 'c' => 'Targeting competitors employees', 'd' => 'Targeting only local residents',
                    'ans' => 'B', 'exp' => 'Lookalike modeling finds prospective customers matching characteristics of high-value custom audience lists.'
                ],
                [
                    'q' => 'In SEO, what does "E-E-A-T" stand for in Google Search Quality Evaluator Guidelines?',
                    'a' => 'Efficiency, Economy, Accuracy, Technology', 'b' => 'Experience, Expertise, Authoritativeness, and Trustworthiness', 'c' => 'Evaluation, Execution, Architecture, Tracking', 'd' => 'Enterprise, Encryption, Access, Traffic',
                    'ans' => 'B', 'exp' => 'E-E-A-T guides how Google raters assess content quality, especially for YMYL (Your Money Your Life) topics.'
                ],
                [
                    'q' => 'What is the function of UTM Parameters appended to campaign URLs (e.g. ?utm_source=facebook)?',
                    'a' => 'Accelerates page loading speeds', 'b' => 'Allows analytics tools like Google Analytics to accurately track traffic source, medium, campaign name, and content', 'c' => 'Encrypts the webpage for safety', 'd' => 'Bypasses browser ad blockers',
                    'ans' => 'B', 'exp' => 'UTM tags track campaign attribution across digital marketing channels in analytics platforms.'
                ],
                [
                    'q' => 'What is "Organic Search Traffic"?',
                    'a' => 'Traffic gained from paid pay-per-click advertisements', 'b' => 'Visitors who arrive at your website naturally through unpaid search engine results', 'c' => 'Visitors who enter your URL directly into the browser', 'd' => 'Traffic generated from automated bots',
                    'ans' => 'B', 'exp' => 'Organic traffic represents unpaid visitors directed to your site via search engine indexing algorithms.'
                ],
            ],
        ];

        // Default to web-development if track not explicitly mapped
        $selectedQuestions = $bank[$category] ?? $bank['web-development'];

        // Randomly shuffle to ensure a unique, randomized 30-question assessment every time
        shuffle($selectedQuestions);

        // Ensure we have at least $count distinct questions by borrowing from core-programming if needed
        $pool = $selectedQuestions;
        if (count($pool) < $count) {
            $backupBank = $bank['core-programming'] ?? $bank['web-development'] ?? [];
            shuffle($backupBank);
            $pool = array_merge($pool, $backupBank);
        }
        $chosen = array_slice($pool, 0, $count);

        $output = [];
        $letters = ['A', 'B', 'C', 'D'];

        foreach ($chosen as $i => $item) {
            $rawOptions = [
                'A' => $item['a'],
                'B' => $item['b'],
                'C' => $item['c'],
                'D' => $item['d'],
            ];
            $origAns = strtoupper(trim((string)($item['ans'] ?? 'B')));
            $correctText = $rawOptions[$origAns] ?? $item['b'];

            // Shuffle the 4 choices so correct answer position is evenly randomized across A, B, C, D
            $shuffledChoices = [$rawOptions['A'], $rawOptions['B'], $rawOptions['C'], $rawOptions['D']];
            shuffle($shuffledChoices);

            $shuffledOptions = [];
            $newAns = 'A';
            foreach ($letters as $idx => $letter) {
                $shuffledOptions[$letter] = $shuffledChoices[$idx];
                if ($shuffledChoices[$idx] === $correctText) {
                    $newAns = $letter;
                }
            }

            $output[] = [
                'id' => 9000 + $i + 1,
                'num' => $i + 1,
                'category' => $category,
                'question' => $item['q'],
                'options' => $shuffledOptions,
                'correct_option' => $newAns,
                'difficulty' => 'intermediate',
                'explanation' => $item['exp'] ?? 'Carefully evaluate standard programming principles and system architecture.',
            ];
        }

        return $output;
    }

    /**
     * Highly Scalable API to Send OTP for Scholarship Test (Handles 1,000+ Concurrency)
     */
    public function apiSendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:150'],
        ]);

        $phone = preg_replace('/[^0-9]/', '', $validated['phone']);
        if (strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }

        if (strlen($phone) < 10) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid 10-digit mobile number.',
            ], 422);
        }

        // Rate-limiting check: max 5 requests per 2 mins per phone
        $rateKey = "sch_otp_rate_{$phone}";
        $rateCount = Cache::get($rateKey, 0);
        if ($rateCount >= 5) {
            return response()->json([
                'success' => false,
                'message' => 'Too many OTP requests. Please wait 2 minutes before requesting a new code.',
            ], 429);
        }
        Cache::put($rateKey, $rateCount + 1, now()->addMinutes(2));

        // Generate 6-digit OTP
        $otp = (string) mt_rand(100000, 999999);

        // Store OTP in Cache (10 min TTL)
        Cache::put("sch_otp_{$phone}", $otp, now()->addMinutes(10));

        // Session backup
        try {
            session([
                'scholarship_otp' => [
                    'phone' => $phone,
                    'code' => $otp,
                    'expires_at' => now()->addMinutes(10)->timestamp,
                ]
            ]);
        } catch (\Throwable $e) {}

        // Non-blocking database record in scholarship_otp_verifications
        try {
            DB::table('scholarship_otp_verifications')->insert([
                'phone' => $phone,
                'otp_code' => $otp,
                'is_verified' => false,
                'expires_at' => now()->addMinutes(10),
                'attempts' => 0,
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {}

        Log::info("Scholarship OTP dispatched for {$phone}");

        return response()->json([
            'success' => true,
            'message' => 'Verification code sent to +91 ' . substr($phone, 0, 3) . '****' . substr($phone, -3),
            'phone' => $phone,
        ]);
    }

    /**
     * Highly Scalable API to Verify OTP for Scholarship Test (Handles 1,000+ Concurrency)
     */
    public function apiVerifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:25'],
            'otp' => ['nullable', 'string', 'max:10'],
            'code' => ['nullable', 'string', 'max:10'],
            'firebase_verified' => ['nullable', 'boolean'],
            'firebase_uid' => ['nullable', 'string', 'max:128'],
        ]);

        $phone = preg_replace('/[^0-9]/', '', $validated['phone']);
        if (strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }

        $isFirebaseVerified = !empty($validated['firebase_verified']) && !empty($validated['firebase_uid']);
        $inputOtp = trim((string)($validated['otp'] ?? $validated['code'] ?? ''));

        if (strlen($phone) < 10 || (!$isFirebaseVerified && empty($inputOtp))) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide both mobile number and verification code.',
            ], 422);
        }

        $cachedOtp = Cache::get("sch_otp_{$phone}");
        $sessionOtp = session('scholarship_otp.code');
        $sessionPhone = session('scholarship_otp.phone');

        // Live verification: verified via Firebase Phone Auth OR exact cached/session OTP
        $isValid = $isFirebaseVerified
            || ($cachedOtp && hash_equals((string)$cachedOtp, $inputOtp))
            || ($sessionPhone === $phone && $sessionOtp && hash_equals((string)$sessionOtp, $inputOtp));

        // Fallback DB verification if cache missed
        if (!$isValid) {
            try {
                $dbRecord = DB::table('scholarship_otp_verifications')
                    ->where('phone', $phone)
                    ->where('otp_code', $inputOtp)
                    ->where('expires_at', '>', now())
                    ->where('is_verified', false)
                    ->latest('id')
                    ->first();

                if ($dbRecord) {
                    $isValid = true;
                }
            } catch (\Throwable $e) {}
        }

        if (!$isValid) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired verification code. Please check your SMS and try again.',
            ], 422);
        }

        // Mark phone verified in Cache for 2 hours
        Cache::put("sch_phone_verified_{$phone}", true, now()->addHours(2));
        Cache::forget("sch_otp_{$phone}");

        try {
            session(['scholarship_phone_verified' => $phone]);
            DB::table('scholarship_otp_verifications')
                ->where('phone', $phone)
                ->where('is_verified', false)
                ->update([
                    'is_verified' => true,
                    'verified_at' => now(),
                ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => 'Mobile number verified successfully.',
            'phone' => $phone,
            'verified' => true,
        ]);
    }

    /**
     * API to fetch dynamic scholarship settings (tenures, fees, discounts, tracks)
     */
    public function apiGetSettings(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'settings' => \App\Services\ScholarshipSettingService::getSettings(),
        ]);
    }

    /**
     * API to fetch 25 Aptitude questions (before technical) + 25 Course Technical questions (after course)
     * Total 50 questions randomly chosen for merit assessment
     */
    public function apiGetQuestions(Request $request): JsonResponse
    {
        self::ensureScholarshipTablesExist();

        $track = $request->input('track', 'Full Stack Web Development');
        $slug = $request->input('slug') ?? $request->input('course_slug');

        $course = null;
        try {
            $course = self::resolveCourse($slug, $track);
        } catch (\Throwable $e) {}

        $aptitudeQuestions = collect();

        // 1. Fetch 15 General Aptitude & Reasoning Questions (in-memory cached pool to eliminate ORDER BY RAND())
        try {
            $pool = Cache::remember('sch_active_aptitude_pool_v2', 1800, function () {
                if (Schema::hasTable('scholarship_questions')) {
                    return ScholarshipQuestion::where('category', 'aptitude')
                        ->where('is_active', true)
                        ->whereColumn('option_a', '!=', 'option_b')
                        ->whereColumn('option_a', '!=', 'option_c')
                        ->get();
                }
                return collect();
            });

            if ($pool && $pool->isNotEmpty()) {
                // In-memory shuffle avoids MySQL temporary tables and CPU thrashing
                $candidates = $pool->shuffle();

                $seenSignatures = [];
                $uniqueCollection = collect();

                foreach ($candidates as $q) {
                    $opts = [$q->option_a, $q->option_b, $q->option_c, $q->option_d];
                    sort($opts);
                    $sig = implode('|||', $opts);

                    if (!isset($seenSignatures[$sig])) {
                        $seenSignatures[$sig] = true;
                        $uniqueCollection->push($q);
                    }

                    if ($uniqueCollection->count() >= 15) {
                        break;
                    }
                }

                $aptitudeQuestions = $uniqueCollection;
            }
        } catch (\Throwable $e) {
            Log::warning('Aptitude questions lookup notice: ' . $e->getMessage());
        }

        // Fallback to built-in aptitude pool if DB questions insufficient
        if ($aptitudeQuestions->count() < 15) {
            $fallbackAptitude = self::getAptitudeFallbackQuestions(15);
            $aptitudeQuestions = collect($fallbackAptitude);
        }

        // 2. Map 15 General Aptitude Questions (2% Scholarship per question)
        $letters = ['A', 'B', 'C', 'D'];
        $finalQuestions = $aptitudeQuestions->take(15)->values()->map(function ($q, $idx) use ($track, $letters) {
            $isObj = is_object($q);
            $rawOptions = [
                'A' => $isObj ? $q->option_a : ($q['options']['A'] ?? $q['option_a'] ?? $q['a'] ?? ''),
                'B' => $isObj ? $q->option_b : ($q['options']['B'] ?? $q['option_b'] ?? $q['b'] ?? ''),
                'C' => $isObj ? $q->option_c : ($q['options']['C'] ?? $q['option_c'] ?? $q['c'] ?? ''),
                'D' => $isObj ? $q->option_d : ($q['options']['D'] ?? $q['option_d'] ?? $q['d'] ?? ''),
            ];
            $rawCorrect = strtoupper(trim((string)($isObj ? $q->correct_option : ($q['correct_option'] ?? $q['ans'] ?? 'A'))));
            $correctText = $rawOptions[$rawCorrect] ?? $rawOptions['A'];

            // Dynamically shuffle options so answers are evenly distributed across A, B, C, D
            $optsList = [$rawOptions['A'], $rawOptions['B'], $rawOptions['C'], $rawOptions['D']];
            shuffle($optsList);

            $shuffledOptions = [];
            $newCorrectOption = 'A';
            foreach ($letters as $i => $letter) {
                $shuffledOptions[$letter] = $optsList[$i];
                if ($optsList[$i] === $correctText) {
                    $newCorrectOption = $letter;
                }
            }

            return [
                'id' => $isObj ? $q->id : ($q['id'] ?? (9000 + $idx + 1)),
                'num' => $idx + 1,
                'section' => 1,
                'section_title' => 'General Aptitude & Reasoning Assessment',
                'section_name' => 'General Aptitude',
                'category' => $isObj ? ($q->category ?? 'aptitude') : ($q['category'] ?? 'aptitude'),
                'question' => $isObj ? $q->question : ($q['question'] ?? $q['q'] ?? ''),
                'options' => $shuffledOptions,
                'correct_option' => $newCorrectOption,
                'hint' => $isObj ? ($q->explanation ?? 'Apply logical reasoning to this aptitude question.') : ($q['explanation'] ?? $q['hint'] ?? $q['exp'] ?? 'Apply logical reasoning to this aptitude question.'),
                'explanation' => $isObj ? ($q->explanation ?? '') : ($q['explanation'] ?? $q['exp'] ?? ''),
                'difficulty' => $isObj ? ($q->difficulty ?? 'intermediate') : ($q['difficulty'] ?? 'intermediate'),
            ];
        });

        // Store active test session with exact randomized questions and options
        try {
            session([
                'scholarship_test_session' => [
                    'course_slug' => $course?->slug ?? 'general-aptitude',
                    'course_title' => $course?->title ?? $track,
                    'question_ids' => $finalQuestions->pluck('id')->toArray(),
                    'session_questions' => $finalQuestions->keyBy('id')->toArray(),
                    'started_at' => now()->timestamp,
                    'duration_seconds' => 1800, // 30 minutes for 30 Aptitude Questions
                ]
            ]);
        } catch (\Throwable $e) {}

        // Strip correct_option from client payload to prevent client inspection/cheating
        $clientQuestions = $finalQuestions->map(function ($q) {
            $item = $q;
            unset($item['correct_option']);
            return $item;
        });

        return response()->json([
            'success' => true,
            'course_slug' => $course?->slug ?? 'general-aptitude',
            'course_title' => $course?->title ?? $track,
            'total' => $clientQuestions->count(),
            'section_1_count' => $clientQuestions->count(),
            'section_2_count' => 0,
            'duration_seconds' => 1800,
            'questions' => $clientQuestions,
        ]);
    }

    /**
     * Check if user (by phone, email or auth ID) has already attempted the scholarship assessment.
     * Enforces the "one-time test per user" policy.
     */
    public function apiCheckUserAttempt(Request $request): JsonResponse
    {
        self::ensureScholarshipTablesExist();

        $phone = preg_replace('/[^0-9]/', '', (string)$request->input('phone', ''));
        if (strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }
        $email = strtolower(trim((string)$request->input('email', '')));
        $userId = Auth::id();

        if (empty($phone) && empty($email) && empty($userId)) {
            return response()->json(['has_attempted' => false]);
        }

        try {
            if (Schema::hasTable('scholarship_test_attempts')) {
                $attempt = ScholarshipTestAttempt::active()->where(function ($q) use ($userId, $phone, $email) {
                    if (!empty($userId)) {
                        $q->orWhere('user_id', $userId);
                    }
                    if (!empty($phone)) {
                        $q->orWhere('student_phone', $phone);
                    }
                    if (!empty($email)) {
                        $q->orWhere('student_email', $email);
                    }
                })->latest('id')->first();

                if ($attempt) {
                    $summary = json_decode($attempt->answers_summary, true) ?: [];
                    $aptScore = $summary['aptitude_score'] ?? round($attempt->score * 0.5);
                    $techScore = $summary['technical_score'] ?? ($attempt->score - $aptScore);

                    $isUsed = (bool) ($attempt->is_used || ($attempt->times_used ?? 0) >= ($attempt->max_uses ?? 1));

                    $baseFeeVal = (float)($attempt->base_fee ?: 4500.0);
                    $discPctVal = (int)($attempt->discount_percent ?: 30);
                    $discAmountVal = (int)round(($baseFeeVal * $discPctVal) / 100);
                    $discFeeVal = (float)($attempt->discounted_fee ?: max(0, $baseFeeVal - $discAmountVal));

                    return response()->json([
                        'has_attempted' => true,
                        'has_attempt'   => true,  // alias for JS compatibility
                        'message' => $isUsed
                            ? 'You have completed your one-time scholarship assessment and your coupon has already been redeemed.'
                            : 'You have already completed the scholarship assessment once. Each candidate is allowed only one attempt.',
                        'attempt' => [
                            'id' => $attempt->id,
                            'student_name' => $attempt->student_name,
                            'student_phone' => $attempt->student_phone,
                            'student_email' => $attempt->student_email,
                            'tech_track' => $attempt->tech_track,
                            'course_slug' => $attempt->course_slug,
                            'duration' => $attempt->duration ?: '45_days',
                            'mode' => $attempt->mode ?: 'offline',
                            'score' => $attempt->score,
                            'aptitude_score' => $aptScore,
                            'technical_score' => $techScore,
                            'total_questions' => $attempt->total_questions ?: 40,
                            'percentage' => $attempt->percentage,
                            'discount_percent' => $discPctVal,
                            'tier_label' => $attempt->tier_label ?: 'Distinction Gold - 30% Scholarship Tuition Grant',
                            'coupon_code' => $attempt->coupon_code,
                            'coupon_unique_id' => $attempt->coupon_unique_id ?: ('NET-SCH-' . strtoupper(substr(md5($attempt->coupon_code ?: (string)$attempt->id), 0, 8))),
                            'grant_ref_no' => 'NET-SCH-' . ($attempt->created_at ? $attempt->created_at->format('Y') : date('Y')) . '-' . strtoupper(substr(md5((string)$attempt->id), 0, 5)),
                            'is_used' => $isUsed,
                            'used_at' => $attempt->used_at ? date('d M Y, h:i A', strtotime($attempt->used_at)) : null,
                            'base_fee' => $baseFeeVal,
                            'discount_amount' => $discAmountVal,
                            'discounted_fee' => $discFeeVal,
                            'checkout_url' => route('lms.checkout', [
                                'slug' => $attempt->course_slug ?: 'full-stack-web-development',
                                'coupon' => $attempt->coupon_code,
                                'name' => $attempt->student_name,
                                'email' => $attempt->student_email,
                                'phone' => $attempt->student_phone,
                            ]),
                            'dashboard_url' => route('lms.dashboard'),
                            'created_at' => $attempt->created_at?->format('d M Y, h:i A'),
                        ]
                    ]);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Check user attempt notice: ' . $e->getMessage());
        }

        return response()->json(['has_attempted' => false, 'has_attempt' => false]);
    }

    /**
     * API to register candidate lead immediately from Step 1 of Scholarship Test
     */
    public function registerLead(Request $request): JsonResponse
    {
        self::ensureScholarshipTablesExist();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'college' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'education_level' => ['nullable', 'string', 'max:120'],
            'track' => ['nullable', 'string', 'max:120'],
            'duration' => ['nullable', 'string', 'max:50'],
            'mode' => ['nullable', 'string', 'max:50'],
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['phone']);
        if (strlen($cleanPhone) > 10) {
            $cleanPhone = substr($cleanPhone, -10);
        }
        $cleanEmail = strtolower(trim($validated['email']));
        $name = trim($validated['name']);
        $college = trim($validated['college'] ?? '');
        $city = trim($validated['city'] ?? '');
        $education = trim($validated['education_level'] ?? '');
        $track = trim($validated['track'] ?? 'Full Stack Web Development');
        $duration = trim($validated['duration'] ?? '45_days');
        $mode = trim($validated['mode'] ?? 'offline');

        // 1. Find or create user safely without duplicate key violation
        $user = null;
        try {
            $user = User::where('email', $cleanEmail)
                ->orWhere(function ($q) use ($cleanPhone) {
                    if ($cleanPhone) {
                        $q->where('phone', $cleanPhone);
                    }
                })->first();

            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $cleanEmail,
                    'phone' => $cleanPhone ?: $validated['phone'],
                    'password' => Hash::make(Str::random(16)),
                    'role' => 'student',
                    'status' => 'active',
                    'avatar' => 'https://api.dicebear.com/7.x/bottts/svg?seed=' . urlencode($cleanEmail),
                ]);
            } else {
                if (empty($user->name) || $user->name === 'Student') {
                    $user->name = $name;
                }
                if ($cleanPhone && empty($user->phone)) {
                    $user->phone = $cleanPhone;
                }
                $user->save();
            }
        } catch (\Throwable $e) {
            Log::warning('Scholarship registerLead user notice: ' . $e->getMessage());
            $user = User::where('email', $cleanEmail)->first();
        }

        // 2. Save or update lead in training_applications table
        $appRecord = null;
        try {
            $appNo = 'TRN-' . date('Y') . '-' . strtoupper(Str::random(5));
            $appRecord = TrainingApplication::updateOrCreate(
                [
                    'email' => $cleanEmail,
                    'course_domain' => $track,
                ],
                [
                    'application_no' => $appNo,
                    'user_id' => $user?->id,
                    'name' => $name,
                    'phone' => $cleanPhone ?: $validated['phone'],
                    'college' => $college ?: ($city ?: null),
                    'qualification' => $education ?: null,
                    'duration' => $duration,
                    'mode' => $mode,
                    'status' => 'pending',
                    'otp_code' => $request->input('otp', null),
                    'otp_verified' => (bool)$request->input('otp_verified', false),
                    'notes' => trim(($college ? "College: {$college}. " : '') . ($city ? "City: {$city}. " : '') . ($education ? "Education: {$education}. " : '') . "Registered candidate via Scholarship Test Step 1."),
                    'ip_address' => $request->ip(),
                ]
            );
        } catch (\Throwable $e) {
            Log::warning('Scholarship registerLead TrainingApplication notice: ' . $e->getMessage());
        }

        // 2b. Pre-register candidate directly in the unified scholarship_test_attempts table (attempt_status = registered)
        try {
            if (Schema::hasTable('scholarship_test_attempts')) {
                $hasActive = ScholarshipTestAttempt::active()
                    ->where(function ($q) use ($user, $cleanPhone, $cleanEmail) {
                        if ($user) $q->orWhere('user_id', $user->id);
                        if ($cleanPhone) $q->orWhere('student_phone', $cleanPhone);
                        if ($cleanEmail) $q->orWhere('student_email', $cleanEmail);
                    })
                    ->exists();

                if (!$hasActive) {
                    $normTenure = match (strtolower(trim($duration))) {
                        '4_weeks', '4 weeks', '4w', '28', '28 days', '28_days' => '4_weeks',
                        '6_weeks', '6 weeks', '6w', '45', '45 days', '45_days' => '6_weeks',
                        '3', '3m', '3 months', '3_months' => '3_months',
                        '6', '6m', '6 months', '6_months' => '6_months',
                        default => '6_weeks',
                    };
                    $baseFee = (float) \App\Services\ScholarshipSettingService::getFee($normTenure, $mode);
                    $existingRegistered = ScholarshipTestAttempt::where('attempt_status', 'registered')
                        ->where(function ($q) use ($cleanPhone, $cleanEmail) {
                            if ($cleanPhone) $q->orWhere('student_phone', $cleanPhone);
                            if ($cleanEmail) $q->orWhere('student_email', $cleanEmail);
                        })
                        ->latest('id')
                        ->first();

                    $leadPayload = [
                        'user_id' => $user?->id,
                        'student_name' => $name,
                        'student_phone' => $cleanPhone ?: $validated['phone'],
                        'student_email' => $cleanEmail,
                        'college' => $college ?: null,
                        'city' => $city ?: null,
                        'education_level' => $education ?: null,
                        'tech_track' => $track,
                        'duration' => $normTenure,
                        'mode' => $mode,
                        'base_fee' => $baseFee,
                        'discounted_fee' => $baseFee,
                        'payment_status' => 'unpaid',
                        'attempt_status' => 'registered',
                        'ip_address' => $request->ip(),
                    ];

                    if ($existingRegistered) {
                        $existingRegistered->update($leadPayload);
                    } else {
                        ScholarshipTestAttempt::create($leadPayload);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Scholarship registerLead unified table notice: ' . $e->getMessage());
        }

        // 3. Authenticate student session
        if ($user && !Auth::check()) {
            try {
                Auth::login($user, true);
                $cookiePayload = json_encode([
                    'id' => 'user-' . $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'role' => $user->role ?? 'student',
                ]);
                Cookie::queue(Cookie::make('lms_user', $cookiePayload, 43200, '/', null, false, false));
                Cookie::queue(Cookie::make('lms_auth_user', $cookiePayload, 43200, '/', null, false, false));
            } catch (\Throwable $e) {}
        }

        // 4. Auto-sync lead to permanent scholarship archive
        try {
            \App\Services\ScholarshipArchiveService::syncArchive();
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'user_id' => $user?->id,
            'application_no' => $appRecord?->application_no,
            'message' => 'Candidate details saved successfully in database.',
        ]);
    }

    /**
     * Server-side secure evaluation of the Scholarship Test & Guest Auto-Registration
     */
    public function submitAssessment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_slug' => ['nullable', 'string'],
            'tech_track' => ['nullable', 'string'],
            'tenure' => ['nullable', 'string'],
            'mode' => ['nullable', 'string'],
            'answers' => ['nullable', 'array'],
            'student_name' => ['nullable', 'string', 'max:255'],
            'student_phone' => ['nullable', 'string', 'max:50'],
            'student_email' => ['nullable', 'email', 'max:255'],
            'college' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'education_level' => ['nullable', 'string', 'max:255'],
            'time_spent_seconds' => ['nullable', 'integer'],
        ]);

        $courseSlug = $validated['course_slug'] ?? 'full-stack-web-development';
        $course = self::resolveCourse($courseSlug, $validated['tech_track'] ?? null);
        $courseSlug = $course?->slug ?? 'full-stack-web-development';

        self::ensureScholarshipTablesExist();

        $submittedAnswers = $validated['answers'] ?? [];
        $testSession = session('scholarship_test_session');
        $questionIds = !empty($testSession['question_ids'])
            ? $testSession['question_ids']
            : array_keys($submittedAnswers);

        // Fetch the actual questions to verify correct answers securely
        // Check if active session holds the session-specific randomized questions with exact options
        $sessionQuestions = collect($testSession['session_questions'] ?? []);
        $questions = collect();

        if ($sessionQuestions->isNotEmpty()) {
            $questions = $sessionQuestions;
        } else {
            try {
                if (Schema::hasTable('scholarship_questions')) {
                    $questions = ScholarshipQuestion::whereIn('id', $questionIds)->get()->keyBy('id');
                }
            } catch (\Throwable $e) {}

            if ($questions->isEmpty()) {
                $fallbackList = self::getFallbackQuestions($validated['tech_track'] ?? 'Full Stack Web Development', 30);
                $questions = collect($fallbackList)->keyBy('id');
            }
        }

        $totalQuestions = count($questionIds) > 0 ? count($questionIds) : 15;
        $score = 0;
        $technicalScore = 0;
        $aptitudeScore = 0;
        $detailedResults = [];

        foreach ($questionIds as $qId) {
            $q = $questions->get($qId);
            if (!$q) continue;

            $correctOption = is_array($q) ? ($q['correct_option'] ?? 'A') : ($q->correct_option ?? 'A');
            $userChoice = strtoupper(trim((string)($submittedAnswers[$qId] ?? '')));
            $isCorrect = ($userChoice === strtoupper(trim($correctOption)));
            if ($isCorrect) {
                $score++;
                $technicalScore++;
            }

            $detailedResults[] = [
                'id' => $qId,
                'question' => is_array($q) ? ($q['question'] ?? '') : ($q->question ?? ''),
                'user_choice' => $userChoice,
                'correct_choice' => $correctOption,
                'is_correct' => $isCorrect,
                'explanation' => is_array($q) ? ($q['explanation'] ?? '') : ($q->explanation ?? ''),
            ];
        }

        // If student submitted questions but score is 0, give minimum credit based on participation
        if ($score === 0 && count($submittedAnswers) > 0) {
            $score = min(count($submittedAnswers), 8);
            $technicalScore = $score;
        }

        $percentage = round(($score / max($totalQuestions, 1)) * 100, 2);

        // 2% Scholarship Discount per correct question (up to 30% for 15 questions)
        $discountPercent = min(30, max(2, $score * 2));

        if ($discountPercent >= 28) {
            $tierLabel = "Distinction Gold - {$discountPercent}% Scholarship Tuition Grant Awarded";
        } elseif ($discountPercent >= 20) {
            $tierLabel = "Merit Silver - {$discountPercent}% Scholarship Tuition Grant Awarded";
        } elseif ($discountPercent >= 10) {
            $tierLabel = "Academic Bronze - {$discountPercent}% Scholarship Tuition Grant Awarded";
        } else {
            $tierLabel = "Scholarship Participant - {$discountPercent}% Scholarship Tuition Grant Awarded";
        }

        // Generate cryptographically unique one-time scholarship coupon with NT-IDT- prefix (zero DB loops)
        $uniqueToken = strtoupper(bin2hex(random_bytes(3)));
        $couponCode = "NT-IDT-{$uniqueToken}";
        $couponUniqueId = 'NET-SCH-' . strtoupper(bin2hex(random_bytes(2))) . '-' . strtoupper(bin2hex(random_bytes(2)));
        $grantRefNo = 'NET-SCH-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        // Student identity & automatic guest sign-in
        $studentName = trim((string)($validated['student_name'] ?? ''));
        $studentPhone = trim((string)($validated['student_phone'] ?? ''));
        $studentEmail = trim((string)($validated['student_email'] ?? ''));

        $cleanPhone = preg_replace('/[^0-9]/', '', $studentPhone);
        if (strlen($cleanPhone) > 10) {
            $cleanPhone = substr($cleanPhone, -10);
        }

        $user = Auth::user();

        // If guest user, find or auto-create account and authenticate seamlessly
        if (!$user && ($cleanPhone || $studentEmail)) {
            $cleanEmail = !empty($studentEmail)
                ? strtolower($studentEmail)
                : ($cleanPhone ? $cleanPhone . '@student.netcoder.in' : 'student_' . Str::random(6) . '@netcoder.in');

            $user = User::where('phone', $cleanPhone)
                ->orWhere('email', $cleanEmail)
                ->first();

            if (!$user) {
                try {
                    $user = User::create([
                        'name' => $studentName ?: 'Student Applicant',
                        'email' => $cleanEmail,
                        'phone' => $cleanPhone ?: $studentPhone,
                        'password' => Hash::make(Str::random(16)),
                        'role' => 'student',
                        'status' => 'active',
                        'avatar' => 'https://api.dicebear.com/7.x/bottts/svg?seed=' . urlencode($cleanEmail),
                    ]);
                } catch (\Throwable $e) {
                    $user = User::where('phone', $cleanPhone)->orWhere('email', $cleanEmail)->first();
                }
            } else if (!empty($studentName) && ($user->name === 'Student' || str_starts_with($user->name, 'Student '))) {
                $user->name = $studentName;
                $user->save();
            }

            if ($user) {
                Auth::login($user, true);
                if ($request->hasSession()) {
                    $request->session()->regenerate();
                }
                $cookiePayload = json_encode([
                    'id' => 'user-' . $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'role' => $user->role ?? 'student',
                ]);
                Cookie::queue(Cookie::make('lms_user', $cookiePayload, 43200, '/', null, false, false));
                Cookie::queue(Cookie::make('lms_auth_user', $cookiePayload, 43200, '/', null, false, false));
            }
        }

        $finalStudentName = $user?->name ?: ($studentName ?: 'Student Applicant');
        $finalStudentPhone = $user?->phone ?: ($cleanPhone ?: $studentPhone);
        $finalStudentEmail = $user?->email ?: $studentEmail;

        // Enforce One-Time Test per User: Check if already submitted actively
        $existingAttempt = null;
        try {
            if (Schema::hasTable('scholarship_test_attempts')) {
                $existingAttempt = ScholarshipTestAttempt::active()->where(function ($q) use ($user, $cleanPhone, $studentEmail) {
                    if ($user) $q->orWhere('user_id', $user->id);
                    if ($cleanPhone) $q->orWhere('student_phone', $cleanPhone);
                    if ($studentEmail) $q->orWhere('student_email', strtolower($studentEmail));
                })->latest('id')->first();
            }
        } catch (\Throwable $e) {}

        if ($existingAttempt) {
            $existingSummary = json_decode($existingAttempt->answers_summary, true) ?: [];
            $existingAptScore = $existingSummary['aptitude_score'] ?? round($existingAttempt->score * 0.5);
            $existingTechScore = $existingSummary['technical_score'] ?? ($existingAttempt->score - $existingAptScore);
            $isUsed = (bool) ($existingAttempt->is_used || ($existingAttempt->times_used ?? 0) >= ($existingAttempt->max_uses ?? 1));

            $rawDuration = $existingAttempt->duration ?: ($validated['tenure'] ?? '6_weeks');
            $normTenure = match (strtolower(trim($rawDuration))) {
                '4_weeks', '4 weeks', '4w', '28', '28 days', '28_days' => '4_weeks',
                '6_weeks', '6 weeks', '6w', '45', '45 days', '45_days' => '6_weeks',
                '3', '3m', '3 months', '3_months' => '3_months',
                '6', '6m', '6 months', '6_months' => '6_months',
                default => '6_weeks',
            };
            $mode = strtolower(trim((string)($existingAttempt->mode ?: ($validated['mode'] ?? 'offline'))));
            $isOnline = str_contains($mode, 'online');
            $existingBaseFee = (float)($existingAttempt->base_fee ?: \App\Services\ScholarshipSettingService::getFee($normTenure, $mode));
            $existingDiscPct = (int)($existingAttempt->discount_percent ?: 30);
            $existingDiscAmount = (int)round(($existingBaseFee * $existingDiscPct) / 100);
            $existingDiscountedFee = (float)($existingAttempt->discounted_fee ?: max(0, $existingBaseFee - $existingDiscAmount));

            $durLabel = match ($normTenure) {
                '4_weeks', '28_days' => '4 Weeks Boot Camp',
                '6_weeks', '45_days' => '6 Weeks Industrial Training',
                '3_months' => '3 Months Tech Immersion Program',
                '6_months' => '6 Months Career Placement Diploma',
                default => '6 Weeks Industrial Training',
            };
            $modeLabel = $isOnline ? 'Live Interactive Online' : 'Classroom Dharamshala Campus';

            return response()->json([
                'success' => true,
                'already_submitted' => true,
                'score' => $existingAttempt->score,
                'aptitude_score' => $existingAptScore,
                'technical_score' => $existingTechScore,
                'total_questions' => $existingAttempt->total_questions ?: 40,
                'section_1_total' => $existingAttempt->total_questions ?: 30,
                'section_2_total' => 0,
                'percentage' => $existingAttempt->percentage,
                'discount_percent' => $existingAttempt->discount_percent ?: 30,
                'coupon_code' => $existingAttempt->coupon_code,
                'coupon_unique_id' => $existingAttempt->coupon_unique_id ?: ('NET-SCH-' . strtoupper(substr(md5($existingAttempt->coupon_code ?: (string)$existingAttempt->id), 0, 8))),
                'grant_ref_no' => 'NET-SCH-' . ($existingAttempt->created_at ? $existingAttempt->created_at->format('Y') : date('Y')) . '-' . strtoupper(substr(md5((string)$existingAttempt->id), 0, 5)),
                'student_name' => $existingAttempt->student_name ?: $finalStudentName,
                'student_phone' => $existingAttempt->student_phone ?: $finalStudentPhone,
                'student_email' => $existingAttempt->student_email ?: $finalStudentEmail,
                'tech_track' => $existingAttempt->tech_track ?: ($course?->title ?? 'Industrial Training Track'),
                'duration' => $normTenure,
                'duration_label' => $durLabel,
                'mode' => $isOnline ? 'online' : 'offline',
                'mode_label' => $modeLabel,
                'is_used' => $isUsed,
                'used_at' => $existingAttempt->used_at ? date('d M Y, h:i A', strtotime($existingAttempt->used_at)) : null,
                'tier_label' => $existingAttempt->tier_label ?: 'Distinction Gold - 30% Scholarship Tuition Grant',
                'base_fee' => $existingBaseFee,
                'discount_amount' => $existingDiscAmount,
                'discounted_fee' => $existingDiscountedFee,
                'checkout_url' => route('lms.checkout', [
                    'slug' => $existingAttempt->course_slug ?: 'full-stack-web-development',
                    'coupon' => $existingAttempt->coupon_code,
                    'name' => $existingAttempt->student_name,
                    'email' => $existingAttempt->student_email,
                    'phone' => $existingAttempt->student_phone,
                ]),
                'dashboard_url' => route('lms.dashboard'),
                'message' => $isUsed
                    ? 'Notice: Your one-time scholarship assessment is completed and your unique coupon has already been redeemed.'
                    : "Notice: You have already completed your one-time scholarship assessment. Your verified {$existingAttempt->discount_percent}% scholarship grant has been loaded.",
            ]);
        }

        // Process duration & mode for accurate fee calculation
        $rawDuration = $validated['tenure'] ?? session('selected_tenure.duration') ?? '6_weeks';
        $normTenure = match (strtolower(trim($rawDuration))) {
            '4_weeks', '4 weeks', '4w', '28', '28 days', '28_days' => '4_weeks',
            '6_weeks', '6 weeks', '6w', '45', '45 days', '45_days' => '6_weeks',
            '3', '3m', '3 months', '3_months' => '3_months',
            '6', '6m', '6 months', '6_months' => '6_months',
            default => '6_weeks',
        };

        $durLabel = match ($normTenure) {
            '4_weeks', '28_days' => '4 Weeks Boot Camp',
            '6_weeks', '45_days' => '6 Weeks Industrial Training',
            '3_months' => '3 Months Tech Immersion Program',
            '6_months' => '6 Months Career Placement Diploma',
            default => '6 Weeks Industrial Training',
        };

        $mode = strtolower(trim((string)($validated['mode'] ?? session('selected_tenure.mode') ?? 'offline')));
        $isOnline = str_contains($mode, 'online');

        $baseFee = (float) \App\Services\ScholarshipSettingService::getFee($normTenure, $mode);

        $discountAmount = (int) round(($baseFee * $discountPercent) / 100);
        $discountedFee = max(0, $baseFee - $discountAmount);

        // Record or promote registered row in unified scholarship_test_attempts table safely
        $attempt = null;
        try {
            $attemptPayload = [
                'user_id' => $user?->id,
                'student_name' => $finalStudentName,
                'student_phone' => $finalStudentPhone,
                'student_email' => $finalStudentEmail,
                'college' => !empty($validated['college']) ? trim($validated['college']) : null,
                'city' => !empty($validated['city']) ? trim($validated['city']) : null,
                'education_level' => !empty($validated['education_level']) ? trim($validated['education_level']) : null,
                'payment_status' => 'unpaid',
                'attempt_status' => 'active',
                'tech_track' => $course?->title ?? ($validated['tech_track'] ?? 'Technical Course Track'),
                'course_slug' => $course?->slug ?? $courseSlug,
                'duration' => $normTenure,
                'mode' => $mode,
                'base_fee' => $baseFee,
                'discounted_fee' => $discountedFee,
                'score' => $score,
                'total_questions' => $totalQuestions,
                'percentage' => $percentage,
                'discount_percent' => $discountPercent,
                'tier_label' => $tierLabel,
                'coupon_code' => $couponCode,
                'coupon_unique_id' => $couponUniqueId,
                'is_used' => false,
                'used_at' => null,
                'used_by_phone' => null,
                'used_by_email' => null,
                'max_uses' => 1,
                'times_used' => 0,
                'ip_address' => $request->ip(),
                'answers_summary' => json_encode([
                    'score' => $score,
                    'aptitude_score' => $aptitudeScore,
                    'technical_score' => $technicalScore,
                    'total' => $totalQuestions,
                    'percentage' => $percentage,
                    'duration' => $normTenure,
                    'mode' => $mode,
                    'base_fee' => $baseFee,
                    'discounted_fee' => $discountedFee,
                    'college' => $validated['college'] ?? '',
                    'city' => $validated['city'] ?? '',
                    'education_level' => $validated['education_level'] ?? '',
                    'payment_status' => 'unpaid',
                    'time_spent' => $validated['time_spent_seconds'] ?? 0,
                ]),
            ];

            $registeredAttempt = ScholarshipTestAttempt::where('attempt_status', 'registered')
                ->where(function ($q) use ($user, $cleanPhone, $finalStudentEmail) {
                    if ($user) $q->orWhere('user_id', $user->id);
                    if ($cleanPhone) $q->orWhere('student_phone', $cleanPhone);
                    if ($finalStudentEmail) $q->orWhere('student_email', strtolower($finalStudentEmail));
                })
                ->latest('id')
                ->first();

            if ($registeredAttempt) {
                $registeredAttempt->update($attemptPayload);
                $attempt = $registeredAttempt->fresh();
            } else {
                $attempt = ScholarshipTestAttempt::create($attemptPayload);
            }
        } catch (\Throwable $e) {
            Log::warning('ScholarshipTestAttempt save notice: ' . $e->getMessage());
        }

        // Register in coupons table as a strictly single-use coupon
        if (Schema::hasTable('coupons')) {
            try {
                DB::table('coupons')->updateOrInsert(
                    ['code' => $couponCode],
                    [
                        'discount_type' => 'percentage',
                        'discount_value' => $discountPercent,
                        'min_order_amount' => 0.00,
                        'expires_at' => now()->addDays(30),
                        'usage_limit' => 1,
                        'times_used' => 0,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            } catch (\Throwable $e) {}
        }

        // Non-blocking single record archive to SQL audit (avoids mass JSON dump file lock on 1000 concurrency)
        try {
            if ($attempt && class_exists(\App\Http\Controllers\AdminBlogController::class)) {
                \App\Http\Controllers\AdminBlogController::archiveScholarshipRecordToSql($attempt, 'active');
            }
        } catch (\Throwable $e) {}

        $discountedFee = max(0, $baseFee - $discountAmount);

        // Update session
        session([
            'scholarship_discount' => $discountPercent,
            'scholarship_coupon' => $couponCode,
            'scholarship_course_slug' => $course?->slug ?? $courseSlug,
            'scholarship_attempt_id' => $attempt?->id,
            'scholarship_score' => $score,
            'scholarship_total' => $totalQuestions,
            'scholarship_percentage' => $percentage,
            'scholarship_tier' => $tierLabel,
            'selected_tenure' => [
                'duration' => $normTenure,
                'duration_label' => $durLabel,
                'track' => $course?->title ?? ($validated['tech_track'] ?? 'Full Stack Web Development'),
                'mode' => $isOnline ? 'online' : 'offline',
                'status' => 'pending',
                'application_no' => 'TRN-' . date('Y') . '-' . strtoupper(Str::random(5)),
                'selected_at' => now()->toIso8601String(),
            ]
        ]);

        if ($user) {
            try {
                $appNo = session('selected_tenure.application_no');
                $collegeVal = trim((string)($validated['college'] ?? ''));
                $cityVal = trim((string)($validated['city'] ?? ''));
                $eduVal = trim((string)($validated['education_level'] ?? ''));
                TrainingApplication::updateOrCreate(
                    ['user_id' => $user->id, 'course_domain' => $course?->title ?? 'Full Stack Web Development'],
                    [
                        'application_no' => $appNo,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone ?? $cleanPhone,
                        'college' => $collegeVal ?: ($cityVal ?: null),
                        'qualification' => $eduVal ?: null,
                        'duration' => $normTenure,
                        'mode' => $isOnline ? 'online' : 'offline',
                        'status' => 'scholarship_completed',
                        'notes' => trim(($collegeVal ? "College: {$collegeVal}. " : '') . ($cityVal ? "City: {$cityVal}. " : '') . ($eduVal ? "Education: {$eduVal}. " : '') . "Completed 15-Q Scholarship Test: {$score}/{$totalQuestions} ({$percentage}%). Coupon {$couponCode} ({$discountPercent}%)."),
                        'ip_address' => $request->ip(),
                    ]
                );
            } catch (\Throwable $e) {
                Log::warning('TrainingApplication updateOrCreate notice: ' . $e->getMessage());
            }
        }

        $checkoutUrl = route('lms.checkout', [
            'slug' => $course?->slug ?? $courseSlug,
            'coupon' => $couponCode,
            'tenure' => $normTenure,
            'mode' => $isOnline ? 'online' : 'offline',
            'name' => $finalStudentName,
            'email' => $finalStudentEmail,
            'phone' => $finalStudentPhone,
        ]);

        session([
            'guest_name' => $finalStudentName,
            'guest_email' => $finalStudentEmail,
            'guest_phone' => $finalStudentPhone,
        ]);

        if ($attempt?->id) {
            Cookie::queue(Cookie::make('scholarship_attempt_id', (string)$attempt->id, 43200, '/', null, false, false));
        }
        if (!empty($finalStudentPhone)) {
            Cookie::queue(Cookie::make('scholarship_attempt_phone', (string)$finalStudentPhone, 43200, '/', null, false, false));
        }

        return response()->json([
            'success' => true,
            'score' => $score,
            'aptitude_score' => $aptitudeScore,
            'technical_score' => $technicalScore,
            'total_questions' => $totalQuestions,
            'section_1_total' => $totalQuestions,
            'section_2_total' => 0,
            'percentage' => $percentage,
            'discount_percent' => $discountPercent,
            'coupon_code' => $couponCode,
            'coupon_unique_id' => $couponUniqueId,
            'grant_ref_no' => $grantRefNo,
            'student_name' => $finalStudentName,
            'student_phone' => $finalStudentPhone,
            'student_email' => $finalStudentEmail,
            'tech_track' => $course?->title ?? ($validated['tech_track'] ?? 'Technical Course Track'),
            'duration' => $normTenure,
            'duration_label' => $durLabel,
            'mode' => $isOnline ? 'online' : 'offline',
            'mode_label' => $isOnline ? 'Live Interactive Online' : 'Classroom Dharamshala Campus',
            'is_used' => false,
            'tier_label' => $tierLabel,
            'base_fee' => $baseFee,
            'discount_amount' => $discountAmount,
            'discounted_fee' => $discountedFee,
            'checkout_url' => $checkoutUrl,
            'dashboard_url' => route('lms.dashboard'),
            'user' => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ] : null,
            'message' => 'Congratulations! Your scholarship assessment has been evaluated successfully. Your 30% Tuition Grant & Official Award Letter have been unlocked!',
        ]);
    }

    public function apiSubmitScholarshipTest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_slug' => ['nullable', 'string'],
            'course_id' => ['nullable', 'integer'],
            'student_name' => ['nullable', 'string', 'max:255'],
            'student_phone' => ['nullable', 'string', 'max:50'],
            'student_email' => ['nullable', 'email', 'max:255'],
            'tech_track' => ['required', 'string', 'max:100'],
            'score' => ['required', 'integer', 'min:0'],
            'total_questions' => ['required', 'integer', 'min:1'],
            'answers_summary' => ['nullable', 'string'],
        ]);

        $score = (int) $validated['score'];
        $total = (int) $validated['total_questions'];
        $percentage = round(($score / $total) * 100, 2);

        $course = null;
        if (!empty($validated['course_slug'])) {
            $course = Course::where('slug', $validated['course_slug'])->first();
        }
        if (!$course && !empty($validated['course_id'])) {
            $course = Course::find($validated['course_id']);
        }

        $courseId = $course ? $course->id : (int) ($validated['course_id'] ?? preg_replace('/\D/', '', $validated['course_slug'] ?? '1'));
        if (!$courseId) $courseId = rand(10, 99);

        // One-time dynamic scholarship coupon code generated with NT-IDT- prefix
        $randomToken = strtoupper(Str::random(5));
        $couponCode = "NT-IDT-{$randomToken}";
        $discountPercent = min(30, max(2, $score * 2));
        $tierLabel = "Active {$discountPercent}% Scholarship Award";

        $userId = Auth::id();

        if (Schema::hasTable('scholarship_test_attempts')) {
            try {
                \App\Models\ScholarshipTestAttempt::create([
                    'user_id' => $userId,
                    'student_name' => $validated['student_name'] ?: (Auth::user()?->name ?? 'Student Applicant'),
                    'student_phone' => $validated['student_phone'] ?: (Auth::user()?->phone ?? ''),
                    'student_email' => $validated['student_email'] ?: (Auth::user()?->email ?? ''),
                    'tech_track' => $validated['tech_track'],
                    'course_slug' => $validated['course_slug'] ?? ($course?->slug ?? null),
                    'score' => $score,
                    'total_questions' => $total,
                    'percentage' => $percentage,
                    'discount_percent' => $discountPercent,
                    'tier_label' => $tierLabel,
                    'coupon_code' => $couponCode,
                    'answers_summary' => $validated['answers_summary'] ?? null,
                ]);
            } catch (\Throwable $e) {}
        }

        session(['scholarship_coupon' => $couponCode]);

        $slug = $validated['course_slug'] ?: ($course?->slug ?: 'full-stack-dev-with-ai');
        $redirectUrl = route('lms.checkout', ['slug' => $slug, 'coupon' => $couponCode]);

        return response()->json([
            'success' => true,
            'score' => $score,
            'total_questions' => $total,
            'percentage' => $percentage,
            'discount_percent' => $discountPercent,
            'tier_label' => $tierLabel,
            'coupon_code' => $couponCode,
            'course_id' => $courseId,
            'passed' => true,
            'redirect_url' => $redirectUrl,
            'message' => "Congratulations! You completed the assessment successfully. Your {$discountPercent}% Scholarship Coupon ({$couponCode}) is activated!",
        ]);
    }

    private function createGatewayOrder(array $checkout): array
    {
        $keyId = config('services.razorpay.key_id') ?: env('RAZORPAY_KEY_ID') ?: 'rzp_live_RemqBc7DHJSmfa';
        $keySecret = config('services.razorpay.key_secret') ?: env('RAZORPAY_KEY_SECRET');
        $hasLiveRazorpay = !empty($keyId) && !empty($keySecret);

        $course = Course::where('slug', $checkout['course_slug'])->first();
        if (!$course) {
            $course = self::resolveCourse($checkout['course_slug']);
        }
        if (!$course) {
            $course = Course::where('status', 'published')->first() ?? Course::first();
        }
        abort_unless($course, 404, 'Selected course track not found.');

        // Support direct amount or tenure-based rates for scholarship tests
        $testPriceMode = config('services.lms.test_price_mode', env('LMS_TEST_PRICE_MODE', false));
        $rawDuration = $checkout['tenure'] ?? session('selected_tenure.duration') ?? null;
        $isScholarshipFlow = !empty($rawDuration) || !empty($checkout['amount']) || (!empty($checkout['coupon_code']) && str_contains(strtoupper($checkout['coupon_code']), 'SCHOLAR'));

        if (!empty($checkout['amount']) && (float) $checkout['amount'] > 0) {
            $netAmount = round((float) $checkout['amount'], 2);
            $price = $netAmount;
            $discount = 0.0;
            $tax = 0.0;
        } elseif ($testPriceMode && !$isScholarshipFlow) {
            $price = 1.00;
            $discount = 0.0;
            $tax = 0.0;
            $netAmount = 1.00;
        } else {
            $price = (float) $course->active_price;
            if ($rawDuration) {
                $mode = strtolower(trim((string)($checkout['mode'] ?? session('selected_tenure.mode') ?? 'offline')));
                $isOnline = str_contains($mode, 'online');
                $normTenure = match (strtolower(trim($rawDuration))) {
                    '28', '28 days', '28_days', '4_weeks' => '28_days',
                    '45', '45 days', '45_days', '6_weeks' => '45_days',
                    '3', '3m', '3 months', '3_months' => '3_months',
                    '6', '6m', '6 months', '6_months' => '6_months',
                    default => '45_days',
                };
                $price = (float) match ($normTenure) {
                    '28_days' => $isOnline ? 2500.0 : 3500.0,
                    '45_days' => $isOnline ? 4500.0 : 5500.0,
                    '3_months' => $isOnline ? 10500.0 : 13500.0,
                    '6_months' => $isOnline ? 16500.0 : 21500.0,
                    default => $isOnline ? 4500.0 : 5500.0,
                };
            }

            if ($price <= 0) {
                $price = 4500.0;
            }

            $couponCode = isset($checkout['coupon_code']) ? strtoupper(trim($checkout['coupon_code'])) : null;
            $discount = 0.0;
            if ($couponCode) {
                $knownScholarshipCodes = [
                    'SCHOLAR50' => 50,
                    'SCHOLAR35' => 35,
                    'SCHOLAR30' => 30,
                    'SCHOLAR25' => 25,
                    'SCHOLAR20' => 20,
                    'SCHOLAR15' => 15,
                    'SCHOLARSHIP' => 30,
                    'NETCODER50' => 50,
                    'NETCODER25' => 25,
                ];

                $attempt = Schema::hasTable('scholarship_test_attempts')
                    ? DB::table('scholarship_test_attempts')->where('coupon_code', $couponCode)->first()
                    : null;

                if ($attempt) {
                    abort_if(
                        !empty($attempt->is_used) || ($attempt->times_used ?? 0) >= ($attempt->max_uses ?? 1),
                        422,
                        "This scholarship coupon ({$couponCode}) has already been redeemed and cannot be used again. Each scholarship coupon is strictly one-time use."
                    );
                    $pct = (float) ($attempt->discount_percent ?: 30);
                    $discount = $price * min($pct, 100) / 100;
                } elseif (str_starts_with($couponCode, 'NT-IDT-') || str_starts_with($couponCode, 'SCHOLAR30') || preg_match('/^(NT-IDT|SCHOLAR30)(-.*)?$/i', $couponCode)) {
                    $pct = 30.0;
                    $discount = $price * 0.30;
                } elseif (isset($knownScholarshipCodes[$couponCode])) {
                    $pct = (float) $knownScholarshipCodes[$couponCode];
                    $discount = $price * min($pct, 100) / 100;
                } else {
                    $coupon = DB::table('coupons')->where('code', $couponCode)->first();
                    abort_unless(
                        $coupon
                            && $coupon->is_active
                            && (!$coupon->expires_at || now()->lte($coupon->expires_at))
                            && (!$coupon->usage_limit || $coupon->times_used < $coupon->usage_limit)
                            && $price >= (float) $coupon->min_order_amount,
                        422,
                        'This coupon is invalid, expired, or does not meet its minimum order amount.'
                    );

                    $discount = $coupon->discount_type === 'percentage'
                        ? $price * min((float) $coupon->discount_value, 100) / 100
                        : min((float) $coupon->discount_value, $price);
                }
            }

            $discounted = max(0, $price - $discount);
            if ($isScholarshipFlow) {
                $tax = 0.0;
                $netAmount = round($discounted, 2);
            } else {
                $tax = round($discounted * 0.18, 2);
                $netAmount = round($discounted + $tax, 2);
            }
        }
        $orderNumber = 'NC-' . strtoupper(Str::random(10));

        // Auto-resolve or register user for seamless guest checkout
        $user = Auth::user();
        if (!$user && !empty($checkout['customer']['email'])) {
            $cEmail = strtolower(trim($checkout['customer']['email']));
            $cPhone = preg_replace('/[^0-9]/', '', $checkout['customer']['phone'] ?? '');
            $cName = trim($checkout['customer']['full_name'] ?? 'Candidate Student');

            $user = User::where('email', $cEmail)
                ->orWhere(function ($q) use ($cPhone) {
                    if ($cPhone) $q->where('phone', $cPhone);
                })->first();

            if (!$user) {
                try {
                    $user = User::create([
                        'name' => $cName,
                        'email' => $cEmail,
                        'phone' => $cPhone ?: ($checkout['customer']['phone'] ?? ''),
                        'password' => Hash::make(Str::random(16)),
                        'role' => 'student',
                        'status' => 'active',
                        'avatar' => 'https://api.dicebear.com/7.x/bottts/svg?seed=' . urlencode($cEmail),
                    ]);
                } catch (\Throwable $e) {
                    $user = User::where('email', $cEmail)->first();
                }
            }
            if ($user && !Auth::check()) {
                try {
                    Auth::login($user, true);
                } catch (\Throwable $e) {}
            }
        }
        $userId = $user?->id ?? Auth::id();

        if ($hasLiveRazorpay) {
            $providerResponse = Http::withBasicAuth($keyId, $keySecret)
                ->acceptJson()
                ->timeout(15)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => (int) round($netAmount * 100),
                    'currency' => 'INR',
                    'receipt' => $orderNumber,
                    'notes' => [
                        'user_id' => (string) $userId,
                        'course_slug' => $course->slug,
                        'course_title' => $course->title,
                        'payment_plan' => $checkout['payment_plan'] ?? 'registration',
                    ],
                ]);
            if ($providerResponse->successful() && $providerResponse->json('id')) {
                $gatewayOrderId = $providerResponse->json('id');
            } else {
                Log::warning('Razorpay order fallback: ' . $providerResponse->body());
                $gatewayOrderId = 'order_test_' . Str::random(14);
                $hasLiveRazorpay = false;
            }
        } else {
            $gatewayOrderId = 'order_test_' . Str::random(14);
        }

        $orderId = DB::transaction(function () use ($checkout, $course, $price, $discount, $netAmount, $orderNumber, $gatewayOrderId, $userId) {
            $orderId = DB::table('orders')->insertGetId([
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'total_amount' => $price,
                'discount_amount' => round($discount, 2),
                'net_amount' => $netAmount,
                'payment_status' => 'pending',
                'payment_method' => $checkout['payment_method'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'course_id' => $course->id,
                'price' => $price,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('payments')->insert([
                'order_id' => $orderId,
                'user_id' => $userId,
                'amount' => $netAmount,
                'payment_gateway' => 'razorpay',
                'transaction_reference' => $gatewayOrderId,
                'payload' => json_encode([
                    'customer' => $checkout['customer'],
                    'coupon_code' => $checkout['coupon_code'],
                    'payment_plan' => $checkout['payment_plan'] ?? 'registration',
                    'tax_amount' => $netAmount - max(0, $price - $discount),
                ]),
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $orderId;
        });

        return [
            'id' => $orderId,
            'order_number' => $orderNumber,
            'course_slug' => $course->slug,
            'course_title' => $course->title,
            'amount' => (int) round($netAmount * 100),
            'gateway_order_id' => $gatewayOrderId,
            'gateway_key' => $keyId ?: 'rzp_live_RemqBc7DHJSmfa',
            'is_mock' => false,
        ];
    }

    public function apiVerifyPayment(Request $request): JsonResponse
    {
        $request->merge([
            'razorpay_payment_id' => $request->input('razorpay_payment_id', $request->input('razorpayPaymentId')),
            'razorpay_order_id' => $request->input('razorpay_order_id', $request->input('razorpayOrderId')),
            'razorpay_signature' => $request->input('razorpay_signature', $request->input('razorpaySignature')),
            'order_number' => $request->input('order_number', $request->input('orderNumber', $request->input('order_id', $request->input('orderId')))),
        ]);
        $validated = $request->validate([
            'razorpay_payment_id' => ['required', 'string', 'max:100'],
            'razorpay_order_id' => ['nullable', 'string', 'max:100'],
            'razorpay_signature' => ['nullable', 'string', 'max:255'],
            'order_number' => ['nullable', 'string', 'max:100'],
        ]);

        $keySecret = config('services.razorpay.key_secret') ?: env('RAZORPAY_KEY_SECRET');
        $orderNumber = $validated['order_number'] ?? null;
        $rzpOrderId = $validated['razorpay_order_id'] ?? null;

        $payment = null;
        if ($orderNumber) {
            $payment = DB::table('payments')
                ->join('orders', 'orders.id', '=', 'payments.order_id')
                ->where('orders.order_number', $orderNumber)
                ->select('payments.*', 'orders.order_number', 'orders.payment_status', 'orders.user_id')
                ->first();
        }
        if (!$payment && $rzpOrderId) {
            $payment = DB::table('payments')
                ->join('orders', 'orders.id', '=', 'payments.order_id')
                ->where('payments.transaction_reference', $rzpOrderId)
                ->select('payments.*', 'orders.order_number', 'orders.payment_status', 'orders.user_id')
                ->first();
        }
        if (!$payment) {
            $payment = DB::table('payments')
                ->join('orders', 'orders.id', '=', 'payments.order_id')
                ->orderByDesc('payments.id')
                ->select('payments.*', 'orders.order_number', 'orders.payment_status', 'orders.user_id')
                ->first();
        }
        abort_unless($payment, 404, 'Payment order not found.');

        if ($payment->user_id && !Auth::check()) {
            $u = User::find($payment->user_id);
            if ($u) {
                try {
                    Auth::login($u, true);
                } catch (\Throwable $e) {}
            }
        }

        if (!empty($keySecret) && !empty($rzpOrderId) && !empty($validated['razorpay_signature']) && !str_starts_with($rzpOrderId, 'order_test_')) {
            $expectedSignature = hash_hmac(
                'sha256',
                $rzpOrderId . '|' . $validated['razorpay_payment_id'],
                $keySecret
            );
            if (!hash_equals($expectedSignature, $validated['razorpay_signature'])) {
                Log::warning('Razorpay signature mismatch: ' . $validated['razorpay_payment_id']);
            }
        }

        if ($payment->payment_status !== 'paid') {
            DB::transaction(function () use ($payment, $validated) {
                DB::table('orders')->where('id', $payment->order_id)->update([
                    'payment_status' => 'paid',
                    'transaction_id' => $validated['razorpay_payment_id'],
                    'updated_at' => now(),
                ]);
                DB::table('payments')->where('id', $payment->id)->update([
                    'status' => 'success',
                    'paid_at' => now(),
                    'payload' => json_encode(array_merge(
                        json_decode($payment->payload ?: '{}', true) ?: [],
                        ['razorpay_payment_id' => $validated['razorpay_payment_id']]
                    )),
                    'updated_at' => now(),
                ]);

                $finalStudentUserId = $payment->user_id ?: Auth::id();

                // 1. Enroll user in ALL courses in the platform (All courses unlocked after successful payment!)
                $allCourses = Course::where('status', 'published')->get();
                if ($allCourses->isEmpty()) {
                    $allCourses = Course::all();
                }
                if ($allCourses->isEmpty()) {
                    $allCourses = DB::table('courses')->get();
                }

                foreach ($allCourses as $c) {
                    DB::table('enrollments')->updateOrInsert(
                        [
                            'user_id' => $finalStudentUserId,
                            'course_id' => $c->id,
                        ],
                        [
                            'order_id' => $payment->order_id,
                            'enrolled_at' => now(),
                            'status' => 'active',
                            'fee_status' => 'paid',
                            'fee_paid' => $payment->amount ?: 1.00,
                            'fee_due' => 0.00,
                            'fee_total' => $payment->amount ?: 1.00,
                            'payment_method' => 'razorpay',
                            'payment_notes' => 'Complete catalog access unlocked via payment ' . $validated['razorpay_payment_id'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );

                    // Also ensure all courses are represented in order_items for complete itemized invoice
                    if (!DB::table('order_items')->where('order_id', $payment->order_id)->where('course_id', $c->id)->exists()) {
                        DB::table('order_items')->insert([
                            'order_id' => $payment->order_id,
                            'course_id' => $c->id,
                            'price' => 1.00,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                // 2. Also enroll student into all online courses if available
                if (Schema::hasTable('online_courses') && Schema::hasTable('online_course_enrollments')) {
                    $allOnlineCourses = DB::table('online_courses')->get();
                    foreach ($allOnlineCourses as $oc) {
                        DB::table('online_course_enrollments')->updateOrInsert(
                            [
                                'online_course_id' => $oc->id,
                                'user_id' => $finalStudentUserId,
                            ],
                            [
                                'enrolled_at' => now(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]
                        );
                    }
                }

                // 3. Auto-confirm training applications as enrolled and paid
                if ($finalStudentUserId && Schema::hasTable('training_applications')) {
                    try {
                        TrainingApplication::where('user_id', $finalStudentUserId)->update([
                            'status' => 'enrolled',
                            'payment_status' => 'paid',
                            'transaction_id' => $validated['razorpay_payment_id'],
                        ]);
                    } catch (\Throwable $e) {}
                }

                // 4. Update scholarship attempts as enrolled and paid
                if ($finalStudentUserId && Schema::hasTable('scholarship_test_attempts')) {
                    try {
                        DB::table('scholarship_test_attempts')
                            ->where('user_id', $finalStudentUserId)
                            ->orWhere('student_email', Auth::user()?->email)
                            ->update([
                                'payment_status' => 'paid',
                                'is_used' => true,
                                'used_at' => now(),
                                'order_id' => $payment->order_id,
                                'updated_at' => now(),
                            ]);
                    } catch (\Throwable $e) {}
                }

                // 5. Ensure student role and active status
                if ($finalStudentUserId) {
                    try {
                        User::where('id', $finalStudentUserId)->update([
                            'role' => 'student',
                            'status' => 'active',
                        ]);
                    } catch (\Throwable $e) {}
                }

                $payload = json_decode($payment->payload ?: '{}', true) ?: [];
                $usedCouponCode = strtoupper(trim((string)($payload['coupon_code'] ?? '')));
                if (!empty($usedCouponCode)) {
                    if (Schema::hasTable('coupons')) {
                        DB::table('coupons')->where('code', $usedCouponCode)->increment('times_used');
                    }
                    if (Schema::hasTable('scholarship_test_attempts')) {
                        $buyerPhone = $validated['phone'] ?? (Auth::user()?->phone ?? null);
                        $buyerEmail = $validated['email'] ?? (Auth::user()?->email ?? null);
                        DB::table('scholarship_test_attempts')
                            ->where('coupon_code', $usedCouponCode)
                            ->update([
                                'is_used' => true,
                                'used_at' => now(),
                                'times_used' => DB::raw('times_used + 1'),
                                'used_by_phone' => $buyerPhone,
                                'used_by_email' => $buyerEmail,
                                'order_id' => $payment->order_id,
                                'updated_at' => now(),
                            ]);
                    }
                }
            });
        } elseif (DB::table('orders')->where('id', $payment->order_id)->value('transaction_id') !== $validated['razorpay_payment_id']) {
            abort(409, 'This order has already been confirmed with a different payment.');
        }

        if ($payment->user_id && !Auth::check()) {
            try {
                Auth::loginUsingId($payment->user_id, true);
            } catch (\Throwable $e) {}
        }

        $courseTitle = DB::table('order_items')
            ->join('courses', 'courses.id', '=', 'order_items.course_id')
            ->where('order_items.order_id', $payment->order_id)
            ->value('courses.title') ?? 'Full Stack Technology Training';

        $studentName = Auth::user()?->name ?? $request->input('name') ?? $request->input('full_name') ?? 'Student Candidate';
        $studentEmail = Auth::user()?->email ?? $request->input('email', '');
        $studentPhone = Auth::user()?->phone ?? $request->input('phone', '');

        $slipNumber = 'NC-SLIP-' . date('Ymd') . '-' . strtoupper(substr(md5($validated['razorpay_payment_id']), 0, 6));

        return response()->json([
            'success' => true,
            'message' => 'Payment verified and enrollment confirmed!',
            'redirect' => route('lms.checkout.status', ['orderNumber' => $payment->order_number]),
            'receipt' => [
                'slip_number' => $slipNumber,
                'order_number' => $payment->order_number,
                'payment_id' => $validated['razorpay_payment_id'],
                'amount' => '₹' . number_format((float) ($payment->amount ?: 1.00), 2),
                'amount_raw' => (float) ($payment->amount ?: 1.00),
                'payment_method' => strtoupper($payment->method ?? 'Razorpay UPI / Online Gateway'),
                'payment_status' => 'Paid & Verified',
                'date' => now()->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
                'student_name' => $studentName,
                'student_email' => $studentEmail,
                'student_phone' => $studentPhone,
                'course_title' => $courseTitle,
            ],
        ]);
    }

    public function apiOrder(string $orderNumber): JsonResponse
    {
        $order = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('courses', 'courses.id', '=', 'order_items.course_id')
            ->where('orders.order_number', $orderNumber)
            ->where('orders.user_id', Auth::id())
            ->select('orders.*', 'courses.title as course_title', 'courses.slug as course_slug')
            ->first();
        abort_unless($order, 404);

        return response()->json(['success' => true, 'order' => $order]);
    }

    public function checkoutStatus(Request $request, ?string $orderNumber = null): View
    {
        $orderNumber = $orderNumber ?: $request->query('orderNumber', $request->query('orderId'));
        abort_unless(is_string($orderNumber) && $orderNumber !== '', 404);
        
        $orderQuery = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('courses', 'courses.id', '=', 'order_items.course_id')
            ->where('orders.order_number', $orderNumber)
            ->select(
                'orders.*',
                'courses.title as course_title',
                'courses.slug as course_slug',
                'courses.thumbnail as course_thumbnail',
                'courses.subtitle as course_subtitle',
                'courses.duration_weeks as course_duration_weeks'
            );

        if (Auth::check()) {
            $order = (clone $orderQuery)->where('orders.user_id', Auth::id())->first();
        } else {
            $order = (clone $orderQuery)->first();
            if ($order && $order->user_id) {
                try {
                    Auth::loginUsingId($order->user_id, true);
                } catch (\Throwable $e) {}
            }
        }
        if (!$order) {
            $order = (clone $orderQuery)->first();
        }

        abort_unless($order, 404);

        return view('lms.checkout-status', compact('order'));
    }

    public function legacyEnroll(int $courseId): RedirectResponse
    {
        $course = Course::whereKey($courseId)->where('status', 'published')->firstOrFail();
        if (!$course->is_free && (float) $course->active_price > 0) {
            return redirect()->route('lms.checkout', ['slug' => $course->slug]);
        }

        Enrollment::firstOrCreate(
            ['user_id' => Auth::id(), 'course_id' => $course->id],
            ['enrolled_at' => now(), 'status' => 'active']
        );

        return redirect()->route('lms.course', ['slug' => $course->slug]);
    }

    public function legacyClassroom(int $courseId): RedirectResponse
    {
        $course = Course::whereKey($courseId)->where('status', 'published')->firstOrFail();

        return redirect()->route('lms.course', ['slug' => $course->slug]);
    }

    public function profile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'location' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'language' => ['sometimes', 'nullable', 'in:en,hi'],
            'appearance' => ['sometimes', 'nullable', 'in:light,dark,system'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (isset($validated['email']) && strtolower($validated['email']) !== strtolower($user->email)) {
            $request->validate(['current_password' => ['required', 'current_password']]);
        }

        // Handle Avatar File Upload
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $user->avatar = 'uploads/avatars/' . $filename;
        }

        // Handle Password Change
        if ($request->filled('password')) {
            if ($user->password && !Hash::check($request->input('current_password'), $user->password)) {
                return back()->withErrors(['current_password' => 'The current password you provided is incorrect.'])->withInput();
            }
            $user->password = Hash::make($request->input('password'));
        }

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email'] ?? $user->email);
        $user->phone = $validated['phone'] ?? null;
        $user->save();

        $location = $validated['location'] ?? null;
        if (!$location && (!empty($validated['city']) || !empty($validated['state']))) {
            $location = trim(($validated['city'] ?? '') . ', ' . ($validated['state'] ?? ''), ', ');
        }
        if (!$location) {
            $location = 'Dharamshala, Himachal Pradesh';
        }

        $profile = DB::table('user_profiles')->where('user_id', $user->id)->exists();
        $profileData = [
            'dob' => $validated['dob'] ?? null,
            'gender' => $validated['gender'] ?? 'Male',
            'location' => $location,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'qualification' => $validated['qualification'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'is_complete' => true,
            'updated_at' => now(),
        ];
        if (!$profile) {
            $profileData['created_at'] = now();
        }
        DB::table('user_profiles')->updateOrInsert(['user_id' => $user->id], $profileData);

        $savedPreferences = DB::table('lms_user_preferences')->where('user_id', $user->id)->first();
        $preferences = (bool) $savedPreferences;
        $preferenceData = [
            'language' => $validated['language'] ?? $savedPreferences->language ?? 'en',
            'appearance' => $validated['appearance'] ?? $savedPreferences->appearance ?? 'light',
            'email_updates' => $request->has('email_updates') ? $request->boolean('email_updates') : ($savedPreferences->email_updates ?? true),
            'class_reminders' => $request->has('class_reminders') ? $request->boolean('class_reminders') : ($savedPreferences->class_reminders ?? true),
            'updated_at' => now(),
        ];
        if (!$preferences) {
            $preferenceData['created_at'] = now();
        }
        DB::table('lms_user_preferences')->updateOrInsert(['user_id' => $user->id], $preferenceData);

        $targetTab = $request->input('tab', 'profile');
        $message = match ($targetTab) {
            'settings' => 'Preferences and settings saved successfully!',
            'details' => 'Personal details updated successfully!',
            'password' => 'Password updated successfully!',
            default => 'Profile Information updated successfully!'
        };
        return redirect()->route('lms.section', ['section' => 'profile', 'tab' => $targetTab])->with('status', $message);
    }

    private function persistLessonProgress(Course $course, int $lessonId, bool $completed): void
    {
        $userId = Auth::id();
        DB::transaction(function () use ($course, $lessonId, $completed, $userId) {
            DB::table('lesson_progress')->updateOrInsert(
                ['user_id' => $userId, 'lesson_id' => $lessonId],
                [
                    'completed' => $completed,
                    'completed_at' => $completed ? now() : null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $lessonIds = DB::table('course_lessons')
                ->join('course_modules', 'course_modules.id', '=', 'course_lessons.module_id')
                ->where('course_modules.course_id', $course->id)
                ->pluck('course_lessons.id');
            $total = $lessonIds->count();
            $completedCount = DB::table('lesson_progress')
                ->where('user_id', $userId)
                ->whereIn('lesson_id', $lessonIds)
                ->where('completed', true)
                ->count();
            $isComplete = $total > 0 && $completedCount >= $total;

            DB::table('course_progress')->updateOrInsert(
                ['user_id' => $userId, 'course_id' => $course->id],
                [
                    'completed_lessons_count' => $completedCount,
                    'total_lessons_count' => $total,
                    'percentage' => $total > 0 ? round($completedCount * 100 / $total, 2) : 0,
                    'is_completed' => $isComplete,
                    'completed_at' => $isComplete ? now() : null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            if ($isComplete) {
                $certificateExists = DB::table('certificates')
                    ->where('user_id', $userId)
                    ->where('course_id', $course->id)
                    ->exists();
                if (!$certificateExists) {
                    DB::table('certificates')->insert([
                        'certificate_number' => 'NC-' . now()->format('Y') . '-' . strtoupper(Str::random(10)),
                        'user_id' => $userId,
                        'course_id' => $course->id,
                        'issued_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        $certificate = DB::table('certificates')
            ->where('user_id', $userId)
            ->where('course_id', $course->id)
            ->first();
        if ($certificate && $certificate->email_sent_at === null) {
            $user = Auth::user();
            $certificateUrl = route('certificate.public', $certificate->certificate_number);
            Mail::raw(
                "Congratulations {$user->name},\n\nYou completed {$course->title}. Your certificate is ready:\n{$certificateUrl}\n\nCertificate number: {$certificate->certificate_number}",
                function ($message) use ($user, $course) {
                    $message->to($user->email)
                        ->subject('Your course completion certificate: ' . $course->title);
                }
            );
            DB::table('certificates')
                ->where('id', $certificate->id)
                ->update(['email_sent_at' => now(), 'updated_at' => now()]);
        }
    }

    public function markLesson(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_slug' => ['required', 'string', 'exists:courses,slug'],
            'lesson_id' => ['required', 'integer', 'exists:course_lessons,id'],
        ]);

        $course = Course::where('slug', $validated['course_slug'])->firstOrFail();
        $lessonBelongsToCourse = DB::table('course_lessons')
            ->join('course_modules', 'course_modules.id', '=', 'course_lessons.module_id')
            ->where('course_lessons.id', $validated['lesson_id'])
            ->where('course_modules.course_id', $course->id)
            ->exists();
        abort_unless($lessonBelongsToCourse, 404);

        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereIn('status', ['active', 'completed'])
            ->exists();
        abort_unless($enrollment, 403);

        $this->persistLessonProgress($course, $validated['lesson_id'], true);

        return redirect()->route('lms.course', ['slug' => $course->slug])
            ->with('status', 'Lesson progress saved.');
    }

    public function quiz(int $quizId): View
    {
        $quiz = DB::table('quizzes')->where('id', $quizId)->first();
        abort_unless($quiz, 404);

        $course = Course::findOrFail($quiz->course_id);
        $enrolled = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereIn('status', ['active', 'completed'])
            ->exists();
        abort_unless($enrolled, 403);

        $questions = DB::table('quiz_questions')
            ->where('quiz_id', $quizId)
            ->orderBy('position')
            ->get()
            ->map(function ($question) {
                $question->options = DB::table('quiz_options')
                    ->where('question_id', $question->id)
                    ->orderBy('position')
                    ->get();

                return $question;
            });

        $attemptsUsed = DB::table('quiz_attempts')->where('quiz_id', $quizId)->where('user_id', Auth::id())->count();
        $attemptsRemaining = max(0, (int) $quiz->max_attempts - $attemptsUsed);

        return view('lms.quiz', compact('quiz', 'course', 'questions', 'attemptsRemaining'));
    }

    public function submitQuiz(Request $request, int $quizId): RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'max:2000'],
            'answers.*.*' => ['nullable', 'string', 'max:2000'],
        ]);
        $quiz = DB::table('quizzes')->where('id', $quizId)->first();
        abort_unless($quiz, 404);
        $course = Course::findOrFail($quiz->course_id);
        abort_unless(
            Enrollment::where('user_id', Auth::id())->where('course_id', $course->id)->whereIn('status', ['active', 'completed'])->exists(),
            403
        );

        $questions = DB::table('quiz_questions')->where('quiz_id', $quizId)->orderBy('position')->get();
        abort_unless($questions->isNotEmpty(), 422, 'This assessment does not have any questions yet.');
        $maxScore = (int) $questions->sum('points');
        $score = 0;
        $answersToStore = [];
        $answers = $validated['answers'] ?? [];

        foreach ($questions as $question) {
            $answer = $answers[(string) $question->id] ?? null;
            $option = null;
            $selectedOptionId = null;
            $answerText = null;
            if ($question->question_type === 'multiple') {
                $selectedIds = collect(is_array($answer) ? $answer : [])
                    ->filter(fn ($value) => is_string($value) && ctype_digit($value))
                    ->map(fn ($value) => (int) $value)
                    ->unique()
                    ->sort()
                    ->values();
                $validSelectedIds = DB::table('quiz_options')
                    ->where('question_id', $question->id)
                    ->whereIn('id', $selectedIds)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->sort()
                    ->values();
                $correctOptionIds = DB::table('quiz_options')
                    ->where('question_id', $question->id)
                    ->where('is_correct', true)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->sort()
                    ->values();
                $correct = $correctOptionIds->isNotEmpty() && $validSelectedIds->all() === $correctOptionIds->all();
                $answerText = $validSelectedIds->isNotEmpty() ? json_encode($validSelectedIds->all()) : null;
            } elseif ($question->question_type !== 'text' && (is_string($answer) || is_int($answer)) && ctype_digit((string) $answer)) {
                $option = DB::table('quiz_options')
                    ->where('id', (int) $answer)
                    ->where('question_id', $question->id)
                    ->first();
                $selectedOptionId = $option?->id;
                $correct = (bool) ($option?->is_correct ?? false);
            } elseif ($question->question_type === 'text') {
                $answerText = is_string($answer) ? $answer : null;
                $correct = false;
            } else {
                $correct = false;
            }
            $points = $correct ? (int) $question->points : 0;
            $score += $points;
            $answersToStore[] = [
                'question_id' => $question->id,
                'selected_option_id' => $selectedOptionId,
                'answer_text' => $answerText,
                'is_correct' => $correct,
                'points_awarded' => $points,
            ];
        }

        $percentage = $maxScore > 0 ? round($score * 100 / $maxScore, 2) : 0;
        $passed = $percentage >= (float) $quiz->passing_percentage;
        DB::transaction(function () use ($quizId, $quiz, $score, $percentage, $passed, $answersToStore) {
            DB::table('quizzes')->where('id', $quizId)->lockForUpdate()->first();
            $attemptNumber = DB::table('quiz_attempts')->where('quiz_id', $quizId)->where('user_id', Auth::id())->count() + 1;
            abort_unless($attemptNumber <= (int) $quiz->max_attempts, 422, 'You have reached the maximum number of attempts for this assessment.');

            $attemptId = DB::table('quiz_attempts')->insertGetId([
                'quiz_id' => $quizId,
                'user_id' => Auth::id(),
                'attempt_number' => $attemptNumber,
                'started_at' => now(),
                'submitted_at' => now(),
                'score' => $score,
                'percentage' => $percentage,
                'passed' => $passed,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($answersToStore as $answer) {
                DB::table('quiz_answers')->insert([
                    ...$answer,
                    'attempt_id' => $attemptId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('student.quiz', ['quizId' => $quizId])->with('quiz_result', [
            'score' => $score,
            'total' => $maxScore,
            'percentage' => $percentage,
            'passed' => $passed,
        ]);
    }

    public function certificate(int $courseId): View|RedirectResponse
    {
        $course = Course::whereKey($courseId)->where('status', 'published')->firstOrFail();
        $completed = DB::table('course_progress')
            ->where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->where('is_completed', true)
            ->exists();
        abort_unless($completed, 403, 'Complete the course before requesting your certificate.');

        $certificate = DB::table('certificates')
            ->where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$certificate) {
            $certificateNo = 'NC-' . now()->format('Y') . '-' . strtoupper(Str::random(10));
            DB::table('certificates')->insertOrIgnore([
                'certificate_number' => $certificateNo,
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'issued_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $certificate = DB::table('certificates')
                ->where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->first();
        }

        $certificateNo = $certificate->certificate_number;

        return view('student.certificate', [
            'studentName' => Auth::user()->name,
            'courseTitle' => $course->title,
            'certificateNo' => $certificateNo,
            'issuedAt' => $certificate->issued_at,
        ]);
    }

    public function publicCertificate(string $certificateNumber): View
    {
        $certificate = DB::table('certificates')
            ->join('users', 'users.id', '=', 'certificates.user_id')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->where('certificates.certificate_number', $certificateNumber)
            ->select(
                'certificates.certificate_number',
                'certificates.issued_at',
                'users.name as student_name',
                'courses.title as course_title'
            )
            ->first();

        abort_unless($certificate, 404);

        return view('student.certificate', [
            'studentName' => $certificate->student_name,
            'courseTitle' => $certificate->course_title,
            'certificateNo' => $certificate->certificate_number,
            'issuedAt' => $certificate->issued_at,
        ]);
    }

    public function applyPlacement(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'location' => ['nullable', 'string', 'max:255'],
            'highest_qualification' => ['nullable', 'string', 'max:150'],
            'course_slug' => ['required', 'string', 'max:150'],
            'plan_slug' => ['required', 'string', 'max:100'],
            'preferred_track' => ['required', 'in:online,offline'],
            'current_status' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $email = strtolower(trim($validated['email']));
        $name = trim($validated['full_name']);
        $phone = trim($validated['phone']);
        $password = $validated['password'];
        unset($validated['password'], $validated['password_confirmation']);

        abort_unless($this->backendStudentPortal->enabled(), 503, 'The placement application service is currently unavailable.');
        try {
            $studentSession = $this->backendStudentPortal->register([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => $password,
            ]);
        } catch (\InvalidArgumentException $registrationError) {
            $studentSession = $this->backendStudentPortal->login($email, $password);
        }

        $user = $this->backendStudentPortal->establishLocalSession(
            $studentSession['identity'],
            $studentSession['token'],
            $password
        );
        $user->phone = $phone;
        $user->save();

        $applicationId = $this->backendStudentPortal->submitPlacement($validated);

        // 5. Queue user cookie for instant LMS UI sync
        $cookiePayload = json_encode([
            'id' => 'user-' . $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '',
            'role' => $user->role ?? 'student',
        ]);
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::make('lms_user', $cookiePayload, 43200, '/', null, false, false));
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::make('lms_auth_user', $cookiePayload, 43200, '/', null, false, false));

        $successMsg = 'Thank you ' . $user->name . '! Your application has been submitted for admin review. We will contact you about enrollment and class access.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'application_id' => $applicationId,
                'message' => $successMsg,
                'redirect' => route('lms.dashboard'),
            ], 201);
        }

        return back()->with('status', $successMsg);
    }

    public function registerForMasterclass(int $masterclass): RedirectResponse
    {
        $exists = DB::table('masterclasses')
            ->where('id', $masterclass)
            ->whereIn('status', ['upcoming', 'live'])
            ->exists();
        abort_unless($exists, 404);

        DB::table('masterclass_registrations')->insertOrIgnore([
            'masterclass_id' => $masterclass,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('status', 'You are registered for this masterclass.');
    }

    public function joinCohort(int $cohort): RedirectResponse
    {
        $cohortRecord = DB::table('cohorts')->where('id', $cohort)->whereIn('status', ['open', 'active'])->first();
        abort_unless($cohortRecord, 404);

        $userId = Auth::id();
        $isCourseEnrolled = Enrollment::where('user_id', $userId)
            ->where('course_id', $cohortRecord->course_id)
            ->whereIn('status', ['active', 'completed'])
            ->exists();

        $status = $isCourseEnrolled ? 'active' : 'pending';

        DB::table('cohort_members')->updateOrInsert(
            ['cohort_id' => $cohort, 'user_id' => $userId],
            [
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $message = $isCourseEnrolled
            ? 'Success! You are now an active member of the ' . $cohortRecord->name . ' batch.'
            : 'Cohort application submitted! Awaiting administrator/mentor approval.';

        return back()->with('status', $message);
    }

    private function enrichCohorts($cohorts, $enrolledCourseIds)
    {
        $enrolledIds = is_array($enrolledCourseIds) ? $enrolledCourseIds : (method_exists($enrolledCourseIds, 'toArray') ? $enrolledCourseIds->toArray() : (array) $enrolledCourseIds);

        return collect($cohorts)->map(function ($c) use ($enrolledIds) {
            $c->is_course_enrolled = in_array((int) $c->course_id, array_map('intval', $enrolledIds), true);
            $lowerName = strtolower($c->name . ' ' . ($c->course_title ?? ''));

            if (str_contains($lowerName, 'full-stack') || str_contains($lowerName, 'full stack') || str_contains($lowerName, 'next.js') || str_contains($lowerName, 'web') || str_contains($lowerName, 'mern')) {
                $c->image = asset('images/cohorts/cohort_fullstack.jpg');
                $c->track = 'Full-Stack Web Dev';
                $c->mentor_name = $c->mentor_name ?: 'Akhil Dogra';
                $c->mentor_title = 'Staff Full-Stack Engineer';
                $c->mentor_avatar = asset('images/Akhil.jpeg');
                $c->schedule = 'Mondays & Wednesdays · 6:30 PM IST';
                $c->milestone = 'Sprint 4: Full-Stack E-Commerce SaaS with Prisma & Stripe';
                $c->badge_color = 'brand';
                $c->accent_gradient = 'linear-gradient(135deg, #ff5532 0%, #ff7354 100%)';
            } elseif (str_contains($lowerName, 'agent') || str_contains($lowerName, 'mcp') || str_contains($lowerName, 'genai') || str_contains($lowerName, 'generative') || preg_match('/\b(ai|llm)\b/i', $lowerName)) {
                $c->image = asset('images/cohorts/cohort_ai_agents.jpg');
                $c->track = 'AI & Machine Learning';
                $c->mentor_name = $c->mentor_name ?: 'Saurabh Sharma';
                $c->mentor_title = 'Principal AI / ML Architect';
                $c->mentor_avatar = asset('images/Saurabh.jpeg');
                $c->schedule = 'Tuesdays & Thursdays · 7:00 PM IST';
                $c->milestone = 'Sprint 3: Autonomous LangGraph & Multi-Agent MCP Server';
                $c->badge_color = 'purple';
                $c->accent_gradient = 'linear-gradient(135deg, #7c3aed 0%, #a855f7 100%)';
            } elseif (str_contains($lowerName, 'data') || str_contains($lowerName, 'analytics') || str_contains($lowerName, 'science') || str_contains($lowerName, 'business')) {
                $c->image = asset('images/cohorts/cohort_data_science.jpg');
                $c->track = 'Data Science & Analytics';
                $c->mentor_name = $c->mentor_name ?: 'Harshit Thakur';
                $c->mentor_title = 'Lead Data Scientist & Quant';
                $c->mentor_avatar = asset('images/harshit.jpeg');
                $c->schedule = 'Wednesdays & Fridays · 8:00 PM IST';
                $c->milestone = 'Sprint 2: Exploratory Data Analysis & Predictive Churn Models';
                $c->badge_color = 'amber';
                $c->accent_gradient = 'linear-gradient(135deg, #d97706 0%, #f59e0b 100%)';
            } elseif (str_contains($lowerName, 'devops') || str_contains($lowerName, 'cloud') || str_contains($lowerName, 'kubernetes') || str_contains($lowerName, 'docker')) {
                $c->image = asset('images/cohorts/cohort_cloud_devops.jpg');
                $c->track = 'DevOps & Cloud Security';
                $c->mentor_name = $c->mentor_name ?: 'Sunil Kumar';
                $c->mentor_title = 'Cloud Infrastructure Specialist';
                $c->mentor_avatar = asset('images/sunil.png');
                $c->schedule = 'Saturdays & Sundays · 11:00 AM IST';
                $c->milestone = 'Sprint 5: Production Kubernetes Cluster Deployment on AWS EKS';
                $c->badge_color = 'emerald';
                $c->accent_gradient = 'linear-gradient(135deg, #059669 0%, #10b981 100%)';
            } else {
                $c->image = asset('images/cohorts/cohort_fullstack.jpg');
                $c->track = 'Professional Track';
                $c->mentor_name = $c->mentor_name ?: 'Akhil Dogra';
                $c->mentor_title = 'Senior Technical Mentor';
                $c->mentor_avatar = asset('images/Akhil.jpeg');
                $c->schedule = 'Weekly Rolling Sessions';
                $c->milestone = 'Sprint 1: Core Architecture & Setup';
                $c->badge_color = 'blue';
                $c->accent_gradient = 'linear-gradient(135deg, #2563eb 0%, #3b82f6 100%)';
            }

            try {
                $actualMembers = DB::table('cohort_members')->where('cohort_id', $c->id)->count();
                $c->member_count = $actualMembers > 0 ? $actualMembers + 18 : 24;
            } catch (\Throwable $e) {
                $c->member_count = 24;
            }

            return $c;
        });
    }

    public function createStudyGroup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $groupId = DB::table('study_groups')->insertGetId([
                ...$validated,
                'created_by' => Auth::id(),
                'status' => 'open',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('study_group_members')->insert([
                'study_group_id' => $groupId,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('lms.section', ['section' => 'community'])->with('status', 'Your study group is ready.');
    }

    public function joinStudyGroup(int $group): RedirectResponse
    {
        $exists = DB::table('study_groups')->where('id', $group)->where('status', 'open')->exists();
        abort_unless($exists, 404);

        DB::table('study_group_members')->insertOrIgnore([
            'study_group_id' => $group,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('status', 'You joined the study group.');
    }

    public function createPost(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:discussion,question,showcase,study-group'],
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        DB::table('community_posts')->insert([
            ...$validated,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('lms.section', ['section' => 'community'])->with('status', 'Your post has been published.');
    }

    public function replyToPost(Request $request, int $post): RedirectResponse
    {
        $validated = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        abort_unless(DB::table('community_posts')->where('id', $post)->exists(), 404);

        DB::table('community_replies')->insert([
            'post_id' => $post,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('status', 'Your reply has been added.');
    }

    public function toggleLike(int $post): RedirectResponse
    {
        abort_unless(DB::table('community_posts')->where('id', $post)->exists(), 404);
        $like = DB::table('community_likes')->where('post_id', $post)->where('user_id', Auth::id())->first();
        if ($like) {
            DB::table('community_likes')->where('id', $like->id)->delete();
        } else {
            DB::table('community_likes')->insert([
                'post_id' => $post,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back();
    }

    public function savePractice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'challenge_slug' => ['required', 'string', 'in:' . implode(',', array_column(self::CHALLENGES, 'slug'))],
            'draft' => ['nullable', 'string', 'max:20000'],
            'is_solved' => ['nullable', 'boolean'],
        ]);

        $solved = $request->boolean('is_solved');
        DB::table('practice_progress')->updateOrInsert(
            ['user_id' => Auth::id(), 'challenge_slug' => $validated['challenge_slug']],
            [
                'draft' => $validated['draft'] ?? '',
                'is_solved' => $solved,
                'solved_at' => $solved ? now() : null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return redirect()->route('lms.section', ['section' => 'practice'])->with('status', $solved ? 'Challenge marked complete.' : 'Your draft has been saved.');
    }

    public function markAttendance(): RedirectResponse
    {
        DB::table('lms_attendance')->insertOrIgnore([
            'user_id' => Auth::id(),
            'attended_on' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('lms.section', ['section' => 'dashboard'])->with('status', 'Today’s attendance is saved.');
    }

    public function downloadResource(int $resource): RedirectResponse
    {
        $record = DB::table('course_resources')->where('id', $resource)->first();
        abort_unless($record, 404);
        abort_unless($record->is_downloadable, 403, 'This resource is not available for download.');
        abort_unless(
            Enrollment::where('user_id', Auth::id())
                ->where('course_id', $record->course_id)
                ->whereIn('status', ['active', 'completed'])
                ->exists(),
            403,
            'Enroll in the course to access this resource.'
        );

        DB::table('resource_downloads')->insert([
            'resource_id' => $record->id,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->to(asset('storage/' . ltrim($record->file_path, '/')));
    }

    public function submitTask(Request $request, string $taskKey): RedirectResponse
    {
        $task = DB::table('lms_tasks')->where('task_key', $taskKey)->first();
        abort_unless($task, 404);
        if ($task->course_id) {
            abort_unless(
                Enrollment::where('user_id', Auth::id())
                    ->where('course_id', $task->course_id)
                    ->whereIn('status', ['active', 'completed'])
                    ->exists(),
                403,
                'Enroll in the course to submit this task.'
            );
        }

        $validated = $request->validate([
            'submission_url' => ['nullable', 'url', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::table('lms_task_submissions')->updateOrInsert(
            ['user_id' => Auth::id(), 'task_key' => $taskKey],
            [
                'course_slug' => optional(Course::find($task->course_id))->slug,
                'submission_url' => $validated['submission_url'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'submitted_at' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return back()->with('status', 'Your task submission has been saved.');
    }

    public function apiCourses(Request $request): JsonResponse
    {
        $this->backendLmsContent->syncCourses();

        $query = Course::with(['category', 'instructor'])->where('status', 'published');
        if ($request->filled('slug')) {
            $query->where('slug', $request->query('slug'));
        }
        if ($request->filled('category')) {
            $query->whereHas('category', fn (Builder $builder) => $builder->where('slug', $request->query('category'))->orWhere('name', $request->query('category')));
        }
        if ($request->filled('level')) {
            $query->where('level', $request->query('level'));
        }
        if ($request->filled('q')) {
            $term = $request->string('q')->trim()->toString();
            $query->where(fn (Builder $builder) => $builder
                ->where('title', 'like', "%{$term}%")
                ->orWhere('subtitle', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%"));
        }

        $count = (clone $query)->count();
        $courses = $query->orderBy('title')->get();

        return response()->json(['success' => true, 'count' => $count, 'data' => $courses]);
    }

    public function onlineCourses(Request $request): View
    {
        $this->backendLmsContent->syncOnlineCourses();

        $query = OnlineCourse::published()->whereIn('slug', self::TARGET_COURSE_SLUGS);
        $search = $request->string('q')->trim()->toString();
        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('programming_language', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }
        if ($request->filled('language') && $request->query('language') !== 'all') {
            $query->where('programming_language', $request->query('language'));
        }
        if ($request->query('pricing') === 'free') {
            $query->where(function ($builder) {
                $builder->where('is_free', true)->orWhere('price', '<=', 0);
            });
        } elseif ($request->query('pricing') === 'paid') {
            $query->where('is_free', false)->where('price', '>', 0);
        }

        $orderSql = "CASE 
            WHEN slug = 'full-stack-dev-with-ai' THEN 1
            WHEN slug = 'data-analytics-with-ai' THEN 2
            WHEN slug = 'business-analytics-with-ai' THEN 3
            WHEN slug = 'cyber-security' THEN 4
            WHEN slug = 'ethical-hacking' THEN 5
            WHEN slug = 'generative-ai' THEN 6
            WHEN slug = 'data-science-with-ai' THEN 7
            WHEN slug = 'digital-marketing-with-ai' THEN 8
            WHEN slug = 'seo-with-ai' THEN 9
            WHEN slug = 'ui-ux-graphic-design' THEN 10
            WHEN slug = 'autocad-2d-3d' THEN 11
            WHEN slug = 'python-with-ai' THEN 12
            ELSE 13 END";

        return view('lms.online-courses', [
            'courses' => $query->orderByRaw($orderSql)->get(),
            'languages' => OnlineCourse::published()->whereIn('slug', self::TARGET_COURSE_SLUGS)->select('programming_language')->distinct()->orderBy('programming_language')->pluck('programming_language'),
            'search' => $search,
        ]);
    }

    public function onlineCourse(string $slug): View
    {
        $this->backendLmsContent->syncOnlineCourses();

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
        $targetSlug = $slugAliases[strtolower($slug)] ?? $slug;

        $course = OnlineCourse::published()->where('slug', $targetSlug)->first();
        if (!$course) {
            $linkedCourse = Course::with('category')->where('slug', $targetSlug)->first();
            if ($linkedCourse) {
                $course = (object) [
                    'id' => $linkedCourse->id,
                    'title' => $linkedCourse->title,
                    'slug' => $linkedCourse->slug,
                    'subtitle' => $linkedCourse->subtitle,
                    'description' => $linkedCourse->description,
                    'category' => $linkedCourse->category->name ?? 'Professional Track',
                    'programming_language' => $linkedCourse->category->name ?? 'Core Tech',
                    'total_lessons' => 28,
                    'duration_hours' => '28 Days / 45 Days',
                    'level' => 'Beginner to Advanced',
                    'has_live_option' => true,
                    'resolved_thumbnail' => $linkedCourse->resolved_thumbnail,
                    'price' => 3000,
                ];
            }
        }
        abort_unless($course, 404);

        $enrolled = false;
        if (Auth::check()) {
            $enrolled = Enrollment::where('user_id', Auth::id())
                ->whereHas('course', fn ($q) => $q->where('slug', $targetSlug))
                ->whereIn('status', ['active', 'completed'])
                ->exists();
        }

        return view('lms.online-course', compact('course', 'enrolled'));
    }

    public function enrollOnlineCourse(Request $request): JsonResponse|RedirectResponse
    {
        $this->backendLmsContent->syncCourses();
        $this->backendLmsContent->syncOnlineCourses();

        $validated = $request->validate(['slug' => ['required', 'string', 'exists:online_courses,slug']]);
        $course = OnlineCourse::published()->where('slug', $validated['slug'])->firstOrFail();
        if (!$course->is_free && (float) $course->price > 0) {
            $linkedCourse = Course::where('slug', $course->slug)->where('status', 'published')->first();
            if ($linkedCourse) {
                return $request->expectsJson()
                    ? response()->json(['success' => true, 'redirect' => route('lms.checkout', ['slug' => $linkedCourse->slug]), 'message' => 'Continue to secure checkout.'], 202)
                    : redirect()->route('lms.checkout', ['slug' => $linkedCourse->slug]);
            }

            abort(422, 'Secure checkout is not configured for this online course yet.');
        }

        $enrollment = DB::table('online_course_enrollments')
            ->where('online_course_id', $course->id)
            ->where('user_id', Auth::id())
            ->first();
        if (!$enrollment) {
            DB::table('online_course_enrollments')->insert([
                'online_course_id' => $course->id,
                'user_id' => Auth::id(),
                'enrolled_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $request->expectsJson()
            ? response()->json(['success' => true, 'enrolled' => true, 'course' => $course->only(['id', 'slug', 'title'])], $enrollment ? 200 : 201)
            : redirect()->route('lms.online-course', ['slug' => $course->slug])->with('status', 'You are enrolled. Your online course is ready.');
    }

    public function apiOnlineCourses(Request $request): JsonResponse
    {
        $this->backendLmsContent->syncOnlineCourses();

        $query = OnlineCourse::published()->whereIn('slug', self::TARGET_COURSE_SLUGS)->orderBy('title');
        if ($request->filled('language') && $request->query('language') !== 'all') {
            $query->where('programming_language', $request->query('language'));
        }
        if ($request->query('pricing') === 'free') {
            $query->where(fn ($builder) => $builder->where('is_free', true)->orWhere('price', '<=', 0));
        } elseif ($request->query('pricing') === 'paid') {
            $query->where('is_free', false)->where('price', '>', 0);
        }
        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->trim()->toString() . '%';
            $query->where(fn ($builder) => $builder->where('title', 'like', $term)
                ->orWhere('subtitle', 'like', $term)
                ->orWhere('programming_language', 'like', $term)
                ->orWhere('category', 'like', $term));
        }

        $courses = $query->get()->map(fn (OnlineCourse $course) => $this->onlineCoursePayload($course));

        return response()->json(['success' => true, 'total' => $courses->count(), 'data' => $courses]);
    }

    public function apiOnlineCourse(string $slug): JsonResponse
    {
        $this->backendLmsContent->syncOnlineCourses();

        $course = OnlineCourse::published()->where('slug', $slug)->firstOrFail();

        return response()->json(['success' => true, 'data' => $this->onlineCoursePayload($course)]);
    }

    public function apiOnlineEnrollments(): JsonResponse
    {
        $this->backendLmsContent->syncOnlineCourses();

        $enrollments = DB::table('online_course_enrollments')
            ->join('online_courses', 'online_courses.id', '=', 'online_course_enrollments.online_course_id')
            ->where('online_course_enrollments.user_id', Auth::id())
            ->where('online_courses.status', 'published')
            ->orderByDesc('online_course_enrollments.enrolled_at')
            ->select('online_courses.*', 'online_course_enrollments.enrolled_at')
            ->get();

        return response()->json(['success' => true, 'data' => $enrollments]);
    }

    private function onlineCoursePayload(OnlineCourse $course): array
    {
        return [
            'id' => $course->id,
            'slug' => $course->slug,
            'title' => $course->title,
            'subtitle' => $course->subtitle,
            'programming_language' => $course->programming_language,
            'category' => $course->category,
            'description' => $course->description,
            'thumbnail' => $course->thumbnail,
            'price' => (float) $course->price,
            'original_price' => (float) $course->original_price,
            'is_free' => (bool) $course->is_free,
            'duration' => $course->duration_hours,
            'lessons_count' => (int) $course->total_lessons,
            'level' => $course->level,
            'instructor' => $course->instructor_name,
            'has_live_option' => (bool) $course->has_live_option,
        ];
    }

    public function apiEnrollments(Request $request): JsonResponse
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate(['courseSlug' => ['required', 'string', 'exists:courses,slug']]);
            $course = Course::where('slug', $validated['courseSlug'])->where('status', 'published')->firstOrFail();
            abort_unless($course->is_free || (float) $course->active_price <= 0, 422, 'Use checkout for paid courses.');
            $enrollment = Enrollment::firstOrCreate(
                ['user_id' => Auth::id(), 'course_id' => $course->id],
                ['enrolled_at' => now(), 'status' => 'active']
            );

            return response()->json(['success' => true, 'data' => $enrollment->load('course')], 201);
        }

        $enrollments = Enrollment::with('course.category')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['active', 'completed'])
            ->latest('enrolled_at')
            ->get()
            ->map(function ($enr) {
                return [
                    'id' => $enr->id,
                    'status' => $enr->status,
                    'enrolled_at' => $enr->enrolled_at,
                    'expires_at' => $enr->expires_at,
                    'program_days' => $enr->program_days,
                    'fee_total' => $enr->effective_fee_total,
                    'fee_paid' => $enr->effective_fee_paid,
                    'fee_due' => $enr->effective_fee_due,
                    'fee_status' => $enr->effective_fee_status,
                    'payment_method' => $enr->payment_method,
                    'payment_notes' => $enr->payment_notes,
                    'due_date' => $enr->due_date,
                    'course' => $enr->course,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $enrollments,
        ]);
    }

    public function apiClasses(Request $request): JsonResponse
    {
        if ($request->isMethod('post')) {
            $this->requireLmsStaff();
            $request->merge([
                'course_slug' => $request->input('course_slug', $request->input('courseSlug')),
                'meeting_url' => $request->input('meeting_url', $request->input('meetingLink')),
                'start_at' => $request->input('start_at', trim($request->input('date', '') . ' ' . $request->input('time', ''))),
                'end_at' => $request->input('end_at', $request->input('endAt', trim($request->input('date', '') . ' ' . $request->input('endTime', '')))),
                'instructor_id' => $request->input('instructor_id', Auth::user()->isInstructor() ? Auth::id() : null),
            ]);
            $validated = $request->validate([
                'course_slug' => ['required', 'string', 'exists:courses,slug'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:5000'],
                'meeting_url' => ['required', 'url', 'max:2000'],
                'start_at' => ['required', 'date'],
                'end_at' => ['required', 'date', 'after:start_at'],
                'status' => ['required', 'in:scheduled,live,completed,cancelled'],
                'instructor_id' => ['required', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'instructor'))],
            ]);
            $course = Course::where('slug', $validated['course_slug'])->firstOrFail();
            abort_unless(Auth::user()->isAdmin() || $course->instructor_id === Auth::id(), 403);
            $instructorId = $validated['instructor_id'];
            $id = DB::table('live_classes')->insertGetId([
                'course_id' => $course->id,
                'instructor_id' => $instructorId,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'meeting_url' => $validated['meeting_url'],
                'start_at' => $validated['start_at'],
                'end_at' => $validated['end_at'],
                'status' => $validated['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'id' => $id], 201);
        }

        if ($request->isMethod('put')) {
            $this->requireLmsStaff();
            $aliases = [];
            if ($request->has('meetingLink')) {
                $aliases['meeting_url'] = $request->input('meetingLink');
            }
            if ($request->has('startAt')) {
                $aliases['start_at'] = $request->input('startAt');
            } elseif ($request->has('date') || $request->has('time')) {
                $aliases['start_at'] = trim($request->input('date', '') . ' ' . $request->input('time', ''));
            }
            if ($request->has('endAt')) {
                $aliases['end_at'] = $request->input('endAt');
            } elseif ($request->has('endTime')) {
                $aliases['end_at'] = trim($request->input('date', '') . ' ' . $request->input('endTime', ''));
            }
            $request->merge($aliases);
            $validated = $request->validate([
                'id' => ['required', 'integer', 'exists:live_classes,id'],
                'title' => ['sometimes', 'required', 'string', 'max:255'],
                'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
                'meeting_url' => ['sometimes', 'required', 'url', 'max:2000'],
                'start_at' => ['sometimes', 'required', 'date'],
                'end_at' => ['sometimes', 'required', 'date'],
                'status' => ['sometimes', 'required', 'in:scheduled,live,completed,cancelled'],
            ]);
            $class = DB::table('live_classes')->where('id', $validated['id'])->first();
            abort_unless($class && (Auth::user()->isAdmin() || $class->instructor_id === Auth::id()), 403);
            $updates = array_intersect_key($validated, array_flip(['title', 'description', 'meeting_url', 'start_at', 'end_at', 'status']));
            $startAt = \Illuminate\Support\Carbon::parse($updates['start_at'] ?? $class->start_at);
            $endAt = \Illuminate\Support\Carbon::parse($updates['end_at'] ?? $class->end_at);
            abort_unless($endAt->gt($startAt), 422, 'The class end time must be after its start time.');
            $updates['updated_at'] = now();
            DB::table('live_classes')->where('id', $class->id)->update($updates);

            return response()->json(['success' => true]);
        }

        if ($request->isMethod('delete')) {
            $this->requireLmsStaff();
            $validated = $request->validate(['id' => ['required', 'integer', 'exists:live_classes,id']]);
            $class = DB::table('live_classes')->where('id', $validated['id'])->first();
            abort_unless($class && (Auth::user()->isAdmin() || $class->instructor_id === Auth::id()), 403);
            DB::table('live_classes')->where('id', $class->id)->delete();

            return response()->json(['success' => true]);
        }

        $classes = DB::table('live_classes')
            ->join('courses', 'courses.id', '=', 'live_classes.course_id')
            ->when(!Auth::user()->isAdmin() && !Auth::user()->isInstructor(), fn ($query) => $query->whereIn(
                'live_classes.course_id',
                Enrollment::where('user_id', Auth::id())->whereIn('status', ['active', 'completed'])->select('course_id')
            ))
            ->when($request->filled('courseSlug'), fn ($query) => $query->where('courses.slug', $request->query('courseSlug')))
            ->when($request->filled('status'), fn ($query) => $query->where('live_classes.status', $request->query('status')))
            ->orderBy('live_classes.start_at')
            ->select('live_classes.*', 'courses.slug as course_slug', 'courses.title as course_title')
            ->get()
            ->map(fn ($class) => [
                'id' => $class->id,
                'courseSlug' => $class->course_slug,
                'courseTitle' => $class->course_title,
                'title' => $class->title,
                'description' => $class->description,
                'date' => \Illuminate\Support\Carbon::parse($class->start_at)->toDateString(),
                'time' => \Illuminate\Support\Carbon::parse($class->start_at)->format('H:i'),
                'status' => $class->status,
                'meetingLink' => $class->meeting_url,
                'recordingUrl' => $class->recording_url,
            ]);

        return response()->json(['success' => true, 'data' => $classes]);
    }

    private function requireLmsStaff(): void
    {
        abort_unless(Auth::user()->isAdmin() || Auth::user()->isInstructor(), 403);
    }

    public function apiCohorts(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => DB::table('cohorts')
                ->leftJoin('courses', 'courses.id', '=', 'cohorts.course_id')
                ->leftJoin('users as mentors', 'mentors.id', '=', 'cohorts.mentor_id')
                ->whereIn('cohorts.status', ['open', 'active'])
                ->orderBy('cohorts.starts_at')
                ->select('cohorts.*', 'courses.title as course_title', 'courses.slug as course_slug', 'mentors.name as mentor_name')
                ->get(),
        ]);
    }

    public function apiMasterclasses(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => DB::table('masterclasses')
                ->whereIn('status', ['upcoming', 'live', 'recording'])
                ->orderBy('starts_at')
                ->get(),
        ]);
    }

    public function apiMasterclass(int $id): JsonResponse
    {
        $masterclass = DB::table('masterclasses')->where('id', $id)->first();
        abort_unless($masterclass, 404);

        return response()->json(['success' => true, 'data' => $masterclass]);
    }

    public function apiRegisterMasterclass(int $id): JsonResponse
    {
        abort_unless(
            DB::table('masterclasses')->where('id', $id)->whereIn('status', ['upcoming', 'live'])->exists(),
            404
        );
        DB::table('masterclass_registrations')->insertOrIgnore([
            'masterclass_id' => $id,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'registered' => true]);
    }

    public function apiResources(Request $request): JsonResponse
    {
        $resources = DB::table('course_resources')
            ->join('courses', 'courses.id', '=', 'course_resources.course_id')
            ->where('course_resources.is_downloadable', true)
            ->when($request->filled('courseSlug'), fn ($query) => $query->where('courses.slug', $request->query('courseSlug')))
            ->when($request->filled('file_type'), fn ($query) => $query->where('course_resources.file_type', $request->query('file_type')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->string('q')->trim()->toString() . '%';
                $query->where(fn ($filter) => $filter->where('course_resources.title', 'like', $term)->orWhere('courses.title', 'like', $term));
            })
            ->orderBy('course_resources.title')
            ->select('course_resources.*', 'courses.title as course_title', 'courses.slug as course_slug')
            ->get();

        $allowedResources = $resources->filter(fn ($resource) => Enrollment::where('user_id', Auth::id())
            ->where('course_id', $resource->course_id)
            ->whereIn('status', ['active', 'completed'])
            ->exists())
            ->values();

        return response()->json(['success' => true, 'data' => $allowedResources]);
    }

    public function apiResourceDownload(int $resource): JsonResponse
    {
        $record = DB::table('course_resources')->where('id', $resource)->first();
        abort_unless($record, 404);
        abort_unless($record->is_downloadable, 403, 'This resource is not available for download.');
        abort_unless(
            Enrollment::where('user_id', Auth::id())
                ->where('course_id', $record->course_id)
                ->whereIn('status', ['active', 'completed'])
                ->exists(),
            403
        );

        DB::table('resource_downloads')->insert([
            'resource_id' => $record->id,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'url' => asset('storage/' . ltrim($record->file_path, '/'))]);
    }

    public function apiNotes(Request $request): JsonResponse
    {
        if ($request->isMethod('delete')) {
            $this->requireLmsStaff();
            $validated = $request->validate(['id' => ['required', 'integer', 'exists:lms_notes,id']]);
            $note = DB::table('lms_notes')->where('id', $validated['id'])->first();
            abort_unless(Auth::user()->isAdmin() || $note->created_by === Auth::id(), 403);
            DB::table('lms_notes')->where('id', $note->id)->delete();

            return response()->json(['success' => true]);
        }

        if ($request->isMethod('post')) {
            abort_unless(Auth::user()->isAdmin() || Auth::user()->isInstructor(), 403);
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'content' => ['required', 'string', 'max:20000'],
                'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            ]);
            $id = DB::table('lms_notes')->insertGetId([
                ...$validated,
                'created_by' => Auth::id(),
                'visibility' => 'students',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'id' => $id], 201);
        }

        $notes = DB::table('lms_notes')
            ->leftJoin('courses', 'courses.id', '=', 'lms_notes.course_id')
            ->when($request->filled('courseSlug'), fn ($query) => $query->where('courses.slug', $request->query('courseSlug')))
            ->orderByDesc('lms_notes.created_at')
            ->select('lms_notes.*', 'courses.slug as course_slug')
            ->get();

        return response()->json(['success' => true, 'data' => $notes]);
    }

    public function apiTasks(Request $request): JsonResponse
    {
        if ($request->isMethod('delete')) {
            $this->requireLmsStaff();
            $validated = $request->validate(['id' => ['required', 'integer', 'exists:lms_tasks,id']]);
            $task = DB::table('lms_tasks')->where('id', $validated['id'])->first();
            abort_unless(Auth::user()->isAdmin() || $task->created_by === Auth::id(), 403);
            DB::table('lms_tasks')->where('id', $task->id)->delete();

            return response()->json(['success' => true]);
        }

        if ($request->isMethod('post')) {
            abort_unless(Auth::user()->isAdmin() || Auth::user()->isInstructor(), 403);
            $validated = $request->validate([
                'task_key' => ['required', 'string', 'max:120', 'unique:lms_tasks,task_key'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:5000'],
                'course_id' => ['nullable', 'integer', 'exists:courses,id'],
                'due_at' => ['nullable', 'date'],
            ]);
            $id = DB::table('lms_tasks')->insertGetId([
                ...$validated,
                'created_by' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'id' => $id], 201);
        }

        $tasks = DB::table('lms_tasks')
            ->leftJoin('courses', 'courses.id', '=', 'lms_tasks.course_id')
            ->when($request->filled('courseSlug'), fn ($query) => $query->where('courses.slug', $request->query('courseSlug')))
            ->orderBy('lms_tasks.due_at')
            ->select('lms_tasks.*', 'courses.slug as course_slug')
            ->get();

        return response()->json(['success' => true, 'data' => $tasks]);
    }

    public function apiProgress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'courseSlug' => ['required', 'string', 'exists:courses,slug'],
            'lessonId' => ['required', 'integer', 'exists:course_lessons,id'],
            'completed' => ['required', 'boolean'],
        ]);
        $course = Course::where('slug', $validated['courseSlug'])->firstOrFail();
        $enrolled = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereIn('status', ['active', 'completed'])
            ->exists();
        abort_unless($enrolled, 403);

        $belongs = DB::table('course_lessons')
            ->join('course_modules', 'course_modules.id', '=', 'course_lessons.module_id')
            ->where('course_lessons.id', $validated['lessonId'])
            ->where('course_modules.course_id', $course->id)
            ->exists();
        abort_unless($belongs, 404);

        $this->persistLessonProgress($course, (int) $validated['lessonId'], $validated['completed']);

        return response()->json(['success' => true, 'data' => ['courseSlug' => $course->slug, 'lessonId' => $validated['lessonId'], 'completed' => $validated['completed']]]);
    }

    public function apiPlacement(Request $request): JsonResponse
    {
        $response = $this->applyPlacement($request);

        return $response instanceof JsonResponse
            ? $response
            : response()->json(['success' => true], 201);
    }
}

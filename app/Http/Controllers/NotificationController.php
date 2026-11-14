<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    /**
     * Get all notifications for the current user/guest.
     */
    public function index(Request $request): JsonResponse
    {
        if ($request->session()->get('cleared_notifications', false)) {
            return response()->json([
                'success' => true,
                'notifications' => [],
                'unread_count' => 0,
                'total' => 0,
            ]);
        }

        $notifications = $this->buildNotifications($request);
        $readIds = $request->session()->get('read_notification_ids', []);

        $formatted = collect($notifications)->map(function ($item) use ($readIds) {
            $item['is_read'] = in_array($item['id'], $readIds, true);
            return $item;
        });

        $unreadCount = $formatted->where('is_read', false)->count();

        return response()->json([
            'success' => true,
            'notifications' => $formatted->values(),
            'unread_count' => $unreadCount,
            'total' => $formatted->count(),
        ]);
    }

    /**
     * Mark a single notification or all notifications as read.
     */
    public function markRead(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $readIds = $request->session()->get('read_notification_ids', []);

        if ($id === 'all' || empty($id)) {
            $all = $this->buildNotifications($request);
            $readIds = array_unique(array_merge($readIds, array_column($all, 'id')));
        } else {
            if (!in_array($id, $readIds, true)) {
                $readIds[] = $id;
            }
        }

        $request->session()->put('read_notification_ids', $readIds);

        $notifications = $this->buildNotifications($request);
        $unreadCount = collect($notifications)->filter(fn ($n) => !in_array($n['id'], $readIds, true))->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'read_ids' => $readIds,
        ]);
    }

    /**
     * Clear all notifications (triggers "no notification" empty state).
     */
    public function clear(Request $request): JsonResponse
    {
        $request->session()->put('cleared_notifications', true);

        return response()->json([
            'success' => true,
            'notifications' => [],
            'unread_count' => 0,
            'total' => 0,
            'message' => 'All notifications cleared.',
        ]);
    }

    /**
     * Reset / restore notifications for testing.
     */
    public function reset(Request $request): JsonResponse
    {
        $request->session()->forget(['cleared_notifications', 'read_notification_ids', 'custom_notifications']);

        $notifications = $this->buildNotifications($request);

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => count($notifications),
            'total' => count($notifications),
            'message' => 'Notifications reset successfully.',
        ]);
    }

    /**
     * Simulate a new notification (for interactive demonstration).
     */
    public function simulate(Request $request): JsonResponse
    {
        $request->session()->forget('cleared_notifications');

        $custom = $request->session()->get('custom_notifications', []);
        $newId = 'sim_' . time();
        $simulated = [
            'id' => $newId,
            'type' => 'announcement',
            'badge_text' => 'New Alert',
            'badge_class' => 'notif-badge-orange',
            'icon' => 'fa-solid fa-bullhorn',
            'title' => 'Special Workshop Announcement',
            'message' => 'New live masterclass & weekend hackathon is announced! Check the curriculum for schedule details.',
            'link' => url('/lms/courses'),
            'link_text' => 'Explore Details',
            'time' => 'Just now',
            'is_read' => false,
            'timestamp' => time(),
        ];

        array_unshift($custom, $simulated);
        $request->session()->put('custom_notifications', $custom);

        return $this->index($request);
    }

    /**
     * Build dynamic notifications from database and system context.
     */
    private function buildNotifications(Request $request): array
    {
        $notifications = [];

        // Prepend any custom/simulated notifications
        $custom = $request->session()->get('custom_notifications', []);
        if (!empty($custom)) {
            $notifications = array_merge($notifications, $custom);
        }

        $user = Auth::user();

        // 1. If authenticated user exists, query real DB records
        if ($user) {
            // Check enrolled courses
            try {
                $enrollments = Enrollment::with('course')
                    ->where('user_id', $user->id)
                    ->whereIn('status', ['active', 'completed'])
                    ->latest('enrolled_at')
                    ->take(2)
                    ->get();

                foreach ($enrollments as $enrollment) {
                    if ($enrollment->course) {
                        $notifications[] = [
                            'id' => 'enrollment_' . $enrollment->id,
                            'type' => 'course',
                            'badge_text' => 'Enrolled',
                            'badge_class' => 'notif-badge-blue',
                            'icon' => 'fa-solid fa-book-open-reader',
                            'title' => 'Course Active: ' . $enrollment->course->title,
                            'message' => 'Your course syllabus and projects are unlocked. Jump right back into your lessons!',
                            'link' => route('lms.course', ['slug' => $enrollment->course->slug]),
                            'link_text' => 'Open Course',
                            'time' => $enrollment->enrolled_at ? Carbon::parse($enrollment->enrolled_at)->diffForHumans() : 'Active',
                            'timestamp' => $enrollment->enrolled_at ? Carbon::parse($enrollment->enrolled_at)->timestamp : time(),
                        ];
                    }
                }
            } catch (\Throwable $e) {}

            // Check live classes
            try {
                if (Schema::hasTable('live_classes')) {
                    $liveClasses = DB::table('live_classes')
                        ->join('courses', 'courses.id', '=', 'live_classes.course_id')
                        ->whereIn('live_classes.status', ['live', 'scheduled'])
                        ->orderByRaw("CASE WHEN live_classes.status = 'live' THEN 0 ELSE 1 END")
                        ->orderBy('live_classes.start_at')
                        ->limit(2)
                        ->get(['live_classes.*', 'courses.title as course_title', 'courses.slug as course_slug']);

                    foreach ($liveClasses as $cls) {
                        $isLive = ($cls->status === 'live');
                        $notifications[] = [
                            'id' => 'live_class_' . $cls->id,
                            'type' => 'live_class',
                            'badge_text' => $isLive ? 'LIVE NOW' : 'Live Class',
                            'badge_class' => $isLive ? 'notif-badge-live' : 'notif-badge-purple',
                            'icon' => 'fa-solid fa-video',
                            'title' => ($isLive ? '🔴 LIVE: ' : 'Upcoming Class: ') . $cls->topic,
                            'message' => 'Instructor session for ' . $cls->course_title . '. Join the interactive classroom room.',
                            'link' => route('lms.live-classes.join', ['id' => $cls->id]),
                            'link_text' => 'Join Classroom',
                            'time' => $cls->start_at ? Carbon::parse($cls->start_at)->diffForHumans() : 'Scheduled',
                            'timestamp' => $cls->start_at ? Carbon::parse($cls->start_at)->timestamp : time(),
                        ];
                    }
                }
            } catch (\Throwable $e) {}

            // Check upcoming masterclasses
            try {
                if (Schema::hasTable('masterclasses')) {
                    $masterclasses = DB::table('masterclasses')
                        ->where('status', 'upcoming')
                        ->orderBy('starts_at')
                        ->limit(1)
                        ->get();

                    foreach ($masterclasses as $mc) {
                        $notifications[] = [
                            'id' => 'masterclass_' . $mc->id,
                            'type' => 'masterclass',
                            'badge_text' => 'Masterclass',
                            'badge_class' => 'notif-badge-teal',
                            'icon' => 'fa-solid fa-chalkboard-user',
                            'title' => 'Masterclass: ' . $mc->title,
                            'message' => 'Free interactive workshop with senior industry engineers. Reserve your seat now.',
                            'link' => route('lms.section', ['section' => 'masterclasses']),
                            'link_text' => 'Reserve Seat',
                            'time' => $mc->starts_at ? Carbon::parse($mc->starts_at)->diffForHumans() : 'Upcoming',
                            'timestamp' => $mc->starts_at ? Carbon::parse($mc->starts_at)->timestamp : time(),
                        ];
                    }
                }
            } catch (\Throwable $e) {}

            // Check tasks / assignments
            try {
                if (Schema::hasTable('lms_tasks')) {
                    $tasks = DB::table('lms_tasks')
                        ->orderBy('due_at', 'desc')
                        ->limit(1)
                        ->get();

                    foreach ($tasks as $task) {
                        $notifications[] = [
                            'id' => 'task_' . $task->id,
                            'type' => 'task',
                            'badge_text' => 'Assignment',
                            'badge_class' => 'notif-badge-rose',
                            'icon' => 'fa-solid fa-clipboard-check',
                            'title' => 'Assignment: ' . $task->title,
                            'message' => 'Practical code challenge ready for review. Submit code draft to complete task.',
                            'link' => route('lms.section', ['section' => 'challenges']),
                            'link_text' => 'Submit Task',
                            'time' => $task->due_at ? Carbon::parse($task->due_at)->diffForHumans() : 'Pending',
                            'timestamp' => $task->due_at ? Carbon::parse($task->due_at)->timestamp : time(),
                        ];
                    }
                }
            } catch (\Throwable $e) {}

            // Student Portal Welcome Notice
            $notifications[] = [
                'id' => 'sys_welcome_student',
                'type' => 'system',
                'badge_text' => 'System',
                'badge_class' => 'notif-badge-emerald',
                'icon' => 'fa-solid fa-circle-check',
                'title' => 'Welcome back, ' . htmlspecialchars($user->name) . '!',
                'message' => 'Your student dashboard is active. Track progress, attendance streak, and certificates.',
                'link' => route('lms.dashboard'),
                'link_text' => 'View Dashboard',
                'time' => 'Today',
                'timestamp' => time() - 3600,
            ];
        } else {
            // Guest visitors on main website
            $notifications[] = [
                'id' => 'guest_welcome',
                'type' => 'system',
                'badge_text' => 'Announcement',
                'badge_class' => 'notif-badge-orange',
                'icon' => 'fa-solid fa-bell',
                'title' => 'Admissions & Online Batches Open',
                'message' => 'Enroll in Full Stack, Data Science, Cyber Security & UI/UX training in Dharamshala with placement assistance.',
                'link' => url('/services'),
                'link_text' => 'Explore Courses',
                'time' => 'Featured',
                'timestamp' => time(),
            ];

            $notifications[] = [
                'id' => 'guest_portal_notice',
                'type' => 'portal',
                'badge_text' => 'LMS Portal',
                'badge_class' => 'notif-badge-blue',
                'icon' => 'fa-solid fa-graduation-cap',
                'title' => 'Student Portal & Online Learning',
                'message' => 'Login to access the student classroom, live cohort masterclasses, and interactive coding labs.',
                'link' => route('login'),
                'link_text' => 'Login to Portal',
                'time' => '1 day ago',
                'timestamp' => time() - 86400,
            ];
        }

        return $notifications;
    }
}

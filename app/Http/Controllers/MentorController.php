<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LiveClass;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MentorController extends Controller
{
    /**
     * Check whether the authenticated user has instructor or admin portal access.
     */
    private function isAuthorizedMentor(User $user): bool
    {
        $role = strtolower(trim((string) ($user->role ?? '')));
        return in_array($role, ['instructor', 'mentor', 'admin', 'super_admin', 'super-admin'], true)
            || (bool) ($user->is_admin ?? false);
    }

    /**
     * Mentor Portal Gateway
     * Hidden from sitemap.xml and robots.txt
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (Auth::check() && $this->isAuthorizedMentor(Auth::user())) {
            return redirect()->route('mentor.dashboard');
        }

        return view('mentor.login');
    }

    /**
     * Mentor Authentication (Rate-limited, without domain-substring privilege escalation)
     */
    public function login(Request $request): RedirectResponse
    {
        $throttleKey = 'mentor-login:' . ($request->ip() ?: 'unknown');
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->with('error', "Too many failed login attempts. Please wait {$seconds} seconds before trying again.");
        }

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($this->isAuthorizedMentor($user) && strtolower((string) ($user->status ?? 'active')) === 'active') {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();
                return redirect()->intended(route('mentor.dashboard'))->with('success', 'Welcome Mentor ' . $user->name . '! Your secure teaching portal is active.');
            }

            Auth::logout();
        }

        RateLimiter::hit($throttleKey, 120);
        return back()->with('error', 'Invalid mentor credentials. Please verify your email and password.');
    }

    /**
     * Mentor Dashboard
     */
    public function dashboard(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('mentor.portal');
        }

        $user = Auth::user();
        if (!$this->isAuthorizedMentor($user)) {
            abort(403, 'Unauthorized. Mentor privileges required.');
        }

        $courses = Course::where('status', 'published')->orderBy('title')->get();
        $liveClasses = Schema::hasTable('live_classes')
            ? DB::table('live_classes')
                ->leftJoin('courses', 'courses.id', '=', 'live_classes.course_id')
                ->select('live_classes.*', 'courses.title as course_title', 'courses.slug as course_slug')
                ->orderByDesc('live_classes.id')
                ->limit(20)
                ->get()
            : collect();

        $activeLiveSession = $liveClasses->firstWhere('status', 'live');

        return view('mentor.dashboard', compact('user', 'courses', 'liveClasses', 'activeLiveSession'));
    }

    /**
     * Mentor: Schedule or Start Live Class
     */
    public function storeLiveClass(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|integer|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'meeting_url' => 'required|string|max:1000',
            'start_at' => 'nullable|date',
            'go_live_now' => 'nullable|boolean',
        ]);

        $goLiveNow = $request->boolean('go_live_now') || $request->has('start_immediately');
        $status = $goLiveNow ? 'live' : 'scheduled';
        $startAt = $request->filled('start_at') ? Carbon::parse($request->start_at) : ($goLiveNow ? now() : now()->addHours(1));

        $id = DB::table('live_classes')->insertGetId([
            'course_id' => (int) $validated['course_id'],
            'instructor_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? 'Interactive Mentor Live Session & Code Review',
            'meeting_url' => $validated['meeting_url'],
            'start_at' => $startAt,
            'end_at' => (clone $startAt)->addMinutes(90),
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $course = Course::find($validated['course_id']);
        $msg = $goLiveNow 
            ? "Class is now LIVE! Students of \"{$course->title}\" can now join securely." 
            : "Live session scheduled for {$course->title}.";

        return redirect()->route('mentor.dashboard')->with('success', $msg);
    }

    /**
     * Mentor: Toggle Live Status (Live <-> Scheduled <-> Ended)
     */
    public function toggleClassStatus(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $newStatus = $request->input('status', 'ended');
        if (!in_array($newStatus, ['live', 'scheduled', 'ended'])) {
            $newStatus = 'ended';
        }

        DB::table('live_classes')->where('id', $id)->update([
            'status' => $newStatus,
            'updated_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'new_status' => $newStatus]);
        }

        return redirect()->route('mentor.dashboard')->with('success', "Live session status updated to {$newStatus}.");
    }

    /**
     * Mentor Logout
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('mentor.portal')->with('success', 'Logged out from mentor portal.');
    }
}

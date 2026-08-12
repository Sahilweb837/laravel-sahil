<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user() ?: User::first();

        $enrollments = (Schema::hasTable('enrollments') && $user) ? Enrollment::with('course.modules.lessons')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->get() : collect();

        $liveClasses = Schema::hasTable('live_classes') ? LiveClass::with('course')
            ->where('status', 'scheduled')
            ->orderBy('start_at', 'asc')
            ->take(5)
            ->get() : collect();

        $quizAttempts = (Schema::hasTable('quiz_attempts') && $user) ? QuizAttempt::with('quiz')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get() : collect();

        $allCourses = Schema::hasTable('courses') ? Course::where('status', 'published')->orderBy('id', 'desc')->get() : collect();

        $profile = ($user && Schema::hasTable('user_profiles')) ? UserProfile::firstOrCreate(['user_id' => $user->id]) : null;

        return view('student.dashboard', compact('user', 'enrollments', 'liveClasses', 'quizAttempts', 'allCourses', 'profile'));
    }

    /**
     * Instant Course Enrollment & Purchase for Logged-In Users
     */
    public function enroll($courseId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/auth/login')->with('error', 'Please login to enroll in courses.');
        }

        if (!Schema::hasTable('enrollments')) {
            return redirect('/student/dashboard')->with('error', 'Enrollment system initialized.');
        }

        $course = Course::findOrFail($courseId);

        Enrollment::firstOrCreate([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ], [
            'enrolled_at' => now(),
            'status' => 'active'
        ]);

        return redirect('/student/dashboard')->with('success', 'Successfully enrolled in ' . $course->title . '! Start learning now.');
    }

    /**
     * Update Student Profile Information
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/auth/login');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'qualification' => 'nullable|string',
            'city' => 'nullable|string',
            'bio' => 'nullable|string',
        ]);

        $user->name = $request->name;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        if (Schema::hasTable('user_profiles')) {
            $profile = UserProfile::firstOrCreate(['user_id' => $user->id]);
            $profile->qualification = $request->qualification;
            $profile->city = $request->city;
            $profile->bio = $request->bio;
            $profile->is_complete = 1;
            $profile->save();
        }

        return redirect('/student/dashboard')->with('success', 'Profile information updated successfully!');
    }
}

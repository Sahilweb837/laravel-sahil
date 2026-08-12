<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user() ?: \App\Models\User::first();

        $enrollments = Schema::hasTable('enrollments') ? Enrollment::with('course.modules.lessons')
            ->where('user_id', $user->id ?? 1)
            ->where('status', 'active')
            ->get() : collect();

        $liveClasses = Schema::hasTable('live_classes') ? LiveClass::with('course')
            ->where('status', 'scheduled')
            ->orderBy('start_at', 'asc')
            ->take(5)
            ->get() : collect();

        $quizAttempts = Schema::hasTable('quiz_attempts') ? QuizAttempt::with('quiz')
            ->where('user_id', $user->id ?? 1)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get() : collect();

        $allCourses = Schema::hasTable('courses') ? Course::where('status', 'published')->orderBy('id', 'desc')->get() : collect();

        return view('student.dashboard', compact('user', 'enrollments', 'liveClasses', 'quizAttempts', 'allCourses'));
    }
}

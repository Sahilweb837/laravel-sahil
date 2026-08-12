<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user() ?: \App\Models\User::first();

        $enrollments = Enrollment::with('course.modules.lessons')
            ->where('user_id', $user->id ?? 1)
            ->where('status', 'active')
            ->get();

        $liveClasses = LiveClass::with('course')
            ->where('status', 'scheduled')
            ->orderBy('start_at', 'asc')
            ->take(5)
            ->get();

        $quizAttempts = QuizAttempt::with('quiz')
            ->where('user_id', $user->id ?? 1)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('student.dashboard', compact('user', 'enrollments', 'liveClasses', 'quizAttempts'));
    }
}

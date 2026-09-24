<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    /**
     * Show the public seminar feedback form.
     */
    public function showForm()
    {
        return view('feedback');
    }

    /**
     * Store feedback from the public form.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_name'       => 'required|string|min:2|max:255',
            'contact_number'     => ['required', 'regex:/^[0-9]{10}$/'],
            'email'              => 'required|email|max:255',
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
            'interested_courses.*' => 'string|max:100',
        ], [
            'contact_number.required' => 'Please enter your 10-digit mobile number.',
            'contact_number.regex'    => 'Mobile number must be exactly 10 digits (e.g. 9876543210).',
            'email.required'          => 'Please enter your email address.',
            'email.email'             => 'Please enter a valid email address (e.g. name@example.com).',
            'student_name.required'   => 'Please enter your full name.',
            'student_name.min'        => 'Name must be at least 2 characters long.',
            'course.required'         => 'Please enter your course.',
            'semester.required'       => 'Please enter your semester.',
            'heard_about.required'    => 'Please select how you heard about the seminar.',
            'overall_assessment.required' => 'Please select your overall assessment.',
            'seminar_length.required' => 'Please select seminar length rating.',
            'recommend.required'      => 'Please select recommendation likelihood.',
            'team_experience.required'=> 'Please select team experience rating.',
            'session_interest.required'=> 'Please select session interest rating.',
        ]);

        try {
            // Ensure the table exists before inserting
            $this->ensureTableExists();

            Feedback::create([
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
            ]);

            return redirect()->route('feedback.form')
                ->with('success', 'Thank you! Your feedback has been submitted successfully.');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Feedback submission failed: ' . $e->getMessage(), [
                'exception' => $e
            ]);
            $msg = config('app.debug') 
                ? 'Error: ' . $e->getMessage() 
                : 'Something went wrong. Please try again.';
            return back()->with('error', $msg)->withInput();
        }
    }

    /**
     * Admin: list all feedback with filters and export.
     */
    public function adminIndex(Request $request)
    {
        // Auth guard
        if (!session('admin_logged_in')) {
            return redirect('/admin/login');
        }

        $this->ensureTableExists();

        $query = Feedback::query();

        // Filter: search by name, email, contact, or course
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('student_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('contact_number', 'like', "%{$s}%")
                  ->orWhere('course', 'like', "%{$s}%");
            });
        }

        // Filter: overall assessment
        if ($request->filled('assessment')) {
            $query->where('overall_assessment', $request->assessment);
        }

        // Filter: date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Export CSV
        if ($request->get('export') === 'csv') {
            return $this->exportCsv($query->orderBy('created_at', 'desc')->get());
        }

        $feedbacks = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // Stats for the panel header
        $totalFeedbacks     = Feedback::count();
        $satisfiedCount     = Feedback::where('overall_assessment', 'Very Satisfied')
                                       ->orWhere('overall_assessment', 'Satisfied')->count();
        $dissatisfiedCount  = Feedback::where('overall_assessment', 'Dissatisfied')
                                       ->orWhere('overall_assessment', 'Very Dissatisfied')->count();

        return view('admin.feedback', compact(
            'feedbacks', 'totalFeedbacks', 'satisfiedCount', 'dissatisfiedCount'
        ));
    }

    /**
     * Admin: delete a single feedback record.
     */
    public function adminDelete($id)
    {
        if (!session('admin_logged_in')) {
            return redirect('/admin/login');
        }
        Feedback::findOrFail($id)->delete();
        return back()->with('success', 'Feedback record deleted.');
    }

    /**
     * Export feedback list as CSV download.
     */
    private function exportCsv($feedbacks)
    {
        $filename = 'seminar_feedback_' . date('Y-m-d') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($feedbacks) {
            $fh = fopen('php://output', 'w');
            // Header row
            fputcsv($fh, [
                'ID', 'Name', 'Contact', 'Email', 'Course', 'Semester',
                'Heard About', 'Overall Assessment', 'Seminar Length',
                'Recommend', 'Team Experience', 'Session Interest',
                'Suggestions', 'Interested Courses', 'Submitted At',
            ]);
            foreach ($feedbacks as $fb) {
                fputcsv($fh, [
                    $fb->id,
                    $fb->student_name,
                    $fb->contact_number,
                    $fb->email ?? '—',
                    $fb->course,
                    $fb->semester,
                    $fb->heard_about,
                    $fb->overall_assessment,
                    $fb->seminar_length,
                    $fb->recommend,
                    $fb->team_experience,
                    $fb->session_interest,
                    $fb->suggestions,
                    is_array($fb->interested_courses)
                        ? implode(' | ', $fb->interested_courses)
                        : $fb->interested_courses,
                    $fb->created_at ? $fb->created_at->format('Y-m-d H:i:s') : '',
                ]);
            }
            fclose($fh);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Auto-create the seminar_feedback table if it does not exist.
     */
    private function ensureTableExists()
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('seminar_feedback')) {
            \Illuminate\Support\Facades\Schema::create('seminar_feedback', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('student_name');
                $table->string('contact_number', 20);
                $table->string('email')->nullable();
                $table->string('course');
                $table->string('semester', 50);
                $table->string('heard_about', 100);
                $table->string('overall_assessment', 100);
                $table->string('seminar_length', 100);
                $table->string('recommend', 100);
                $table->string('team_experience', 100);
                $table->string('session_interest', 100);
                $table->text('suggestions')->nullable();
                $table->json('interested_courses')->nullable();
                $table->timestamps();
            });
        }
    }
}

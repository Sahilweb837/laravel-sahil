<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseProgress;
use App\Models\Enrollment;
use App\Models\PlacedStudent;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminLmsController extends Controller
{
    // =========================================================================
    // 1. COURSE CATEGORY MANAGEMENT
    // =========================================================================

    /**
     * Store new course category
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $slug = Str::slug($request->name);
            // Ensure unique slug
            $existing = CourseCategory::where('slug', $slug)->exists();
            if ($existing) {
                $slug .= '-' . rand(10, 999);
            }

            CourseCategory::create([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'status' => $request->has('status') ? (int) $request->status : 1,
            ]);

            // Also keep standard categories table in sync if it exists
            if (Schema::hasTable('categories')) {
                try {
                    DB::table('categories')->updateOrInsert(
                        ['slug' => $slug],
                        [
                            'name' => $request->name,
                            'description' => $request->description,
                            'status' => 'active',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                } catch (\Throwable $e) {}
            }

            return redirect(admin_url('dashboard?tab=categoryTab'))->with('success', 'Course Category "' . $request->name . '" created successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=categoryTab'))->with('error', 'Error creating category: ' . $e->getMessage());
        }
    }

    /**
     * Fetch category data for AJAX edit modal
     */
    public function getCategoryData(int $id): JsonResponse
    {
        try {
            $category = CourseCategory::withCount('courses')->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $category,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found: ' . $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Update existing category
     */
    public function updateCategory(Request $request, int $id): RedirectResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $category = CourseCategory::findOrFail($id);
            $slug = Str::slug($request->name);

            // If slug changed, verify uniqueness
            if ($slug !== $category->slug && CourseCategory::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug .= '-' . rand(10, 999);
            }

            $category->update([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'status' => $request->has('status') ? (int) $request->status : 1,
            ]);

            return redirect(admin_url('dashboard?tab=categoryTab'))->with('success', 'Category updated successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=categoryTab'))->with('error', 'Error updating category: ' . $e->getMessage());
        }
    }

    /**
     * Delete course category
     */
    public function destroyCategory(int $id): RedirectResponse
    {
        try {
            $category = CourseCategory::findOrFail($id);
            $coursesCount = Course::where('category_id', $id)->count();

            if ($coursesCount > 0) {
                // Re-assign courses to category 1 or default before deleting
                $defaultCategory = CourseCategory::where('id', '!=', $id)->first();
                $targetId = $defaultCategory ? $defaultCategory->id : 1;
                Course::where('category_id', $id)->update(['category_id' => $targetId]);
            }

            $category->delete();

            return redirect(admin_url('dashboard?tab=categoryTab'))->with('success', 'Category removed successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=categoryTab'))->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // 2. COURSE MANAGEMENT (FULL CRUD & EDIT)
    // =========================================================================

    /**
     * Store new course
     */
    public function storeCourse(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'description' => 'required|string',
                'category_id' => 'nullable',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'preview_video_url' => 'nullable|string',
            ]);

            // Resolve category gracefully if missing or removed from form
            $categoryId = $request->filled('category_id') ? (int) $request->category_id : null;
            if (!$categoryId) {
                $defaultCat = CourseCategory::first();
                if (!$defaultCat) {
                    $defaultCat = CourseCategory::create([
                        'name' => 'General / Tech',
                        'slug' => 'general-tech',
                        'description' => 'Standard Technology and Development Track',
                        'status' => 1,
                    ]);
                }
                $categoryId = $defaultCat->id;
            }

            // Resolve real-person photo thumbnail
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time() . '_course_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $filename);
                $thumbnailPath = 'images/' . $filename;
            } elseif ($request->filled('preset_thumbnail') && file_exists(public_path($request->preset_thumbnail))) {
                $thumbnailPath = $request->preset_thumbnail;
            } else {
                // Auto-assign matching real person photo from public/images/courses/
                $t = strtolower($request->title . ' ' . ($request->subtitle ?? ''));
                if (str_contains($t, 'full-stack') || str_contains($t, 'web') || str_contains($t, 'mern') || str_contains($t, 'react') || str_contains($t, 'next') || str_contains($t, 'javascript')) {
                    $thumbnailPath = 'images/courses/fullstack_dev.jpg';
                } elseif (str_contains($t, 'business-analytic') || str_contains($t, 'business analytic')) {
                    $thumbnailPath = 'images/courses/business_analytics.jpg';
                } elseif (str_contains($t, 'data-analytic') || str_contains($t, 'data analytic') || str_contains($t, 'power bi') || str_contains($t, 'sql')) {
                    $thumbnailPath = 'images/courses/data_analytics.jpg';
                } elseif (str_contains($t, 'ethical') || str_contains($t, 'hacking') || str_contains($t, 'pentest')) {
                    $thumbnailPath = 'images/courses/ethical_hacking.jpg';
                } elseif (str_contains($t, 'cyber') || str_contains($t, 'security') || str_contains($t, 'threat')) {
                    $thumbnailPath = 'images/courses/cybersecurity.jpg';
                } elseif (str_contains($t, 'generative') || str_contains($t, 'agent') || str_contains($t, 'llm') || str_contains($t, 'prompt')) {
                    $thumbnailPath = 'images/courses/generative_ai.jpg';
                } elseif (str_contains($t, 'marketing') || str_contains($t, 'seo') || str_contains($t, 'growth') || str_contains($t, 'social media')) {
                    $thumbnailPath = 'images/courses/digital_marketing.jpg';
                } elseif (str_contains($t, 'ui') || str_contains($t, 'ux') || str_contains($t, 'design') || str_contains($t, 'figma')) {
                    $thumbnailPath = 'images/courses/ux_design.jpg';
                } elseif (str_contains($t, 'autocad') || str_contains($t, 'cad') || str_contains($t, 'drafting') || str_contains($t, 'architect')) {
                    $thumbnailPath = 'images/courses/autocad_design.jpg';
                } elseif (str_contains($t, 'python') || str_contains($t, 'data science') || str_contains($t, 'machine learning')) {
                    $thumbnailPath = 'images/courses/python_ai.jpg';
                } elseif (str_contains($t, 'cloud') || str_contains($t, 'devops') || str_contains($t, 'kubernetes') || str_contains($t, 'aws')) {
                    $thumbnailPath = 'images/courses/cloud_devops.jpg';
                } else {
                    $thumbnailPath = 'images/courses/project_management.jpg';
                }
            }

            $slug = Str::slug($request->title);
            if (Course::where('slug', $slug)->exists()) {
                $slug .= '-' . rand(100, 999);
            }

            $course = Course::create([
                'category_id' => $categoryId,
                'instructor_id' => 1,
                'title' => $request->title,
                'slug' => $slug,
                'subtitle' => $request->subtitle ?: $request->title,
                'description' => $request->description,
                'thumbnail' => $thumbnailPath,
                'preview_video_url' => $request->preview_video_url ?: 'https://www.youtube.com/embed/pxlXyaw5Hag',
                'price' => (float) $request->price,
                'sale_price' => $request->sale_price ? (float) $request->sale_price : (float) $request->price,
                'currency' => 'INR',
                'is_free' => $request->has('is_free') ? 1 : 0,
                'duration_weeks' => $request->duration_weeks ? (int) $request->duration_weeks : 12,
                'level' => $request->level ?: 'all_levels',
                'status' => $request->status ?: 'published',
            ]);

            return redirect(admin_url('dashboard?tab=courseTab'))->with('success', 'Course "' . $course->title . '" created and published successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=courseTab'))->with('error', 'Error creating course: ' . $e->getMessage());
        }
    }

    /**
     * Fetch single course details for edit modal
     */
    public function getCourseData(int $id): JsonResponse
    {
        try {
            $course = Course::with('category')->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $course,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found: ' . $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Update existing course
     */
    public function updateCourse(Request $request, int $id): RedirectResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'description' => 'required|string',
                'category_id' => 'nullable',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            $course = Course::findOrFail($id);

            // Resolve category gracefully
            $categoryId = $request->filled('category_id') ? (int) $request->category_id : $course->category_id;
            if (!$categoryId) {
                $defaultCat = CourseCategory::first();
                $categoryId = $defaultCat ? $defaultCat->id : 1;
            }

            $thumbnailPath = $course->thumbnail;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time() . '_course_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $filename);
                $thumbnailPath = 'images/' . $filename;
            } elseif ($request->filled('preset_thumbnail') && file_exists(public_path($request->preset_thumbnail))) {
                $thumbnailPath = $request->preset_thumbnail;
            }

            $slug = Str::slug($request->title);
            if ($slug !== $course->slug && Course::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug .= '-' . rand(100, 999);
            }

            $course->update([
                'category_id' => $categoryId,
                'title' => $request->title,
                'slug' => $slug,
                'subtitle' => $request->subtitle ?: $request->title,
                'description' => $request->description,
                'thumbnail' => $thumbnailPath,
                'preview_video_url' => $request->preview_video_url ?: $course->preview_video_url,
                'price' => (float) $request->price,
                'sale_price' => $request->filled('sale_price') ? (float) $request->sale_price : (float) $request->price,
                'is_free' => $request->has('is_free') ? 1 : 0,
                'duration_weeks' => $request->duration_weeks ? (int) $request->duration_weeks : $course->duration_weeks,
                'level' => $request->level ?: $course->level,
                'status' => $request->status ?: $course->status,
            ]);

            return redirect(admin_url('dashboard?tab=courseTab'))->with('success', 'Course "' . $course->title . '" updated successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=courseTab'))->with('error', 'Error updating course: ' . $e->getMessage());
        }
    }


    /**
     * Toggle course status (published <-> draft)
     */
    public function toggleCourseStatus(int $id): RedirectResponse
    {
        try {
            $course = Course::findOrFail($id);
            $newStatus = $course->status === 'published' ? 'draft' : 'published';
            $course->update(['status' => $newStatus]);

            return redirect(admin_url('dashboard?tab=courseTab'))->with('success', 'Course status changed to ' . ucfirst($newStatus) . '!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=courseTab'))->with('error', 'Error toggling status: ' . $e->getMessage());
        }
    }

    /**
     * Delete course
     */
    public function destroyCourse(int $id): RedirectResponse
    {
        try {
            $course = Course::findOrFail($id);
            $course->delete();
            return redirect(admin_url('dashboard?tab=courseTab'))->with('success', 'Course removed successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=courseTab'))->with('error', 'Error deleting course: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // 3. ACTIVE STUDENT & COURSE ENROLLMENT MANAGEMENT
    // =========================================================================

    /**
     * Admin: Enroll / Assign Student to Course with Custom Fee & Payment Details
     */
    public function enrollStudent(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'user_id' => 'required',
                'course_id' => 'required',
                'status' => 'nullable|string',
                'program_days' => 'nullable|string',
                'fee_total' => 'nullable|numeric|min:0',
                'fee_paid' => 'nullable|numeric|min:0',
                'fee_due' => 'nullable|numeric|min:0',
                'fee_status' => 'nullable|string',
                'payment_method' => 'nullable|string',
                'payment_notes' => 'nullable|string',
                'due_date' => 'nullable|date',
            ]);

            $userId = (int) $request->user_id;
            $courseId = (int) $request->course_id;
            $status = $request->status ?: 'active';
            $programDays = $request->filled('program_days') ? $request->program_days : 'Regular Standard Track';

            $user = User::findOrFail($userId);
            $course = Course::findOrFail($courseId);

            // Compute fees
            $defaultCoursePrice = (float) ($course->sale_price ?: $course->price ?: 0);
            $feeTotal = $request->filled('fee_total') ? (float) $request->fee_total : ($request->filled('program_price') ? (float) $request->program_price : $defaultCoursePrice);
            $feePaid = $request->filled('fee_paid') ? (float) $request->fee_paid : 0.00;

            if ($request->filled('fee_due')) {
                $feeDue = (float) $request->fee_due;
            } else {
                $feeDue = max(0.00, $feeTotal - $feePaid);
            }

            if ($request->filled('fee_status')) {
                $feeStatus = strtolower($request->fee_status);
            } else {
                if ($feeDue <= 0 && $feeTotal > 0) {
                    $feeStatus = 'paid';
                } elseif ($feePaid > 0 && $feeDue > 0) {
                    $feeStatus = 'partial';
                } elseif ($feeTotal == 0) {
                    $feeStatus = 'paid';
                } else {
                    $feeStatus = 'due';
                }
            }

            $paymentMethod = $request->filled('payment_method') ? $request->payment_method : 'Cash';
            $paymentNotes = $request->payment_notes;
            $dueDate = $request->filled('due_date') ? $request->due_date : null;

            // Check if enrollment already exists
            $enrollment = Enrollment::where('user_id', $userId)
                ->where('course_id', $courseId)
                ->first();

            $enrollmentData = [
                'status' => $status,
                'program_days' => $programDays,
                'program_price' => $feeTotal,
                'fee_total' => $feeTotal,
                'fee_paid' => $feePaid,
                'fee_due' => $feeDue,
                'fee_status' => $feeStatus,
                'payment_method' => $paymentMethod,
                'payment_notes' => $paymentNotes,
                'due_date' => $dueDate,
            ];

            if ($enrollment) {
                $enrollment->update($enrollmentData);
            } else {
                $enrollmentData['user_id'] = $userId;
                $enrollmentData['course_id'] = $courseId;
                $enrollmentData['enrolled_at'] = now();
                $enrollment = Enrollment::create($enrollmentData);
            }

            // Also initialize or update course progress so student sees active course
            if (Schema::hasTable('course_progress')) {
                $existingProgress = DB::table('course_progress')
                    ->where('user_id', $userId)
                    ->where('course_id', $courseId)
                    ->first();

                if (!$existingProgress) {
                    DB::table('course_progress')->insert([
                        'user_id' => $userId,
                        'course_id' => $courseId,
                        'completed_lessons_count' => 0,
                        'total_lessons_count' => 12,
                        'percentage' => $status === 'completed' ? 100.00 : 0.00,
                        'is_completed' => $status === 'completed' ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('course_progress')
                        ->where('user_id', $userId)
                        ->where('course_id', $courseId)
                        ->update([
                            'is_completed' => $status === 'completed' ? 1 : 0,
                            'percentage' => $status === 'completed' ? 100.00 : ($existingProgress->percentage ?: 0.00),
                            'updated_at' => now(),
                        ]);
                }
            }

            return redirect(admin_url('dashboard?tab=studentTab'))->with('success', 'Student "' . $user->name . '" successfully enrolled in "' . $course->title . '" with Fee status: ' . strtoupper($feeStatus) . ' (Due: ₹' . number_format($feeDue) . ')!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=studentTab'))->with('error', 'Error enrolling student: ' . $e->getMessage());
        }
    }

    /**
     * Get single enrollment data for edit modal (AJAX)
     */
    public function getEnrollmentData(int $id): JsonResponse
    {
        try {
            $enrollment = Enrollment::with(['user', 'course'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $enrollment->id,
                    'user_id' => $enrollment->user_id,
                    'student_name' => $enrollment->user?->name ?? 'Unknown Student',
                    'student_email' => $enrollment->user?->email ?? '',
                    'course_id' => $enrollment->course_id,
                    'course_title' => $enrollment->course?->title ?? 'Unknown Course',
                    'status' => $enrollment->status,
                    'program_days' => $enrollment->program_days,
                    'fee_total' => $enrollment->effective_fee_total,
                    'fee_paid' => $enrollment->effective_fee_paid,
                    'fee_due' => $enrollment->effective_fee_due,
                    'fee_status' => $enrollment->effective_fee_status,
                    'payment_method' => $enrollment->payment_method ?: 'Cash',
                    'payment_notes' => $enrollment->payment_notes ?: '',
                    'due_date' => $enrollment->due_date ? Carbon::parse($enrollment->due_date)->format('Y-m-d') : '',
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Enrollment not found: ' . $e->getMessage()], 404);
        }
    }

    /**
     * Admin: Update Student Enrollment & Fee Records
     */
    public function updateEnrollment(Request $request, int $id): RedirectResponse
    {
        try {
            $enrollment = Enrollment::with(['user', 'course'])->findOrFail($id);

            $status = $request->filled('status') ? $request->status : $enrollment->status;
            $programDays = $request->filled('program_days') ? $request->program_days : $enrollment->program_days;

            $feeTotal = $request->filled('fee_total') ? (float) $request->fee_total : $enrollment->effective_fee_total;
            $feePaid = $request->filled('fee_paid') ? (float) $request->fee_paid : $enrollment->effective_fee_paid;

            if ($request->filled('fee_due')) {
                $feeDue = (float) $request->fee_due;
            } else {
                $feeDue = max(0.00, $feeTotal - $feePaid);
            }

            if ($request->filled('fee_status')) {
                $feeStatus = strtolower($request->fee_status);
            } else {
                $feeStatus = ($feeDue <= 0 && $feeTotal > 0) ? 'paid' : ($feePaid > 0 && $feeDue > 0 ? 'partial' : ($feeTotal == 0 ? 'paid' : 'due'));
            }

            $enrollment->update([
                'status' => $status,
                'program_days' => $programDays,
                'program_price' => $feeTotal,
                'fee_total' => $feeTotal,
                'fee_paid' => $feePaid,
                'fee_due' => $feeDue,
                'fee_status' => $feeStatus,
                'payment_method' => $request->filled('payment_method') ? $request->payment_method : ($enrollment->payment_method ?: 'Cash'),
                'payment_notes' => $request->filled('payment_notes') ? $request->payment_notes : $enrollment->payment_notes,
                'due_date' => $request->filled('due_date') ? $request->due_date : $enrollment->due_date,
            ]);

            // Sync progress completed state
            if (Schema::hasTable('course_progress')) {
                DB::table('course_progress')
                    ->where('user_id', $enrollment->user_id)
                    ->where('course_id', $enrollment->course_id)
                    ->update([
                        'is_completed' => $status === 'completed' ? 1 : 0,
                        'percentage' => $status === 'completed' ? 100.00 : 25.00,
                        'updated_at' => now(),
                    ]);
            }

            return redirect(admin_url('dashboard?tab=studentTab'))->with('success', 'Student enrollment & fee records updated successfully (Due: ₹' . number_format($feeDue) . ')!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=studentTab'))->with('error', 'Error updating enrollment: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Verify Manual / Offline Payment & Unlock All Course Modules
     */
    public function verifyManualPayment(Request $request, int $id): JsonResponse|RedirectResponse
    {
        try {
            $enrollment = Enrollment::with(['user', 'course'])->findOrFail($id);
            $totalFee = $enrollment->effective_fee_total;

            $enrollment->update([
                'status' => 'active',
                'fee_status' => 'paid',
                'fee_paid' => $totalFee,
                'fee_due' => 0.00,
                'enrolled_at' => $enrollment->enrolled_at ?: now(),
                'payment_notes' => ($enrollment->payment_notes ? $enrollment->payment_notes . ' | ' : '') . 'Manual payment verified by admin on ' . now()->format('d M Y, h:i A'),
            ]);

            // Unlock course progress and make active
            if (Schema::hasTable('course_progress')) {
                DB::table('course_progress')->updateOrInsert(
                    ['user_id' => $enrollment->user_id, 'course_id' => $enrollment->course_id],
                    [
                        'completed_lessons_count' => 0,
                        'total_lessons_count' => 12,
                        'percentage' => 0.00,
                        'is_completed' => 0,
                        'updated_at' => now(),
                    ]
                );
            }

            $studentName = $enrollment->user?->name ?? 'Student';
            $courseTitle = $enrollment->course?->title ?? 'Course';
            $msg = "✓ Payment verified for {$studentName}! {$courseTitle} is fully activated and all modules are unlocked.";

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'enrollment_id' => $enrollment->id,
                    'fee_status' => 'paid',
                    'fee_paid' => $totalFee,
                    'fee_due' => 0.00,
                    'status' => 'active',
                ]);
            }

            return redirect(admin_url('dashboard?tab=dashboardTab'))->with('success', $msg);
        } catch (\Throwable $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
            }
            return redirect(admin_url('dashboard?tab=dashboardTab'))->with('error', 'Error verifying payment: ' . $e->getMessage());
        }
    }



    /**
     * Admin: Delete / Revoke Student Enrollment
     */
    public function destroyEnrollment(int $id): RedirectResponse
    {
        try {
            $enrollment = Enrollment::findOrFail($id);
            $userId = $enrollment->user_id;
            $courseId = $enrollment->course_id;

            $enrollment->delete();

            // Also clean up course progress
            if (Schema::hasTable('course_progress')) {
                DB::table('course_progress')
                    ->where('user_id', $userId)
                    ->where('course_id', $courseId)
                    ->delete();
            }

            return redirect(admin_url('dashboard?tab=studentTab'))->with('success', 'Student enrollment revoked successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=studentTab'))->with('error', 'Error revoking enrollment: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // 4. PLACEMENT & PLACED STUDENTS MANAGEMENT
    // =========================================================================

    /**
     * Store new Placed Student
     */
    public function storePlacedStudent(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'role' => 'required|string|max:255',
                'company_name' => 'required|string|max:255',
                'package_ctc' => 'required|string|max:100',
                'course_name' => 'nullable|string|max:255',
                'batch' => 'nullable|string|max:100',
                'placement_year' => 'nullable|string|max:20',
                'testimonial' => 'nullable|string|max:2000',
                'linkedin_url' => 'nullable|string|max:255',
                'sort_order' => 'nullable|integer',
            ]);

            $studentImage = 'images/abhishek.png';
            if ($request->hasFile('student_image_file')) {
                $file = $request->file('student_image_file');
                $filename = 'placed_' . time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $filename);
                $studentImage = 'images/' . $filename;
            } elseif ($request->filled('student_image')) {
                $studentImage = trim($request->student_image);
            }

            $companyLogo = 'images/logo.png';
            if ($request->hasFile('company_logo_file')) {
                $file = $request->file('company_logo_file');
                $filename = 'company_' . time() . '_' . Str::slug($request->company_name) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $filename);
                $companyLogo = 'images/' . $filename;
            } elseif ($request->filled('company_logo')) {
                $companyLogo = trim($request->company_logo);
            }

            PlacedStudent::create([
                'name' => $validated['name'],
                'role' => $validated['role'],
                'company_name' => $validated['company_name'],
                'company_logo' => $companyLogo,
                'package_ctc' => $validated['package_ctc'],
                'course_name' => !empty($validated['course_name']) ? $validated['course_name'] : 'Full Stack Web Development',
                'batch' => !empty($validated['batch']) ? $validated['batch'] : date('Y') . ' Batch',
                'placement_year' => !empty($validated['placement_year']) ? $validated['placement_year'] : date('Y'),
                'student_image' => $studentImage,
                'testimonial' => !empty($validated['testimonial']) ? $validated['testimonial'] : 'Secured dream tech career with Netcoder Placement Guarantee.',
                'linkedin_url' => $validated['linkedin_url'] ?? null,
                'is_featured' => $request->has('is_featured') ? (bool)$request->is_featured : true,
                'sort_order' => (int)($request->sort_order ?? 0),
            ]);

            return redirect(admin_url('dashboard?tab=placementTab'))->with('success', 'Placed Student "' . $validated['name'] . '" added successfully to Wall of Fame!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=placementTab'))->with('error', 'Error adding placed student: ' . $e->getMessage());
        }
    }

    /**
     * Get single Placed Student data for AJAX edit modal
     */
    public function getPlacedStudentData(int $id): JsonResponse
    {
        try {
            $student = PlacedStudent::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $student,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Student record not found: ' . $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Update existing Placed Student
     */
    public function updatePlacedStudent(Request $request, int $id): RedirectResponse
    {
        try {
            $student = PlacedStudent::findOrFail($id);
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'role' => 'required|string|max:255',
                'company_name' => 'required|string|max:255',
                'package_ctc' => 'required|string|max:100',
                'course_name' => 'nullable|string|max:255',
                'batch' => 'nullable|string|max:100',
                'placement_year' => 'nullable|string|max:20',
                'testimonial' => 'nullable|string|max:2000',
                'linkedin_url' => 'nullable|string|max:255',
                'sort_order' => 'nullable|integer',
            ]);

            $studentImage = $student->student_image;
            if ($request->hasFile('student_image_file')) {
                $file = $request->file('student_image_file');
                $filename = 'placed_' . time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $filename);
                $studentImage = 'images/' . $filename;
            } elseif ($request->filled('student_image')) {
                $studentImage = trim($request->student_image);
            }

            $companyLogo = $student->company_logo;
            if ($request->hasFile('company_logo_file')) {
                $file = $request->file('company_logo_file');
                $filename = 'company_' . time() . '_' . Str::slug($request->company_name) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $filename);
                $companyLogo = 'images/' . $filename;
            } elseif ($request->filled('company_logo')) {
                $companyLogo = trim($request->company_logo);
            }

            $student->update([
                'name' => $validated['name'],
                'role' => $validated['role'],
                'company_name' => $validated['company_name'],
                'company_logo' => $companyLogo,
                'package_ctc' => $validated['package_ctc'],
                'course_name' => !empty($validated['course_name']) ? $validated['course_name'] : $student->course_name,
                'batch' => !empty($validated['batch']) ? $validated['batch'] : $student->batch,
                'placement_year' => !empty($validated['placement_year']) ? $validated['placement_year'] : $student->placement_year,
                'student_image' => $studentImage,
                'testimonial' => !empty($validated['testimonial']) ? $validated['testimonial'] : $student->testimonial,
                'linkedin_url' => $validated['linkedin_url'] ?? $student->linkedin_url,
                'is_featured' => $request->has('is_featured') ? (bool)$request->is_featured : $student->is_featured,
                'sort_order' => (int)($request->sort_order ?? $student->sort_order),
            ]);

            return redirect(admin_url('dashboard?tab=placementTab'))->with('success', 'Placed Student "' . $student->name . '" updated successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=placementTab'))->with('error', 'Error updating placed student: ' . $e->getMessage());
        }
    }

    /**
     * Delete Placed Student
     */
    public function destroyPlacedStudent(int $id): RedirectResponse
    {
        try {
            $student = PlacedStudent::findOrFail($id);
            $name = $student->name;
            $student->delete();
            return redirect(admin_url('dashboard?tab=placementTab'))->with('success', 'Placed student "' . $name . '" removed successfully!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=placementTab'))->with('error', 'Error deleting student: ' . $e->getMessage());
        }
    }

    /**
     * Update Placement Candidate Application Status
     */
    public function updatePlacementApplicationStatus(Request $request, int $id): RedirectResponse
    {
        try {
            $status = $request->input('status', 'submitted');
            DB::table('placement_applications')
                ->where('id', $id)
                ->update([
                    'status' => $status,
                    'updated_at' => now(),
                ]);

            return redirect(admin_url('dashboard?tab=placementTab'))->with('success', 'Application #' . $id . ' status updated to "' . ucfirst(str_replace('_', ' ', $status)) . '"!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=placementTab'))->with('error', 'Error updating application status: ' . $e->getMessage());
        }
    }

    /**
     * Delete Placement Candidate Application
     */
    public function destroyPlacementApplication(int $id): RedirectResponse
    {
        try {
            DB::table('placement_applications')->where('id', $id)->delete();
            return redirect(admin_url('dashboard?tab=placementTab'))->with('success', 'Placement application #' . $id . ' deleted successfully.');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=placementTab'))->with('error', 'Error deleting application: ' . $e->getMessage());
        }
    }

    /**
     * One-Click Enroll Placement Applicant into LMS Courses
     */
    public function enrollPlacementApplication(int $id): RedirectResponse
    {
        try {
            $app = DB::table('placement_applications')->where('id', $id)->first();
            if (!$app) {
                return redirect(admin_url('dashboard?tab=placementTab'))->with('error', 'Application not found.');
            }

            // Ensure user exists
            $user = User::where('email', $app->email)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $app->full_name,
                    'email' => $app->email,
                    'phone' => $app->phone,
                    'password' => Hash::make('Netcoder@' . rand(1000, 9999)),
                    'role' => 'student',
                    'status' => 'active',
                    'avatar' => 'images/abhishek.png',
                ]);
            }

            // Find course
            $course = null;
            if (!empty($app->course_slug)) {
                $course = Course::where('slug', $app->course_slug)->first();
            }
            if (!$course) {
                $course = Course::first();
            }

            if ($course) {
                Enrollment::updateOrCreate(
                    ['user_id' => $user->id, 'course_id' => $course->id],
                    [
                        'status' => 'active',
                        'program_days' => $app->target_role ?: '100% Placement Track',
                        'program_price' => 12000,
                        'fee_total' => 12000,
                        'fee_paid' => 12000,
                        'fee_due' => 0.00,
                        'fee_status' => 'paid',
                        'payment_method' => 'Scholarship / Placement Guarantee',
                        'enrolled_at' => now(),
                    ]
                );

                if (Schema::hasTable('course_progress')) {
                    DB::table('course_progress')->updateOrInsert(
                        ['user_id' => $user->id, 'course_id' => $course->id],
                        ['is_completed' => 0, 'percentage' => 15.00, 'updated_at' => now()]
                    );
                }
            }

            DB::table('placement_applications')->where('id', $id)->update(['status' => 'shortlisted', 'updated_at' => now()]);

            return redirect(admin_url('dashboard?tab=placementTab'))->with('success', 'Student "' . $app->full_name . '" successfully enrolled in ' . ($course ? $course->title : 'Placement Track') . '!');
        } catch (\Throwable $e) {
            return redirect(admin_url('dashboard?tab=placementTab'))->with('error', 'Enrollment failed: ' . $e->getMessage());
        }
    }
}

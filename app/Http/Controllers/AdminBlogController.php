<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogSection;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminBlogController extends Controller
{
    public function index(Request $request)
    {
        $edit_blog = null;
        try {
            if ($request->has('edit_id')) {
                $edit_blog = Blog::with('sections')->find($request->edit_id);
            }
        } catch (\Throwable $e) {
            $edit_blog = null;
        }

        try {
            // Blog Stats
            $totalBlogs = Blog::count();
            $totalSections = BlogSection::count();
            $uniqueAuthors = Blog::distinct('author')->count('author');
            
            $tagsSet = [];
            $blogsWithTags = Blog::select('tags')->get();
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

            // Blogs list
            $blogs = Blog::orderBy('id', 'desc')->get();

            // All Courses list for Admin Course Manager
            $courses = Schema::hasTable('courses') ? Course::orderBy('id', 'desc')->get() : collect();
            $categories = Schema::hasTable('course_categories') ? CourseCategory::all() : collect();

            // LMS & DB Control Stats
            $dbStats = [
                'users' => Schema::hasTable('users') ? DB::table('users')->count() : 0,
                'courses' => Schema::hasTable('courses') ? DB::table('courses')->count() : 0,
                'enrollments' => Schema::hasTable('enrollments') ? DB::table('enrollments')->count() : 0,
                'quizzes' => Schema::hasTable('quizzes') ? DB::table('quizzes')->count() : 0,
                'orders' => Schema::hasTable('orders') ? DB::table('orders')->count() : 0,
                'payments' => Schema::hasTable('payments') ? DB::table('payments')->count() : 0,
                'certificates' => Schema::hasTable('certificates') ? DB::table('certificates')->count() : 0,
                'php_version' => PHP_VERSION,
                'db_name' => DB::connection()->getDatabaseName(),
            ];

        } catch (\Throwable $e) {
            $totalBlogs = 0;
            $totalSections = 0;
            $uniqueAuthors = 0;
            $totalTags = 0;
            $blogs = collect();
            $courses = collect();
            $categories = collect();
            $dbStats = [
                'users' => 0, 'courses' => 0, 'enrollments' => 0,
                'quizzes' => 0, 'orders' => 0, 'payments' => 0, 'certificates' => 0,
                'php_version' => PHP_VERSION, 'db_name' => 'MySQL/SQLite'
            ];
        }

        return view('admin.dashboard', compact('blogs', 'edit_blog', 'totalBlogs', 'totalSections', 'uniqueAuthors', 'totalTags', 'dbStats', 'courses', 'categories'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'required|string',
                'content' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'video_url' => 'nullable|string',
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/blogs'), $filename);
                $imagePath = 'uploads/blogs/' . $filename;
            }

            $blog = Blog::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title) . '-' . rand(100, 999),
                'excerpt' => $request->excerpt,
                'main_content' => $request->content ?: '',
                'main_image' => $imagePath,
                'author' => $request->author ?: 'Netcoder Admin',
                'date_posted' => now()->format('Y-m-d'),
                'status' => 'published',
            ]);

            // Save rich dynamic sections (H1, H2, H3, Paragraphs, Images, Video URLs)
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
                            $sFile->move(public_path('uploads/blogs'), $sFilename);
                            $sImagePath = 'uploads/blogs/' . $sFilename;
                        }

                        // Store section title with heading tag if specified
                        $hTag = $request->section_heading_types[$index] ?? 'h2';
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

            return redirect('/admin/dashboard')->with('success', 'Rich Blog Article published successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error creating blog: ' . $e->getMessage());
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
            ]);

            $imagePath = $blog->main_image;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/blogs'), $filename);
                $imagePath = 'uploads/blogs/' . $filename;
            }

            $blog->update([
                'title' => $request->title,
                'excerpt' => $request->excerpt,
                'main_content' => $request->content ?: '',
                'main_image' => $imagePath,
            ]);

            return redirect('/admin/dashboard')->with('success', 'Blog article updated successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error updating blog: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $blog->delete();
            return redirect('/admin/dashboard')->with('success', 'Blog article deleted successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error deleting blog: ' . $e->getMessage());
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
}

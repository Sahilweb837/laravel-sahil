<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogSection;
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
            // Stats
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
            $dbStats = [
                'users' => 0, 'courses' => 0, 'enrollments' => 0,
                'quizzes' => 0, 'orders' => 0, 'payments' => 0, 'certificates' => 0,
                'php_version' => PHP_VERSION, 'db_name' => 'MySQL/SQLite'
            ];
        }

        return view('admin.dashboard', compact('blogs', 'edit_blog', 'totalBlogs', 'totalSections', 'uniqueAuthors', 'totalTags', 'dbStats'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'required|string',
                'content' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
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
                'author' => 'Netcoder Admin',
                'date_posted' => now()->format('Y-m-d'),
                'status' => 'published',
            ]);

            // Save dynamically added sections
            if ($request->has('section_titles')) {
                $titles = $request->section_titles;
                $contents = $request->section_contents ?? [];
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

                        BlogSection::create([
                            'blog_id' => $blog->id,
                            'section_title' => $sTitle,
                            'section_content' => $contents[$index] ?? '',
                            'section_image' => $sImagePath,
                        ]);
                    }
                }
            }

            return redirect('/admin/dashboard')->with('success', 'Blog article published successfully!');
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

            // Add new sections if provided
            if ($request->has('section_titles')) {
                $titles = $request->section_titles;
                $contents = $request->section_contents ?? [];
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

                        BlogSection::create([
                            'blog_id' => $blog->id,
                            'section_title' => $sTitle,
                            'section_content' => $contents[$index] ?? '',
                            'section_image' => $sImagePath,
                        ]);
                    }
                }
            }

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

    public function deleteSection($id)
    {
        try {
            $section = BlogSection::findOrFail($id);
            $blog_id = $section->blog_id;
            $section->delete();
            return redirect('/admin/dashboard?edit_id=' . $blog_id)->with('success', 'Section deleted successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error deleting section: ' . $e->getMessage());
        }
    }
}

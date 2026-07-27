<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogSection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        } catch (\Throwable $e) {
            $totalBlogs = 0;
            $totalSections = 0;
            $uniqueAuthors = 0;
            $totalTags = 0;
            $blogs = collect();
        }

        return view('admin.dashboard', compact('blogs', 'edit_blog', 'totalBlogs', 'totalSections', 'uniqueAuthors', 'totalTags'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'nullable|string',
                'excerpt' => 'nullable|string',
            ]);
            $title = $request->input('title');
            $originalSlug = Str::slug($title);
            if (empty($originalSlug)) {
                $originalSlug = 'post-' . time();
            }
            $slug = $originalSlug;
            $count = 1;
            while (Blog::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }

            $uploadDir = public_path('uploads/blog_images');
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $main_image_path = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_main_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $file->move($uploadDir, $filename);
                $main_image_path = 'uploads/blog_images/' . $filename;
            }

            $contentStr = strip_tags(($request->input('content') ?: '') . ' ' . ($request->input('excerpt') ?: ''));
            $wordCount = str_word_count($contentStr);
            $readingTime = max(1, (int) ceil($wordCount / 200));

            $blog = Blog::create([
                'title' => $title,
                'slug' => $slug,
                'main_content' => $request->input('content'),
                'excerpt' => $request->input('excerpt'),
                'main_image' => $main_image_path,
                'author' => $request->input('author') ?: 'Admin',
                'tags' => $request->input('tags'),
                'category' => $request->input('category') ?: 'Uncategorized',
                'status' => $request->input('status') ?: 'published',
                'reading_time' => $readingTime,
                'meta_title' => $request->input('meta_title') ?: $title,
                'meta_description' => $request->input('meta_description') ?: $request->input('excerpt'),
                'meta_keywords' => $request->input('meta_keywords') ?: $request->input('tags'),
                'canonical_url' => $request->input('canonical_url'),
                'date_posted' => now()->format('Y-m-d')
            ]);

            // Save new sections
            if ($request->has('section_title')) {
                $section_titles = $request->input('section_title');
                $section_contents = $request->input('section_content');
                
                for ($i = 0; $i < count($section_titles); $i++) {
                    $s_title = trim($section_titles[$i]);
                    $s_content = trim($section_contents[$i] ?? '');
                    $s_image_path = null;

                    if ($request->hasFile("section_image.$i")) {
                        $file = $request->file("section_image.$i");
                        $filename = time() . "_sec{$i}_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                        $file->move($uploadDir, $filename);
                        $s_image_path = 'uploads/blog_images/' . $filename;
                    }

                    if (!empty($s_title) || !empty($s_content) || !empty($s_image_path)) {
                        BlogSection::create([
                            'blog_id' => $blog->id,
                            'section_title' => $s_title,
                            'section_content' => $s_content,
                            'section_image' => $s_image_path,
                        ]);
                    }
                }
            }

            $this->generateBladeFile($blog);

            return redirect('/admin/dashboard')->with('success', 'Blog post published successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error publishing post: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'nullable|string',
                'excerpt' => 'nullable|string',
            ]);
            $blog = Blog::findOrFail($id);
            $title = $request->input('title');
            // Keep existing slug to prevent 404 redirects when title changes
            $slug = $blog->slug;
            if (empty($slug)) {
                $slug = Str::slug($title);
            }
            if (empty($slug)) {
                $slug = 'post-' . time() . '-' . Str::random(5);
            }

            $uploadDir = public_path('uploads/blog_images');
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $main_image_path = $request->input('current_image_path');
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_main_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $file->move($uploadDir, $filename);
                
                // Delete old image
                if ($main_image_path && file_exists(public_path($main_image_path))) {
                    @unlink(public_path($main_image_path));
                }
                $main_image_path = 'uploads/blog_images/' . $filename;
            }

            $blog->update([
                'title' => $title,
                'slug' => $slug,
                'main_content' => $request->input('content'),
                'excerpt' => $request->input('excerpt'),
                'main_image' => $main_image_path,
                'author' => $request->input('author') ?: 'Admin',
                'tags' => $request->input('tags'),
                'category' => $request->input('category') ?: 'Uncategorized',
                'status' => $request->input('status') ?: 'published',
            ]);

            // Save new sections
            if ($request->has('section_title')) {
                $section_titles = $request->input('section_title');
                $section_contents = $request->input('section_content');
                
                for ($i = 0; $i < count($section_titles); $i++) {
                    $s_title = trim($section_titles[$i]);
                    $s_content = trim($section_contents[$i] ?? '');
                    $s_image_path = null;

                    if ($request->hasFile("section_image.$i")) {
                        $file = $request->file("section_image.$i");
                        $filename = time() . "_sec{$i}_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                        $file->move($uploadDir, $filename);
                        $s_image_path = 'uploads/blog_images/' . $filename;
                    }

                    if (!empty($s_title) || !empty($s_content) || !empty($s_image_path)) {
                        BlogSection::create([
                            'blog_id' => $blog->id,
                            'section_title' => $s_title,
                            'section_content' => $s_content,
                            'section_image' => $s_image_path,
                        ]);
                    }
                }
            }

            $this->generateBladeFile($blog);

            return redirect('/admin/dashboard')->with('success', 'Blog post updated successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error updating post: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            
            // Delete main image
            if ($blog->main_image && file_exists(public_path($blog->main_image))) {
                @unlink(public_path($blog->main_image));
            }

            // Delete section images
            foreach ($blog->sections as $sec) {
                if ($sec->section_image && file_exists(public_path($sec->section_image))) {
                    @unlink(public_path($sec->section_image));
                }
            }

            $this->removeBladeFile($blog);
            $blog->delete();

            return redirect('/admin/dashboard')->with('success', 'Blog post deleted successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error deleting post: ' . $e->getMessage());
        }
    }

    private function generateBladeFile(Blog $blog)
    {
        try {
            $blogsDir = resource_path('views/blogs');
            if (!file_exists($blogsDir)) {
                @mkdir($blogsDir, 0777, true);
            }

            $slug = $blog->slug ?: $blog->id;
            $filename = $blogsDir . '/' . $slug . '.blade.php';

            $content = "@extends('layouts.app')\n\n";
            $content .= "@section('title', " . var_export(($blog->title ?: 'Blog Post') . ' | Netcoder Technology', true) . ")\n";
            $content .= "@section('meta_description', " . var_export(\Illuminate\Support\Str::limit(strip_tags($blog->excerpt ?: $blog->main_content), 160), true) . ")\n\n";
            $content .= "@section('content')\n";
            $content .= "@php \$blog = \\App\\Models\\Blog::with('sections')->find(" . $blog->id . "); @endphp\n";
            $content .= "@if(\$blog)\n";
            $content .= "    @include('blogs.show', ['blog' => \$blog])\n";
            $content .= "@else\n";
            $content .= "    <div class=\"container\" style=\"padding: 50px 20px; text-align: center;\"><h3>Blog Post Not Found</h3></div>\n";
            $content .= "@endif\n";
            $content .= "@endsection\n";

            file_put_contents($filename, $content);
        } catch (\Throwable $e) {
            // Silently ignore blade generation errors to prevent blocking admin operations
        }
    }

    private function removeBladeFile(Blog $blog)
    {
        try {
            $slug = $blog->slug ?: $blog->id;
            $filename = resource_path('views/blogs/' . $slug . '.blade.php');
            if (file_exists($filename)) {
                @unlink($filename);
            }
        } catch (\Throwable $e) {
            // Silently ignore
        }
    }

    public function destroySection(Request $request, $section_id)
    {
        try {
            $section = BlogSection::findOrFail($section_id);
            $blog_id = $section->blog_id;

            if ($section->section_image && file_exists(public_path($section->section_image))) {
                @unlink(public_path($section->section_image));
            }

            $section->delete();

            return redirect("/admin/dashboard?edit_id={$blog_id}")->with('success', 'Section deleted successfully!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error deleting section: ' . $e->getMessage());
        }
    }
}

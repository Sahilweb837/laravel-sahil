<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogSection;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Tag;
use App\Services\BlogBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class AdminBlogController extends Controller
{
    private function blogHasPublishedAtColumn(): bool
    {
        return Schema::hasColumn('blogs', 'published_at');
    }

    /**
     * Path for storing local admin settings (e.g. OpenAI API Key)
     */
    private function getSettingsPath()
    {
        return storage_path('app/admin_settings.json');
    }

    /**
     * Retrieve a setting value
     */
    private function getSetting($key, $default = null)
    {
        try {
            $path = $this->getSettingsPath();
            if (File::exists($path)) {
                $data = json_decode(File::get($path), true);
                return $data[$key] ?? $default;
            }
        } catch (\Throwable $e) {}
        return env(strtoupper($key), $default);
    }

    /**
     * Store a setting value
     */
    private function saveSetting($key, $value)
    {
        try {
            $path = $this->getSettingsPath();
            $data = [];
            if (File::exists($path)) {
                $data = json_decode(File::get($path), true) ?: [];
            } else {
                $dir = dirname($path);
                if (!File::isDirectory($dir)) {
                    File::makeDirectory($dir, 0755, true);
                }
            }
            $data[$key] = $value;
            File::put($path, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function index(Request $request)
    {
        // Run automated daily backup check
        BlogBackupService::ensureDailyBackup();

        $edit_blog = null;
        try {
            if ($request->has('edit_id')) {
                $edit_blog = Blog::with('sections')->find($request->edit_id);
            }
        } catch (\Throwable $e) {
            $edit_blog = null;
        }

        try {
            // Real-Time DB Analytics for Blogs (published only)
            $totalBlogs    = Blog::where('status', 'published')->count();
            $totalSections = BlogSection::count();
            $totalViews    = Blog::where('status', 'published')->sum('views') ?: 0;
            $uniqueAuthors = Blog::where('status', 'published')->distinct('author')->count('author');
            
            // Top viewed blogs in DB (published only)
            $topBlogs = Blog::where('status', 'published')->orderBy('views', 'desc')->limit(6)->get();

            $tagsSet = [];
            $blogsWithTags = Blog::where('status', 'published')->select('tags')->get();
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

            // The admin must be able to manage both published articles and drafts.
            $blogs = Blog::orderBy('id', 'desc')->get();

            // Categories list
            $categoriesList = Schema::hasTable('categories') ? Category::all() : collect();

            // All Courses list for Admin Course Manager
            $courses = Schema::hasTable('courses') ? Course::orderBy('id', 'desc')->get() : collect();
            $courseCategories = Schema::hasTable('course_categories') ? CourseCategory::all() : collect();

            // LMS & DB Control Stats
            $dbStats = [
                'users'        => Schema::hasTable('users')        ? DB::table('users')->count()        : 0,
                'courses'      => Schema::hasTable('courses')      ? DB::table('courses')->count()      : 0,
                'enrollments'  => Schema::hasTable('enrollments')  ? DB::table('enrollments')->count()  : 0,
                'quizzes'      => Schema::hasTable('quizzes')      ? DB::table('quizzes')->count()      : 0,
                'orders'       => Schema::hasTable('orders')       ? DB::table('orders')->count()       : 0,
                'payments'     => Schema::hasTable('payments')     ? DB::table('payments')->count()     : 0,
                'certificates' => Schema::hasTable('certificates') ? DB::table('certificates')->count() : 0,
                'php_version'  => PHP_VERSION,
                'db_name'      => DB::connection()->getDatabaseName(),
            ];

            // OpenAI API Key Status
            $hasOpenAiKey = !empty($this->getSetting('openai_api_key')) || !empty(env('OPENAI_API_KEY'));

            // Backups List
            $backups = BlogBackupService::listBackups();

            // ── Feedback data for inline dashboard tab ──────────────────────
            \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();

            $feedbackQuery = Schema::hasTable('seminar_feedback')
                ? \App\Models\Feedback::query()
                : null;

            $fbCourseList = collect();

            if ($feedbackQuery) {
                try {
                    $fbCourseList = \App\Models\Feedback::select('course')->distinct()->pluck('course')->filter();
                } catch (\Throwable $e) {}

                // Search query: name, email, phone, course, semester, suggestions, heard_about
                if ($request->filled('fb_search')) {
                    $s = trim($request->fb_search);
                    $feedbackQuery->where(function ($q) use ($s) {
                        $q->where('student_name', 'like', "%{$s}%")
                          ->orWhere('email', 'like', "%{$s}%")
                          ->orWhere('contact_number', 'like', "%{$s}%")
                          ->orWhere('course', 'like', "%{$s}%")
                          ->orWhere('semester', 'like', "%{$s}%")
                          ->orWhere('suggestions', 'like', "%{$s}%")
                          ->orWhere('heard_about', 'like', "%{$s}%");
                    });
                }

                // Filter: overall assessment
                if ($request->filled('fb_assessment')) {
                    $feedbackQuery->where('overall_assessment', $request->fb_assessment);
                }

                // Filter: course
                if ($request->filled('fb_course')) {
                    $feedbackQuery->where('course', $request->fb_course);
                }

                // Filter: status
                if ($request->filled('fb_status')) {
                    $feedbackQuery->where('status', $request->fb_status);
                }

                // Filter: seminar length
                if ($request->filled('fb_length')) {
                    $feedbackQuery->where('seminar_length', $request->fb_length);
                }

                // Filter: recommendation
                if ($request->filled('fb_recommend')) {
                    $feedbackQuery->where('recommend', $request->fb_recommend);
                }

                // Filter: date range
                if ($request->filled('fb_date_from')) {
                    $feedbackQuery->whereDate('created_at', '>=', $request->fb_date_from);
                }
                if ($request->filled('fb_date_to')) {
                    $feedbackQuery->whereDate('created_at', '<=', $request->fb_date_to);
                }

                // Sorting ("resort all queries")
                $sort = $request->get('fb_sort', 'newest');
                match ($sort) {
                    'oldest'      => $feedbackQuery->orderBy('created_at', 'asc'),
                    'name_asc'    => $feedbackQuery->orderBy('student_name', 'asc'),
                    'name_desc'   => $feedbackQuery->orderBy('student_name', 'desc'),
                    'course_asc'  => $feedbackQuery->orderBy('course', 'asc'),
                    'rating_desc' => $feedbackQuery->orderByRaw("FIELD(overall_assessment, 'Very Satisfied', 'Satisfied', 'Excellent', 'Good', 'Neutral', 'Average', 'Dissatisfied', 'Poor', 'Very Dissatisfied') ASC"),
                    default       => $feedbackQuery->orderBy('created_at', 'desc'),
                };

                // Export feedback CSV
                if ($request->get('fb_export') === 'csv') {
                    $allFb = $feedbackQuery->get();
                    $filename = 'seminar_feedback_' . date('Y-m-d') . '.csv';
                    $headers  = [
                        'Content-Type'        => 'text/csv',
                        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                    ];
                    return response()->stream(function () use ($allFb) {
                        $fh = fopen('php://output', 'w');
                        fputcsv($fh, ['ID','Name','Contact','Email','Course','Semester','Heard About','Overall Assessment','Seminar Length','Recommend','Team Experience','Session Interest','Suggestions','Interested Courses','Status','Submitted At']);
                        foreach ($allFb as $fb) {
                            $interestedCourses = is_array($fb->interested_courses) ? $fb->interested_courses : json_decode($fb->interested_courses ?? '[]', true);
                            fputcsv($fh, [
                                $fb->id,
                                $fb->student_name,
                                $fb->contact_number,
                                $fb->email ?? '',
                                $fb->course,
                                $fb->semester,
                                $fb->heard_about,
                                $fb->overall_assessment,
                                $fb->seminar_length,
                                $fb->recommend,
                                $fb->team_experience,
                                $fb->session_interest,
                                $fb->suggestions,
                                implode(' | ', $interestedCourses ?? []),
                                $fb->status ?? 'published',
                                $fb->created_at ? $fb->created_at->format('Y-m-d H:i:s') : ''
                            ]);
                        }
                        fclose($fh);
                    }, 200, $headers);
                }

                $feedbacks        = $feedbackQuery->paginate(15)->withQueryString();
                $totalFeedbacks   = \App\Models\Feedback::count();
                $satisfiedCount   = \App\Models\Feedback::whereIn('overall_assessment', ['Very Satisfied','Satisfied','Excellent','Good'])->count();
                $dissatisfiedCount = \App\Models\Feedback::whereIn('overall_assessment', ['Dissatisfied','Very Dissatisfied','Poor'])->count();

                // Prepare feedback JSON data for modal
                $ratingClassMap = [
                    'Very Satisfied'    => 'rb-vs',
                    'Satisfied'         => 'rb-s',
                    'Neutral'           => 'rb-n',
                    'Dissatisfied'      => 'rb-d',
                    'Very Dissatisfied' => 'rb-vd',
                    'Excellent'         => 'rb-e',
                    'Good'              => 'rb-g',
                    'Average'           => 'rb-a',
                    'Poor'              => 'rb-p',
                    'Very Poor'         => 'rb-p',
                ];
                $ratingIconMap = [
                    'Very Satisfied'    => 'fa-face-grin-stars',
                    'Satisfied'         => 'fa-face-smile',
                    'Neutral'           => 'fa-face-meh',
                    'Dissatisfied'      => 'fa-face-frown',
                    'Very Dissatisfied' => 'fa-face-angry',
                    'Excellent'         => 'fa-trophy',
                    'Good'              => 'fa-star',
                    'Average'           => 'fa-star-half-stroke',
                    'Poor'              => 'fa-thumbs-down',
                    'Very Poor'         => 'fa-thumbs-down',
                ];

                $feedbackJsonData = [];
                $feedbackRatings = [];
                $feedbackCourses = [];
                foreach ($feedbacks as $fb) {
                    $interestedCourses = is_array($fb->interested_courses) ? $fb->interested_courses : json_decode($fb->interested_courses ?? '[]', true);
                    $feedbackJsonData[$fb->id] = json_encode([
                        'student_name'       => $fb->student_name,
                        'contact_number'     => $fb->contact_number,
                        'email'              => $fb->email,
                        'course'             => $fb->course,
                        'semester'           => $fb->semester,
                        'heard_about'        => $fb->heard_about,
                        'overall_assessment' => $fb->overall_assessment,
                        'seminar_length'     => $fb->seminar_length,
                        'recommend'          => $fb->recommend,
                        'team_experience'    => $fb->team_experience,
                        'session_interest'   => $fb->session_interest,
                        'suggestions'        => $fb->suggestions,
                        'interested_courses' => $interestedCourses,
                        'submitted_at'       => $fb->created_at ? $fb->created_at->format('d M Y, h:i A') : '—',
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    $feedbackRatings[$fb->id] = [
                        'class' => $ratingClassMap[$fb->overall_assessment] ?? 'rb-n',
                        'icon'  => $ratingIconMap[$fb->overall_assessment] ?? 'fa-circle-dot',
                    ];
                    $feedbackCourses[$fb->id] = $interestedCourses;
                }

                // Add computed properties to each feedback for Blade
                $feedbacks->getCollection()->transform(function ($fb) use ($feedbackRatings, $feedbackCourses) {
                    $fb->rating_class = $feedbackRatings[$fb->id]['class'] ?? 'rb-n';
                    $fb->rating_icon = $feedbackRatings[$fb->id]['icon'] ?? 'fa-circle-dot';
                    $fb->interested_courses_array = $feedbackCourses[$fb->id] ?? [];
                    $fb->has_interested_courses = !empty($feedbackCourses[$fb->id] ?? []);
                    return $fb;
                });
            } else {
                $feedbacks         = null;
                $totalFeedbacks    = 0;
                $satisfiedCount    = 0;
                $dissatisfiedCount = 0;
            }

        } catch (\Throwable $e) {
            $totalBlogs    = 0;
            $totalSections = 0;
            $totalViews    = 0;
            $uniqueAuthors = 0;
            $totalTags     = 0;
            $topBlogs      = collect();
            $blogs         = collect();
            $categoriesList   = collect();
            $courses          = collect();
            $courseCategories = collect();
            $hasOpenAiKey  = false;
            $backups       = [];
            $feedbacks         = null;
            $totalFeedbacks    = 0;
            $satisfiedCount    = 0;
            $dissatisfiedCount = 0;
            $fbCourseList      = collect();
            $dbStats = [
                'users' => 0, 'courses' => 0, 'enrollments' => 0,
                'quizzes' => 0, 'orders' => 0, 'payments' => 0, 'certificates' => 0,
                'php_version' => PHP_VERSION, 'db_name' => 'MySQL/SQLite'
            ];
        }

        return view('admin.dashboard', compact(
            'blogs', 'edit_blog', 'totalBlogs', 'totalSections', 'totalViews', 'topBlogs',
            'uniqueAuthors', 'totalTags', 'dbStats', 'courses', 'courseCategories', 'categoriesList',
            'hasOpenAiKey', 'backups',
            'feedbacks', 'totalFeedbacks', 'satisfiedCount', 'dissatisfiedCount', 'fbCourseList',
            'feedbackJsonData', 'feedbackRatings', 'feedbackCourses'
        ));
    }


    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'required|string',
                'content' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'ai_generated_image' => 'nullable|string',
                'slug' => 'nullable|string|max:255',
                'status' => 'nullable|in:published,draft',
                'date_posted' => 'nullable|date',
                'reading_time' => 'nullable|integer|min:1|max:60',
            ]);

            $uploadDir = public_path('uploads/blogs');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $imagePath = null;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                $imagePath = 'uploads/blogs/' . $filename;
            } elseif ($request->filled('ai_generated_image')) {
                $imagePath = $request->ai_generated_image;
            }

            // Generate clean, resilient unique slug
            $slug = $request->filled('slug') ? Str::slug($request->slug) : Str::slug($request->title);
            if (empty($slug)) {
                $slug = 'article-' . time();
            }
            $baseSlug = $slug;
            $counter = 1;
            while (Blog::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            // Sync category relation if table exists
            $categoryId = null;
            $categoryName = trim($request->category ?: 'Technology');
            if (Schema::hasTable('categories') && !empty($categoryName)) {
                try {
                    $categorySlug = Str::slug($categoryName) ?: 'uncategorized';
                    $catModel = Category::firstOrCreate(
                        ['slug' => $categorySlug],
                        ['name' => $categoryName, 'status' => 'active']
                    );
                    $categoryId = $catModel->id;
                } catch (\Throwable $e) {}
            }

            $status = $request->input('status', 'published');

            $blog = DB::transaction(function () use ($request, $slug, $imagePath, $categoryName, $categoryId, $status, $uploadDir) {
                $blogData = [
                    'title' => $request->title,
                    'slug' => $slug,
                    'excerpt' => $request->excerpt,
                    'main_content' => $request->content ?: '',
                    'main_image' => $imagePath,
                    'author' => $request->author ?: 'Netcoder Admin',
                    'category' => $categoryName,
                    'tags' => $request->tags ?: '',
                    'reading_time' => $request->reading_time ?: 4,
                    'meta_title' => $request->meta_title ?: $request->title,
                    'meta_description' => $request->meta_description ?: Str::limit(strip_tags($request->excerpt), 160),
                    'meta_keywords' => $request->meta_keywords ?: '',
                    'date_posted' => $request->date_posted ?: now()->format('Y-m-d'),
                    'status' => $status,
                ];

                if (Schema::hasColumn('blogs', 'category_id')) {
                    $blogData['category_id'] = $categoryId;
                }

                if ($this->blogHasPublishedAtColumn()) {
                    $blogData['published_at'] = ($status === 'published') ? now() : null;
                }

                $newBlog = Blog::create($blogData);

                // Save rich dynamic sections if provided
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
                                $sFile->move($uploadDir, $sFilename);
                                $sImagePath = 'uploads/blogs/' . $sFilename;
                            }

                            $hTag = $request->section_heading_types[$index] ?? 'h2';
                            $formattedTitle = "<{$hTag}>" . htmlspecialchars($sTitle) . "</{$hTag}>";

                            BlogSection::create([
                                'blog_id' => $newBlog->id,
                                'section_title' => $formattedTitle,
                                'section_content' => ($contents[$index] ?? '') . (isset($videoUrls[$index]) && !empty($videoUrls[$index]) ? '<div class="video-embed"><iframe src="' . htmlspecialchars($videoUrls[$index]) . '" frameborder="0" allowfullscreen></iframe></div>' : ''),
                                'section_image' => $sImagePath,
                            ]);
                        }
                    }
                }

                // Sync tags pivot table if exists
                if (Schema::hasTable('tags') && Schema::hasTable('blog_tag') && !empty($request->tags)) {
                    try {
                        $tagNames = array_filter(array_map('trim', explode(',', $request->tags)));
                        $tagIds = [];
                        foreach ($tagNames as $tName) {
                            $tagModel = Tag::firstOrCreate(
                                ['name' => $tName],
                                ['slug' => Str::slug($tName)]
                            );
                            $tagIds[] = $tagModel->id;
                        }
                        $newBlog->tagRelations()->sync($tagIds);
                    } catch (\Throwable $e) {}
                }

                return $newBlog;
            });

            // Automated backup creation on blog publish (safely isolated)
            try {
                BlogBackupService::createBackup('auto_publish', "Blog Published: " . $blog->title);
            } catch (\Throwable $e) {}

            $message = $status === 'published'
                ? 'Blog article "' . $blog->title . '" published successfully!'
                : 'Blog article "' . $blog->title . '" saved as a draft.';

            return redirect('/admin/dashboard')->with('success', $message);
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
                'slug' => 'nullable|string|max:255',
                'status' => 'nullable|in:published,draft',
                'date_posted' => 'nullable|date',
                'reading_time' => 'nullable|integer|min:1|max:60',
            ]);

            $uploadDir = public_path('uploads/blogs');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $imagePath = $blog->main_image;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                $imagePath = 'uploads/blogs/' . $filename;
            } elseif ($request->filled('ai_generated_image')) {
                $imagePath = $request->ai_generated_image;
            }

            // Unique slug ignoring current blog
            $slug = $request->filled('slug') ? Str::slug($request->slug) : ($blog->slug ?: Str::slug($request->title));
            if (empty($slug)) {
                $slug = 'article-' . $blog->id;
            }
            $baseSlug = $slug;
            $counter = 1;
            while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $status = $request->input('status', $blog->status);
            $categoryName = trim($request->category ?: ($blog->category ?: 'Technology'));

            // Sync category relation if table exists
            $categoryId = $blog->category_id;
            if (Schema::hasTable('categories') && !empty($categoryName)) {
                try {
                    $categorySlug = Str::slug($categoryName) ?: 'uncategorized';
                    $catModel = Category::firstOrCreate(
                        ['slug' => $categorySlug],
                        ['name' => $categoryName, 'status' => 'active']
                    );
                    $categoryId = $catModel->id;
                } catch (\Throwable $e) {}
            }

            DB::transaction(function () use ($blog, $request, $slug, $status, $imagePath, $categoryName, $categoryId, $uploadDir) {
                $blogData = [
                    'title' => $request->title,
                    'slug' => $slug,
                    'excerpt' => $request->excerpt,
                    'main_content' => $request->content ?: '',
                    'main_image' => $imagePath,
                    'author' => $request->author ?: $blog->author,
                    'category' => $categoryName,
                    'tags' => $request->tags ?: $blog->tags,
                    'reading_time' => $request->reading_time ?: ($blog->reading_time ?? 4),
                    'meta_title' => $request->meta_title ?: $request->title,
                    'meta_description' => $request->meta_description ?: Str::limit(strip_tags($request->excerpt), 160),
                    'meta_keywords' => $request->meta_keywords ?: $blog->meta_keywords,
                    'date_posted' => $request->date_posted ?: $blog->date_posted,
                    'status' => $status,
                ];

                if (Schema::hasColumn('blogs', 'category_id')) {
                    $blogData['category_id'] = $categoryId;
                }

                if ($this->blogHasPublishedAtColumn()) {
                    $blogData['published_at'] = ($status === 'published') ? ($blog->published_at ?: now()) : null;
                }

                $blog->update($blogData);

                // Update dynamic sections if submitted (e.g. from studio editor)
                if ($request->has('section_titles')) {
                    BlogSection::where('blog_id', $blog->id)->delete();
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
                                $sFile->move($uploadDir, $sFilename);
                                $sImagePath = 'uploads/blogs/' . $sFilename;
                            }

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

                // Sync tags pivot table if exists
                if (Schema::hasTable('tags') && Schema::hasTable('blog_tag') && !empty($request->tags)) {
                    try {
                        $tagNames = array_filter(array_map('trim', explode(',', $request->tags)));
                        $tagIds = [];
                        foreach ($tagNames as $tName) {
                            $tagModel = Tag::firstOrCreate(
                                ['name' => $tName],
                                ['slug' => Str::slug($tName)]
                            );
                            $tagIds[] = $tagModel->id;
                        }
                        $blog->tagRelations()->sync($tagIds);
                    } catch (\Throwable $e) {}
                }
            });

            // Automated backup creation on blog update (safely isolated)
            try {
                BlogBackupService::createBackup('auto_update', "Blog Updated: " . $blog->title);
            } catch (\Throwable $e) {}

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Blog article "' . $blog->title . '" updated successfully!',
                    'blog'    => $blog
                ]);
            }

            return redirect('/admin/dashboard')->with('success', 'Blog article "' . $blog->title . '" updated successfully!');
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating blog: ' . $e->getMessage()
                ], 422);
            }
            return redirect('/admin/dashboard')->with('error', 'Error updating blog: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $blogTitle = $blog->title;

            DB::transaction(function () use ($blog) {
                // Clean up related sections and tags
                BlogSection::where('blog_id', $blog->id)->delete();
                if (Schema::hasTable('blog_tag')) {
                    DB::table('blog_tag')->where('blog_id', $blog->id)->delete();
                }

                $blog->delete();
            });

            // Automated backup on blog deletion (safely isolated)
            try {
                BlogBackupService::createBackup('auto_delete', "Blog Deleted: " . $blogTitle);
            } catch (\Throwable $e) {}

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Blog article '{$blogTitle}' deleted successfully!"
                ]);
            }

            return redirect('/admin/dashboard')->with('success', "Blog article '{$blogTitle}' deleted successfully!");
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting blog: ' . $e->getMessage()
                ], 500);
            }
            return redirect('/admin/dashboard')->with('error', 'Error deleting blog: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Bulk Delete Multiple or All Blogs
     */
    public function bulkDestroy(Request $request)
    {
        try {
            $rawIds = $request->input('blog_ids');
            if (is_string($rawIds)) {
                $rawIds = array_filter(array_map('trim', explode(',', $rawIds)));
            }
            $ids = is_array($rawIds) ? array_map('intval', $rawIds) : [];

            if (empty($ids) && ($request->boolean('delete_all') || $request->input('delete_all') == 1)) {
                $ids = Blog::pluck('id')->toArray();
            }

            if (empty($ids)) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'No blogs selected for deletion.'], 422);
                }
                return redirect('/admin/dashboard')->with('error', 'No blogs selected for deletion.');
            }

            $count = count($ids);

            DB::transaction(function () use ($ids) {
                BlogSection::whereIn('blog_id', $ids)->delete();
                if (Schema::hasTable('blog_tag')) {
                    DB::table('blog_tag')->whereIn('blog_id', $ids)->delete();
                }
                Blog::whereIn('id', $ids)->delete();
            });

            try {
                BlogBackupService::createBackup('bulk_delete', "Bulk deleted " . $count . " blogs");
            } catch (\Throwable $e) {}

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $count . ' blog article(s) permanently deleted!'
                ]);
            }

            return redirect('/admin/dashboard')->with('success', $count . ' blog article(s) permanently deleted!');
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting blogs: ' . $e->getMessage()
                ], 500);
            }
            return redirect('/admin/dashboard')->with('error', 'Error deleting blogs: ' . $e->getMessage());
        }
    }

    /**
     * Toggle blog status between published and draft (AJAX endpoint)
     */
    public function toggleStatus(Request $request, $id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $newStatus = ($blog->status === 'published') ? 'draft' : 'published';
            $statusData = [
                'status' => $newStatus,
            ];
            if ($this->blogHasPublishedAtColumn()) {
                $statusData['published_at'] = ($newStatus === 'published') ? ($blog->published_at ?: now()) : null;
            }
            $blog->update($statusData);

            return response()->json([
                'success' => true,
                'status'  => $newStatus,
                'message' => 'Blog status updated to ' . ucfirst($newStatus),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function bulkDelete(Request $request)
    {
        return $this->bulkDestroy($request);
    }

    public function destroySection($id)
    {
        try {
            $section = BlogSection::findOrFail($id);
            $section->delete();
            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Get blog sections for edit modal
     */
    public function getSections($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $sections = BlogSection::where('blog_id', $id)
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($section) {
                    return [
                        'section_title' => $section->section_title,
                        'section_content' => $section->section_content,
                        'section_image' => $section->section_image,
                        'section_video_url' => $section->section_video_url ?? '',
                        'section_heading_type' => $section->section_heading_type ?? 'h2',
                    ];
                });

            return response()->json(['success' => true, 'sections' => $sections]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Get single blog data with sections for edit modal
     */
    public function getBlogData($id)
    {
        try {
            $blog = Blog::with(['sections'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'blog' => [
                    'id'               => $blog->id,
                    'title'            => $blog->title,
                    'slug'             => $blog->slug,
                    'excerpt'          => $blog->excerpt,
                    'main_content'     => $blog->main_content ?? '',
                    'main_image'       => $blog->main_image ?? '',
                    'author'           => $blog->author,
                    'category'         => $blog->category,
                    'category_id'      => $blog->category_id,
                    'tags'             => $blog->tags ?? '',
                    'status'           => $blog->status,
                    'views'            => $blog->views ?? 0,
                    'reading_time'     => $blog->reading_time ?? 4,
                    'meta_title'       => $blog->meta_title ?? '',
                    'meta_description' => $blog->meta_description ?? '',
                    'meta_keywords'    => $blog->meta_keywords ?? '',
                    'canonical_url'    => $blog->canonical_url ?? '',
                    'og_image'         => $blog->og_image ?? '',
                    'date_posted'      => $blog->date_posted ? (is_string($blog->date_posted) ? explode(' ', $blog->date_posted)[0] : $blog->date_posted->format('Y-m-d')) : '',
                    'sections'         => $blog->sections->map(function ($sec) {
                        return [
                            'title'        => $sec->section_title,
                            'content'      => $sec->section_content,
                            'image'        => $sec->section_image,
                            'video_url'    => $sec->section_video_url ?? '',
                            'heading_type' => $sec->section_heading_type ?? 'h2',
                        ];
                    }),
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 404);
        }
    }

    /**
     * Backup Action: Create Instant Manual Backup
     */
    public function createBackup(Request $request)
    {
        try {
            $note = $request->input('note', 'Manual snapshot from Admin Panel');
            $res = BlogBackupService::createBackup('manual', $note);

            if ($res['success']) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Restore from an existing backup file
     */
    public function restoreBackup(Request $request, $filename)
    {
        try {
            $res = BlogBackupService::restoreBackup($filename);
            if ($res['success']) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Upload a custom SQL or JSON backup file and restore
     */
    public function uploadAndRestoreBackup(Request $request)
    {
        try {
            $request->validate([
                'backup_file' => 'required|file|max:51200'
            ]);

            $file = $request->file('backup_file');
            $ext = strtolower($file->getClientOriginalExtension());

            if (!in_array($ext, ['sql', 'json'])) {
                return redirect('/admin/dashboard#backupTabSection')->with('error', 'Invalid file type. Please upload a .sql or .json backup file.');
            }

            $dir = BlogBackupService::getBackupDirectory();
            $filename = 'uploaded_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext;
            $file->move($dir, $filename);

            $res = BlogBackupService::restoreBackup($filename);
            if ($res['success']) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', 'Backup uploaded & restored successfully! ' . $res['message']);
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Restore from uploaded file failed: ' . $res['message']);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Download backup file
     */
    public function downloadBackup($filename)
    {
        try {
            $dir = BlogBackupService::getBackupDirectory();
            $filePath = $dir . DIRECTORY_SEPARATOR . basename($filename);

            if (!File::exists($filePath)) {
                return redirect('/admin/dashboard#backupTabSection')->with('error', 'Backup file not found.');
            }

            return response()->download($filePath);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Download error: ' . $e->getMessage());
        }
    }

    /**
     * Backup Action: Delete backup file
     */
    public function deleteBackup($filename)
    {
        try {
            $deleted = BlogBackupService::deleteBackup($filename);
            if ($deleted) {
                return redirect('/admin/dashboard#backupTabSection')->with('success', 'Backup snapshot removed successfully.');
            }
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Could not delete backup file.');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#backupTabSection')->with('error', 'Delete error: ' . $e->getMessage());
        }
    }


    /**
     * API: Save OpenAI API Key
     */
    public function saveOpenAiKey(Request $request)
    {
        try {
            $apiKey = trim($request->input('api_key', ''));
            if (empty($apiKey)) {
                return response()->json(['success' => false, 'message' => 'API Key cannot be empty.'], 422);
            }

            $this->saveSetting('openai_api_key', $apiKey);

            return response()->json([
                'success' => true,
                'message' => 'OpenAI API Key securely saved and configured!'
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * API: Generate Blog with ChatGPT / OpenAI
     */
    public function generateAiBlog(Request $request)
    {
        try {
            $topic = trim($request->input('topic', ''));
            $tone = $request->input('tone', 'Informative and Professional');
            $customTitle = trim($request->input('custom_title', ''));
            $passedKey = trim($request->input('api_key', ''));

            if (empty($topic) && empty($customTitle)) {
                return response()->json(['success' => false, 'message' => 'Please provide a topic or title for the blog article.'], 422);
            }

            $apiKey = $passedKey ?: ($this->getSetting('openai_api_key') ?: env('OPENAI_API_KEY'));

            if (!empty($apiKey)) {
                // Call OpenAI Chat Completions API
                $prompt = "You are an expert technical blog writer and SEO specialist for Netcoder Technology (an IT training and software institute in Dharamshala). "
                    . "Write a comprehensive, engaging, and in-depth blog post about: \"" . ($customTitle ?: $topic) . "\". "
                    . "The tone should be {$tone}. "
                    . "Return ONLY valid JSON (no markdown fences, no raw backticks around json) with the following exact keys:\n"
                    . "- \"title\": SEO-optimized H1 title (e.g. 'Complete Guide to ...')\n"
                    . "- \"slug\": URL-friendly slug (e.g. 'complete-guide-to-...')\n"
                    . "- \"excerpt\": 2-3 engaging summary sentences\n"
                    . "- \"content\": Full well-structured HTML body content with <h2>, <h3>, <p>, <ul>, <li>, <blockquote>, <pre><code> where helpful, and clear actionable takeaways. Do NOT include <html>, <body>, or <h1> tags in this content string.\n"
                    . "- \"meta_title\": Search engine meta title under 60 characters\n"
                    . "- \"meta_description\": Search engine meta description under 155 characters\n"
                    . "- \"meta_keywords\": 5-8 comma-separated relevant keywords\n"
                    . "- \"category\": Suggested category (e.g. Web Development, AI & Data Science, Cyber Security, Programming, Cloud)\n"
                    . "- \"tags\": 4-6 comma-separated tags\n"
                    . "- \"reading_time\": integer reading time in minutes (e.g. 4)";

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(45)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an expert SEO blog author. Always respond in valid JSON format.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7,
                ]);

                if ($response->successful()) {
                    $resJson = $response->json();
                    $rawText = $resJson['choices'][0]['message']['content'] ?? '';
                    // Clean possible markdown code fence ```json ... ```
                    $cleanedText = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($rawText));
                    $parsed = json_decode($cleanedText, true);

                    if (is_array($parsed) && !empty($parsed['title'])) {
                        return response()->json([
                            'success' => true,
                            'source' => 'openai_api',
                            'data' => $parsed
                        ]);
                    }
                }
            }

            // High Quality Built-in Smart Fallback Generator (if OpenAI key not yet configured)
            $safeTitle = $customTitle ?: ucwords($topic);
            $slug = Str::slug($safeTitle);
            $category = 'Web Development';
            if (stripos($topic, 'python') !== false || stripos($topic, 'data') !== false || stripos($topic, 'ai') !== false) {
                $category = 'Data Science & AI';
            } elseif (stripos($topic, 'security') !== false || stripos($topic, 'hack') !== false) {
                $category = 'Cyber Security';
            }

            $fallbackHtml = "<h2>Why {$safeTitle} Matters in 2026</h2>\n"
                . "<p>The technology landscape is transforming rapidly. Mastering {$safeTitle} gives developers and tech enthusiasts a competitive advantage in modern software engineering and IT industries.</p>\n"
                . "<blockquote>\"Continuous learning and hands-on practical implementation are the keys to staying ahead in modern computing.\"</blockquote>\n"
                . "<h2>Key Core Concepts You Must Know</h2>\n"
                . "<p>To build a solid foundation, focus on these essential building blocks:</p>\n"
                . "<ul>\n"
                . "  <li><strong>Fundamentals & Best Practices:</strong> Understanding architecture, clean coding standards, and system logic.</li>\n"
                . "  <li><strong>Real-World Project Building:</strong> Transforming theoretical knowledge into working enterprise applications.</li>\n"
                . "  <li><strong>Performance & Optimization:</strong> Ensuring scalability, fast rendering, and clean execution.</li>\n"
                . "</ul>\n"
                . "<h2>Step-by-Step Practical Implementation</h2>\n"
                . "<p>Here is a recommended roadmap to get started with hands-on practice:</p>\n"
                . "<pre><code>// Example initialization snippet\nconsole.log('Exploring {$safeTitle} with Netcoder Technology');</code></pre>\n"
                . "<h2>Conclusion & Next Steps</h2>\n"
                . "<p>Start building real-world projects today. For comprehensive guidance and industrial training with 100% placement support, explore courses at Netcoder Technology.</p>";

            return response()->json([
                'success' => true,
                'source' => 'smart_generator',
                'message' => empty($apiKey) ? 'Generated using Smart Generator template. Configure OpenAI API key for live GPT-4o-mini generation.' : 'Generated from template.',
                'data' => [
                    'title' => $safeTitle . ' - Complete Guide 2026',
                    'slug' => $slug,
                    'excerpt' => "Explore the ultimate practical guide to {$safeTitle}. Learn industry best practices, architecture concepts, and real-world implementation.",
                    'content' => $fallbackHtml,
                    'meta_title' => $safeTitle . ' Guide | Netcoder Technology',
                    'meta_description' => "Learn {$safeTitle} with expert tips, real-world examples, and industrial best practices at Netcoder Technology.",
                    'meta_keywords' => "{$safeTitle}, IT training, Netcoder Technology, coding, tech guide 2026",
                    'category' => $category,
                    'tags' => "{$safeTitle}, Tutorial, IT, Coding",
                    'reading_time' => 4
                ]
            ]);

        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'AI Generation Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Preview Blog - Returns HTML preview of blog article
     */
    public function previewBlog(Request $request)
    {
        try {
            $title = $request->input('title', 'Untitled Blog');
            $excerpt = $request->input('excerpt', '');
            $content = $request->input('content', '');
            $mainImage = $request->input('main_image', '');
            $aiGeneratedImage = $request->input('ai_generated_image', '');
            $author = $request->input('author', 'Netcoder Admin');
            $category = $request->input('category', 'Technology');
            $tags = $request->input('tags', '');
            $readingTime = $request->input('reading_time', 4);
            $datePosted = $request->input('date_posted', now()->format('Y-m-d'));

            $image = $aiGeneratedImage ?: $mainImage;

            $tagsHtml = '';
            if ($tags) {
                $tagArray = array_filter(array_map('trim', explode(',', $tags)));
                $tagsHtml = '<div class="blog-tags" style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px;">';
                foreach ($tagArray as $tag) {
                    $tagsHtml .= '<span style="background: rgba(234, 88, 12, 0.1); color: #ea580c; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">' . htmlspecialchars($tag) . '</span>';
                }
                $tagsHtml .= '</div>';
            }

            $heroSection = '';
            if ($image) {
                $heroSection = '
                <header class="blog-hero" style="
                    position: relative;
                    background: linear-gradient(135deg, #ea580c 0%, #f97316 50%, #fb923c 100%);
                    color: white;
                    padding: 80px 20px 60px;
                    margin: -40px -40px 40px -40px;
                    border-radius: 20px 20px 0 0;
                    overflow: hidden;
                ">
                    <div style="position: absolute; inset: 0; background: url(' . htmlspecialchars($image) . ') center/cover; opacity: 0.15;"></div>
                    <div style="position: relative; max-width: 800px; margin: 0 auto; text-align: center;">
                        <span style="
                            display: inline-block;
                            background: rgba(255,255,255,0.2);
                            backdrop-filter: blur(10px);
                            padding: 6px 16px;
                            border-radius: 30px;
                            font-size: 0.8rem;
                            font-weight: 600;
                            margin-bottom: 16px;
                            border: 1px solid rgba(255,255,255,0.3);
                        ">' . htmlspecialchars($category) . '</span>
                        <h1 style="
                            font-family: \"Outfit\", sans-serif;
                            font-size: clamp(1.8rem, 4vw, 3rem);
                            font-weight: 800;
                            line-height: 1.2;
                            margin-bottom: 16px;
                            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
                        ">' . htmlspecialchars($title) . '</h1>
                        <p style="
                            font-size: clamp(1rem, 2vw, 1.2rem);
                            opacity: 0.95;
                            max-width: 600px;
                            margin: 0 auto 24px;
                            line-height: 1.6;
                        ">' . htmlspecialchars($excerpt) . '</p>
                        <div style="display: flex; align-items: center; justify-content: center; gap: 24px; flex-wrap: wrap; opacity: 0.9;">
                            <span style="display: flex; align-items: center; gap: 6px; font-weight: 500;"><i class="fa-solid fa-user"></i> ' . htmlspecialchars($author) . '</span>
                            <span style="display: flex; align-items: center; gap: 6px; font-weight: 500;"><i class="fa-solid fa-calendar"></i> ' . date('F j, Y', strtotime($datePosted)) . '</span>
                            <span style="display: flex; align-items: center; gap: 6px; font-weight: 500;"><i class="fa-solid fa-clock"></i> ' . (int)$readingTime . ' min read</span>
                        </div>
                    </div>
                </header>';
            } else {
                $heroSection = '
                <header class="blog-hero" style="
                    position: relative;
                    background: linear-gradient(135deg, #ea580c 0%, #f97316 50%, #fb923c 100%);
                    color: white;
                    padding: 60px 20px 40px;
                    margin: -40px -40px 40px -40px;
                    border-radius: 20px 20px 0 0;
                    overflow: hidden;
                ">
                    <div style="position: absolute; inset: 0; background: radial-gradient(ellipse at center, rgba(255,255,255,0.1) 0%, transparent 70%);"></div>
                    <div style="position: relative; max-width: 800px; margin: 0 auto; text-align: center;">
                        <span style="
                            display: inline-block;
                            background: rgba(255,255,255,0.2);
                            backdrop-filter: blur(10px);
                            padding: 6px 16px;
                            border-radius: 30px;
                            font-size: 0.8rem;
                            font-weight: 600;
                            margin-bottom: 16px;
                            border: 1px solid rgba(255,255,255,0.3);
                        ">' . htmlspecialchars($category) . '</span>
                        <h1 style="
                            font-family: \"Outfit\", sans-serif;
                            font-size: clamp(1.8rem, 4vw, 3rem);
                            font-weight: 800;
                            line-height: 1.2;
                            margin-bottom: 16px;
                            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
                        ">' . htmlspecialchars($title) . '</h1>
                        <p style="
                            font-size: clamp(1rem, 2vw, 1.2rem);
                            opacity: 0.95;
                            max-width: 600px;
                            margin: 0 auto 24px;
                            line-height: 1.6;
                        ">' . htmlspecialchars($excerpt) . '</p>
                        <div style="display: flex; align-items: center; justify-content: center; gap: 24px; flex-wrap: wrap; opacity: 0.9;">
                            <span style="display: flex; align-items: center; gap: 6px; font-weight: 500;"><i class="fa-solid fa-user"></i> ' . htmlspecialchars($author) . '</span>
                            <span style="display: flex; align-items: center; gap: 6px; font-weight: 500;"><i class="fa-solid fa-calendar"></i> ' . date('F j, Y', strtotime($datePosted)) . '</span>
                            <span style="display: flex; align-items: center; gap: 6px; font-weight: 500;"><i class="fa-solid fa-clock"></i> ' . (int)$readingTime . ' min read</span>
                        </div>
                    </div>
                </header>';
            }

            $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($title) . ' | Netcoder Technology</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Inter", system-ui, sans-serif; background: #f8fafc; color: #0f172a; line-height: 1.7; }
        .blog-container { max-width: 900px; margin: 0 auto; background: white; box-shadow: 0 10px 40px rgba(0,0,0,0.08); border-radius: 20px; overflow: hidden; }
        .blog-content { padding: 40px; }
        .blog-content h2 { font-family: "Outfit", sans-serif; font-size: 1.75rem; font-weight: 700; color: #0f172a; margin: 40px 0 16px; padding-bottom: 8px; border-bottom: 2px solid #ea580c; }
        .blog-content h3 { font-family: "Outfit", sans-serif; font-size: 1.35rem; font-weight: 600; color: #1e293b; margin: 32px 0 12px; }
        .blog-content h4 { font-family: "Outfit", sans-serif; font-size: 1.15rem; font-weight: 600; color: #334155; margin: 24px 0 10px; }
        .blog-content p { margin-bottom: 1.2rem; color: #334155; font-size: 1.02rem; }
        .blog-content ul, .blog-content ol { margin: 1rem 0 1.5rem 1.5rem; color: #334155; }
        .blog-content li { margin-bottom: 0.5rem; }
        .blog-content blockquote { border-left: 4px solid #ea580c; padding: 1rem 1.5rem; margin: 1.5rem 0; background: #fff7ed; border-radius: 0 12px 12px 0; font-style: italic; color: #9a3412; }
        .blog-content pre { background: #1e1e1e; color: #d4d4d4; padding: 1.5rem; border-radius: 12px; overflow-x: auto; margin: 1.5rem 0; font-size: 0.9rem; line-height: 1.6; }
        .blog-content code { font-family: "Fira Code", "JetBrains Mono", monospace; font-size: 0.9em; }
        .blog-content pre code { background: none; padding: 0; color: inherit; }
        .blog-content img { max-width: 100%; height: auto; border-radius: 12px; margin: 1.5rem 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .blog-content a { color: #ea580c; text-decoration: none; font-weight: 500; }
        .blog-content a:hover { text-decoration: underline; }
        .blog-content .video-embed { position: relative; padding-bottom: 56.25%; height: 0; margin: 1.5rem 0; border-radius: 12px; overflow: hidden; }
        .blog-content .video-embed iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; border-radius: 12px; }
        .blog-meta { display: flex; align-items: center; justify-content: center; gap: 24px; flex-wrap: wrap; padding: 20px 0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; margin: 24px 0; font-size: 0.9rem; color: #64748b; }
        .blog-meta span { display: flex; align-items: center; gap: 6px; }
        .blog-meta i { color: #ea580c; }
        @media (max-width: 640px) {
            .blog-content { padding: 24px; }
            .blog-hero { padding: 40px 16px 30px; margin: -24px -24px 24px -24px; border-radius: 12px 12px 0 0; }
        }
    </style>
</head>
<body>
    <div class="blog-container">
        ' . $heroSection . '
        <article class="blog-content">
            ' . $content . '
            ' . $tagsHtml . '
        </article>
        <footer style="padding: 30px 40px; background: #f8fafc; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 0.85rem;">
            <p>Published on Netcoder Technology Blog</p>
        </footer>
    </div>
</body>
</html>';

            return response($html)->header('Content-Type', 'text/html');
        } catch (\Throwable $e) {
            return response('<html><body style="font-family:sans-serif;padding:40px;text-align:center;"><h2 style="color:red;">Preview Error</h2><p>' . htmlspecialchars($e->getMessage()) . '</p></body></html>', 500)->header('Content-Type', 'text/html');
        }
    }

    /**
     * API: Generate Image with DALL-E / OpenAI
     */
    public function generateAiImage(Request $request)
    {
        try {
            $prompt = trim($request->input('prompt', ''));
            $passedKey = trim($request->input('api_key', ''));

            if (empty($prompt)) {
                return response()->json(['success' => false, 'message' => 'Please provide an image prompt.'], 422);
            }

            $apiKey = $passedKey ?: ($this->getSetting('openai_api_key') ?: env('OPENAI_API_KEY'));

            if (empty($apiKey)) {
                return response()->json(['success' => false, 'message' => 'Please configure your OpenAI API Key first to generate DALL-E images.'], 400);
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post('https://api.openai.com/v1/images/generations', [
                'model' => 'dall-e-3',
                'prompt' => 'Modern high quality technology illustration banner: ' . $prompt . '. Vibrant clean colors, modern 3D tech aesthetic, professional corporate IT style, no distorted text.',
                'n' => 1,
                'size' => '1024x1024',
                'quality' => 'standard',
            ]);

            if ($response->successful()) {
                $imgUrl = $response->json()['data'][0]['url'] ?? null;
                if ($imgUrl) {
                    // Download and save locally
                    $imgContents = Http::timeout(30)->get($imgUrl)->body();
                    $filename = 'ai_blog_' . time() . '_' . Str::random(6) . '.png';
                    $uploadDir = public_path('uploads/blogs');
                    if (!File::isDirectory($uploadDir)) {
                        File::makeDirectory($uploadDir, 0755, true);
                    }
                    File::put($uploadDir . '/' . $filename, $imgContents);
                    $localPath = 'uploads/blogs/' . $filename;

                    return response()->json([
                        'success' => true,
                        'image_url' => $localPath,
                        'full_url' => asset($localPath)
                    ]);
                }
            }

            return response()->json(['success' => false, 'message' => 'DALL-E API call failed: ' . $response->body()], 400);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Image Generation Error: ' . $e->getMessage()], 500);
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

    // ========================================================================
    // Feedback Management CRUD & Archive Protection
    // ========================================================================

    /**
     * Admin: Store / Create New Feedback Record
     */
    public function storeFeedback(Request $request)
    {
        $request->validate([
            'student_name'       => 'required|string|max:255',
            'contact_number'     => 'required|string|max:20',
            'email'              => 'nullable|email|max:255',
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
            'status'             => 'nullable|in:published,draft,archived',
        ]);

        try {
            \App\Services\FeedbackArchiveService::ensureTableExists();

            \App\Models\Feedback::create([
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
                'status'             => $request->status ?? 'published',
            ]);

            \App\Services\FeedbackArchiveService::syncArchive();

            return redirect('/admin/dashboard#feedbackTab')->with('success', 'Feedback record created successfully and secured in permanent archive!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Error creating feedback: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Update Existing Feedback Record
     */
    public function updateFeedback(Request $request, $id)
    {
        $request->validate([
            'student_name'       => 'required|string|max:255',
            'contact_number'     => 'required|string|max:20',
            'email'              => 'nullable|email|max:255',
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
            'status'             => 'nullable|in:published,draft,archived',
        ]);

        try {
            $fb = \App\Models\Feedback::findOrFail($id);
            $fb->update([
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
                'status'             => $request->status ?? 'published',
            ]);

            \App\Services\FeedbackArchiveService::syncArchive();

            return redirect('/admin/dashboard#feedbackTab')->with('success', 'Feedback record updated successfully and archive updated!');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Error updating feedback: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Delete Single Feedback Record
     */
    public function destroyFeedback($id)
    {
        try {
            $fb = \App\Models\Feedback::findOrFail($id);
            $name = $fb->student_name;
            $fb->delete();

            \App\Services\FeedbackArchiveService::syncArchive();

            return redirect('/admin/dashboard#feedbackTab')->with('success', "Feedback record for '{$name}' deleted successfully.");
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Error deleting feedback: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Restore Feedback from Permanent Archive
     */
    public function restoreFeedback()
    {
        try {
            $res = \App\Services\FeedbackArchiveService::restoreArchive();
            if ($res['success']) {
                return redirect('/admin/dashboard#feedbackTab')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#feedbackTab')->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Admin: Manual Feedback Backup Sync
     */
    public function backupFeedback()
    {
        try {
            $res = \App\Services\FeedbackArchiveService::syncArchive();
            if ($res['success']) {
                return redirect('/admin/dashboard#feedbackTab')->with('success', $res['message']);
            }
            return redirect('/admin/dashboard#feedbackTab')->with('error', $res['message']);
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard#feedbackTab')->with('error', 'Backup sync failed: ' . $e->getMessage());
        }
    }
}

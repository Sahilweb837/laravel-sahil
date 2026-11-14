<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\OnlineCourse;
use App\Models\User;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class BackendLmsContent
{
    public function syncCourses(): void
    {
        if (!config('services.backend_lms.sync_enabled')) {
            return;
        }

        try {
            $courses = $this->fetchList('courses');
            if (empty($courses)) {
                return;
            }

            DB::transaction(function () use ($courses): void {
                foreach ($courses as $remoteCourse) {
                    $this->syncCourse($remoteCourse);
                }
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Backend LMS syncCourses error: " . $e->getMessage());
        }
    }

    public function syncOnlineCourses(): void
    {
        if (!config('services.backend_lms.sync_enabled')) {
            return;
        }

        try {
            $courses = $this->fetchList('online-courses');
            if (empty($courses)) {
                return;
            }

            DB::transaction(function () use ($courses): void {
                foreach ($courses as $remoteCourse) {
                    $this->syncOnlineCourse($remoteCourse);
                }
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Backend LMS syncOnlineCourses error: " . $e->getMessage());
        }
    }

    private function fetchList(string $endpoint): array
    {
        $baseUrl = rtrim((string) config('services.backend_lms.api_url'), '/');
        if ($baseUrl === '') {
            return [];
        }

        try {
            $response = Http::acceptJson()
                ->connectTimeout(1)
                ->timeout((int) config('services.backend_lms.timeout', 3))
                ->get("{$baseUrl}/{$endpoint}");

            if (!$response->successful()) {
                return [];
            }
        } catch (\Throwable $exception) {
            \Illuminate\Support\Facades\Log::warning("Backend LMS content API unreachable for {$endpoint}: " . $exception->getMessage());
            return [];
        }

        $payload = $response->json();
        if (!is_array($payload) || ($payload['success'] ?? false) !== true || !is_array($payload['data'] ?? null)) {
            return [];
        }

        $items = [];
        foreach ($payload['data'] as $item) {
            if (is_array($item) && is_string($item['slug'] ?? null) && is_string($item['title'] ?? null)) {
                $items[] = $item;
            }
        }

        return $items;
    }

    private function syncCourse(array $remoteCourse): void
    {
        $slug = $remoteCourse['slug'];
        $course = Course::where('slug', $slug)->first();
        $categoryName = trim((string) ($remoteCourse['category'] ?? 'Development')) ?: 'Development';
        $categorySlug = trim((string) ($remoteCourse['categorySlug'] ?? '')) ?: Str::slug($categoryName);
        $category = CourseCategory::updateOrCreate(
            ['slug' => $categorySlug],
            ['name' => $categoryName, 'status' => true]
        );

        $instructorId = $course?->instructor_id;
        if (!$instructorId) {
            $instructorEmail = strtolower(trim((string) ($remoteCourse['instructorEmail'] ?? '')));
            $instructorId = $instructorEmail !== ''
                ? User::where('email', $instructorEmail)->whereIn('role', ['admin', 'instructor'])->value('id')
                : null;
            $instructorId ??= User::whereIn('role', ['admin', 'instructor'])
                ->orderByRaw("CASE WHEN role = 'instructor' THEN 0 ELSE 1 END")
                ->value('id');
        }

        $price = max(0, (float) ($remoteCourse['originalPrice'] ?? $remoteCourse['price'] ?? 0));
        $salePrice = isset($remoteCourse['salePrice']) && $remoteCourse['salePrice'] !== ''
            ? max(0, (float) $remoteCourse['salePrice'])
            : (isset($remoteCourse['originalPrice'], $remoteCourse['price']) && (float) $remoteCourse['price'] < (float) $remoteCourse['originalPrice']
                ? max(0, (float) $remoteCourse['price'])
                : null);
        $isFree = (bool) ($remoteCourse['isFree'] ?? ($price <= 0));

        $course ??= new Course();
        $course->fill([
            'category_id' => $category->id,
            'instructor_id' => $instructorId,
            'source_instructor_name' => is_string($remoteCourse['instructor'] ?? null) ? $remoteCourse['instructor'] : null,
            'title' => $remoteCourse['title'],
            'slug' => $slug,
            'subtitle' => $remoteCourse['subtitle'] ?? null,
            'description' => $remoteCourse['description'] ?? null,
            'thumbnail' => $remoteCourse['image'] ?? $remoteCourse['thumbnail'] ?? null,
            'preview_video_url' => $remoteCourse['previewVideoUrl'] ?? null,
            'price' => $price,
            'sale_price' => $salePrice,
            'currency' => $remoteCourse['currency'] ?? 'INR',
            'is_free' => $isFree,
            'duration_weeks' => max(1, (int) ($remoteCourse['durationWeeks'] ?? 8)),
            'level' => $this->normalizeLevel((string) ($remoteCourse['level'] ?? 'all_levels')),
            'status' => 'published',
        ]);
        $course->save();

        if (isset($remoteCourse['syllabus']) && is_array($remoteCourse['syllabus'])) {
            $course->modules()->update(['is_published' => false]);
            foreach (array_values($remoteCourse['syllabus']) as $modulePosition => $remoteModule) {
                if (!is_array($remoteModule)) {
                    continue;
                }

                $position = $modulePosition + 1;
                $module = $course->modules()->firstOrNew(['position' => $position]);
                $module->fill([
                    'title' => (string) ($remoteModule['module'] ?? $remoteModule['title'] ?? "Module {$position}"),
                    'description' => $remoteModule['description'] ?? null,
                    'position' => $position,
                    'is_published' => true,
                ]);
                $module->save();

                foreach (array_values(is_array($remoteModule['lessons'] ?? null) ? $remoteModule['lessons'] : []) as $lessonPosition => $remoteLesson) {
                    $lessonPosition++;
                    $lessonTitle = is_string($remoteLesson)
                        ? $remoteLesson
                        : (string) ($remoteLesson['title'] ?? "Lesson {$lessonPosition}");
                    $lessonData = is_array($remoteLesson) ? $remoteLesson : [];
                    $lesson = $module->lessons()->firstOrNew(['position' => $lessonPosition]);
                    $lesson->fill([
                        'title' => $lessonTitle,
                        'slug' => (string) ($lessonData['slug'] ?? Str::slug($lessonTitle)),
                        'type' => 'video',
                        'video_url' => $lessonData['videoUrl'] ?? $lessonData['video_url'] ?? null,
                        'duration_seconds' => max(0, (int) ($lessonData['durationSeconds'] ?? $lessonData['duration_seconds'] ?? 0)),
                        'position' => $lessonPosition,
                    ]);
                    $lesson->save();
                }
            }
        }
    }

    private function syncOnlineCourse(array $remoteCourse): void
    {
        OnlineCourse::updateOrCreate(
            ['slug' => $remoteCourse['slug']],
            [
                'title' => $remoteCourse['title'],
                'programming_language' => $remoteCourse['programming_language'] ?? 'General',
                'category' => $remoteCourse['category'] ?? 'Development',
                'subtitle' => $remoteCourse['subtitle'] ?? null,
                'description' => $remoteCourse['description'] ?? null,
                'video_url' => $remoteCourse['video_url'] ?? null,
                'thumbnail' => $remoteCourse['thumbnail'] ?? null,
                'price' => max(0, (float) ($remoteCourse['price'] ?? 0)),
                'original_price' => max(0, (float) ($remoteCourse['original_price'] ?? $remoteCourse['price'] ?? 0)),
                'is_free' => (bool) ($remoteCourse['is_free'] ?? false),
                'duration_hours' => (string) ($remoteCourse['duration'] ?? ''),
                'total_lessons' => max(0, (int) ($remoteCourse['lessons_count'] ?? 0)),
                'level' => $remoteCourse['level'] ?? 'beginner',
                'instructor_name' => $remoteCourse['instructor'] ?? null,
                'has_live_option' => (bool) ($remoteCourse['has_live_option'] ?? false),
                'status' => 'published',
            ]
        );
    }

    private function normalizeLevel(string $level): string
    {
        $normalized = strtolower(str_replace([' ', '-'], '_', trim($level)));

        return in_array($normalized, ['beginner', 'intermediate', 'advanced', 'all_levels'], true)
            ? $normalized
            : 'all_levels';
    }
}

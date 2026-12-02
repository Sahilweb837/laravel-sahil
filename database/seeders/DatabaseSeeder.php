<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Web Development',
            'Digital Marketing',
            'Data Science',
            'Ethical Hacking',
            'UI/UX Design',
            'Software Engineering',
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat)],
                ['name' => $cat, 'status' => 'active', 'description' => $cat . ' tutorials and trends.']
            );
        }

        $tags = ['Laravel', 'PHP', 'JavaScript', 'SEO', 'Security', 'Design', 'Python', 'AI'];
        foreach ($tags as $t) {
            Tag::firstOrCreate(
                ['slug' => Str::slug($t)],
                ['name' => $t]
            );
        }

        // Auto-recover blogs and feedback if database is fresh
        try {
            \App\Services\BlogArchiveService::autoRecoverIfEmpty();
            \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();
        } catch (\Throwable $e) {}
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('online_courses')->insertOrIgnore([
            'title' => 'Cloud DevOps with Go (Golang) & Kubernetes',
            'slug' => 'cloud-devops-go-kubernetes',
            'programming_language' => 'Go',
            'category' => 'Cloud & DevOps',
            'subtitle' => 'Build ultra-fast microservices, cloud CLI tools, Docker orchestration, and CI/CD pipelines in Go.',
            'description' => 'Practical Go for backend and cloud engineers. Concurrency patterns, goroutines, channels, Kubernetes operators, and gRPC communication.',
            'video_url' => 'https://www.youtube.com/watch?v=yyUHQIec83I',
            'thumbnail' => 'https://images.unsplash.com/photo-1516116211227-bbc04294a896?w=800&q=80',
            'price' => 3499,
            'original_price' => 8499,
            'is_free' => false,
            'duration_hours' => '26 Hours',
            'total_lessons' => 35,
            'level' => 'Intermediate to Advanced',
            'instructor_name' => 'Siddharth Rana (Cloud DevOps Lead)',
            'has_live_option' => true,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('online_courses')->where('slug', 'cloud-devops-go-kubernetes')->delete();
    }
};

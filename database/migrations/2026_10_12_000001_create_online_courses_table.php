<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('online_courses')) {
            Schema::create('online_courses', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('programming_language')->default('JavaScript'); // Python, JavaScript, Java, PHP, C++, etc.
                $table->string('category')->default('Web Development');
                $table->string('subtitle')->nullable();
                $table->text('description')->nullable();
                $table->text('video_url')->nullable();
                $table->string('video_file')->nullable();
                $table->string('thumbnail')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->decimal('original_price', 10, 2)->default(0);
                $table->boolean('is_free')->default(false);
                $table->string('duration_hours')->default('12 Hours');
                $table->integer('total_lessons')->default(15);
                $table->string('level')->default('Beginner to Advanced');
                $table->string('instructor_name')->default('Netcoder Senior Faculty');
                $table->boolean('has_live_option')->default(true);
                $table->string('status', 30)->default('published');
                $table->timestamps();
            });

            // Seed initial high quality online courses with videos
            DB::table('online_courses')->insert([
                [
                    'title' => 'Python Full-Stack & Agentic AI Masterclass',
                    'slug' => 'python-fullstack-agentic-ai-masterclass',
                    'programming_language' => 'Python',
                    'category' => 'Data Science & AI',
                    'subtitle' => 'Master Python 3.12, FastAPI, LangChain, OpenAI Agents SDK and Autonomous Workflows with Hands-on Projects.',
                    'description' => 'Comprehensive masterclass covering Python from scratch to enterprise AI applications. Build LLM agents, REST APIs, and database-backed services.',
                    'video_url' => 'https://www.youtube.com/watch?v=_uQrJ0TkZlc',
                    'video_file' => null,
                    'thumbnail' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=800&q=80',
                    'price' => 0.00,
                    'original_price' => 4999.00,
                    'is_free' => true,
                    'duration_hours' => '24 Hours',
                    'total_lessons' => 32,
                    'level' => 'Beginner to Advanced',
                    'instructor_name' => 'Dr. Sahil Sharma (AI Lead)',
                    'has_live_option' => true,
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Full-Stack Next.js 15 & Modern React 19',
                    'slug' => 'nextjs-15-react-19-fullstack',
                    'programming_language' => 'JavaScript',
                    'category' => 'Web Development',
                    'subtitle' => 'Build high-performance web applications with Next.js App Router, Server Actions, TailwindCSS and TypeScript.',
                    'description' => 'Complete modern fullstack web development guide. Learn full stack React 19, Node.js integration, PostgreSQL, and production cloud deployments.',
                    'video_url' => 'https://www.youtube.com/watch?v=wm5gMKuwSYk',
                    'video_file' => null,
                    'thumbnail' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&q=80',
                    'price' => 2999.00,
                    'original_price' => 7999.00,
                    'is_free' => false,
                    'duration_hours' => '28 Hours',
                    'total_lessons' => 45,
                    'level' => 'All Levels',
                    'instructor_name' => 'Vivek Rana (Principal Engineer)',
                    'has_live_option' => true,
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Java Enterprise Architecture & Spring Boot 3',
                    'slug' => 'java-enterprise-spring-boot',
                    'programming_language' => 'Java',
                    'category' => 'Enterprise Backend',
                    'subtitle' => 'Microservices, Docker, Kafka, Hibernate and Cloud-Native Java Development for High-Scale Systems.',
                    'description' => 'Industry-standard Java course covering Core Java, OOP design patterns, Spring Boot 3, RESTful APIs, Spring Security, and distributed caching.',
                    'video_url' => 'https://www.youtube.com/watch?v=A74TOX803D0',
                    'video_file' => null,
                    'thumbnail' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80',
                    'price' => 0.00,
                    'original_price' => 5999.00,
                    'is_free' => true,
                    'duration_hours' => '30 Hours',
                    'total_lessons' => 38,
                    'level' => 'Intermediate',
                    'instructor_name' => 'Er. Rajesh Kumar',
                    'has_live_option' => true,
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'C++ Systems Programming & Advanced DSA',
                    'slug' => 'cpp-systems-programming-dsa',
                    'programming_language' => 'C++',
                    'category' => 'Systems & Algorithms',
                    'subtitle' => 'Master low-level memory management, pointers, STL, and algorithmic problem solving for Top Tech Interviews.',
                    'description' => 'Comprehensive C++ training for high-performance computing, game engines, and competitive programming. Includes 250+ DSA problems solved.',
                    'video_url' => 'https://www.youtube.com/watch?v=vLnPwxZdW4Y',
                    'video_file' => null,
                    'thumbnail' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800&q=80',
                    'price' => 1999.00,
                    'original_price' => 4999.00,
                    'is_free' => false,
                    'duration_hours' => '22 Hours',
                    'total_lessons' => 28,
                    'level' => 'Beginner to Advanced',
                    'instructor_name' => 'Aarav Patel (Systems Architect)',
                    'has_live_option' => true,
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Modern PHP 8.3 & Laravel 11 Full-Stack',
                    'slug' => 'modern-php-laravel-fullstack',
                    'programming_language' => 'PHP',
                    'category' => 'Web Development',
                    'subtitle' => 'Build robust SaaS applications, REST APIs, Livewire components, and payment gateways with Laravel 11.',
                    'description' => 'From PHP foundations to production Laravel architecture. Learn Eloquent ORM, MVC pattern, Queue workers, and multi-tenant systems.',
                    'video_url' => 'https://www.youtube.com/watch?v=MYyJ4PuL4pY',
                    'video_file' => null,
                    'thumbnail' => 'https://images.unsplash.com/photo-1599507593499-a3f7f7d97f66?w=800&q=80',
                    'price' => 0.00,
                    'original_price' => 3999.00,
                    'is_free' => true,
                    'duration_hours' => '20 Hours',
                    'total_lessons' => 26,
                    'level' => 'All Levels',
                    'instructor_name' => 'Nitin Kapoor (Founder & CTO)',
                    'has_live_option' => true,
                    'status' => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('online_courses');
    }
};

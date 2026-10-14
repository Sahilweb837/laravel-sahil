<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_listing_is_paginated_and_does_not_remove_saved_posts(): void
    {
        $publishedBlogs = collect();

        for ($i = 1; $i <= 10; $i++) {
            $publishedBlogs->push(Blog::create([
                'title' => "Published blog {$i}",
                'slug' => "published-blog-{$i}",
                'excerpt' => "Excerpt for published blog {$i}",
                'date_posted' => now()->toDateString(),
                'status' => 'published',
            ]));
        }

        $draft = Blog::create([
            'title' => 'Unpublished blog',
            'slug' => 'unpublished-blog',
            'excerpt' => 'This draft must stay private.',
            'date_posted' => now()->toDateString(),
            'status' => 'draft',
        ]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('Published blog 10')
            ->assertDontSee('Published blog 1</a>')
            ->assertDontSee('Unpublished blog');

        $this->get('/blog?page=2')
            ->assertOk()
            ->assertSee('Published blog 1');

        $this->assertDatabaseHas('blogs', ['id' => $draft->id, 'status' => 'draft']);
        $this->assertDatabaseCount('blogs', 11);
    }

    public function test_blog_detail_shows_excerpt_when_full_content_is_empty(): void
    {
        $blog = Blog::create([
            'title' => 'Blog with an excerpt only',
            'slug' => 'blog-with-an-excerpt-only',
            'excerpt' => 'The excerpt should appear in the article body.',
            'main_content' => '',
            'category' => 'Testing',
            'date_posted' => now()->toDateString(),
            'status' => 'published',
        ]);

        Blog::create([
            'title' => 'Related testing article',
            'slug' => 'related-testing-article',
            'excerpt' => 'A related article from the same category.',
            'category' => 'Testing',
            'date_posted' => now()->toDateString(),
            'status' => 'published',
        ]);

        $this->get('/blog/' . $blog->slug)
            ->assertOk()
            ->assertSee('Blog with an excerpt only')
            ->assertSee('The excerpt should appear in the article body.')
            ->assertSee('Related Articles')
            ->assertSee('Related testing article');

        $this->assertDatabaseHas('blogs', ['id' => $blog->id]);
        $this->assertDatabaseCount('blogs', 2);
    }

    public function test_legacy_blog_details_url_redirects_to_the_published_blog(): void
    {
        Blog::create([
            'title' => 'Legacy URL article',
            'slug' => 'crud-test-1790333893',
            'excerpt' => 'An article previously linked with the legacy URL.',
            'date_posted' => now()->toDateString(),
            'status' => 'published',
        ]);

        $this->get('/blog-details.php?slug=crud-test-1790333893')
            ->assertRedirect(url('/blog/crud-test-1790333893'));
    }

    public function test_blog_is_reachable_from_the_site_navigation(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('href="' . url('/blog') . '"', false);
    }

    public function test_career_and_online_course_pages_show_admin_published_blogs(): void
    {
        Blog::create([
            'title' => 'Admin published site article',
            'slug' => 'admin-published-site-article',
            'excerpt' => 'This article should appear on relevant site pages.',
            'date_posted' => now()->toDateString(),
            'status' => 'published',
        ]);

        foreach (['/career', '/industrial-training', '/web-app-online', '/digital-marketing-online', '/data-science-online', '/data-analytics-online', '/ethical-hacking-online'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Admin published site article');
        }
    }
}

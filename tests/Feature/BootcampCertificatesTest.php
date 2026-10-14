<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BootcampCertificatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_bootcamp_page_displays_training_and_internship_certificate_images(): void
    {
        $this->get('/bootcamp')
            ->assertOk()
            ->assertSee('https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js', false)
            ->assertSee('src="' . asset('bootcampimages/traning.png') . '"', false)
            ->assertSee('src="' . asset('bootcampimages/internship.png') . '"', false)
            ->assertSee('traning.png', false)
            ->assertSee('internship.png', false)
            ->assertSee('Training Certificate')
            ->assertSee('Internship Certificate');
    }

    public function test_bootcamp_shows_blogs_published_from_the_admin(): void
    {
        Blog::create([
            'title' => 'Admin published bootcamp article',
            'slug' => 'admin-published-bootcamp-article',
            'excerpt' => 'This published article should appear on the bootcamp page.',
            'date_posted' => now()->toDateString(),
            'status' => 'published',
        ]);

        Blog::create([
            'title' => 'Admin draft bootcamp article',
            'slug' => 'admin-draft-bootcamp-article',
            'date_posted' => now()->toDateString(),
            'status' => 'draft',
        ]);

        $this->get('/bootcamp')
            ->assertOk()
            ->assertSee('Admin published bootcamp article')
            ->assertDontSee('Admin draft bootcamp article');
    }
}

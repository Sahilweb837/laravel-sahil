<?php

namespace Tests\Feature;

use Tests\TestCase;

class BootcampCertificatesTest extends TestCase
{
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
}

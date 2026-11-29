<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_page_renders_portfolio_and_hides_raw_phone(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dodipratama Krois');
        $response->assertSee('Web &amp; Mobile Developer', false);
        $response->assertSee('https://wa.me/6285754530946');
        $response->assertDontSee('085754530946');
        $response->assertDontSee('+62 813 5583 3471');
    }

    public function test_projects_catalog_and_category_filter_work(): void
    {
        $this->get('/proyek')->assertStatus(200)->assertSee('KPU Kota Ternate');
        $this->get('/proyek?kategori=web')->assertStatus(200)->assertSee('Website Absensi Magang KPU Kota Ternate');
        $this->get('/proyek?kategori=mobile')->assertStatus(200)->assertSee('Aplikasi Absensi Magang Berdampak');
    }

    public function test_project_detail_renders_and_missing_slug_returns_404(): void
    {
        $this->get('/proyek/sistem-absensi-kpu-kota-ternate')
            ->assertStatus(200)
            ->assertSee('KPU Kota Ternate');

        $this->get('/proyek/tidak-ada')->assertStatus(404);
    }

    public function test_language_switcher_toggles_between_id_and_en(): void
    {
        $this->from('/')->get('/bahasa/en')->assertRedirect('/');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Featured Projects')
            ->assertSee('Contact via WhatsApp');

        $this->from('/')->get('/bahasa/id')->assertRedirect('/');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Proyek Unggulan')
            ->assertSee('Hubungi via WhatsApp');
    }

    public function test_cv_download_returns_pdf(): void
    {
        $response = $this->get('/cv/unduh');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_contact_form_validates_honeypot_and_sends_mail(): void
    {
        Mail::fake();
        RateLimiter::clear('contact-form:127.0.0.1');

        $this->post('/kontak', [
            'name' => 'Recruiter',
            'email' => 'hr@example.com',
            'subject' => 'Tawaran Magang',
            'message' => 'Halo Dodi, kami tertarik mengundang Anda wawancara.',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasErrors('website');

        Mail::assertNothingSent();

        $this->post('/kontak', [
            'name' => 'Recruiter',
            'email' => 'hr@example.com',
            'subject' => 'Tawaran Magang',
            'message' => 'Halo Dodi, kami tertarik mengundang Anda wawancara.',
            'website' => '',
        ])->assertRedirect(route('home').'#kontak')
            ->assertSessionHas('contact_success');

        Mail::assertSent(ContactMessageMail::class, 1);
    }

    public function test_seo_sitemap_and_robots_endpoints_work(): void
    {
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/xml')
            ->assertSee('sistem-absensi-kpu-kota-ternate');

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('Sitemap:');
    }
}

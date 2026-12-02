<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_in_indonesian(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Setiap momen punya')
            ->assertSee('Standar nasional')
            ->assertSee('Peluncuran Produk Nusantara');
    }

    public function test_home_page_renders_in_english(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('Every moment has a')
            ->assertSee('National standard')
            ->assertSee('Nusantara Product Launch');
    }

    public function test_work_index_renders_both_locales(): void
    {
        $this->get('/work')->assertOk()->assertSee('Portofolio');
        $this->get('/en/work')->assertOk()->assertSee('Portfolio');
    }

    public function test_album_page_renders_both_locales(): void
    {
        $this->get('/work/peluncuran-produk-nusantara')
            ->assertOk()
            ->assertSee('Peluncuran Produk Nusantara')
            ->assertSee('Kembali ke portofolio')
            ->assertSee('peluncuran-produk-nusantara-1-1200.webp');

        $this->get('/en/work/peluncuran-produk-nusantara')
            ->assertOk()
            ->assertSee('Nusantara Product Launch')
            ->assertSee('Back to portfolio');
    }

    public function test_unknown_album_returns_404(): void
    {
        $this->get('/work/tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_services_page_renders(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('Corporate Event &amp; Launch', false)
            ->assertSee('Cara kami bekerja');

        $this->get('/en/services')->assertOk()->assertSee('How we work');
    }

    public function test_about_page_renders(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Kami tidak mulai dari nol')
            ->assertSee('Mataram');

        $this->get('/en/about')->assertOk()->assertSee('We do not start from zero');
    }

    public function test_contact_page_renders(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Mulai dari WhatsApp')
            ->assertSee('Kota mana saja yang bisa dikerjakan')
            ->assertSee('Bagaimana budget ditentukan')
            ->assertSee('hello@motif27.id');

        $this->get('/en/contact')->assertOk()->assertSee('Start on WhatsApp');
    }

    public function test_whatsapp_redirect_records_a_lead(): void
    {
        $response = $this->get('/wa?source=hero&locale=id&page=/');

        $response->assertRedirect();
        $this->assertStringContainsString('wa.me', $response->headers->get('Location'));
        $this->assertStringContainsString('Jenis%20acara', $response->headers->get('Location'));
        $this->assertDatabaseHas('whatsapp_leads', [
            'source' => 'hero',
            'locale' => 'id',
        ]);
    }

    public function test_lead_admin_requires_basic_auth(): void
    {
        config([
            'leads.user' => 'admin',
            'leads.password' => 'secret',
        ]);

        $this->get('/internal/leads')->assertStatus(401);

        $this->withHeaders([
            'Authorization' => 'Basic '.base64_encode('admin:secret'),
        ])->get('/internal/leads')
            ->assertOk()
            ->assertSee('WhatsApp Leads');
    }

    public function test_public_copy_has_no_mockup_labels(): void
    {
        $pages = [
            '/', '/work', '/work/peluncuran-produk-nusantara', '/services', '/about', '/contact',
            '/en', '/en/work', '/en/work/peluncuran-produk-nusantara', '/en/services', '/en/about', '/en/contact',
        ];

        foreach ($pages as $page) {
            $response = $this->get($page)->assertOk();

            foreach (['placeholder', 'contoh', 'mockup', 'demo', 'sample'] as $word) {
                $response->assertDontSee($word, false);
            }
        }
    }

    public function test_about_page_lists_delivered_and_next_cities(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Sudah dikerjakan')
            ->assertSee('Rencana jangkauan')
            ->assertSee('Jakarta')
            ->assertSee('Balikpapan');
    }

    public function test_sitemap_lists_both_locales(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee('<urlset', false);
        $response->assertSee('/en/work/peluncuran-produk-nusantara', false);
    }
}

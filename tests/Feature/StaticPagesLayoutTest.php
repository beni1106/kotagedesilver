<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Setting;
use App\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaticPagesLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cara_belanja_with_a_numbered_list_renders_as_an_onboarding_flow(): void
    {
        Page::create([
            'slug' => 'cara-belanja',
            'title_id' => 'Cara Belanja',
            'body_id' => '<p>Pembuka cerita.</p><ol><li><strong>Pilih produk</strong> di katalog.</li><li><strong>Hubungi kami</strong> lewat WhatsApp.</li></ol><p>Penutup cerita.</p>',
        ]);

        $this->get('/cara-belanja')->assertOk()
            ->assertSee('data-onboard', false)
            ->assertSee('Pembuka cerita.')
            ->assertSee('Pilih produk')
            ->assertSee('Hubungi kami')
            ->assertSee('Penutup cerita.')
            ->assertSee('data-onb-restart', false);
    }

    public function test_cara_belanja_without_a_list_falls_back_to_centered_text(): void
    {
        Page::create(['slug' => 'cara-belanja', 'title_id' => 'Cara Belanja', 'body_id' => '<p>Hanya teks biasa.</p>']);

        $this->get('/cara-belanja')->assertOk()
            ->assertDontSee('data-onboard', false)
            ->assertSee('prose-ks-center', false)
            ->assertSee('Hanya teks biasa.');
    }

    public function test_other_static_pages_are_centered_and_not_stories(): void
    {
        Page::create(['slug' => 'pengiriman', 'title_id' => 'Pengiriman', 'body_id' => '<ol><li>Satu</li><li>Dua</li></ol>']);

        $this->get('/pengiriman')->assertOk()
            ->assertSee('prose-ks-center', false)
            ->assertDontSee('data-onboard', false);
    }

    public function test_pengiriman_renders_service_packages_from_the_settings_table(): void
    {
        Page::create(['slug' => 'pengiriman', 'title_id' => 'Pengiriman', 'body_id' => '<p>Kami pakai JNE.</p><h2>Bobot volumetrik</h2><p>Penjelasan bobot.</p>']);
        Setting::create([
            'key' => 'shipping_services',
            'label' => 'Paket',
            'value' => "OKE | Ongkos Kirim Ekonomis | 3-5 hari | Murah. |\nReguler | Layanan ekspres | 1-2 hari | Cepat. | standar",
        ]);
        Shipment::create(['product_name' => 'Miniatur Contoh', 'destination' => 'Jakarta', 'courier' => 'JNE', 'tracking_number' => 'RAHASIA123', 'is_public' => true]);

        $this->get('/pengiriman')->assertOk()
            ->assertSee('Paket layanan JNE')
            ->assertSee('Ongkos Kirim Ekonomis')
            ->assertSee('Paket andalan kami')
            ->assertSee('Kami pakai JNE.')
            ->assertSee('Penjelasan bobot.')
            ->assertSee('Miniatur Contoh')
            ->assertDontSee('RAHASIA123')
            ->assertDontSee('prose-ks-center', false);
    }

    public function test_faq_and_contact_use_the_centered_header(): void
    {
        $this->get('/faq')->assertOk()->assertSee('text-center', false);
        $this->get('/hubungi-kami')->assertOk()->assertSee('text-center', false);
    }

    public function test_home_hero_only_has_the_requested_texts(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Kotagede • Yogyakarta', $html);
        $this->assertStringContainsString('Perak 925 asli dari Kotagede, Yogyakarta', $html);
        $this->assertStringContainsString('data-carriage-hero', $html);
        $this->assertStringContainsString('-scale-x-100', $html);
    }
}

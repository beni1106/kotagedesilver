<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteDefaultsTest extends TestCase
{
    use RefreshDatabase;

    private function product(): Product
    {
        $category = Category::create(['name_id' => 'Plakat', 'group' => 'souvenir']);

        return Product::create(['category_id' => $category->id, 'code' => 'P1', 'name' => 'Plakat Uji', 'price' => 1000000]);
    }

    public function test_default_bank_names_match_the_previous_hardcoded_text(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('BCA · BRI · Mandiri', false)
            ->assertSee('Transfer ke rekening BCA, BRI, atau Mandiri.');

        $this->get('/produk/'.$this->product()->slug)->assertOk()
            ->assertSee('Pembayaran lewat transfer BCA, BRI, atau Mandiri.');
    }

    public function test_bank_names_follow_the_banks_setting_in_admin(): void
    {
        Setting::create([
            'key' => 'banks',
            'label' => 'Rekening bank',
            'value' => "Bank Mega | Atas Nama | 123 | Yogya\nBNI | Atas Nama | 456 | Yogya",
        ]);

        $this->get('/')->assertOk()
            ->assertSee('Bank Mega · BNI', false)
            ->assertSee('Transfer ke rekening Bank Mega atau BNI.')
            ->assertDontSee('Mandiri');
    }

    public function test_bank_text_is_translated_in_english(): void
    {
        $this->get('/en')->assertOk()
            ->assertSee('Transfer to a BCA, BRI, or Mandiri account.');

        $this->get('/en/produk/'.$this->product()->slug)->assertOk()
            ->assertSee('Pay by bank transfer to BCA, BRI, or Mandiri.');
    }

    public function test_whatsapp_number_falls_back_to_config_and_prefers_the_admin_setting(): void
    {
        config(['site.whatsapp' => '6281234567890']);
        $this->assertSame('https://wa.me/6281234567890', wa_link());

        Setting::create(['key' => 'whatsapp', 'label' => 'WhatsApp', 'value' => '62 811-222-333']);
        $this->assertSame('https://wa.me/62811222333', wa_link());
    }

    public function test_structured_data_uses_site_config(): void
    {
        config(['site.street_address' => 'Jl. Contoh No. 9', 'site.locality' => 'Bantul']);

        $this->get('/')->assertOk()
            ->assertSee('"streetAddress":"Jl. Contoh No. 9"', false)
            ->assertSee('"addressLocality":"Bantul"', false);
    }
}

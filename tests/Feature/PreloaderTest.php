<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreloaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_has_the_preloader_and_its_gate_script(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('data-preloader', $html);
        $this->assertStringContainsString('js/preload-gate.js', $html);
        $this->assertStringContainsString('Kotagede<br>Silver', $html);
        // Gerbang harus dimuat sebelum CSS agar kelas terpasang sebelum paint pertama
        $this->assertLessThan(strpos($html, 'rel="stylesheet"'), strpos($html, 'preload-gate.js'));
    }

    public function test_english_home_page_has_it_too(): void
    {
        $this->get('/en')->assertOk()->assertSee('data-preloader', false);
    }

    public function test_other_pages_do_not_have_a_preloader(): void
    {
        Page::create(['slug' => 'pembayaran', 'title_id' => 'Pembayaran', 'body_id' => '<p>x</p>']);

        foreach (['/katalog', '/pembayaran', '/faq', '/hubungi-kami'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertStringNotContainsString('data-preloader', $html, "layar loading muncul di {$url}");
            $this->assertStringNotContainsString('preload-gate.js', $html, "gerbang dimuat di {$url}");
        }
    }

    public function test_gate_script_is_an_external_file_so_the_csp_stays_strict(): void
    {
        $this->assertFileExists(public_path('js/preload-gate.js'));
        $this->assertStringContainsString('ks-preload', file_get_contents(public_path('js/preload-gate.js')));
        $this->assertStringContainsString("script-src 'self';", $this->get('/')->headers->get('Content-Security-Policy-Report-Only').';');
    }
}

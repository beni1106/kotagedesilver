<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SelfHostedFontsTest extends TestCase
{
    use RefreshDatabase;

    public function test_font_files_and_stylesheet_exist(): void
    {
        $this->assertFileExists(public_path('fonts/figtree-latin-wght.woff2'));
        $this->assertFileExists(public_path('fonts/cormorant-garamond-latin-wght.woff2'));
        $this->assertFileExists(public_path('css/ks-fonts.css'));

        $css = file_get_contents(public_path('css/ks-fonts.css'));
        $this->assertStringContainsString('font-family: "Figtree"', $css);
        $this->assertStringContainsString('font-family: "Cormorant Garamond"', $css);
        $this->assertStringContainsString('font-display: swap', $css);
    }

    public function test_pages_no_longer_call_google_fonts(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('fonts.gstatic.com', false)
            ->assertSee('css/ks-fonts.css', false)
            ->assertSee('fonts/figtree-latin-wght.woff2', false);
    }

    public function test_csp_no_longer_allows_google_fonts(): void
    {
        $csp = $this->get('/')->headers->get('Content-Security-Policy-Report-Only');

        $this->assertStringNotContainsString('googleapis', $csp);
        $this->assertStringContainsString("font-src 'self'", $csp);
    }
}

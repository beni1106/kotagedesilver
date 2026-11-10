<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_send_basic_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Permissions-Policy');
    }

    public function test_csp_is_report_only_by_default(): void
    {
        $response = $this->get('/');

        $response->assertHeader('Content-Security-Policy-Report-Only');
        $response->assertHeaderMissing('Content-Security-Policy');
        $this->assertStringContainsString("object-src 'none'", $response->headers->get('Content-Security-Policy-Report-Only'));
    }

    public function test_csp_can_be_enforced_or_turned_off(): void
    {
        config(['security.csp' => 'enforce']);
        $this->get('/')->assertHeader('Content-Security-Policy')->assertHeaderMissing('Content-Security-Policy-Report-Only');

        config(['security.csp' => 'off']);
        $this->get('/')->assertHeaderMissing('Content-Security-Policy')->assertHeaderMissing('Content-Security-Policy-Report-Only');
    }

    public function test_hsts_is_not_sent_outside_production(): void
    {
        // Lingkungan test bukan "production": HSTS tidak boleh terkirim agar localhost tidak "terkunci" ke HTTPS.
        $this->get('/')->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_public_pages_still_do_not_start_a_session(): void
    {
        $this->get('/')->assertCookieMissing(config('session.cookie'));
    }
}

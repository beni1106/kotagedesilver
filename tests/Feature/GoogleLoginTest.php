<?php

namespace Tests\Feature;

use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

/** Login Google khusus admin. Membutuhkan laravel/socialite (composer update). */
class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! class_exists(Socialite::class)) {
            $this->markTestSkipped('laravel/socialite belum terpasang. Jalankan: composer update');
        }

        config([
            'services.google.client_id' => 'id',
            'services.google.client_secret' => 'secret',
            'admin.emails' => ['pemilik@example.com'],
        ]);
    }

    private function googleReturns(string $email, bool $verified = true): void
    {
        $google = (new GoogleUser)
            ->setRaw(['email_verified' => $verified])
            ->map(['id' => '123', 'name' => 'Pemilik Toko', 'email' => $email]);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($google);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_listed_and_verified_email_is_logged_in(): void
    {
        $this->googleReturns('Pemilik@Example.com');

        $this->get('/auth/google/callback')->assertRedirect(Filament::getPanel('admin')->getUrl());

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'pemilik@example.com']);
    }

    public function test_email_that_is_not_listed_is_rejected_and_no_account_is_created(): void
    {
        $this->googleReturns('lain@example.com');

        $this->get('/auth/google/callback')->assertRedirect(Filament::getPanel('admin')->getLoginUrl());

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'lain@example.com']);
    }

    public function test_unverified_google_email_is_rejected_even_if_listed(): void
    {
        $this->googleReturns('pemilik@example.com', verified: false);

        $this->get('/auth/google/callback')->assertRedirect(Filament::getPanel('admin')->getLoginUrl());

        $this->assertGuest();
    }

    public function test_routes_return_404_when_google_is_not_configured(): void
    {
        config(['services.google.client_id' => null]);

        $this->get('/auth/google')->assertNotFound();
        $this->get('/auth/google/callback')->assertNotFound();
    }

    public function test_redirect_sends_the_visitor_to_google(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get('/auth/google')->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }
}

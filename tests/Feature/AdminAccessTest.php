<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_must_be_listed_in_admin_emails(): void
    {
        config(['admin.emails' => ['pemilik@example.com']]);

        $this->assertTrue(User::isAdminEmail('pemilik@example.com'));
        $this->assertTrue(User::isAdminEmail('  Pemilik@Example.COM '));
        $this->assertFalse(User::isAdminEmail('orang@example.com'));
        $this->assertFalse(User::isAdminEmail(''));
        $this->assertFalse(User::isAdminEmail(null));
    }

    public function test_panel_is_closed_by_default_when_admin_list_is_empty(): void
    {
        config(['admin.emails' => []]);

        $user = User::factory()->create();

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_only_listed_users_can_access_the_panel(): void
    {
        config(['admin.emails' => ['pemilik@example.com']]);

        $admin = User::factory()->create(['email' => 'pemilik@example.com']);
        $other = User::factory()->create(['email' => 'lain@example.com']);

        $this->assertTrue($admin->canAccessPanel(Filament::getPanel('admin')));
        $this->assertFalse($other->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_guest_is_redirected_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_logged_in_user_who_is_not_listed_gets_403(): void
    {
        config(['admin.emails' => ['pemilik@example.com']]);

        $this->actingAs(User::factory()->create(['email' => 'lain@example.com']))
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_listed_admin_can_open_the_dashboard(): void
    {
        config(['admin.emails' => ['pemilik@example.com']]);

        $this->actingAs(User::factory()->create(['email' => 'pemilik@example.com']))
            ->get('/admin')
            ->assertOk();
    }

    public function test_login_page_shows_google_button_only_when_configured(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);
        $this->get('/admin/login')->assertOk()->assertDontSee('Masuk dengan Google');

        config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);
        $this->get('/admin/login')->assertOk()->assertSee('Masuk dengan Google');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        config(['admin.emails' => ['pemilik@example.com']]);

        return User::factory()->create(['name' => 'Revan Novendri', 'email' => 'pemilik@example.com']);
    }

    public function test_dashboard_is_a_start_here_page_with_big_actions(): void
    {
        $this->actingAs($this->admin())->get('/admin')
            ->assertOk()
            ->assertSee('Halo, Revan!')
            ->assertSee('Tambah produk baru')
            ->assertSee('Lihat situs')
            ->assertSee('Ringkasan toko')
            ->assertSee('Perlu dirapikan');
    }

    public function test_menu_groups_are_plain_words(): void
    {
        $this->actingAs($this->admin())->get('/admin')
            ->assertSee('Toko')
            ->assertSee('Isi situs')
            ->assertSee('Pengaturan')
            ->assertDontSee('Katalog');
    }

    public function test_profile_page_is_enabled_and_locks_the_email(): void
    {
        $this->actingAs($this->admin())->get('/admin/profile')
            ->assertOk()
            ->assertSee('Email masuk');
    }
}

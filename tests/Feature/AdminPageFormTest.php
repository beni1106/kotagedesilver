<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\Pages\EditPage;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPageFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['admin.emails' => ['pemilik@example.com']]);
        $this->actingAs(User::factory()->create(['email' => 'pemilik@example.com']));
    }

    public function test_cara_belanja_cannot_be_saved_without_a_numbered_list(): void
    {
        $page = Page::create(['slug' => 'cara-belanja', 'title_id' => 'Cara Belanja', 'body_id' => '<p>a</p><ol><li>b</li></ol>']);

        Livewire::test(EditPage::class, ['record' => $page->getKey()])
            ->fillForm(['body_id' => '<p>Tanpa daftar bernomor</p>'])
            ->call('save')
            ->assertHasFormErrors(['body_id']);

        Livewire::test(EditPage::class, ['record' => $page->getKey()])
            ->fillForm(['body_id' => '<p>Pembuka</p><ol><li>Satu</li><li>Dua</li></ol>'])
            ->call('save')
            ->assertHasNoFormErrors();
    }

    public function test_other_pages_are_not_forced_to_contain_a_list(): void
    {
        $page = Page::create(['slug' => 'tentang-kami', 'title_id' => 'Tentang', 'body_id' => '<p>a</p>']);

        Livewire::test(EditPage::class, ['record' => $page->getKey()])
            ->fillForm(['body_id' => '<p>Teks biasa saja</p>'])
            ->call('save')
            ->assertHasNoFormErrors();
    }
}

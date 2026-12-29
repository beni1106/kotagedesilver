<?php

namespace Tests\Feature;

use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminProductWizardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['admin.emails' => ['pemilik@example.com']]);
        $this->actingAs(User::factory()->create(['email' => 'pemilik@example.com']));
    }

    private function product(array $over = []): Product
    {
        $cat = Category::create(['slug' => 'cincin', 'name_id' => 'Cincin', 'group' => 'perhiasan']);

        return Product::create($over + ['category_id' => $cat->id, 'code' => 'C-1', 'name' => 'Cincin Uji', 'slug' => 'cincin-uji', 'price' => 100000, 'dimensions' => '2 cm']);
    }

    public function test_create_page_is_a_wizard_with_the_steps_in_order(): void
    {
        $this->get('/admin/products/create')->assertOk()
            ->assertSeeInOrder(['Produk', 'Foto', 'Ukuran', 'Pre-order', 'Deskripsi', 'Tampilkan']);
    }

    public function test_single_size_product_has_no_size_list(): void
    {
        $product = $this->product(['variants' => [['label' => 'Kecil', 'price' => 1, 'is_preorder' => false], ['label' => 'Besar', 'price' => 2, 'is_preorder' => false]], 'price' => null]);

        Livewire::test(EditProduct::class, ["record" => $product->getRouteKey()])
            ->assertFormSet(['has_variants' => true, 'po_mode' => 'tidak'])
            ->fillForm(['has_variants' => false, 'price' => 250000, 'dimensions' => '10 cm'])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $product->fresh();
        $this->assertNull($fresh->variants);
        $this->assertSame(250000, $fresh->price);
    }

    public function test_multiple_sizes_take_their_price_from_the_list_and_flag_only_chosen_sizes_as_po(): void
    {
        $product = $this->product();

        Livewire::test(EditProduct::class, ["record" => $product->getRouteKey()])
            ->fillForm([
                'has_variants' => true,
                'variants' => [['label' => 'Kecil', 'price' => 100], ['label' => 'Besar', 'price' => 200]],
                'po_mode' => 'sebagian',
                'po_sizes' => ['Besar'],
                'preorder_note' => 'Dua minggu',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $product->fresh();
        $this->assertNull($fresh->price);
        $this->assertFalse($fresh->is_preorder);
        $this->assertSame([false, true], array_column($fresh->variants, 'is_preorder'));
        $this->assertSame('Dua minggu', $fresh->preorder_note);
    }

    public function test_choosing_not_preorder_clears_the_old_note(): void
    {
        $product = $this->product(['is_preorder' => true, 'preorder_note' => 'Lama']);

        Livewire::test(EditProduct::class, ["record" => $product->getRouteKey()])
            ->assertFormSet(['po_mode' => 'semua'])
            ->fillForm(['po_mode' => 'tidak'])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $product->fresh();
        $this->assertFalse($fresh->is_preorder);
        $this->assertNull($fresh->preorder_note);
    }

    public function test_normalize_never_leaks_helper_fields_into_the_database_row(): void
    {
        $row = ProductResource::normalize(['has_variants' => false, 'po_mode' => 'tidak', 'po_sizes' => [], 'name' => 'X']);

        $this->assertSame(['name', 'variants', 'is_preorder', 'preorder_note'], array_keys($row));
    }
}

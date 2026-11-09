<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Menjaga aturan harga, ukuran/varian, pre-order, dan slug produk. */
class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Kunci terjemahan berbahasa Indonesia: pakai id tanpa jatuh ke en.json.
        app()->setLocale('id');
        app()->setFallbackLocale('id');
    }

    public function test_single_price_is_formatted_as_rupiah(): void
    {
        $product = new Product(['price' => 1250000]);

        $this->assertSame('Rp 1.250.000', $product->price_label);
    }

    public function test_product_without_price_has_no_label(): void
    {
        $this->assertNull((new Product(['price' => null]))->price_label);
    }

    public function test_variants_with_different_prices_show_lowest_price_with_prefix(): void
    {
        $product = new Product(['variants' => [
            ['label' => '30 cm', 'price' => 750000],
            ['label' => '20 cm', 'price' => 500000],
        ]]);

        $this->assertSame('Mulai dari Rp 500.000', $product->price_label);
    }

    public function test_variants_with_same_price_have_no_prefix(): void
    {
        $product = new Product(['variants' => [
            ['label' => 'S', 'price' => 500000],
            ['label' => 'L', 'price' => 500000],
        ]]);

        $this->assertSame('Rp 500.000', $product->price_label);
    }

    public function test_variants_without_label_are_dropped(): void
    {
        $product = new Product(['variants' => [
            ['label' => '', 'price' => 100000],
            ['label' => '20 cm', 'price' => 500000],
        ]]);

        $this->assertCount(1, $product->variant_list);
        $this->assertSame('20 cm', $product->variant_list[0]['label']);
    }

    public function test_preorder_applies_to_all_variants_or_only_the_flagged_one(): void
    {
        $partial = new Product(['variants' => [
            ['label' => 'S', 'price' => 100000, 'is_preorder' => false],
            ['label' => 'L', 'price' => 200000, 'is_preorder' => true],
        ]]);

        $this->assertFalse($partial->variant_list[0]['is_preorder']);
        $this->assertTrue($partial->variant_list[1]['is_preorder']);
        $this->assertTrue($partial->is_preorder_any);

        $whole = new Product(['is_preorder' => true, 'variants' => [['label' => 'S', 'price' => 100000]]]);

        $this->assertTrue($whole->variant_list[0]['is_preorder']);
        $this->assertFalse((new Product(['price' => 1]))->is_preorder_any);
    }

    public function test_whatsapp_message_mentions_product_code_and_size(): void
    {
        $product = new Product(['name' => 'Miniatur Gedung', 'code' => '101']);

        $this->assertStringContainsString('Miniatur Gedung', $product->whatsappMessage());
        $this->assertStringContainsString('101', $product->whatsappMessage());
        $this->assertStringContainsString('20 cm', $product->whatsappMessage(['label' => '20 cm', 'is_preorder' => false]));
        $this->assertStringContainsString('pre-order', $product->whatsappMessage(['label' => '20 cm', 'is_preorder' => true]));
    }

    public function test_slug_is_unique_and_does_not_change_when_name_is_edited(): void
    {
        $category = Category::create(['name_id' => 'Souvenir', 'group' => 'souvenir']);
        $make = fn (string $code) => Product::create([
            'category_id' => $category->id, 'code' => $code, 'name' => 'Miniatur Gedung Silver',
        ]);

        $first = $make('1');
        $second = $make('2');

        $this->assertSame('miniatur-gedung-silver', $first->slug);
        $this->assertSame('miniatur-gedung-silver-2', $second->slug);

        // URL yang sudah terindeks Google tidak boleh berubah.
        $first->update(['name' => 'Nama Baru']);
        $this->assertSame('miniatur-gedung-silver', $first->fresh()->slug);
    }
}

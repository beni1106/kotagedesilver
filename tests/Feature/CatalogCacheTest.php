<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\CatalogCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CatalogCacheTest extends TestCase
{
    use RefreshDatabase;

    private function makeCategory(string $name = 'Plakat'): Category
    {
        return Category::create(['name_id' => $name, 'group' => 'souvenir']);
    }

    private function makeProduct(Category $category, array $attributes = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'code' => (string) random_int(1000, 999999),
            'name' => 'Produk '.random_int(1, 999999),
            'price' => 1000000,
        ], $attributes));
    }

    public function test_categories_are_cached_until_something_is_saved(): void
    {
        $category = $this->makeCategory();

        $this->assertSame('Plakat', CatalogCache::categories()->first()->name_id);

        // Ubah lewat query mentah (tanpa event model): cache sengaja belum tahu.
        DB::table('categories')->update(['name_id' => 'Nama Baru']);
        $this->assertSame('Plakat', CatalogCache::categories()->first()->name_id);

        // Menyimpan produk menghapus cache.
        $this->makeProduct($category);
        $this->assertSame('Nama Baru', CatalogCache::categories()->first()->name_id);
    }

    public function test_saving_a_category_flushes_the_cache(): void
    {
        $category = $this->makeCategory();
        CatalogCache::categories();

        $category->update(['name_id' => 'Diubah']);

        $this->assertSame('Diubah', CatalogCache::categories()->first()->name_id);
    }

    public function test_product_counts_follow_product_changes(): void
    {
        $category = $this->makeCategory();
        $active = $this->makeProduct($category);
        $inactive = $this->makeProduct($category, ['is_active' => false]);

        $this->assertEquals(1, CatalogCache::categories()->first()->products_count);

        $inactive->update(['is_active' => true]);
        $this->assertEquals(2, CatalogCache::categories()->first()->products_count);

        $active->delete();
        $this->assertEquals(1, CatalogCache::categories()->first()->products_count);
    }

    public function test_home_covers_use_the_first_photo_of_active_products(): void
    {
        $category = $this->makeCategory();
        $this->makeProduct($category, ['images' => ['produk/tersembunyi.jpg'], 'is_active' => false, 'sort_order' => 0]);
        $this->makeProduct($category, ['images' => ['produk/pertama.jpg', 'produk/kedua.jpg'], 'sort_order' => 1]);

        $this->assertSame('produk/pertama.jpg', CatalogCache::homeCovers()[$category->id]);
    }

    public function test_home_cover_cache_is_refreshed_when_a_product_is_hidden(): void
    {
        $category = $this->makeCategory();
        $product = $this->makeProduct($category, ['images' => ['produk/a.jpg']]);
        $this->assertSame('produk/a.jpg', CatalogCache::homeCovers()[$category->id]);

        $product->update(['is_active' => false]);

        $this->assertArrayNotHasKey($category->id, CatalogCache::homeCovers());
    }

    public function test_cache_holds_plain_arrays_that_survive_restricted_unserialize(): void
    {
        // Laravel 13 membaca cache dengan allowed_classes=false pada driver database/file: objek model akan rusak.
        $category = $this->makeCategory();
        $this->makeProduct($category, ['images' => ['produk/a.jpg']]);

        CatalogCache::categories();
        CatalogCache::homeCovers();

        foreach ([CatalogCache::CATEGORIES, CatalogCache::COVERS] as $key) {
            $cached = Cache::get($key);
            $roundTrip = unserialize(serialize($cached), ['allowed_classes' => false]);

            $this->assertIsArray($cached);
            $this->assertSame($cached, $roundTrip, "isi cache {$key} harus berupa data biasa");
        }
    }

    public function test_categories_come_back_as_models_with_counts_and_working_accessors(): void
    {
        $category = $this->makeCategory('Plakat');
        $this->makeProduct($category);

        CatalogCache::categories();
        $fromCache = CatalogCache::categories()->first();

        $this->assertInstanceOf(Category::class, $fromCache);
        $this->assertSame('Plakat', $fromCache->name);
        $this->assertEquals(1, $fromCache->products_count);
        $this->assertSame($category->slug, $fromCache->slug);
        $this->assertStringContainsString('/katalog/'.$category->slug, lr('catalog.category', ['category' => $fromCache]));
    }

    public function test_second_page_view_runs_fewer_queries_than_the_first(): void
    {
        $category = $this->makeCategory();
        $this->makeProduct($category, ['images' => ['produk/a.jpg']]);
        Cache::flush();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/')->assertOk();
        $first = count(DB::getQueryLog());

        DB::flushQueryLog();
        $this->get('/')->assertOk();
        $second = count(DB::getQueryLog());

        $this->assertLessThan($first, $second);
    }

    public function test_menu_and_catalog_show_new_categories_immediately(): void
    {
        $this->makeCategory('Plakat');
        $this->get('/katalog')->assertOk()->assertSee('Plakat');

        $this->makeCategory('Cincin Baru');

        $this->get('/katalog')->assertOk()->assertSee('Cincin Baru');
        $this->get('/')->assertOk()->assertSee('Cincin Baru');
    }
}

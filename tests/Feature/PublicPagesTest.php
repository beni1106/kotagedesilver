<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'souvenir-miniatur'],
            ['name_id' => 'Souvenir Miniatur', 'group' => 'souvenir'],
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'code' => '101',
            'name' => 'Miniatur Gedung Silver',
            'price' => 1250000,
        ], $attributes));
    }

    public function test_home_page_loads_in_both_languages(): void
    {
        $this->get('/')->assertOk();
        $this->get('/en')->assertOk();
    }

    public function test_indonesian_pages_are_not_shown_in_english(): void
    {
        // Kunci terjemahan berbahasa Indonesia dan tidak ada lang/id.json. Tanpa fallback "id",
        // Laravel jatuh ke en.json sehingga halaman Indonesia tampil berbahasa Inggris.
        config(['app.fallback_locale' => 'en']);

        $this->get('/')->assertSee('Lihat semua produk')->assertDontSee('View all products');
        $this->get('/en')->assertSee('View all products');
    }

    public function test_catalog_and_category_pages_list_active_products(): void
    {
        $this->makeProduct();
        $this->makeProduct(['code' => '102', 'name' => 'Produk Tersembunyi', 'is_active' => false]);

        $this->get('/katalog')->assertOk()->assertSee('Miniatur Gedung Silver')->assertDontSee('Produk Tersembunyi');
        $this->get('/katalog/souvenir-miniatur')->assertOk()->assertSee('Miniatur Gedung Silver');
    }

    public function test_catalog_search_filters_by_name_and_code(): void
    {
        $this->makeProduct();
        $this->makeProduct(['code' => '202', 'name' => 'Cincin Perak Polos']);

        $this->get('/katalog?q=Gedung')->assertOk()->assertSee('Miniatur Gedung Silver')->assertDontSee('Cincin Perak Polos');
        $this->get('/katalog?q=202')->assertOk()->assertSee('Cincin Perak Polos')->assertDontSee('Miniatur Gedung Silver');
    }

    public function test_array_query_parameters_do_not_cause_server_errors(): void
    {
        $this->makeProduct();

        foreach ([
            '/katalog?q[]=x',
            '/katalog?q[a][b]=x',
            '/katalog?bahan[][]=x',
            '/katalog?bahan[]=silver-925&bahan[][]=x',
            '/katalog?urut[]=nama',
            '/katalog/souvenir-miniatur?q[]=x',
            '/?q[]=x',
            '/en/faq?q[]=x',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_inactive_product_returns_404(): void
    {
        $this->makeProduct(['is_active' => false]);

        $this->get('/produk/miniatur-gedung-silver')->assertNotFound();
    }

    public function test_product_page_uses_absolute_image_urls_for_sharing_and_structured_data(): void
    {
        $this->makeProduct(['images' => ['produk/foto.jpg']]);
        $absolute = url('/storage/produk/foto.jpg');

        $this->assertStringStartsWith('http', $absolute);

        $this->get('/produk/miniatur-gedung-silver')
            ->assertOk()
            ->assertSee('<meta property="og:image" content="'.$absolute.'">', false)
            ->assertSee('"image":["'.$absolute.'"]', false);
    }

    public function test_media_url_is_always_absolute(): void
    {
        $this->assertNull(media_url(null));
        $this->assertSame(url('/storage/produk/a.jpg'), media_url('produk/a.jpg'));
        $this->assertSame(url('/img/logo.png'), media_url('/img/logo.png'));
        $this->assertSame('https://cdn.example.com/a.jpg', media_url('https://cdn.example.com/a.jpg'));
    }

    public function test_legacy_urls_redirect_permanently(): void
    {
        $this->makeProduct();

        $this->get('/barang/detail/Miniatur_Gedung_Silver')
            ->assertStatus(301)
            ->assertRedirect(route('product.show', 'miniatur-gedung-silver'));

        $this->get('/product/catalog/Souvenir_Miniatur')
            ->assertStatus(301)
            ->assertRedirect(route('catalog.category', 'souvenir-miniatur'));

        $this->get('/index.php/versi/index/eng')->assertStatus(301)->assertRedirect('/en');
        $this->get('/pay_method')->assertStatus(301)->assertRedirect('/pembayaran');
    }

    public function test_unknown_legacy_product_returns_404(): void
    {
        $this->get('/barang/detail/Tidak_Ada')->assertNotFound();
    }

    public function test_public_pages_do_not_start_a_session(): void
    {
        $this->makeProduct();

        foreach (['/', '/en', '/katalog', '/produk/miniatur-gedung-silver', '/en/faq', '/sitemap.xml'] as $url) {
            $this->get($url)->assertHeaderMissing('Set-Cookie');
        }
    }

    public function test_sitemap_lists_only_active_products_in_both_languages(): void
    {
        $this->makeProduct();
        $this->makeProduct(['code' => '102', 'name' => 'Produk Tersembunyi', 'is_active' => false]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('product.show', 'miniatur-gedung-silver'), false)
            ->assertSee(route('en.product.show', 'miniatur-gedung-silver'), false)
            ->assertDontSee('produk-tersembunyi', false);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageVariants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageVariantsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function putJpeg(string $path, int $w = 1600, int $h = 1200): void
    {
        $image = imagecreatetruecolor($w, $h);
        imagefill($image, 0, 0, imagecolorallocate($image, 190, 190, 190));
        ob_start();
        imagejpeg($image, null, 90);
        Storage::disk('public')->put($path, (string) ob_get_clean());
    }

    private function makeProduct(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'plakat'],
            ['name_id' => 'Plakat', 'group' => 'souvenir'],
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'code' => 'P1',
            'name' => 'Plakat Uji',
            'price' => 1000000,
        ], $attributes));
    }

    public function test_generate_creates_the_three_variants_and_is_idempotent(): void
    {
        $this->putJpeg('produk/a.jpg');

        $this->assertSame(3, ImageVariants::generate('produk/a.jpg'));

        Storage::disk('public')->assertExists(['produk/_w480/a.webp', 'produk/_w900/a.webp', 'produk/_og/a.jpg']);
        $this->assertSame(0, ImageVariants::generate('produk/a.jpg'));
        $this->assertSame(3, ImageVariants::generate('produk/a.jpg', force: true));
    }

    public function test_small_variant_really_is_smaller_than_the_original(): void
    {
        $this->putJpeg('produk/a.jpg');
        ImageVariants::generate('produk/a.jpg');

        $info = getimagesizefromstring(Storage::disk('public')->get('produk/_w480/a.webp'));

        $this->assertSame(480, $info[0]);
        $this->assertSame(360, $info[1]);
    }

    public function test_generate_ignores_missing_files_urls_and_broken_files(): void
    {
        Storage::disk('public')->put('produk/rusak.jpg', 'ini bukan gambar');

        $this->assertSame(0, ImageVariants::generate('produk/tidak-ada.jpg'));
        $this->assertSame(0, ImageVariants::generate('https://cdn.contoh.com/a.jpg'));
        $this->assertSame(0, ImageVariants::generate(null));
        $this->assertSame(0, ImageVariants::generate('produk/rusak.jpg'));
        Storage::disk('public')->assertMissing('produk/_w480/rusak.webp');
    }

    public function test_media_variant_uses_the_original_until_the_variant_exists(): void
    {
        $this->putJpeg('produk/a.jpg');

        $this->assertSame(url('/storage/produk/a.jpg'), media_variant('produk/a.jpg', 'sm'));
        $this->assertNull(media_variant(null, 'sm'));
        $this->assertNull(media_srcset('produk/a.jpg'));

        ImageVariants::generate('produk/a.jpg');

        $this->assertSame(url('/storage/produk/_w480/a.webp'), media_variant('produk/a.jpg', 'sm'));
        $this->assertSame(url('/storage/produk/_w900/a.webp'), media_variant('produk/a.jpg', 'md'));
        $this->assertSame(
            url('/storage/produk/_w480/a.webp').' 480w, '.url('/storage/produk/_w900/a.webp').' 900w',
            media_srcset('produk/a.jpg'),
        );
    }

    public function test_saving_a_product_creates_variants_for_its_photos(): void
    {
        $this->putJpeg('produk/p.jpg');

        $this->makeProduct(['images' => ['produk/p.jpg']]);

        Storage::disk('public')->assertExists(['produk/_w480/p.webp', 'produk/_w900/p.webp', 'produk/_og/p.jpg']);
    }

    public function test_saving_a_product_with_a_missing_photo_still_works(): void
    {
        $product = $this->makeProduct(['images' => ['produk/belum-ada.jpg']]);

        $this->assertNotNull($product->id);
    }

    public function test_category_and_article_covers_get_variants(): void
    {
        $this->putJpeg('kategori/k.jpg');
        $this->putJpeg('artikel/c.jpg');

        Category::create(['name_id' => 'Cincin', 'group' => 'perhiasan', 'image' => 'kategori/k.jpg']);
        Article::create(['title_id' => 'Judul', 'body_id' => '<p>x</p>', 'cover' => 'artikel/c.jpg', 'is_published' => true]);

        Storage::disk('public')->assertExists(['kategori/_w480/k.webp', 'artikel/_w900/c.webp']);
    }

    public function test_catalog_page_loads_small_variants_not_originals(): void
    {
        $this->putJpeg('produk/p.jpg');
        $this->makeProduct(['images' => ['produk/p.jpg']]);

        $this->get('/katalog')->assertOk()
            ->assertSee('/storage/produk/_w480/p.webp', false)
            ->assertSee('srcset=', false)
            ->assertDontSee('/storage/produk/p.jpg', false);
    }

    public function test_product_page_uses_md_for_gallery_og_variant_for_sharing_and_originals_in_structured_data(): void
    {
        $this->putJpeg('produk/p.jpg');
        $product = $this->makeProduct(['images' => ['produk/p.jpg']]);

        $this->get('/produk/'.$product->slug)->assertOk()
            ->assertSee('data-gallery-main src="'.url('/storage/produk/_w900/p.webp').'"', false)
            ->assertSee('<meta property="og:image" content="'.url('/storage/produk/_og/p.jpg').'">', false)
            ->assertSee('"image":["'.url('/storage/produk/p.jpg').'"]', false);
    }

    public function test_product_page_still_works_for_photos_without_variants(): void
    {
        $this->putJpeg('produk/lama.jpg');
        $product = $this->makeProduct(['images' => ['produk/lama.jpg']]);
        Storage::disk('public')->deleteDirectory('produk/_w480');
        Storage::disk('public')->deleteDirectory('produk/_w900');
        Storage::disk('public')->deleteDirectory('produk/_og');

        $this->get('/produk/'.$product->slug)->assertOk()
            ->assertSee('data-gallery-main src="'.url('/storage/produk/lama.jpg').'"', false);
        $this->get('/katalog')->assertOk()->assertSee('/storage/produk/lama.jpg', false);
    }

    public function test_optimize_command_processes_existing_photos_and_prunes_orphans(): void
    {
        // Foto lama: tercatat di database sebelum filenya/versinya ada.
        $this->makeProduct(['images' => ['produk/lama.jpg']]);
        $this->putJpeg('produk/lama.jpg');
        Storage::disk('public')->assertMissing('produk/_w480/lama.webp');

        $this->artisan('images:optimize')->assertExitCode(0);

        Storage::disk('public')->assertExists(['produk/_w480/lama.webp', 'produk/_w900/lama.webp', 'produk/_og/lama.jpg']);

        Storage::disk('public')->put('produk/_w480/yatim.webp', 'sisa');

        $this->artisan('images:optimize', ['--prune' => true])->assertExitCode(0);

        Storage::disk('public')->assertMissing('produk/_w480/yatim.webp');
        Storage::disk('public')->assertExists('produk/_w480/lama.webp');
    }

    public function test_for_card_scope_does_not_load_long_text_columns(): void
    {
        $this->makeProduct(['description_id' => 'Deskripsi panjang']);

        $product = Product::forCard()->first();

        $this->assertArrayNotHasKey('description_id', $product->getAttributes());
        $this->assertSame('Plakat Uji', $product->name);
        $this->assertNotNull($product->price_label);
    }
}

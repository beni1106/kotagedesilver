<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoInlineScriptsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_have_no_inline_event_handlers(): void
    {
        $category = Category::create(['name_id' => 'Plakat', 'group' => 'souvenir', 'image' => 'kategori/k.jpg']);
        $product = Product::create([
            'category_id' => $category->id, 'code' => 'P1', 'name' => 'Plakat Uji', 'price' => 1000000,
            'images' => ['produk/a.jpg', 'produk/b.jpg'], 'is_featured' => true,
        ]);
        $article = Article::create(['title_id' => 'Artikel', 'body_id' => '<p>x</p>', 'cover' => 'artikel/c.jpg', 'is_published' => true]);
        Page::create(['slug' => 'pembayaran', 'title_id' => 'Pembayaran', 'body_id' => '<p>x</p>']);

        $urls = ['/', '/en', '/katalog', '/katalog/'.$category->slug, '/produk/'.$product->slug, '/artikel', '/artikel/'.$article->slug, '/pembayaran', '/faq', '/hubungi-kami'];

        foreach ($urls as $url) {
            $html = $this->get($url)->getContent();

            $this->assertDoesNotMatchRegularExpression('/\son[a-z]+\s*=/i', $html, "atribut event inline ditemukan di {$url}");
        }
    }

    public function test_images_that_may_fail_are_marked_for_the_script(): void
    {
        $category = Category::create(['name_id' => 'Plakat', 'group' => 'souvenir']);
        Product::create(['category_id' => $category->id, 'code' => 'P1', 'name' => 'Plakat Uji', 'price' => 1000000, 'images' => ['produk/a.jpg']]);

        $this->get('/katalog')->assertOk()->assertSee('data-hide-on-error', false);
    }

    public function test_csp_policy_forbids_inline_scripts(): void
    {
        $csp = $this->get('/')->headers->get('Content-Security-Policy-Report-Only');

        $this->assertStringContainsString("script-src 'self';", $csp.';');
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $csp);
        $this->assertStringNotContainsString("'unsafe-eval'", $csp);
    }
}

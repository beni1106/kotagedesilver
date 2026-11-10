<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlugTest extends TestCase
{
    use RefreshDatabase;

    private function category(string $name = 'Plakat'): Category
    {
        return Category::create(['name_id' => $name, 'group' => 'souvenir']);
    }

    public function test_category_slug_is_unique_and_stable(): void
    {
        $first = $this->category('Cincin Perak');
        $second = $this->category('Cincin Perak');

        $this->assertSame('cincin-perak', $first->slug);
        $this->assertSame('cincin-perak-2', $second->slug);

        $first->update(['name_id' => 'Nama Lain']);
        $this->assertSame('cincin-perak', $first->fresh()->slug, 'slug tidak boleh berubah saat nama diedit');
    }

    public function test_article_slug_is_unique_and_stable(): void
    {
        $first = Article::create(['title_id' => 'Sejarah Perak Kotagede', 'body_id' => '<p>a</p>', 'is_published' => true]);
        $second = Article::create(['title_id' => 'Sejarah Perak Kotagede', 'body_id' => '<p>b</p>', 'is_published' => true]);

        $this->assertSame('sejarah-perak-kotagede', $first->slug);
        $this->assertSame('sejarah-perak-kotagede-2', $second->slug);

        $first->update(['title_id' => 'Judul Baru']);
        $this->assertSame('sejarah-perak-kotagede', $first->fresh()->slug);
    }

    public function test_fallback_slug_is_used_when_the_name_has_no_letters(): void
    {
        $category = $this->category('???');
        $article = Article::create(['title_id' => '!!!', 'body_id' => '<p>x</p>', 'is_published' => true]);
        $product = Product::create(['category_id' => $category->id, 'code' => 'X1', 'name' => '***', 'price' => 1]);

        $this->assertSame('kategori', $category->slug);
        $this->assertSame('artikel', $article->slug);
        $this->assertSame('produk', $product->slug);
    }

    public function test_an_explicit_slug_is_kept(): void
    {
        $category = Category::create(['name_id' => 'Apa Saja', 'group' => 'souvenir', 'slug' => 'slug-manual']);

        $this->assertSame('slug-manual', $category->slug);
    }

    public function test_slugs_are_unique_per_model_not_across_models(): void
    {
        $category = $this->category('Plakat');
        $article = Article::create(['title_id' => 'Plakat', 'body_id' => '<p>x</p>', 'is_published' => true]);

        $this->assertSame('plakat', $category->slug);
        $this->assertSame('plakat', $article->slug);
    }
}

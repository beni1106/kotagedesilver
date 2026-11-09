<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

/**
 * Mengalihkan alamat situs lama ke alamat baru dengan kode 301 (permanen).
 *
 * Alamat lama memakai nama berhuruf besar dengan garis bawah, mis.
 *   /barang/detail/Miniatur_Gedung_Silver
 *   /product/catalog/Souvenir_Miniatur
 * Keduanya diubah menjadi slug (miniatur-gedung-silver) lalu dicocokkan dengan database.
 */
class LegacyRedirectController extends Controller
{
    public function product(string $slug)
    {
        $product = Product::query()->where('slug', $this->slug($slug))->first();

        abort_unless($product, 404);

        return redirect()->route('product.show', $product, 301);
    }

    public function category(?string $slug = null)
    {
        if (blank($slug)) {
            return redirect()->route('catalog.index', [], 301);
        }

        $category = Category::query()->where('slug', $this->slug($slug))->first();

        abort_unless($category, 404);

        return redirect()->route('catalog.category', $category, 301);
    }

    public function language(string $lang)
    {
        return redirect($lang === 'eng' ? '/en' : '/', 301);
    }

    private function slug(string $legacy): string
    {
        // Str::slug membuang garis bawah, jadi ubah dulu menjadi spasi.
        return Str::slug(str_replace('_', ' ', urldecode($legacy)));
    }
}

<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Cache untuk data yang dibaca di hampir setiap halaman tetapi jarang berubah.
 *
 * Pola cache-aside dengan penghapusan eksplisit: data disimpan tanpa batas waktu dan dihapus
 * (flush) setiap kali produk atau kategori disimpan atau dihapus di admin. Driver cache "database"
 * dan "file" tidak mendukung tag, jadi hanya ada dua kunci tetap.
 *
 * PENTING: yang disimpan hanya data biasa (array), bukan objek model. Laravel 13 menolak membaca objek
 * dari cache (hasilnya __PHP_Incomplete_Class), jadi model dibentuk ulang dari array setiap kali dibaca.
 * Akhiran "_v2" membuat isi cache lama yang rusak diabaikan.
 */
final class CatalogCache
{
    public const CATEGORIES = 'catalog_categories_v2';

    public const COVERS = 'home_category_covers_v2';

    /** Semua kategori berurutan, dengan jumlah produk aktif (products_count). Dipakai menu, beranda, dan katalog. */
    public static function categories(): Collection
    {
        $rows = Cache::rememberForever(self::CATEGORIES, fn () => Category::withCount(['products as products_count' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')->orderBy('name_id')->get()
            ->map(fn (Category $category) => $category->getAttributes())
            ->all());

        return Category::hydrate(is_array($rows) ? $rows : []);
    }

    /** category_id => path foto pertama produk aktif di kategori itu (untuk kotak kategori di beranda). */
    public static function homeCovers(): array
    {
        $covers = Cache::rememberForever(self::COVERS, fn () => Product::active()
            ->select(['id', 'category_id', 'images'])
            ->orderBy('sort_order')->orderByDesc('id')
            ->get()
            ->groupBy('category_id')
            ->map(fn ($products) => $products->map(fn ($p) => ((array) $p->images)[0] ?? null)->filter()->first())
            ->all());

        return is_array($covers) ? $covers : [];
    }

    public static function flush(): void
    {
        Cache::forget(self::CATEGORIES);
        Cache::forget(self::COVERS);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Shipment;
use App\Models\Slide;
use App\Support\CatalogCache;

class HomeController extends Controller
{
    public function index()
    {
        $categories = CatalogCache::categories()->map(fn ($category) => clone $category);

        // Foto kotak kategori: gambar kategori bila diunggah, jika tidak foto produk pertamanya (di-cache).
        $firstImage = CatalogCache::homeCovers();

        foreach ($categories as $category) {
            $path = $category->image ?: ($firstImage[$category->id] ?? null);
            $category->setAttribute('cover', $path ? [$path] : []);
        }

        $featured = Product::active()->forCard()->where('is_featured', true)
            ->orderBy('sort_order')->orderByDesc('id')->limit(12)->get();

        if ($featured->isEmpty()) {
            $featured = Product::active()->forCard()->orderBy('sort_order')->orderByDesc('id')->limit(8)->get();
        }

        return view('home', [
            'slides' => Slide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'categories' => $categories,
            'featured' => $featured,
            'shipments' => Shipment::where('is_public', true)
                ->orderByDesc('shipped_on')->orderByDesc('id')->limit(6)->get(),
        ]);
    }
}

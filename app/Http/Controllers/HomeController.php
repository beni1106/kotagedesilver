<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\Slide;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')->orderBy('name_id')->get();

        // Foto kotak kategori: gambar kategori bila diunggah, jika tidak foto produk pertamanya.
        $firstImage = Product::active()
            ->select(['id', 'category_id', 'images'])
            ->orderBy('sort_order')->orderByDesc('id')
            ->get()
            ->groupBy('category_id')
            ->map(fn ($products) => $products->map(fn ($p) => ((array) $p->images)[0] ?? null)->filter()->first());

        foreach ($categories as $category) {
            $path = $category->image ?: ($firstImage[$category->id] ?? null);
            $category->setAttribute('cover', $path ? [$path] : []);
        }

        $featured = Product::active()->where('is_featured', true)
            ->orderBy('sort_order')->orderByDesc('id')->limit(12)->get();

        if ($featured->isEmpty()) {
            $featured = Product::active()->orderBy('sort_order')->orderByDesc('id')->limit(8)->get();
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

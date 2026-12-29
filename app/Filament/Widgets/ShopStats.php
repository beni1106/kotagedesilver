<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Models\Product;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShopStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected ?string $heading = 'Ringkasan toko';

    protected function getStats(): array
    {
        $shown = Product::query()->where('is_active', true)->count();
        $hidden = Product::query()->where('is_active', false)->count();

        return [
            Stat::make('Produk tampil di situs', $shown)
                ->icon('heroicon-o-sparkles')
                ->description('Klik untuk melihat daftar produk')
                ->url(ProductResource::getUrl('index')),
            Stat::make('Produk disembunyikan', $hidden)
                ->icon('heroicon-o-eye-slash')
                ->description($hidden ? 'Tidak terlihat pengunjung' : 'Semua produk tampil')
                ->color($hidden ? 'warning' : 'success'),
            Stat::make('Testimoni tampil', Testimonial::query()->where('is_published', true)->count())
                ->icon('heroicon-o-chat-bubble-left-right')
                ->url(TestimonialResource::getUrl('index')),
        ];
    }
}

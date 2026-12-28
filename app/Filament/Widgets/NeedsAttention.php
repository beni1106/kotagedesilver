<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Widgets\Widget;

/** Daftar pekerjaan yang layak dirapikan; bila kosong tampil "Semua beres". */
class NeedsAttention extends Widget
{
    protected string $view = 'filament.widgets.needs-attention';

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $noPhoto = Product::query()->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('images')->orWhere('images', '[]')->orWhere('images', ''))
            ->count();
        $noDescription = Product::query()->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('description_id')->orWhere('description_id', ''))
            ->count();

        $items = array_values(array_filter([
            $noPhoto ? ['text' => "{$noPhoto} produk belum punya foto", 'url' => ProductResource::getUrl('index', ['tableFilters' => ['tanpa_foto' => ['isActive' => true]]])] : null,
            $noDescription ? ['text' => "{$noDescription} produk belum punya deskripsi", 'url' => ProductResource::getUrl('index')] : null,
        ]));

        return ['items' => $items];
    }
}

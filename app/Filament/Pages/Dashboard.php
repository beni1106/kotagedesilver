<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\NeedsAttention;
use App\Filament\Widgets\ShopStats;
use App\Filament\Widgets\StartHere;
use Filament\Pages\Dashboard as BaseDashboard;

/** Halaman depan admin: arahan langkah pertama untuk pengguna awam, bukan halaman kosong. */
class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Mulai di sini';

    protected static ?string $navigationLabel = 'Mulai di sini';

    public function getWidgets(): array
    {
        return [StartHere::class, ShopStats::class, NeedsAttention::class];
    }

    public function getColumns(): int|array
    {
        return 1;
    }
}

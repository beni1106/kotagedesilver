<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Settings\SettingResource;
use App\Filament\Resources\Shipments\ShipmentResource;
use Filament\Widgets\Widget;

/** Empat tombol besar untuk pekerjaan yang paling sering dilakukan, plus panduan tiga langkah. */
class StartHere extends Widget
{
    protected string $view = 'filament.widgets.start-here';

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'name' => explode(' ', trim((string) auth()->user()?->name))[0] ?: 'Admin',
            'tiles' => [
                ['icon' => 'heroicon-o-plus-circle', 'title' => 'Tambah produk baru', 'hint' => 'Isi nama, harga, foto, lalu simpan.', 'url' => ProductResource::getUrl('create')],
                ['icon' => 'heroicon-o-pencil-square', 'title' => 'Ubah harga atau foto produk', 'hint' => 'Cari produknya, lalu klik Ubah.', 'url' => ProductResource::getUrl('index')],
                ['icon' => 'heroicon-o-truck', 'title' => 'Catat kiriman terakhir', 'hint' => 'Tampil sebagai bukti di halaman Pengiriman.', 'url' => ShipmentResource::getUrl('index')],
                ['icon' => 'heroicon-o-phone', 'title' => 'Ubah WhatsApp, alamat, rekening', 'hint' => 'Satu tempat untuk semua kontak toko.', 'url' => SettingResource::getUrl('index')],
            ],
            'siteUrl' => url('/'),
        ];
    }
}

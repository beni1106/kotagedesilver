<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Memasang 7 kategori baru + 83 produk dari Tokopedia.
 *
 *   php artisan db:seed --class=TokopediaSeeder
 *
 * Aman dijalankan berulang kali (updateOrCreate) dan TIDAK menghapus produk yang sudah ada:
 *  - produk lama dipindah ke kategori baru, lalu kategori lamanya (Cincin, Gelang, dst.) dihapus;
 *  - kategori yang Anda buat sendiri lewat admin tidak disentuh;
 *  - produk Tokopedia ditampilkan lebih dulu daripada produk lama.
 *
 * Foto TIDAK diisi di sini: unggah sendiri lewat /admin (Katalog > Produk > Foto produk).
 * Foto yang sudah Anda unggah tidak ditimpa bila seeder dijalankan ulang.
 */
class TokopediaSeeder extends Seeder
{
    /** Kategori lama (data awal) => kategori baru. */
    private const KATEGORI_LAMA = [
        'cincin' => 'perhiasan',
        'gelang' => 'perhiasan',
        'anting' => 'perhiasan',
        'kalung' => 'perhiasan',
        'liontin' => 'perhiasan',
        'tas-wanita' => 'perhiasan',
        'bros' => 'bros-pin',
        'peralatan' => 'hiasan-meja',
    ];

    public function run(): void
    {
        $data = require database_path('data/tokopedia_products.php');

        DB::transaction(function () use ($data) {
            // 1. Tujuh kategori baru
            foreach ($data['categories'] as $slug => $c) {
                Category::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name_id' => $c['name_id'],
                        'name_en' => $c['name_en'],
                        'group' => $c['group'],
                        'sort_order' => $c['sort_order'],
                    ]
                );
            }
            $ids = Category::pluck('id', 'slug');

            // 2. Pindahkan produk di kategori lama, lalu hapus kategori lama yang sudah kosong
            foreach (self::KATEGORI_LAMA as $lama => $baru) {
                $kategori = Category::where('slug', $lama)->first();
                if (! $kategori) {
                    continue;
                }
                Product::where('category_id', $kategori->id)->update(['category_id' => $ids[$baru]]);
                $kategori->delete();
            }

            // 3. Produk lama turun ke bawah (hanya sekali: yang urutannya masih < 100)
            $kodeBaru = array_column($data['products'], 'code');
            Product::whereNotIn('code', $kodeBaru)->where('sort_order', '<', 100)->increment('sort_order', 100);

            // 4. Produk Tokopedia
            foreach ($data['products'] as $i => $p) {
                $varian = collect($p['variants'] ?? [])
                    ->map(fn ($v) => ['label' => $v['label'], 'price' => $v['price'], 'is_preorder' => $v['po']])
                    ->values()
                    ->all();

                Product::updateOrCreate(
                    ['code' => $p['code']],
                    [
                        'category_id' => $ids[$p['category']],
                        'name' => $p['name'],
                        'price' => $varian ? null : $p['price'],
                        'dimensions' => $varian ? null : ($p['dimensions'] ?? null),
                        'material' => $p['material'] ?? null,
                        'variants' => $varian ?: null,
                        'is_preorder' => $varian ? false : ($p['po'] ?? false),
                        'is_featured' => $p['featured'] ?? false,
                        'is_active' => true,
                        'sort_order' => $i + 1,
                    ]
                );
            }
        });

        $this->command?->info('Selesai: '.count($data['categories']).' kategori dan '.count($data['products']).' produk Tokopedia. Foto diunggah manual lewat /admin.');
    }
}
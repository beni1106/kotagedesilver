<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal dari situs lama (pengaturan, halaman, FAQ, slide, kiriman terakhir),
     * lalu 7 kategori + 83 produk dari Tokopedia. Aman dijalankan ulang. Akun admin
     * dibuat terpisah lewat `php artisan make:filament-user`.
     */
    public function run(): void
    {
        $this->call([
            CatalogSeeder::class,
            TokopediaSeeder::class,
        ]);
    }
}
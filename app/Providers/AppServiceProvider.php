<?php

namespace App\Providers;

use App\Support\CatalogCache;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Fungsi bantu: lr(), setting(), wa_link(), media_url(), lang_url(), page_title().
        require_once app_path('helpers.php');

        // Alamat foto berupa /storage/... (relatif), bukan APP_URL/storage/...
        // Bila APP_URL di .env berbeda dari alamat yang dibuka di browser (mis. localhost vs 127.0.0.1,
        // atau tanpa :8000), pratinjau foto di admin akan macet "Memuat" dan foto tidak tampil di situs.
        config(['filesystems.disks.public.url' => '/storage']);
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.daisy');

        // Bila situs memakai https (APP_URL diawali https://), semua URL yang dibuat Laravel ikut https,
        // termasuk URL foto absolut. Mencegah "mixed content" di belakang proxy/CDN yang meneruskan http.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Kategori per kelompok untuk mega menu dan footer di layout publik.
        View::composer('layouts.app', function ($view) {
            try {
                $menuGroups = CatalogCache::categories()->groupBy('group');
            } catch (\Illuminate\Database\QueryException) {
                // Tabel belum ada (sebelum php artisan migrate): menu kosong. Error lain sengaja tidak disembunyikan.
                $menuGroups = collect();
            }

            $view->with('menuGroups', $menuGroups);
        });
    }
}
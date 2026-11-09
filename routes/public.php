<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (tanpa session)
|--------------------------------------------------------------------------
| File ini dimuat di bootstrap/app.php dengan grup middleware "public"
| (hanya SubstituteBindings): tidak ada session, cookie, maupun CSRF, karena
| semua rute di sini hanya membaca (GET). Pengunjung dan bot tidak lagi
| menulis satu baris session ke database di setiap kunjungan.
| Rute yang butuh session (login Google admin) ada di routes/web.php.
*/

/*
|--------------------------------------------------------------------------
| Halaman publik, dua bahasa
|--------------------------------------------------------------------------
| Bahasa Indonesia tanpa awalan (/katalog), bahasa Inggris dengan awalan /en
| (/en/katalog). Rute Inggris bernama "en.<nama>", mis. en.catalog.index.
| Di Blade gunakan helper lr('catalog.index') agar mengikuti bahasa aktif.
*/
foreach (['id' => '', 'en' => 'en'] as $locale => $prefix) {
    Route::prefix($prefix)
        ->name($locale === 'en' ? 'en.' : '')
        ->middleware(SetLocale::class.':'.$locale)
        ->group(function () {
            Route::get('/', [HomeController::class, 'index'])->name('home');

            Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
            Route::get('/katalog/{category}', [CatalogController::class, 'index'])->name('catalog.category');
            Route::get('/produk/{product}', [ProductController::class, 'show'])->name('product.show');

            Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
            Route::get('/artikel/{article}', [ArticleController::class, 'show'])->name('articles.show');

            Route::get('/testimoni', [InfoController::class, 'testimonials'])->name('testimonials');
            Route::get('/faq', [InfoController::class, 'faq'])->name('faq');
            Route::get('/kiriman-terakhir', [InfoController::class, 'shipments'])->name('shipments');
            Route::get('/hubungi-kami', [InfoController::class, 'contact'])->name('contact');

            // /tentang-kami, /cara-belanja, /pembayaran, /pengiriman, /perizinan
            foreach (PageController::SLUGS as $slug) {
                Route::get('/'.$slug, [PageController::class, 'show'])
                    ->defaults('slug', $slug)
                    ->name('page.'.$slug);
            }
        });
}

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

/*
|--------------------------------------------------------------------------
| Redirect 301 dari alamat situs lama (menjaga peringkat Google)
|--------------------------------------------------------------------------
*/
Route::get('/barang/detail/{slug}', [LegacyRedirectController::class, 'product'])->name('legacy.product');
Route::get('/product/catalog/{slug?}', [LegacyRedirectController::class, 'category'])->name('legacy.category');
Route::get('/index.php/versi/index/{lang}', [LegacyRedirectController::class, 'language'])->name('legacy.language');

Route::permanentRedirect('/shop_method', '/cara-belanja');
Route::permanentRedirect('/pay_method', '/pembayaran');
Route::permanentRedirect('/shipping', '/pengiriman');
Route::permanentRedirect('/shipping/resi_pengiriman', '/kiriman-terakhir');
Route::permanentRedirect('/contact_us', '/hubungi-kami');
Route::permanentRedirect('/testimonial', '/testimoni');
Route::permanentRedirect('/member', '/');
Route::permanentRedirect('/member/signin', '/');

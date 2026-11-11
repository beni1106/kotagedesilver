# Penjelasan kode

Peta cara kerja kode. Baca bersama `FITUR.md` (apa yang dilakukan) dan `DATABASE.md` (struktur data).

## 1. Perjalanan satu permintaan
Contoh: pengunjung membuka `/produk/plakat-uji`.

```
Browser
  -> public/index.php                       (pintu masuk Laravel)
  -> bootstrap/app.php                      (mendaftarkan rute dan grup middleware)
  -> grup middleware "public"               SubstituteBindings + SecurityHeaders   (tanpa session/cookie/CSRF)
  -> SetLocale (per rute)                   mengatur bahasa: id atau en
  -> ProductController::show                mengambil data lewat model (Eloquent)
  -> resources/views/product.blade.php      dirender memakai layouts/app.blade.php
  -> Response HTML + header keamanan
```

Dua grup rute:
| File | Grup | Isi |
|---|---|---|
| `routes/public.php` | `public` (tanpa session) | Semua halaman publik, sitemap, redirect 301 situs lama |
| `routes/web.php` | `web` (dengan session) | Login Google admin (`/auth/google`, `/auth/google/callback`) |

`/admin` ditangani Filament lewat `AdminPanelProvider`, dengan middleware dan session-nya sendiri.

## 2. Dua bahasa
- **Rute**: `routes/public.php` mendaftarkan setiap halaman dua kali lewat satu perulangan: tanpa awalan (id) dan `/en` (en).
  Rute Inggris bernama `en.<nama>` (mis. `en.product.show`).
- **`SetLocale`** menetapkan bahasa dari rute, dan selalu mengatur fallback ke `id`. Penyebabnya: kunci terjemahan situs
  adalah kalimat Indonesia dan hanya ada `lang/en.json`; tanpa fallback `id`, halaman Indonesia bisa jatuh ke bahasa Inggris.
- **Di Blade** pakai `lr('catalog.index')` (bukan `route()`), supaya tautan mengikuti bahasa aktif. `lang_url('en')` memberi
  alamat halaman yang sama dalam bahasa lain.
- **Teks antarmuka**: `__('Kalimat Indonesia')`; terjemahan Inggris ditambahkan di `lang/en.json`. Teks dinamis memakai
  placeholder, mis. `__('Transfer ke rekening :banks.', ['banks' => ...])`.
- **Isi dari database**: kolom berpasangan `_id` dan `_en` (mis. `title_id`, `title_en`). Trait `HasTranslations::tr('title')`
  mengembalikan versi bahasa aktif, atau versi Indonesia bila yang Inggris kosong. Produk berbeda: `name` satu bahasa,
  deskripsi dua bahasa.

## 3. Struktur direktori
| Lokasi | Isi |
|---|---|
| `app/Http/Controllers` | `Home`, `Catalog`, `Product`, `Article`, `Info` (testimoni/FAQ/kiriman/kontak), `Page`, `Sitemap`, `LegacyRedirect`, `Auth/GoogleAuth` |
| `app/Http/Middleware` | `SetLocale`, `SecurityHeaders` |
| `app/Models` | `Product`, `Category`, `Article`, `Page`, `Faq`, `Testimonial`, `Shipment`, `Slide`, `Setting`, `User`; trait di `Concerns/` |
| `app/Models/Concerns` | `HasTranslations` (`tr()`), `HasSlug` (slug unik dan stabil) |
| `app/Support` | `HtmlSanitizer`, `ImageVariants`, `CatalogCache` |
| `app/Console/Commands` | `images:optimize` |
| `app/Filament/Resources` | Satu folder per menu admin |
| `app/helpers.php` | Fungsi bantu global (bagian 6) |
| `resources/views` | Halaman Blade; `layouts/app.blade.php` kerangka semua halaman; `components/` potongan yang dipakai ulang |
| `resources/css/app.css` | Tailwind + tema daisyUI "kotagede" (warna dan identitas visual) |
| `resources/js/app.js` | JavaScript situs (satu file kecil): carousel produk pilihan, galeri foto produk, pilihan ukuran (mengganti harga, keterangan PO, dan tautan WhatsApp), tombol Esc untuk menu, penghapus foto rusak, auto-submit dropdown Urutkan. Semuanya lewat atribut `data-*` |
| `database/migrations`, `database/seeders` | Skema dan data awal |
| `tests` | `Feature/` (halaman, admin, keamanan) dan `Unit/` (penyaring HTML, pengolah gambar) |

## 4. Model produk (`app/Models/Product.php`)
Seluruh aturan harga dan PO ada di model, bukan di view:
- `variant_list`: pilihan ukuran yang sudah dirapikan (`label`, `price`, `price_label`, `is_preorder`). PO tingkat produk otomatis berlaku untuk semua ukuran.
- `price_label`: "Rp 1.250.000", atau "Mulai dari Rp ..." bila harga ukuran berbeda, atau `null` (tampil "Hubungi kami").
- `is_preorder_any`: produk PO atau salah satu ukurannya PO.
- `whatsappMessage($variant)`: kalimat awal WhatsApp (empat varian: PO/bukan PO, dengan/tanpa ukuran).
- `scopeActive()`: hanya yang `is_active`. `scopeForCard()`: hanya kolom yang dipakai kartu produk (tanpa deskripsi panjang).
- `imageVariant($index, 'sm'|'md'|'og')`, `imageSrcset($index)`: URL foto ukuran kecil (bagian 8).
- Saat disimpan: slug dibuat (sekali), versi kecil foto dibuat, cache kategori dihapus.

## 5. Slug (`HasSlug`)
Slug dibuat **sekali** dari nama (`Str::slug`), dibuat unik (`-2`, `-3`, ...), dan **tidak berubah saat nama diedit**, karena
slug adalah alamat halaman yang sudah terindeks Google. Bila nama tidak punya huruf, dipakai cadangan (`produk`, `kategori`, `artikel`).
Model hanya mendeklarasikan `slugSource()` dan `slugFallback()`.

## 6. Fungsi bantu (`app/helpers.php`)
| Fungsi | Kegunaan |
|---|---|
| `setting('key', $default)` | Pengaturan situs dari admin (di-cache) |
| `lr($name, $params)` | URL rute sesuai bahasa aktif |
| `lang_url('en')` | Alamat halaman ini dalam bahasa lain |
| `media_url($path)` | URL absolut berkas di `storage` |
| `media_variant($path, 'sm'\|'md'\|'og')`, `media_srcset($path)` | URL foto ukuran kecil; bila belum dibuat memakai foto asli |
| `wa_link($message)` | Tautan WhatsApp dengan pesan terisi (nomor dari pengaturan, cadangan `config('site.whatsapp')`) |
| `page_title($title)` | Judul `<title>` |
| `safe_html($html)` | HTML dari editor admin yang sudah disaring |
| `bank_names()`, `bank_names_text()` | Nama bank dari pengaturan "Rekening bank" |

## 7. Keamanan
- **Akses admin**: `User::isAdminEmail()` membaca `config('admin.emails')`; panel Filament hanya terbuka untuk email itu.
  Daftar kosong = tertutup.
- **Login Google** (`GoogleAuthController`): menolak bila email belum terverifikasi Google atau tidak ada di `ADMIN_EMAILS`;
  akun hanya dibuat untuk email yang lolos; tidak ada pendaftaran umum. Rute dibatasi 20 permintaan/menit.
- **Penyaring HTML** (`HtmlSanitizer`): isi Artikel dan Halaman disaring dengan daftar putih tag/atribut saat **ditampilkan**
  (data di database tidak diubah). Deskripsi produk adalah teks biasa yang di-escape, bukan HTML.
- **Header keamanan** (`SecurityHeaders`): `nosniff`, `Referrer-Policy`, `X-Frame-Options`, `Permissions-Policy`, HSTS (hanya
  produksi + HTTPS), dan CSP. CSP bawaan `report-only` (hanya mencatat di Console browser); ubah lewat `SECURITY_CSP`.
  CSP tidak dipasang di `/admin` dan `/livewire` karena Filament memakai skrip inline.
- **Upload foto**: hanya JPG, PNG, WebP, maksimum 10 MB (SVG ditolak). Foto dikecilkan di browser ke maksimum 1600 px.
- **Tanpa skrip inline**: tidak ada `onclick`/`onerror`/`onchange` atau `<script>` inline di halaman publik (kecuali JSON-LD). Perilaku
  lewat atribut `data-*` yang dibaca `resources/js/app.js`. Dijaga `NoInlineScriptsTest`.

## 8. Kecepatan
- **Versi kecil foto** (`ImageVariants`): dari `produk/abc.jpg` dibuat tiga berkas di sampingnya: `produk/_w480/abc.webp`
  (kartu), `produk/_w900/abc.webp` (galeri), `produk/_og/abc.jpg` (JPEG 1200 px untuk pratinjau berbagi). Dibuat otomatis saat
  produk/kategori/artikel disimpan, dan untuk foto lama lewat `php artisan images:optimize` (`--force` buat ulang, `--prune`
  hapus yang yatim). Foto asli tidak diubah; bila versi kecil belum ada, tampilan memakai foto asli. Kegagalan pembuatan tidak
  pernah menggagalkan penyimpanan di admin.
- **Cache** (`CatalogCache`): daftar kategori (menu, beranda, katalog) dan foto sampul kotak kategori beranda. Disimpan tanpa
  batas waktu dan dihapus otomatis saat produk atau kategori disimpan/dihapus lewat model. **Yang disimpan hanya array biasa**,
  bukan objek model: Laravel 13 menolak membaca objek dari cache (hasilnya `__PHP_Incomplete_Class`). Perubahan lewat query
  mentah atau phpMyAdmin butuh `php artisan cache:clear`.
- **Font sendiri** dan **kolom terbatas** untuk kartu produk (`forCard`).

## 9. Admin (Filament)
Satu `Resource` per menu di `app/Filament/Resources/<Nama>/`: `<Nama>Resource.php` (form dan tabel) plus folder `Pages/`.
Resource ditemukan otomatis (`discoverResources`). Tombol Google di halaman login dipasang lewat
`resources/views/filament/google-login.blade.php`.

## 10. Test
| File | Menjaga |
|---|---|
| `PublicPagesTest` | Halaman publik, dua bahasa, pencarian, `?q[]=x`, redirect 301, sitemap, tanpa session |
| `ProductTest` | Aturan harga, varian, PO, pesan WhatsApp, slug stabil |
| `AdminAccessTest`, `GoogleLoginTest` | Siapa yang boleh masuk `/admin` |
| `SanitizedContentTest`, `Unit/HtmlSanitizerTest` | Penyaring HTML |
| `SecurityHeadersTest`, `NoInlineScriptsTest` | Header keamanan, tanpa skrip inline |
| `ImageVariantsTest`, `Unit/ImageVariantsRenderTest` | Pembuatan versi kecil dan pemakaiannya di halaman |
| `CatalogCacheTest` | Cache dan penghapusannya |
| `SlugTest`, `SiteDefaultsTest`, `SelfHostedFontsTest` | Slug, nilai bawaan situs, font sendiri |

Test memakai SQLite di memori dan driver cache `array`. Driver `array` tidak melakukan serialisasi seperti `database`/`file`,
jadi hasil hijau tidak membuktikan perilaku cache di lokal; karena itu `CatalogCacheTest` memeriksa isi cache secara langsung.

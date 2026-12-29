# Teknologi

## Ringkasan
| Lapisan | Pilihan | Catatan |
|---|---|---|
| Bahasa | PHP 8.3+ | Dikembangkan dengan PHP 8.4; `composer.json` mensyaratkan `^8.3` |
| Framework | Laravel 13 | Routing, Eloquent, Blade, cache, test |
| Panel admin | Filament 4 (di atas Livewire 3) | Seluruh admin ada di `app/Filament/Resources` |
| Login Google admin | Laravel Socialite | Hanya untuk admin, tanpa pendaftaran umum |
| Frontend | Blade + Tailwind CSS 4 + daisyUI 5 | Tema kustom "kotagede" di `resources/css/app.css` |
| Build aset | Vite 8 (`laravel-vite-plugin`) | `npm run build` menghasilkan `public/build` |
| JavaScript | Vanilla JS, satu file kecil | `resources/js/app.js`; tanpa framework JS |
| Database | MySQL (produksi), SQLite (test dan opsional lokal) | Kode netral terhadap keduanya |
| Gambar | PHP GD dengan WebP | Pembuatan versi kecil foto |
| Font | Figtree dan Cormorant Garamond, dihosting sendiri | `public/fonts`, `public/css/ks-fonts.css` (lisensi OFL) |
| Test | PHPUnit 12 | `php artisan test` |
| Gaya kode | Laravel Pint | Belum dijalankan massal; lihat `ALUR-KERJA.md` |
| Hosting target | cPanel (shared hosting) | Belum di-deploy |

## Kenapa pilihan ini
- **Blade, bukan SPA.** Situs katalog yang harus cepat dan terindeks Google. HTML dirender di server, tanpa JavaScript berat.
- **Halaman publik tanpa session.** Semua rute publik hanya membaca (GET). Pengunjung dan bot tidak menulis apa pun ke database.
- **Filament untuk admin.** Pemilik toko perlu mengelola 88+ produk, foto, dan teks tanpa menyentuh kode.
- **Tidak ada library gambar tambahan.** GD bawaan PHP cukup, dan hampir selalu tersedia di cPanel.
- **Font sendiri.** Lebih cepat dan tidak ada permintaan ke pihak ketiga.
- **Dua database.** Test berjalan di SQLite memori (cepat, terisolasi); produksi MySQL. Kode yang spesifik database
  (mis. urutan kode produk numerik di `CatalogController::numericCode()`) menangani keduanya.

## Konfigurasi penting
| File | Isi |
|---|---|
| `.env` | Rahasia dan pengaturan per mesin (tidak masuk Git). Contoh: `.env.example` (lokal), `.env.production.example` (server) |
| `config/admin.php` | Daftar email admin dari `ADMIN_EMAILS` |
| `config/site.php` | Nilai bawaan situs bila pengaturan admin kosong |
| `config/security.php` | Mode CSP (`SECURITY_CSP`) dan masa berlaku HSTS |
| `config/services.php` | Kredensial Google (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`) |

### Variabel `.env` yang khas proyek ini
| Variabel | Arti |
|---|---|
| `ADMIN_EMAILS` | Email yang boleh masuk `/admin`, pisahkan koma. Kosong = tidak ada yang bisa masuk |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` | Mengaktifkan tombol Google. Kosong = tombol dan rute `/auth/google` tidak ada (404) |
| `SECURITY_CSP` | `report-only` (bawaan), `enforce`, atau `off` |
| `SITE_WHATSAPP` | Nomor WhatsApp cadangan bila pengaturan admin kosong |
| `APP_LOCALE`, `APP_FALLBACK_LOCALE` | Keduanya `id` |

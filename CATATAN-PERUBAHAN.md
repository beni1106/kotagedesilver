# Catatan perubahan (Paket 1)

> **Status: belum diverifikasi.** Perubahan ini ditulis dan diperiksa sintaksnya (`php -l`), tetapi
> aplikasinya belum bisa dijalankan saat dikerjakan (paket Composer tidak bisa dipasang di lingkungan
> kerja). Jalankan `php artisan test` (langkah di bawah) sebelum deploy. Test yang gagal menunjukkan
> bagian yang perlu diperbaiki.

## Langkah di komputer Anda

1. Salin isi ZIP ini ke folder project (timpa file yang sama; folder `routes/`, `config/`, `tests/`,
   `app/`, `resources/`, `bootstrap/` bertambah/berubah).
2. `composer update`  
   (bukan `install`: `composer.lock` lama butuh PHP 8.4.1+, sedangkan `composer.json` kini mengunci
   platform ke PHP 8.3 dan menambah `laravel/socialite`. File `composer.lock` baru akan terbentuk.)
3. Tambahkan ke `.env` lokal Anda: `ADMIN_EMAILS=revannofendri@gmail.com`
   dan, agar teks Indonesia benar saat development, `APP_LOCALE=id` dan `APP_FALLBACK_LOCALE=id`.
4. `php artisan test`
5. (Opsional) login Google: isi `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` (lihat bagian terakhir).

Tidak ada migrasi baru, jadi `php artisan migrate` tidak perlu dijalankan untuk perubahan ini.

## Daftar perubahan

| Kode | Masalah | Perbaikan | File |
|---|---|---|---|
| S1 | Siapa pun yang punya baris di tabel `users` bisa membuka `/admin` | Hanya email di `ADMIN_EMAILS` yang boleh. Kosong = tertutup. | `app/Models/User.php`, `config/admin.php` (baru) |
| S1+ | Login Google untuk admin | Tombol "Masuk dengan Google" di `/admin/login`; hanya email terverifikasi yang ada di `ADMIN_EMAILS`; tanpa pendaftaran umum | `app/Http/Controllers/Auth/GoogleAuthController.php` (baru), `routes/web.php`, `config/services.php`, `app/Providers/Filament/AdminPanelProvider.php`, `resources/views/filament/google-login.blade.php` (baru), `composer.json` |
| S2 | `.env.example` hanya berisi default dev (debug menyala, bahasa en) | Contoh `.env` produksi | `.env.production.example` (baru); `.env.example` hanya ditambah `ADMIN_EMAILS` dan `GOOGLE_*` |
| Q1 | `og:image` dan `image` JSON-LD berupa URL relatif (`/storage/...`): preview WhatsApp/Facebook dan rich result Google tidak jalan | `media_url()` selalu absolut; `https` dipaksa bila `APP_URL` https | `app/helpers.php`, `app/Providers/AppServiceProvider.php` |
| Q3 | Timezone UTC; tanggal kirim default bisa mundur sehari antara 00.00-07.00 WIB | `app.timezone` = `Asia/Jakarta` (`APP_TIMEZONE`). **Ubah sebelum ada data produksi**: timestamp yang sudah tersimpan tidak dikonversi. | `config/app.php` |
| Q4 | `?q[]=x` kemungkinan error 500 (juga di semua halaman lewat kolom cari di layout) | Parameter yang bukan teks dianggap kosong | `app/Http/Controllers/CatalogController.php`, `resources/views/layouts/app.blade.php` |
| P1 | Setiap halaman publik memulai session dan menulis baris ke database | Rute publik dipindah ke `routes/public.php` dengan grup middleware `public` (tanpa session/cookie/CSRF) | `bootstrap/app.php`, `routes/public.php` (baru), `routes/web.php` |
| Q-extra | Kunci terjemahan berbahasa Indonesia, hanya ada `lang/en.json`, `fallback_locale` bawaan `en`: halaman Indonesia kemungkinan tampil berbahasa Inggris | `SetLocale` memaksa fallback ke `id` | `app/Http/Middleware/SetLocale.php` |
| Q2 | Test hanya dua contoh bawaan | 5 file test (halaman publik, produk, akses admin, login Google) | `tests/` |
| Platform | `composer.lock` butuh PHP >= 8.4.1 tapi `composer.json` menyatakan `^8.3` | `config.platform.php = 8.3.0`; `composer.lock` perlu dibuat ulang (langkah 2) | `composer.json` |

## Yang sengaja tidak diubah

Slug produk, redirect 301 situs lama, seeder, data, dan tampilan (selain satu baris kolom cari).

## Setelah deploy ke cPanel

- Pastikan PHP 8.3 atau lebih di MultiPHP Manager.
- `public/build` tidak ada di repositori: jalankan `npm run build` di komputer Anda lalu unggah folder `public/build`.
- `php artisan storage:link` (bila hosting memblokir symlink, tanyakan dukungan hosting).
- Salin `.env.production.example` menjadi `.env`, isi database dan `APP_KEY`.
- Bila `ADMIN_EMAILS` kosong, tidak ada yang bisa masuk ke `/admin`.

## Login Google: yang perlu Anda siapkan

1. Google Cloud Console > APIs & Services > Credentials > Create credentials > OAuth client ID > Web application.
2. Authorized redirect URI: `https://kotagedesilver.com/auth/google/callback` (sama persis dengan `APP_URL` + `/auth/google/callback`).
3. Isi `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` di `.env`. Selama kosong, tombol Google tidak muncul dan login email + kata sandi tetap berfungsi.

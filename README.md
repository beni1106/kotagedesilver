# Kotagede Silver

Situs katalog kerajinan perak Kotagede (Yogyakarta). Pemesanan lewat WhatsApp, tanpa keranjang dan tanpa akun pengunjung.
Dua bahasa: Indonesia (tanpa awalan) dan Inggris (`/en`). Panel admin di `/admin`.

**Teknologi:** Laravel 13, Filament 4 (admin), Tailwind + daisyUI lewat Vite, PHP 8.3+. Produksi: cPanel + MySQL.

## Dokumentasi
| Dokumen | Isi |
|---|---|
| [docs/FITUR.md](docs/FITUR.md) | Apa yang dilakukan situs: halaman pengunjung, aturan harga dan PO, SEO, menu admin |
| [docs/TEKNOLOGI.md](docs/TEKNOLOGI.md) | Tech stack, alasan pilihan, konfigurasi dan variabel `.env` |
| [docs/KODE.md](docs/KODE.md) | Cara kerja kode: alur permintaan, dua bahasa, model, keamanan, kecepatan, test |
| [docs/DATABASE.md](docs/DATABASE.md) | Tabel, kolom, format JSON, data awal, foto |
| [docs/ALUR-KERJA.md](docs/ALUR-KERJA.md) | Alur Git dan Pull Request, aturan, resep (tambah halaman/kolom/menu), perintah, pemecahan masalah |

Urutan baca yang disarankan untuk orang baru: README ini, lalu `FITUR`, `KODE`, `ALUR-KERJA`.

## Prasyarat
- PHP 8.3 atau lebih baru dengan ekstensi `gd` (dukungan WebP), `intl`, `mbstring`, `xml`, `curl`, `zip`, `sqlite3`
  (untuk test dan database lokal), dan `pdo_mysql` bila memakai MySQL
- Composer 2, Node.js 20+ dengan npm, dan Git

Debian/Ubuntu:
```bash
sudo apt install php-cli php-gd php-intl php-mbstring php-xml php-curl php-zip php-sqlite3 php-mysql unzip git
```

## Menjalankan di komputer sendiri
```bash
git clone <alamat-repo> kotagedesilver-app
cd kotagedesilver-app

composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
- `ADMIN_EMAILS=email-anda@gmail.com`, email yang boleh masuk `/admin`. Kosong berarti tidak ada yang bisa masuk.
- Database: bawaannya SQLite (tidak perlu pasang apa pun). Untuk MySQL, ubah `DB_CONNECTION=mysql` dan isi `DB_DATABASE`,
  `DB_USERNAME`, `DB_PASSWORD`.

Lalu:
```bash
touch database/database.sqlite          # hanya bila memakai SQLite
php artisan migrate --seed              # tabel + data awal (kategori, 83 produk, halaman, FAQ), tanpa foto
php artisan make:filament-user          # akun admin; emailnya harus sama dengan ADMIN_EMAILS
php artisan storage:link
npm install
npm run build
php artisan serve
```
Buka http://127.0.0.1:8000 (situs) dan http://127.0.0.1:8000/admin (admin). Buka situs lewat alamat yang sama
dengan `APP_URL` di `.env` (mis. jangan campur `localhost` dan `127.0.0.1`).

Selama mengerjakan tampilan, `npm run dev` menggantikan `npm run build`. Setelah mengubah `resources/js` atau
`resources/css`, jalankan `npm run build` sebelum mencoba tanpa `npm run dev`.

## Foto produk (opsional)
Foto tidak ikut Git (ukurannya besar dan itu data toko). Tanpa foto, kartu produk tampil kosong tetapi semuanya tetap
berfungsi. Bila Anda diberi arsip foto (`kotagedesilver-foto.tar.gz`):
```bash
tar xzf kotagedesilver-foto.tar.gz -C storage/app/public
php artisan images:optimize     # membuat versi kecil (480 px, 900 px, og) bila belum ada
```

## Test
```bash
php artisan test
```
Semua harus lulus sebelum mengirim perubahan. Test memakai SQLite di memori, jadi tidak menyentuh data lokal Anda.

## Aturan penting proyek ini
- **Jangan pernah commit** `.env`, foto produk, atau dump database. Tiap orang punya `.env` dan `APP_KEY` sendiri.
- **Slug produk, kategori, dan artikel tidak boleh berubah** setelah dibuat (`app/Models/Concerns/HasSlug.php`).
  Itu alamat yang sudah terindeks Google. Redirect 301 dari situs lama (`LegacyRedirectController`) juga jangan diubah.
- **Halaman publik tidak memakai session** (grup middleware `public`, `routes/public.php`). Jangan menambah `@csrf`,
  `session()`, `old()`, atau `$errors` di halaman publik tanpa berdiskusi dulu. Hanya `/admin` dan login Google yang memakai session.
- **HTML dari editor admin disaring** saat ditampilkan (`safe_html()` / `App\Support\HtmlSanitizer`). Jangan memakai `{!! !!}`
  untuk data dari database tanpa itu.
- **Tidak ada skrip atau atribut event inline** (`onclick`, `onerror`, ...). Taruh perilakunya di `resources/js/app.js` dengan atribut
  `data-*`. Ada test yang menjaga ini (`NoInlineScriptsTest`).
- **Foto** ditampilkan lewat `media_variant($path, 'sm'|'md'|'og')`, bukan URL foto asli, kecuali untuk data terstruktur Google.
- **Cache** daftar kategori dihapus otomatis saat produk atau kategori disimpan lewat model. Perubahan lewat query mentah
  atau phpMyAdmin butuh `php artisan cache:clear`. Yang disimpan di cache hanya array biasa, bukan objek (Laravel 13
  tidak bisa membaca objek dari cache).
- Teks Indonesia adalah kunci terjemahan; versi Inggris ada di `lang/en.json`.

## Alur kerja
1. `git checkout -b nama-perubahan`
2. Kerjakan, jalankan `php artisan test`
3. `git push -u origin nama-perubahan`, lalu buka Pull Request di GitHub. Jangan push langsung ke `main`.

## Struktur singkat
| Lokasi | Isi |
|---|---|
| `routes/public.php` | Rute halaman publik (dua bahasa) tanpa session |
| `routes/web.php` | Login Google admin |
| `app/Filament/Resources` | Panel admin (produk, kategori, artikel, dst.) |
| `app/Support` | `HtmlSanitizer`, `ImageVariants`, `CatalogCache` |
| `app/Http/Middleware` | `SetLocale`, `SecurityHeaders` |
| `config/site.php` | Nilai bawaan situs; yang sehari-hari diubah lewat admin > Pengaturan Situs |

## Produksi
`.env.production.example` berisi contoh konfigurasi (cPanel, HTTPS, `APP_DEBUG=false`). Deploy belum dilakukan.
`ADMIN_EMAILS` di server hanya boleh berisi email milik pemilik toko.

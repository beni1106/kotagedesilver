# Alur kerja

Cara bekerja di proyek ini supaya perubahan aman, mudah ditinjau, dan tidak merusak situs yang akan dipakai toko.

## 1. Siklus harian
```bash
git switch main && git pull                 # mulai dari kode terbaru
git switch -c ringkas-nama-perubahan        # satu perubahan = satu cabang

# ... kerjakan ...

php artisan test                            # semua harus lulus
npm run build                               # hanya bila mengubah resources/css atau resources/js
git add -A
git commit -m "Jelaskan apa dan kenapa"
git push -u origin ringkas-nama-perubahan   # lalu buka Pull Request di GitHub
```
- **Jangan push langsung ke `main`.** Semua lewat Pull Request, ditinjau pemilik proyek sebelum digabung.
  Disarankan menyalakan aturan cabang di GitHub: Settings > Branches > Add rule untuk `main` > Require a pull request.
- **Satu Pull Request, satu tujuan.** Perubahan kecil dan fokus lebih cepat ditinjau dan mudah dibatalkan.
- **Pesan commit** dalam bahasa Indonesia, menjelaskan *kenapa*, mis. `Perbaiki urutan kode produk di MySQL`, bukan `update`.
- **Isi Pull Request**: apa yang berubah, kenapa, dan cara mencobanya. Sertakan tangkapan layar bila mengubah tampilan.

## 2. Sebelum membuka Pull Request
- [ ] `php artisan test` lulus semua
- [ ] Mengubah `resources/css` atau `resources/js`? Sudah `npm run build` dan dicoba di browser
- [ ] Mengubah tampilan? Dicoba di versi Indonesia (`/`) **dan** Inggris (`/en`), dan di lebar layar HP
- [ ] Menambah teks antarmuka? Terjemahan Inggrisnya ada di `lang/en.json`
- [ ] Mengubah skema database? Ada migrasi **baru** (migrasi lama tidak diubah)
- [ ] Tidak ada `.env`, foto, atau dump database di `git status`
- [ ] Fitur baru atau perilaku yang berubah punya test

## 3. Aturan yang tidak boleh dilanggar
| Aturan | Alasan |
|---|---|
| Slug produk, kategori, artikel tidak boleh berubah; redirect 301 situs lama jangan diubah | Alamat sudah terindeks Google, mengubahnya menghapus peringkat |
| Halaman publik tidak memakai session (`@csrf`, `session()`, `old()`, `$errors`) | Halaman publik stateless: cepat, aman, tidak menulis ke database tiap kunjungan. Fitur yang butuh session (form, login, keranjang) harus dibicarakan dulu karena mengubah arsitektur |
| HTML dari database ditampilkan lewat `safe_html()`, bukan `{!! !!}` mentah | Mencegah XSS |
| Tanpa `onclick`/`onerror`/`<script>` inline; perilaku lewat `data-*` di `app.js` | Content-Security-Policy; dijaga `NoInlineScriptsTest` |
| Foto lewat `media_variant()`; URL asli hanya untuk data terstruktur | Foto asli ±230 KB, versi kartu ±27 KB |
| Jangan menyimpan objek model di cache, hanya array | Laravel 13 tidak bisa membacanya kembali |
| Jangan mengubah migrasi yang sudah ada | Database lain (termasuk produksi nanti) sudah memakainya |
| Jangan commit `.env`, foto produk, atau dump database | Rahasia dan data toko |
| Rute baru untuk halaman publik didaftarkan di `routes/public.php` dalam perulangan dua bahasa | Supaya versi Inggris ikut ada |

## 4. Resep umum

**Menambah halaman publik**
1. Controller + method (atau pakai `InfoController`/`PageController`).
2. Rute di perulangan `routes/public.php` (otomatis dua bahasa), beri nama.
3. View di `resources/views`, memakai `layouts/app.blade.php`; tautan dengan `lr('nama.rute')`.
4. Terjemahan di `lang/en.json`; masukkan ke `SitemapController` bila perlu diindeks.
5. Test di `PublicPagesTest` atau file baru di `tests/Feature`.

**Menambah kolom atau tabel**
1. `php artisan make:migration nama_perubahan` (migrasi baru; tambahkan `down()` yang benar).
2. Perbarui model (`$fillable`, `casts`) dan form di `app/Filament/Resources`.
3. Catat di `docs/DATABASE.md`.

**Menambah menu admin**
`php artisan make:filament-resource NamaModel`, lalu atur `navigationGroup`, label Indonesia, form, dan tabel mengikuti resource yang ada.

**Menambah pengaturan situs**
Tambahkan baris di `CatalogSeeder::settings()` (`firstOrCreate`, tidak menimpa nilai yang sudah diubah pemilik), baca dengan
`setting('kunci', config('site.xxx'))`, dan beri nilai cadangan di `config/site.php` bila perlu.

**Mengubah warna atau identitas visual**
Tema daisyUI "kotagede" di `resources/css/app.css`, lalu `npm run build`.

**Menambah produk, kategori, artikel**
Lewat admin, bukan lewat kode. Foto: unggah di form (otomatis dikecilkan dan dibuatkan versi kecil).

## 5. Perintah yang sering dipakai
| Perintah | Kegunaan |
|---|---|
| `php artisan serve` | Menjalankan situs lokal |
| `php artisan test` / `php artisan test --filter=NamaTest` | Menjalankan test |
| `php artisan migrate` / `migrate:fresh --seed` | Menjalankan migrasi / mengulang database lokal dari nol (menghapus data lokal!) |
| `php artisan make:filament-user` | Membuat akun admin |
| `php artisan images:optimize` | Membuat versi kecil foto yang belum ada (`--force`, `--prune`) |
| `php artisan optimize:clear` | Membersihkan cache konfigurasi, rute, tampilan |
| `php artisan cache:clear` | Menghapus cache data (kategori, pengaturan) setelah mengubah data langsung di database |
| `php artisan tinker` | Konsol PHP untuk memeriksa data |
| `npm run build` / `npm run dev` | Membangun aset / mode pengembangan Vite |

## 6. Masalah yang sering terjadi
| Gejala | Penyebab dan solusi |
|---|---|
| 403 di `/admin` | Email belum ada di `ADMIN_EMAILS`, atau konfigurasi ter-cache: `php artisan config:clear` |
| Foto tidak tampil | `php artisan storage:link` belum dijalankan, foto belum disalin ke `storage/app/public`, atau `APP_URL` tidak sama dengan alamat di browser (`localhost` vs `127.0.0.1`) |
| Menu kategori kosong atau error saat membaca cache | Isi cache lama: `php artisan cache:clear` |
| Tampilan atau JavaScript tidak berubah | Lupa `npm run build` |
| Perubahan data lewat phpMyAdmin tidak muncul | Cache: `php artisan cache:clear` |
| Admin tampil berbahasa Inggris | `APP_LOCALE` di `.env` belum `id` |
| Test gagal di komputer baru | Ekstensi PHP kurang (`gd`, `intl`, `sqlite3`); lihat daftar di README |

Log kesalahan: `storage/logs/laravel.log`.

## 7. Gaya kode
Laravel Pint terpasang tetapi belum dijalankan massal. **Jangan menjalankan `./vendor/bin/pint` pada seluruh proyek di dalam cabang
fitur**, karena memformat ulang banyak file dan mengacaukan peninjauan. Pemilik proyek akan melakukannya sekali sebagai satu commit
terpisah. Setelah itu `./vendor/bin/pint --test` bisa dipakai sebelum Pull Request.

## 8. Perlu persetujuan pemilik toko dulu
- Fitur baru yang menyentuh pengunjung (form, akun, keranjang, pembayaran).
- Mengubah teks bisnis: harga, rekening, alamat, kebijakan pengiriman.
- Mengubah alamat halaman (slug, rute), karena berdampak ke Google.
- Menambah layanan pihak ketiga (analitik, chat, font, skrip dari luar), karena berdampak ke CSP dan privasi pengunjung.

## 9. Deploy
Belum dilakukan (target: cPanel). `.env.production.example` berisi contoh konfigurasi produksi. Jangan mengunggah `.env` lokal ke server,
dan `ADMIN_EMAILS` di server hanya berisi email pemilik toko. Langkah deploy akan didokumentasikan setelah akses hosting tersedia.

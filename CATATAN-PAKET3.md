# Paket 3: Kecepatan (P2, P3, P4, P5, P6)

Dipasang di atas Paket 1 dan 2 (sudah di-commit). Tidak ada migrasi, tidak ada paket Composer baru, dan
tidak perlu `npm run build`.

Status verifikasi: pengolah gambar (`ImageVariants::render`) sudah dijalankan di PHP 8.3 + GD: 7 test lulus,
dan pada 40 foto nyata toko Anda: asli rata-rata 354 KB, versi kecil (sm) 27 KB, versi md 59 KB, versi og 157 KB,
tanpa kegagalan. Bagian Laravel (model, controller, view, command, test fitur) lolos cek sintaks tetapi BELUM
dijalankan. Jalankan `php artisan test` di komputer Anda.

## Yang berubah
| Kode | Perubahan |
|---|---|
| P2 foto | Foto asli 1600 px (±230 KB) dipakai di kartu katalog yang hanya tampil ±300 px. Sekarang dibuat 3 versi di samping foto asli: `_w480` (WebP), `_w900` (WebP), `_og` (JPEG 1200 px). Kartu produk dan kotak kategori memakai 480 px (dengan srcset 480/900), galeri produk memakai 900 px, `og:image` memakai versi JPEG. Foto asli tidak diubah. Foto yang belum punya versi kecil tetap tampil memakai foto aslinya. |
| P2 otomatis | Menyimpan produk, kategori, atau artikel di admin otomatis membuat versi kecil foto barunya. Untuk foto lama: `php artisan images:optimize`. |
| P3 cache | Daftar kategori (menu, beranda, katalog) dan foto sampul kotak kategori di beranda di-cache dan dihapus otomatis saat produk atau kategori disimpan/dihapus. Sebelumnya menu menjalankan satu query kategori di setiap halaman, dan beranda memuat semua produk hanya untuk mengambil foto pertama. |
| P4 font | Font Figtree dan Bodoni Moda kini dihosting sendiri (`public/fonts`, `public/css/ks-fonts.css`, subset Latin, lisensi OFL). Tidak ada lagi permintaan ke Google Fonts. CSP ikut diperketat. |
| P5 over-fetch | Kartu produk (katalog, beranda, produk terkait) hanya mengambil kolom yang dipakai kartu, tanpa deskripsi panjang. |
| P6 index | TIDAK ada perubahan, sengaja. Tabel produk sudah punya index `(is_active, category_id)` serta unique pada `slug` dan `code`. Dengan 88 produk, index tambahan tidak memberi hasil yang terukur dan hanya memperlambat penulisan. Ditinjau lagi bila produk mencapai ribuan. |

## Pasang
1. `git status` harus bersih (Paket 2 sudah di-commit).
2. Salin isi ZIP ke folder project, timpa file yang sama.
3. `php artisan optimize:clear && php artisan test`
4. `php artisan images:optimize` (±1 menit untuk 139 foto; aman diulang, hanya membuat yang belum ada).
5. Cek manual (di bawah), lalu `git add -A && git commit -m "Paket 3: kecepatan"`.

## Cek manual
- Buka `/katalog` dengan DevTools (F12) tab Network, filter "Img": foto kartu harus bertipe webp dan berukuran
  puluhan KB, bukan ratusan KB. Sebelum Paket 3 total gambar satu halaman katalog ±2,5 MB.
- Buka satu produk: foto utama dan thumbnail tampil, klik thumbnail mengganti foto utama.
- `curl -s http://127.0.0.1:8000/produk/SLUG | grep -i og:image` harus berakhiran `/_og/....jpg`.
- Admin: ubah satu produk (mis. nama), simpan, lalu cek katalog: perubahan langsung tampil (cache dihapus otomatis).
- Admin: unggah satu foto baru pada sebuah produk, simpan: folder `storage/app/public/produk/_w480` bertambah satu file.
- Tampilan huruf (judul bergaya Bodoni, teks Figtree) harus sama seperti sebelumnya. DevTools > Network > Font:
  hanya `localhost`/domain Anda, tanpa gstatic.com.

## Catatan penting
- Setelah mengubah data langsung di database (phpMyAdmin, seeder, impor SQL), jalankan `php artisan cache:clear`.
  Perubahan lewat admin tidak butuh itu.
- Saat deploy: unggah juga folder `storage/app/public/produk` beserta subfolder `_w480`, `_w900`, `_og`,
  atau jalankan `php artisan images:optimize` di server.
- Simpan produk dengan banyak foto baru butuh beberapa detik (±0,4 detik per foto) karena versi kecil dibuat saat itu.
- `php artisan images:optimize --prune` menghapus versi kecil milik foto yang sudah tidak dipakai.
  `--force` membuat ulang semuanya.
- Perlu ekstensi PHP `gd` dengan WebP (sudah ada di komputer Anda; cek juga di cPanel saat deploy). Tanpa GD,
  situs tetap jalan memakai foto asli.
- Font di luar Latin dasar (aksara lain) memakai font sistem cadangan. Untuk teks Indonesia dan Inggris tidak ada bedanya.

## Belum dikerjakan
- Foto slide hero beranda dan thumbnail di tabel admin masih memakai ukuran asli.
- Header cache browser untuk halaman publik dan file statis (bisa diatur di `.htaccess` saat deploy).
- Atribut `onerror` inline untuk CSP (Paket 4).

## Kembali ke sebelum Paket 3
`git restore . && git clean -fd` (periksa dulu dengan `git clean -nd`), lalu `php artisan optimize:clear`.
Folder versi kecil (`_w480`, `_w900`, `_og`) tidak ikut git dan aman dihapus kapan saja.

# Paket 4: Kerapian kode (Q5, Q6, Q9, CSP)

Dipasang di atas Paket 1 sampai 3 (sudah di-commit). Tidak ada migrasi dan tidak ada paket Composer baru.
PERLU `npm run build` karena `resources/js/app.js` berubah.

Status verifikasi: dijalankan di PHP 8.3 di sini: pengolah gambar (7 test lulus, tanpa notice) dan logika
penggabung nama bank (7 skenario sesuai). Bagian Laravel (model, view, test fitur) lolos cek sintaks tetapi
BELUM dijalankan. Jalankan `php artisan test` di komputer Anda.

## Yang berubah
| Kode | Perubahan |
|---|---|
| CSP | 5 atribut `onerror="this.remove()"` diganti `data-hide-on-error` + satu skrip di `resources/js/app.js` (perilakunya sama: foto yang gagal dimuat dibuang). Halaman publik kini tidak punya skrip inline. Kebijakan CSP tetap `report-only` sampai Anda yang mengubahnya. `style-src-attr 'unsafe-inline'` ditambahkan karena rata teks dari editor Artikel memakai atribut style. |
| Q6 | `app/Models/Concerns/HasSlug.php`: logika slug yang sama persis di Product, Category, dan Article dijadikan satu trait. Perilaku tidak berubah: slug dibuat sekali, unik (-2, -3, ...), dan tidak berubah saat nama diedit (slug produk adalah aset SEO). |
| Q5 | `config/site.php`: nilai bawaan yang tertulis di kode dipindah ke satu tempat (nomor WhatsApp cadangan, nama perusahaan, kurir, alamat). Nama bank di footer, beranda, dan halaman produk kini mengikuti pengaturan "Rekening bank" di admin (kolom pertama tiap baris); bila kosong dipakai BCA, BRI, Mandiri seperti sebelumnya. |
| Q9 | Test gambar tidak lagi memicu "notice" PHP: berkas yang bukan JPEG/PNG/WebP/GIF ditolak lebih awal. |

## Pasang
1. `git status` harus bersih (Paket 3 sudah di-commit).
2. Salin isi ZIP ke folder project, timpa file yang sama.
3. Hapus 4 file sisa (tidak dipakai Laravel):
   `git rm resources/css/app.css.laravel-backup resources/js/app.js.laravel-backup routes/web.php.laravel-backup vite.config.js.laravel-backup`
4. `npm run build`
5. `php artisan optimize:clear && php artisan test`
6. Cek manual (di bawah), lalu `git add -A && git commit -m "Paket 4: kerapian kode"`.

## Cek manual
- Beranda, katalog, satu produk: tampil seperti biasa. Footer masih menulis "Transfer bank: BCA · BRI · Mandiri".
- Admin > Pengaturan Situs: ubah "Rekening bank" (mis. hapus satu baris), simpan: teks bank di footer, beranda,
  dan halaman produk ikut berubah. Kembalikan seperti semula.
- Buat dua kategori atau artikel dengan nama yang sama: slug kedua berakhiran -2. Ubah nama yang pertama: slugnya tetap.
- Foto yang rusak tidak meninggalkan ikon gambar rusak (untuk mengujinya: di DevTools, ubah satu `src` foto kartu
  menjadi alamat yang salah; gambar itu harus hilang).
- CSP: F12 > Console di beranda, katalog, produk, artikel. Seharusnya tidak ada laporan "Content Security Policy"
  (selain dari Vite `localhost:5173` bila Anda memakai `npm run dev`). Jika bersih, Anda boleh mencoba
  `SECURITY_CSP=enforce` di `.env` lokal dan menjelajah situs. Jika ada laporan, kirim ke saya.

## Sengaja tidak dikerjakan
- Autoload `helpers.php` lewat composer.json: manfaatnya kecil, dan di hosting tanpa Terminal lupa menjalankan
  `composer dump-autoload` membuat seluruh situs error. Pemuatan lewat provider tetap dipakai.
- Pint/Larastan (Q10): menjalankan Pint pertama kali akan memformat ulang banyak file sekaligus. Sebaiknya Anda
  jalankan `./vendor/bin/pint` sendiri sebagai satu commit terpisah ("Rapikan gaya kode"), lalu saya bantu
  `composer check`.
- `composer.lock.bak`, `AGENTS.md`, `CLAUDE.md`: keputusan Anda. Dua file terakhir meminta agen AI menjalankan
  `curl | bash`; hapus bila tidak memakai Laravel Boost, dan jangan unggah ke server.
- Q7 (nama produk dua bahasa): menunggu keputusan Anda.

## Kembali ke sebelum Paket 4
`git restore . && git clean -fd` (periksa dulu dengan `git clean -nd`), lalu `npm run build` dan `php artisan optimize:clear`.

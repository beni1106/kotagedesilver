# Paket 2: Keamanan (S3, S5, S6)

Status verifikasi: HtmlSanitizer sudah dijalankan di PHP 8.3 (16 test, 58 assertion lulus, plus 50 potongan HTML
nyata dari CatalogSeeder tidak berubah teksnya). Bagian Laravel/Filament (view, middleware, upload, test fitur)
lolos cek sintaks tetapi BELUM dijalankan. Jalankan `php artisan test` di komputer Anda.

## Yang berubah
| Kode | Perubahan |
|---|---|
| S3 | `app/Support/HtmlSanitizer.php` (baru) + helper `safe_html()`. Isi Artikel dan Halaman Informasi disaring dengan daftar putih saat ditampilkan. Data di database tidak diubah. |
| S5 | `app/Http/Middleware/SecurityHeaders.php` (baru), `config/security.php` (baru), `bootstrap/app.php`. Header: nosniff, Referrer-Policy, X-Frame-Options, Permissions-Policy, HSTS (hanya produksi + HTTPS), dan CSP mode report-only. |
| S6 | Upload foto produk, sampul artikel, dan foto kategori: hanya JPG, PNG, WebP, maksimum 10 MB per file (SVG tidak lagi diterima). |

File diubah: `app/helpers.php`, `bootstrap/app.php`, `resources/views/page.blade.php`, `resources/views/articles/show.blade.php`,
`ProductResource.php`, `ArticleResource.php`, `CategoryResource.php`, `.env.production.example`.
File baru: `HtmlSanitizer.php`, `SecurityHeaders.php`, `config/security.php`, 3 file test.

## Pasang
1. `git status` harus bersih (Paket 1 sudah di-commit). Salin isi ZIP ke folder project, timpa file yang sama.
2. `php artisan optimize:clear && php artisan test`
3. Kirim pesan error bila ada yang gagal.

## Cek manual
- Admin > Halaman/Artikel: buka satu isi yang sudah ada, lalu lihat halaman publiknya. Tabel, daftar, dan tautan harus tetap sama.
- Admin > edit isi artikel, tambah `<script>alert(1)</script>` lewat tampilan kode bila ada: di situs publik tidak boleh muncul.
- Admin > Produk: unggah satu foto JPG (harus berhasil). Unggah file .svg atau .gif (harus ditolak).
- `curl -sI http://127.0.0.1:8000/ | grep -iE "x-content|referrer|x-frame|permissions|content-security"`

## CSP: cara memakainya
Mode awal `report-only` TIDAK memblokir apa pun. Buka situs di browser, tekan F12, tab Console: pelanggaran
muncul sebagai pesan "Content Security Policy". Yang diketahui akan muncul: 5 atribut `onerror="this.remove()"`
di `product-card`, `category-tile`, dan `articles` (skrip inline). Sebelum mengubah ke `enforce`
(`SECURITY_CSP=enforce`), atribut itu perlu diganti dengan skrip di `resources/js/app.js` (Paket 4). Di komputer lokal,
Vite (`localhost:5173`) juga akan tercatat; itu normal.

## Yang SENGAJA tidak dikerjakan: S4 (MFA admin)
1. Login Google tidak melewati MFA Filament. Pengamannya adalah verifikasi dua langkah di akun Google Anda.
   Aktifkan di https://myaccount.google.com/security.
2. MFA Filament 4 menambah kolom di tabel `users` dan mengubah alur login. Saya belum bisa memeriksa API-nya
   terhadap kode Filament yang terpasang, dan salah di sini bisa mengunci Anda dari /admin.
Saran: aktifkan 2-Step Verification di akun Google, dan pakai sandi kuat bila login sandi dipertahankan. MFA
Filament bisa dikerjakan terpisah setelah login Google di produksi terbukti jalan.

## Catatan perilaku
- Tag `<h1>` di isi artikel diubah menjadi `<h2>` (halaman sudah punya satu h1).
- Atribut `class` dan `style` (selain text-align) di isi artikel dibuang. Bila Anda memakai warna teks atau kelas khusus, beri tahu saya.
- HSTS membuat browser menolak HTTP ke domain itu selama 180 hari. Aktif hanya bila APP_ENV=production dan HTTPS.

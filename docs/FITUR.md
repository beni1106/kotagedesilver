# Fitur

Situs katalog kerajinan perak Kotagede. **Tidak ada keranjang, checkout, maupun akun pengunjung**: pemesanan lewat
WhatsApp. Dokumen ini menjelaskan apa yang dilakukan situs, dari sisi pengunjung dan sisi admin.

## Sisi pengunjung (publik)

| Halaman | Alamat (ID / EN) | Isi |
|---|---|---|
| Beranda | `/` , `/en` | Teks hero (slide), kotak kategori, produk pilihan, kiriman terakhir |
| Katalog | `/katalog` , `/en/katalog` | Daftar produk 12 per halaman, pencarian, urutan, filter bahan, filter kategori |
| Kategori | `/katalog/{slug-kategori}` | Katalog yang dibatasi satu kategori |
| Produk | `/produk/{slug}` | Galeri foto, harga, pilihan ukuran, label Pre-Order, tombol WhatsApp, produk terkait |
| Artikel | `/artikel`, `/artikel/{slug}` | Tulisan dari editor admin |
| Testimoni | `/testimoni` | Testimoni pelanggan |
| FAQ | `/faq` | Tanya jawab (juga dikirim sebagai data terstruktur Google) |
| Kiriman terakhir | `/kiriman-terakhir` | Bukti pengiriman terbaru (nomor resi hanya terlihat di admin) |
| Hubungi kami | `/hubungi-kami` | Alamat, telepon, email, tautan sosial |
| Halaman informasi | `/tentang-kami`, `/cara-belanja`, `/pembayaran`, `/pengiriman`, `/perizinan` | Isi diedit di admin |

Dua bahasa: Indonesia tanpa awalan, Inggris dengan awalan `/en`. Tombol bahasa di header berpindah ke halaman yang
sama dalam bahasa lain.

### Aturan tampilan produk
- **Harga kosong** tampil sebagai "Hubungi kami" dan tombolnya menjadi "Tanya harga".
- **Pilihan ukuran** (opsional): tiap ukuran punya harga sendiri. Bila harganya berbeda, tampil "Mulai dari Rp ..." (harga terendah).
- **Pre-Order (PO)**: bisa untuk seluruh produk, atau hanya ukuran tertentu. Ada keterangan PO (mis. "7 hari").
- **Pesan WhatsApp** terisi otomatis dengan nama, kode produk, dan ukuran. Kalimatnya berbeda untuk PO dan bukan PO.
- **Bahan**: Silver 925, berlapis perak (plated), atau kuningan. Dipakai sebagai filter di katalog.

### Katalog
- Pencarian (`?q=`) pada nama dan kode produk.
- Urutan (`?urut=`): bawaan (urutan admin lalu terbaru), `nama` (A-Z), `kode` (kode numerik).
- Filter bahan (`?bahan[]=`), hanya menampilkan bahan yang dipakai produk di daftar itu.
- Parameter yang salah bentuk (mis. `?q[]=x`) diabaikan dan tidak menimbulkan error.

## SEO dan berbagi
- `sitemap.xml` memuat semua halaman dalam dua bahasa dengan `hreflang`.
- `og:image` memakai versi JPEG 1200 px supaya pratinjau WhatsApp dan Facebook tampil.
- Data terstruktur Google (JSON-LD): toko lokal (beranda), produk, artikel, FAQ.
- **Redirect 301 dari situs lama** (`/barang/detail/...`, `/product/catalog/...`, `/shop_method`, dst.) menjaga peringkat Google.
  Jangan diubah atau dihapus.
- `robots.txt` memblokir `/admin` dan `/livewire`.

## Sisi admin (`/admin`)
Panel Filament. Hanya email di `ADMIN_EMAILS` yang bisa masuk, lewat email + sandi atau tombol "Masuk dengan Google"
(muncul hanya bila kredensial Google diisi). **Tidak ada pendaftaran umum.**

| Grup menu | Menu | Fungsi |
|---|---|---|
| Katalog | Produk | Tambah/ubah produk: info, pilihan ukuran, PO, foto (maks. 8, JPG/PNG/WebP, 10 MB), deskripsi ID/EN, tampil/sembunyi, produk pilihan beranda, urutan |
| Katalog | Kategori | Nama ID/EN, kelompok menu, foto kotak beranda (opsional), urutan |
| Konten | Artikel | Judul dan isi ID/EN dengan editor, sampul, terbit/draf |
| Konten | Halaman informasi | Isi lima halaman tetap |
| Konten | Testimoni, FAQ, Kiriman terakhir | Konten daftar |
| Situs | Pengaturan situs | WhatsApp, telepon, email, alamat, nama perusahaan, slogan, Instagram, Facebook, kurir, rekening bank |
| Beranda | Teks hero beranda | Slide teks di bagian atas beranda |

Perubahan di admin langsung tampil di situs (cache kategori dihapus otomatis, lihat `KODE.md`).

### Pengaturan situs yang sering diubah
- **Rekening bank**: satu bank per baris dengan format `Bank | Atas nama | Nomor rekening | Cabang`. Nama bank (kolom pertama)
  ikut tampil di footer, beranda, dan halaman produk.
- **Nomor WhatsApp**: format `62...` tanpa `+` dan spasi.
- Bila suatu pengaturan kosong, situs memakai nilai cadangan di `config/site.php`.

## Yang sengaja tidak ada
Keranjang, pembayaran online, akun pengunjung, komentar, dan pendaftaran umum. Menambahkannya berarti halaman publik
harus memakai session lagi (lihat aturan di `ALUR-KERJA.md`), jadi putuskan bersama pemilik toko lebih dulu.

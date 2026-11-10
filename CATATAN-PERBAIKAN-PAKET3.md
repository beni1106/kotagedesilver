# Perbaikan Paket 3: error 500 di /katalog dan menu kategori kosong

Gejala: /katalog menampilkan "TypeError ... __PHP_Incomplete_Class returned", dan menu Produk di beranda
kehilangan daftar kategori.

Penyebab: CatalogCache menyimpan objek model (Eloquent Collection) di cache. Laravel 13 menolak membaca
objek dari cache dengan driver database/file, sehingga yang kembali adalah __PHP_Incomplete_Class.
Kunjungan pertama (cache kosong) berhasil, kunjungan berikutnya gagal. Test sebelumnya tidak menangkapnya
karena driver cache untuk test ("array") tidak melakukan serialisasi.

Perbaikan:
- app/Support/CatalogCache.php: yang disimpan hanya array biasa; model dibentuk ulang dengan Category::hydrate().
  Kunci cache diberi akhiran _v2 sehingga isi lama yang rusak diabaikan.
- app/Providers/AppServiceProvider.php: catch di menu dipersempit ke QueryException (tabel belum ada),
  supaya error lain tidak lagi disembunyikan menjadi "menu kosong".
- tests/Feature/CatalogCacheTest.php: dua test baru yang mengunci isi cache berupa data biasa (lolos
  unserialize dengan allowed_classes=false) dan model hasil cache tetap berfungsi.

Pasang: timpa 3 file, lalu `php artisan cache:clear && php artisan test`.

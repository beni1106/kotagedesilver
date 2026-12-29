# Redesain tampilan: Heritage Luxury Jawa

Tema gelap untuk seluruh halaman publik. Panel admin Filament tidak diubah.

## Token (resources/css/app.css, tema daisyUI "kotagede")

| Peran | Warna |
|---|---|
| Kanvas (Royal Black) | `#17130F` |
| Permukaan dalam | `#110E0B`, sogan `#1F1711` / `#70462B` |
| Emas (Antique Gold) | `#B88A38`, terang `#D2A94F` |
| Teks (Ivory) / teks redup (Sand) | `#E8D9B7` / `#A89B82` |
| Label Pre-Order (Royal Velvet Blue) | `#173B70` |

Font: Cormorant Garamond (judul) dan Figtree (isi), dihosting sendiri di `public/fonts` (lisensi OFL ada di folder yang sama).

## Komponen (resources/views/components)

`hero-carriage`, `parang-band`, `gold-frame`, `section-title`, `wa-cta`, `category-tile`, `product-card`, `ornament/keris`, `ornament/tugu`.

Kelas bantu di CSS: `.ks-btn` (`-gold`, `-ghost`), `.ks-link`, `.ks-gold-text`, `.ks-kawung`, `.ks-parang`, `.ks-card`.

## Batik dan ornamen

- Kawung: `public/images/batik/kawung.svg`, opasitas 5-7,5% dengan mask, hanya di hero dan seksi Warisan.
- Parang: `public/images/batik/parang.svg`, hanya untuk pita pembatas dan hover kartu, tidak pernah di belakang teks.
- Keris dan siluet Tugu: SVG garis emas buatan sendiri, hanya di seksi Warisan dan footer.

## Gerak dan scroll (Lenis + GSAP)

Semua gerak ada di `resources/js/motion.js`, dipanggil dari `app.js`. Paket: `lenis` (smooth scroll) dan `gsap` (ScrollTrigger).

- **Smooth scroll**: Lenis digerakkan oleh ticker GSAP, jadi scroll dan ScrollTrigger selalu membaca posisi yang sama. Sentuhan di ponsel memakai momentum asli (`syncTouch: false`); carousel dan tabel yang bisa digeser tetap normal (`allowNestedScroll`). Menu drawer ponsel menghentikan Lenis selama terbuka.
- **Atribut data-* di Blade** (cukup pasang di elemen, tanpa JS tambahan):
  `data-reveal="up|left|right|scale|fade|clip"` (muncul sekali), `data-reveal-group` + `data-reveal-item` (anak muncul berurutan),
  `data-parallax-img` (foto lebih lambat dari bingkai, bungkus `<img>` dengan elemen `overflow-hidden`), `data-parallax`, `data-draw` (garis SVG menggambar diri).
- **Hero**: kereta (`[data-carriage]`) bergerak ke kanan SEBANDING dengan scroll (scrub), teks hero naik dan memudar. Animasi masuk awal tetap CSS (`.ks-carriage-intro`).
- **Fullpage KHUSUS hero** (`initHeroSnap`): satu gulir roda, swipe, atau tombol keyboard (panah, PageUp/PageDown, spasi) dari hero langsung meluncur penuh ke awal section Koleksi; satu gulir naik dari awal Koleksi kembali ke hero. Kereta ikut jalan karena geraknya terikat posisi scroll. Di luar zona hero scroll tetap bebas. Otomatis mati bila hero lebih tinggi dari layar (ponsel landscape), saat drawer menu terbuka, dan dengan `prefers-reduced-motion`. Berhenti di tengah zona hero (sisa momentum) akan dirapikan ke sisi terdekat sesuai arah gerak terakhir.
- **Garis kemajuan** emas di tepi atas layar (`[data-scroll-progress]` di layout).
- **Cara Belanja** (`data-onboard`, `initOnboarding`): alur onboarding bertahap, selebar dan setinggi layar (`100svh` dikurangi header, tanpa kartu; panggung bisa digulir sendiri hanya di layar sangat pendek). Satu langkah per layar, indikator kemajuan (titik terisi), tombol Lanjut/Kembali, panah keyboard, dan swipe mendatar di ponsel. Layar terakhir "Selesai" memuat penutup dari admin dan ajakan bertindak. Perintah yang datang saat transisi masih berjalan menyelesaikan transisi lama lebih dulu, jadi klik beruntun tidak pernah diabaikan. Tetap berfungsi dengan `prefers-reduced-motion` (tanpa transisi); tanpa JS semua langkah tampil berurutan sebagai daftar.
- **Tampilan onboarding (rata tengah, tanpa foto, tanpa angka besar)**: seluruh isi rata tengah. Latarnya sama dengan hero beranda: kanvas gelap situs dengan lapisan `.ks-kawung` (Batik Kawung tipis yang memudar ke sudut). Tiap langkah hanya berisi satu ikon dalam lingkaran emas (daftar ikon di `$icons` pada `page.blade.php`, dipakai berurutan), garis pendek penghias, dan teks Cormorant besar dengan kata tebal berwarna emas miring. Nomor langkah hanya tampil di indikator atas ("Langkah 2 / 4" dan batang kemajuan). Foto onboarding sudah dihapus dari proyek.
- **Transisi kereta kuda**: saat Lanjut/Kembali, kereta dari hero beranda (aset asli `kereta-kencana-5-kuda.webp`, ukuran sama dengan hero: 69% lebar di desktop, 96% di bawah 1024 px) melintas panggung. Lanjut: masuk dari kiri, menghadap dan melaju ke kanan. Kembali: masuk dari kanan, menghadap dan melaju ke kiri (kelas `.is-rev`). Isi lama memudar dan isi baru muncul saat kereta lewat. Elemennya `[data-onb-carriage]`, geraknya di `initOnboarding`; `prefers-reduced-motion` mematikannya.
- **FAQ**: akordeon `<details data-faq>` dengan tinggi panel dianimasikan (`initAccordions`); tanpa JS tetap jalan sebagai `<details>` biasa.
- **Pembayaran**: rekening tampil sebagai kartu (bukan tabel) dengan tombol Salin (`data-copy`, `initCopyButtons`).
- **prefers-reduced-motion**: `initMotion()` langsung berhenti, jadi tidak ada Lenis, tidak ada elemen yang disembunyikan; scroll bawaan browser.

- **Performa scroll**: `[data-reveal]` dan `[data-reveal-group]` memberi `will-change: transform, opacity` hanya selama animasi (`LAYER` di motion.js) lalu melepasnya. Tanpa itu browser menggambar ulang elemen di setiap frame (diukur: beban render beranda turun dari sekitar 1.350 ms ke sekitar 570 ms). Jeda stagger satu grup dibatasi sekitar 0,8 dtk. `scrub` dibuat kecil (0,15 hero, 0,1 progress) karena Lenis sudah menghaluskan; scrub besar di atas Lenis membuat gerak tertinggal.

Catatan teknis: jangan pasang `overflow-hidden` pada leluhur elemen `sticky` (pakai `overflow-clip`), dan jangan pasang `sticky` pada `.ks-card-soft` (kelas itu mengatur `position: relative` dan menimpa utilitas Tailwind).
Animasi kereta lama (ambang 40 px + transisi CSS) dan animasi story berbasis `animation-timeline: view()` (hanya Chrome) sudah dihapus.

## Halaman rata tengah dan storytelling

`components/page-header` (jejak halaman, judul, pembatas berlian) dipakai halaman statis, FAQ, dan Hubungi Kami.
Halaman Cara Belanja tampil sebagai onboarding bertahap bila isinya memuat daftar bernomor: `App\Support\PageStory` memecah isi yang diedit di admin menjadi pembuka,
langkah (tiap `<li>`), dan penutup (tampil di layar "Selesai"). Tanpa daftar bernomor, halaman jatuh ke tampilan rata tengah biasa.
Pengiriman memakai tata letak khusus bila pengaturan `shipping_services` terisi (satu paket per baris: `Nama | Kepanjangan | Estimasi | Keterangan | standar`; kata `standar` menyorot paket andalan).
Isi halaman Pengiriman di admin dipecah di `<h2>` pertama: bagian sebelumnya menjadi pembuka, sisanya penjelasan bobot volumetrik. Tiga kiriman terakhir (tanpa nama pembeli dan nomor resi) ikut tampil.
Teks awalnya disalin dari situs lama (JNE, bobot volumetrik, paket OKE/Reguler/YES) lewat `CatalogSeeder`.
Pembayaran memakai tata letak kartu bila pengaturan rekening (`banks`, format `Bank|Atas nama|Nomor|Cabang`) terisi.

## Perubahan test

`tests/Feature/SelfHostedFontsTest.php` kini memeriksa Cormorant Garamond sebagai pengganti Bodoni Moda. Test lain tidak diubah.

## Panel admin (Filament) untuk orang awam

- **Mulai di sini** (`app/Filament/Pages/Dashboard.php`): empat tombol besar, panduan tiga langkah, ringkasan toko, daftar "Perlu dirapikan" (produk tanpa foto atau deskripsi), dan tombol Lihat situs (juga di bilah atas).
- **Menu**: tiga grup berurutan, Toko (Produk, Kategori, Kiriman terakhir), Isi situs (Teks utama beranda, Halaman situs, Artikel, FAQ, Testimoni), Pengaturan (Kontak dan info toko).
- **Kontak dan info toko**: rekening bank dan paket pengiriman diisi lewat kolom biasa dengan tombol Tambah; `App\Support\SettingLines` menerjemahkannya ke format satu-baris-per-butir (`|`) yang dibaca situs, dan tanda `|` yang diketik admin otomatis diganti. Nomor WhatsApp divalidasi (awalan 62, angka saja).
- **Versi Inggris** dilipat di setiap form (bagian "Versi bahasa Inggris (boleh dikosongkan)"); kosong berarti pengunjung melihat teks Indonesia.
- **Halaman Cara Belanja** tidak bisa disimpan tanpa daftar bernomor, karena onboarding bergantung padanya.
- **Profil**: nama dan kata sandi bisa diganti dari menu pengguna; email masuk dikunci karena harus sama dengan `ADMIN_EMAILS`. Lupa kata sandi tidak diaktifkan (butuh pengaturan email); pemulihan lewat `php artisan tinker`.
- Warna utama panel emas (`#b8892e`).

- **Ubah produk berupa wizard berurutan** (Produk, Foto, Ukuran, Pre-order, Deskripsi, Tampilkan). Saat menambah produk, langkah wajib berurutan; saat mengubah, langkah boleh dilompati dan ada tombol "Simpan perubahan" di atas. Daftar ukuran hanya muncul bila toggle "lebih dari satu ukuran" aktif, dan pilihan pre-order per ukuran hanya menawarkan ukuran milik produk itu. Logikanya di `ProductResource` (`steps`, `hydrate`, `normalize`).

- **Header menempel (sticky)**: `<header data-site-header>` di `layouts/app.blade.php` memakai `sticky top-0`, jadi navbar mengikuti saat halaman digulir. Tinggi header ada di variabel CSS `--header-h`; tautan `#id` berhenti di bawah header lewat `scroll-padding-top` (dibaca Lenis juga), dan luncuran fullpage hero berhenti tepat di bawah header (`headerH()` di `initHeroSnap`).

- **Layar loading beranda (preloader)**: hanya di beranda dan hanya sekali per tab (`sessionStorage` kunci `ks-preloaded`). Lingkaran emas berisi "Kotagede Silver" 1 detik, lalu berganti kereta kuda 1 detik, berulang; cincin tipisnya terisi sesuai kemajuan. Yang ditunggu hanya aset penting: font, foto kereta hero (sampai di-decode), tekstur batik, dan event `load`. Foto produk di bawah layar tetap lazy. Tampil minimal 1,8 detik dan maksimal 5 detik. Alurnya: `public/js/preload-gate.js` (skrip kecil sinkron di `<head>`, dimuat lewat `@push('head')` di `home.blade.php`) memasang kelas `ks-preload` di `<html>` sebelum paint pertama; `resources/js/preloader.js` menjalankan siklus dan membukanya. Selama kelas itu ada: scroll dikunci (CSS `overflow:hidden` + `lenis.stop()`), luncuran fullpage hero mati, dan animasi masuk hero ditahan (`html:not(.ks-preload)` di CSS); begitu layar terbuka, animasi hero mulai dari awal. Aman: tanpa JS atau dengan `prefers-reduced-motion` layar tidak tampil, dan jaring pengaman di gerbang melepas kelas setelah 9 detik bila bundle JS gagal dimuat. Menggeser batas waktu: konstanta `MIN_MS`, `MAX_MS`, `HOLD` di `preloader.js`.

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\Slide;
use Illuminate\Database\Seeder;

/**
 * Data awal diambil dari situs kotagedesilver.com yang lama.
 * Aman dijalankan ulang: data dicocokkan berdasarkan slug / kode / key.
 *
 * Foto produk memakai nama file dari situs lama (folder produk/). Salin folder itu ke
 * storage/app/public/produk/ supaya foto langsung tampil (lihat README).
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->categories();
        $this->products();
        $this->settings();
        $this->pages();
        $this->faqs();
        $this->slides();
        $this->shipments();
    }

    private function categories(): void
    {
        $rows = [
            // slug, Indonesia, English, kelompok menu
            ['cincin', 'Cincin', 'Rings', 'perhiasan'],
            ['gelang', 'Gelang', 'Bracelets', 'perhiasan'],
            ['anting', 'Anting', 'Earrings', 'perhiasan'],
            ['kalung', 'Kalung', 'Necklaces', 'perhiasan'],
            ['liontin', 'Liontin', 'Pendants', 'perhiasan'],
            ['bros', 'Bros', 'Brooches', 'perhiasan'],
            ['souvenir-miniatur', 'Souvenir Miniatur', 'Miniature Souvenirs', 'souvenir'],
            ['hiasan-dinding', 'Hiasan Dinding', 'Wall Decor', 'souvenir'],
            ['hiasan-meja', 'Hiasan Meja', 'Table Decor', 'souvenir'],
            ['tas-wanita', 'Tas Wanita', "Women's Bags", 'tas'],
            ['peralatan', 'Peralatan', 'Utensils & Tools', 'tas'],
        ];

        foreach ($rows as $i => [$slug, $id, $en, $group]) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['name_id' => $id, 'name_en' => $en, 'group' => $group, 'sort_order' => $i + 1]
            );
        }
    }

    private function products(): void
    {
        // kode, nama, slug kategori, nama file foto di situs lama, unggulan
        // Kategori ditentukan dari nama produk: mohon dicek pemilik lewat dashboard.
        $rows = [
            [440, 'Miniatur Gedung Silver', 'souvenir-miniatur', 'produk_469_minitur_gedung_silver.png', true],
            [50, 'Sailing Ship Silver', 'souvenir-miniatur', 'produk_56_ship2.png', true],
            [49, 'Princes Kencana Silver', 'souvenir-miniatur', 'produk_55_kereta-kencana.png', false],
            [318, 'Ampera Bridge Gold', 'souvenir-miniatur', 'produk_343_10.jpg', false],
            [369, 'Gatotkaca 3D Silver Frame', 'hiasan-dinding', 'produk_398_gatotkaca_3d_frame.png', false],
            [449, 'Bingkai Wayang Srikandi', 'hiasan-dinding', 'produk_490_bingkai_wayang_srikandi.png', false],
            [398, 'Name Card And Pen Holder Wrekudara', 'peralatan', 'produk_427_Name_Card_-_Pen_Holder_Wrekudara.png', false],
            [415, 'Pandawa 5 Jejer Silver', 'hiasan-meja', 'produk_444_wayang_pandawa_lima.png', true],
            [403, 'Pen Holder Semar', 'peralatan', 'produk_432_Pen_holder_Semar.png', true],
            [358, 'Filigree Bag Silver 2', 'tas-wanita', 'produk_387_Silver_Filigree_bag2.png', false],
            [360, 'Filigree Bag Silver 3', 'tas-wanita', 'produk_389_Silver_Filigree_bag3.png', false],
            [357, 'Filigree Bag Silver', 'tas-wanita', 'produk_386_Silver_Filigree_bag1.png', true],
            [353, 'Baki Tempat Buah Silver Filigri', 'hiasan-meja', 'produk_382_tempat_buah_silver.png', false],
            [356, 'Pisau Pembuka Surat 2', 'peralatan', 'produk_385_pisau_surat_silver.png', false],
            [343, 'Koin Versace Silver', 'souvenir-miniatur', 'produk_371_koin_versace.jpg', false],
            [85, 'Umbrellas Brooch', 'bros', 'produk_100_1210-0412.JPG', false],
            [92, 'Queen of Flowers', 'bros', 'produk_107_1210-0460.JPG', false],
            [189, 'Leaves Silver II', 'bros', 'produk_208_DSC_3805.jpg', false],
            [159, 'Blue Eye Rings', 'cincin', 'produk_177_DSC_3739.jpg', true],
            [294, 'Ring Ali-ali II', 'cincin', 'produk_315_87_copy.jpg', false],
            [281, 'Green Stone Ring II', 'cincin', 'produk_301_28_copy.jpg', false],
            [268, 'Baby Bracelet III', 'gelang', 'produk_288_67_copy.jpg', false],
            [280, 'Brass Bracelet', 'gelang', 'produk_300_55_copy.jpg', false, 'brass'],
            [333, 'Gelang Kristal II', 'gelang', 'produk_358_30.jpg', false],
            [336, 'Anting Etnik I', 'anting', 'produk_363_33.jpg', false],
            [263, 'Elegant Earing V', 'anting', 'produk_283_73_copy.jpg', false],
            [334, 'Anting Opal', 'anting', 'produk_359_31.jpg', true],
            [437, 'Kalung Senat', 'kalung', 'produk_466_kalung_senat.jpg', true],
            [279, 'Necklace Brass', 'kalung', 'produk_299_56_copy.jpg', false, 'brass'],
            [354, 'Kalung Eksotis Batu Merah', 'kalung', 'produk_383_2okt2010-89_(14).jpg', false],
            [325, 'Pendan Pirus', 'liontin', 'produk_350_18.jpg', false],
            [301, 'Star Flower Pendant', 'liontin', 'produk_323_2okt2010-89_(3).jpg', false],
            [306, 'Triangle Pendant Nodes', 'liontin', 'produk_328_2okt2010-89_(10).jpg', false],
        ];

        $categories = Category::pluck('id', 'slug');
        $total = count($rows);

        foreach ($rows as $i => $row) {
            [$code, $name, $category, $image, $featured] = $row;

            Product::updateOrCreate(
                ['code' => (string) $code],
                [
                    'category_id' => $categories[$category],
                    'name' => $name,
                    'slug' => \Illuminate\Support\Str::slug($name),
                    'material' => $row[5] ?? (str_contains($name, 'Silver') ? 'silver-925' : null),
                    'images' => ['produk/' . $image],
                    'is_featured' => $featured,
                    'is_active' => true,
                    // Urutan seperti di situs lama: yang pertama tampil paling awal.
                    'sort_order' => $i + 1,
                ]
            );
        }
    }

    private function settings(): void
    {
        $rows = [
            ['whatsapp', 'Nomor WhatsApp (format 62..., tanpa + dan spasi)', '6285224542593', null],
            ['phone', 'Nomor telepon / SMS (tampilan)', '085224542593', null],
            ['email', 'Alamat email', 'cahyono@kotagedesilver.com', null],
            ['address', 'Alamat showroom', "Jl. Mondorakan No. 3, Kotagede\nYogyakarta - Indonesia", "Jl. Mondorakan No. 3, Kotagede\nYogyakarta - Indonesia"],
            ['company', 'Nama perusahaan', 'UD. LA Silver', null],
            ['tagline', 'Slogan situs', 'Manufaktur dan Ritel Kerajinan Perak Kotagede - Yogyakarta', 'Silver Craft Manufacturer and Retailer, Kotagede - Yogyakarta'],
            ['instagram', 'Alamat Instagram', 'https://www.instagram.com/kotagedesilverdotcom/', null],
            ['facebook', 'Alamat Facebook', 'https://www.facebook.com/pages/Kotagede-Silver/350925210947', null],
            ['couriers', 'Kurir pengiriman (tampil di footer)', 'JNE · TIKI · Kargo udara', 'JNE · TIKI · Air cargo'],
            [
                'shipping_services',
                'Paket layanan JNE (satu per baris: Nama | Kepanjangan | Estimasi | Keterangan | standar bila paket andalan)',
                "OKE | Ongkos Kirim Ekonomis | 3-5 hari kota besar, ±7 hari luar kota | Murah dan cocok untuk kabupaten atau bila lama pengiriman tidak jadi masalah. |\n"
                . "Reguler | Layanan ekspres | Jabodetabek 1-2 hari | Untuk pesanan yang ingin sampai dalam waktu tidak terlalu lama. Paket standar yang kami gunakan. | standar\n"
                . "YES | Yakin Esok Sampai | Maksimal 48 jam | Layanan semi premium dengan garansi uang kembali dari JNE dan notifikasi SMS saat paket diterima. |",
                "OKE | Economy shipping | 3-5 days major cities, ~7 days elsewhere | Affordable, suited to regencies or when delivery time is not a concern. |\n"
                . "Regular | Express service | Greater Jakarta 1-2 days | For orders that should arrive within a short time. The standard package we use. | standar\n"
                . "YES | Next-day arrival | Within 48 hours | Semi-premium service with a money-back guarantee from JNE and an SMS notification on delivery. |",
            ],
            [
                'banks',
                'Rekening bank (satu bank per baris: Bank | Atas nama | Nomor rekening | Cabang)',
                "BCA | CAHYONO | 4451048109 | KCP Katamso, Yogyakarta\nBRI | CAHYONO | 0331-01-06400-3506 | -\nMandiri | CAHYONO | 1090011927704 | -",
                null,
            ],
        ];

        foreach ($rows as [$key, $label, $value, $valueEn]) {
            // Tidak menimpa nilai yang sudah diubah pemilik.
            Setting::firstOrCreate(['key' => $key], ['label' => $label, 'value' => $value, 'value_en' => $valueEn]);
        }
    }

    private function pages(): void
    {
        $pages = [
            'tentang-kami' => [
                'Tentang Kami', 'About Us',
                '<p>KotagedeSilver.com adalah manufaktur dan ritel kerajinan perak Kotagede, Yogyakarta, di bawah naungan UD. LA Silver. Kami memiliki pengrajin profesional sendiri sehingga harga produk lebih terjangkau.</p>'
                . '<p>Kadar perak pada produk kami adalah 92,5% (Silver 925), sehingga warna produk tidak berubah menjadi hitam, kecuali produk berlapis perak (plated-silver).</p>'
                . '<h2>Penghargaan</h2>'
                . '<p>Rekor MURI (Museum Rekor-Dunia Indonesia) No. 1823/R.MURI/2006 atas prestasi sebagai pemrakarsa dan pembuat miniatur Candi Borobudur dari perak dengan sistem trap (khas Kotagede) terbesar: tinggi 75 cm, lebar 185 cm.</p>'
                . '<h2>Showroom</h2>'
                . '<p>Jl. Mondorakan No. 3, Kotagede, Yogyakarta - Indonesia.</p>',
                '<p>KotagedeSilver.com is a silver craft manufacturer and retailer in Kotagede, Yogyakarta, operating under UD. LA Silver. We have our own professional artisans, which keeps our prices affordable.</p>'
                . '<p>Our products are 92.5% silver (Sterling Silver 925), so they do not turn black, except silver-plated items.</p>'
                . '<h2>Recognition</h2>'
                . '<p>Indonesian World Records Museum (MURI) record No. 1823/R.MURI/2006, as the initiator and maker of the largest silver miniature of Borobudur Temple built with the Kotagede trap technique: 75 cm high and 185 cm wide.</p>'
                . '<h2>Showroom</h2>'
                . '<p>Jl. Mondorakan No. 3, Kotagede, Yogyakarta - Indonesia.</p>',
            ],
            'cara-belanja' => [
                'Cara Belanja', 'How to Order',
                '<p>Berbelanja di Kotagede Silver mudah dan dilakukan lewat WhatsApp atau telepon.</p>'
                . '<ol><li><strong>Pilih produk</strong> di katalog dan catat kode produknya.</li>'
                . '<li><strong>Hubungi kami</strong> lewat WhatsApp, telepon, atau email dengan menyebutkan kode produk untuk menanyakan harga dan ketersediaan.</li>'
                . '<li><strong>Lakukan pembayaran</strong> lewat transfer bank ke salah satu rekening kami (lihat halaman Pembayaran).</li>'
                . '<li><strong>Kami kirim pesanan Anda</strong> dengan nomor resi dan asuransi pengiriman.</li></ol>'
                . '<p>Ingin produk sesuai desain sendiri? Kami menerima pesanan custom. Kirim gambar atau ide Anda lewat WhatsApp.</p>',
                '<p>Ordering from Kotagede Silver is easy and is done via WhatsApp or phone.</p>'
                . '<ol><li><strong>Choose a product</strong> in the catalogue and note its product code.</li>'
                . '<li><strong>Contact us</strong> via WhatsApp, phone, or email with the product code to ask about price and availability.</li>'
                . '<li><strong>Pay</strong> by bank transfer to one of our accounts (see the Payment page).</li>'
                . '<li><strong>We ship your order</strong> with a tracking number and shipping insurance.</li></ol>'
                . '<p>Want something made to your own design? We accept custom orders. Send your picture or idea via WhatsApp.</p>',
            ],
            'pembayaran' => [
                'Pembayaran', 'Payment',
                '<p>Kami menerima pembayaran lewat transfer bank. Mohon konfirmasi pembayaran lewat WhatsApp setelah transfer agar pesanan segera kami proses.</p>',
                '<p>We accept payment by bank transfer. Please confirm your payment via WhatsApp after transferring so we can process your order promptly.</p>',
            ],
            'pengiriman' => [
                'Pengiriman', 'Shipping',
                '<p>Kami menggunakan jasa ekspedisi JNE. Tarif JNE cukup murah untuk kota-kota besar, namun untuk kabupaten atau pedalaman bisa cukup mahal. JNE juga memiliki aturan perhitungan volumetrik yang cukup ketat.</p>'
                . '<h2>Bobot volumetrik</h2>'
                . '<p>Bobot volumetrik pengiriman adalah perhitungan yang mencerminkan kepadatan paket. Barang yang kurang padat umumnya menempati volume ruang lebih besar dibandingkan bobot sebenarnya. Bobot volumetrik (dimensional) dihitung dan dibandingkan dengan bobot pengiriman sebenarnya untuk menentukan mana yang lebih besar; bobot yang lebih besar dipakai untuk menghitung biaya pengiriman.</p>'
                . '<p>Mengingat sebagian besar produk kami cukup ringan, pengiriman dengan JNE bisa cukup mahal bila pesanan cukup banyak atau berukuran besar.</p>',
                '<p>We ship with JNE. JNE rates are quite affordable for major cities, but can be higher for regencies and remote areas. JNE also applies fairly strict volumetric weight rules.</p>'
                . '<h2>Volumetric weight</h2>'
                . '<p>Volumetric weight reflects how dense a parcel is. Less dense goods usually take up more space than their real weight suggests. The volumetric (dimensional) weight is compared with the actual weight, and the greater of the two is used to calculate the shipping cost.</p>'
                . '<p>Since most of our products are fairly light, shipping with JNE can become costly for large orders or bulky items.</p>',
            ],
            'perizinan' => [
                'Perizinan Resmi', 'Official Licences',
                '<p>KotagedeSilver.com berada di bawah naungan perusahaan <strong>UD. LA Silver</strong>.</p>'
                . '<table><tbody>'
                . '<tr><th>Akte Perusahaan</th><td>Sumaryati, SH No. 34 Tgl 16 Mei 2005</td></tr>'
                . '<tr><th>NPWP</th><td>08.960.017.5-541.000</td></tr>'
                . '<tr><th>TDP</th><td>120555206131</td></tr>'
                . '<tr><th>SIUP</th><td>251/12-05/PK/VIII/2004</td></tr>'
                . '<tr><th>Ijin Gangguan/HO</th><td>503-0850/479.KG/2004</td></tr>'
                . '</tbody></table>',
                '<p>KotagedeSilver.com operates under the company <strong>UD. LA Silver</strong>.</p>'
                . '<table><tbody>'
                . '<tr><th>Company deed</th><td>Sumaryati, SH No. 34, 16 May 2005</td></tr>'
                . '<tr><th>Tax ID (NPWP)</th><td>08.960.017.5-541.000</td></tr>'
                . '<tr><th>Company registration (TDP)</th><td>120555206131</td></tr>'
                . '<tr><th>Trade licence (SIUP)</th><td>251/12-05/PK/VIII/2004</td></tr>'
                . '<tr><th>Nuisance permit (HO)</th><td>503-0850/479.KG/2004</td></tr>'
                . '</tbody></table>',
            ],
        ];

        foreach ($pages as $slug => [$titleId, $titleEn, $bodyId, $bodyEn]) {
            // Tidak menimpa halaman yang sudah diedit pemilik.
            Page::firstOrCreate(
                ['slug' => $slug],
                ['title_id' => $titleId, 'title_en' => $titleEn, 'body_id' => $bodyId, 'body_en' => $bodyEn]
            );
        }
    }

    private function faqs(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        // Isi FAQ dari halaman /faq situs lama (diringkas ulang, alamat showroom disamakan
        // dengan alamat di halaman kontak: Jl. Mondorakan No. 3).
        $rows = [
            [
                'Apakah Anda punya showroom atau toko?', 'Do you have a showroom or store?',
                'Ya. Penjualan dilayani lewat situs ini, dan Anda juga dipersilakan datang ke showroom kami di Jl. Mondorakan No. 3, Kotagede, Yogyakarta.',
                'Yes. Orders are handled through this website, and you are also welcome to visit our showroom at Jl. Mondorakan No. 3, Kotagede, Yogyakarta.',
            ],
            [
                'Apakah ada batas minimal harga atau jumlah pembelian?', 'Is there a minimum price or quantity?',
                'Tidak ada. Kami melayani pembelian berapa pun, termasuk satu produk saja.',
                'No. We accept orders of any size, including a single item.',
            ],
            [
                'Apakah ada harga grosir atau pembelian dalam jumlah banyak?', 'Do you offer wholesale or bulk pricing?',
                'Ya. Pembelian dalam jumlah banyak dapat memperoleh potongan harga. Pilih produk, lalu hubungi kami untuk menanyakan harga khusus.',
                'Yes. Bulk orders can receive a discount. Choose your products, then contact us to confirm a special price.',
            ],
        ];

        foreach ($rows as $i => [$qId, $qEn, $aId, $aEn]) {
            Faq::create([
                'question_id' => $qId, 'question_en' => $qEn,
                'answer_id' => $aId, 'answer_en' => $aEn,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function slides(): void
    {
        if (Slide::query()->exists()) {
            return;
        }

        $rows = [
            [
                'Perak 925 asli dari Kotagede, Yogyakarta', 'Genuine Sterling Silver 925 from Kotagede, Yogyakarta',
                'Miniatur, hiasan, tas filigri, dan perhiasan yang dikerjakan langsung oleh pengrajin profesional kami.',
                'Miniatures, decor, filigree bags, and jewellery made by our own professional artisans.',
                'Lihat produk', 'View products', '/katalog',
            ],
            [
                'Souvenir miniatur khas Nusantara', 'Miniature souvenirs of the archipelago',
                'Candi, kapal layar, becak, dan ikon kota dalam perak, dikerjakan oleh pengrajin kami sendiri.',
                'Temples, sailing ships, becak, and city landmarks in silver, made by our own artisans.',
                'Lihat souvenir', 'View souvenirs', '/katalog/souvenir-miniatur',
            ],
            [
                'Perhiasan sesuai desain Anda', 'Jewellery made to your design',
                'Anting, cincin, dan set perhiasan custom. Kirim ide atau gambar desain Anda lewat WhatsApp.',
                'Custom earrings, rings, and jewellery sets. Send your idea or design picture via WhatsApp.',
                'Pesan custom', 'Order custom', 'https://wa.me/6285224542593?text=Halo%2C%20saya%20ingin%20pesan%20perhiasan%20custom',
            ],
        ];

        foreach ($rows as $i => [$tId, $tEn, $xId, $xEn, $bId, $bEn, $url]) {
            Slide::create([
                'title_id' => $tId, 'title_en' => $tEn,
                'text_id' => $xId, 'text_en' => $xEn,
                'button_label_id' => $bId, 'button_label_en' => $bEn,
                'button_url' => $url,
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function shipments(): void
    {
        if (Shipment::query()->exists()) {
            return;
        }

        // Daftar dari beranda situs lama (nama pembeli sengaja tidak disalin). Terbaru di atas.
        $latest = [
            ['Miniatur Kapal Pinishi', 'Jakarta Selatan', 'JNE'],
            ['Frame Rumah Minang Silver', 'Pekanbaru, Riau', 'Kargo udara'],
            ['Miniatur Kapal Konstitusi Silver', 'Samarinda', 'TIKI'],
            ['Set Perhiasan Custom', 'Singapura', 'Pengiriman internasional'],
            ['Miniatur Borobudur 16 cm Silver 925', 'Batam', 'JNE'],
            ['Miniatur Elephant Silver', 'Karimun, Kepulauan Riau', 'TIKI'],
            ['Miniatur Ikan Koi + Tulisan', 'Jakarta Barat', 'TIKI'],
            ['Tempat Pulpen dan Kartu Nama Wayang', 'Bekasi', 'TIKI'],
            ['Anting Silver Custom', 'Bandung', 'TIKI'],
            ['Bros Silver Bintang Laut', 'Tasikmalaya', 'TIKI'],
            ['Miniatur Becak Silver', 'Jakarta', 'TIKI'],
            ['Helm Ukir Silver', 'Jakarta', 'TIKI'],
        ];

        // Dimasukkan dari yang terlama supaya urutan id sesuai urutan waktu.
        foreach (array_reverse($latest) as [$product, $destination, $courier]) {
            Shipment::create([
                'product_name' => $product,
                'destination' => $destination,
                'courier' => $courier,
                'is_public' => true,
            ]);
        }
    }
}

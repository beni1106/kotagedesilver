<?php

/**
 * Data katalog dari Tokopedia (kotagedesilver): 7 kategori + 83 produk.
 *
 * Hasil saringan 140 baris CSV: nama produk yang kembar (hanya beda ukuran / bahan / model)
 * digabung menjadi SATU produk dengan beberapa pilihan ukuran ('variants'); 2 "Voucher Ongkir" dilewati.
 *
 * price      : harga asli (bukan harga diskon). null bila produk punya pilihan ukuran (harga ada di variants).
 * dimensions : ukuran untuk produk satu ukuran.
 * variants   : [label, price, po] — po = true bila ukuran itu PreOrder.
 * po         : true bila produk satu ukuran ini PreOrder.
 * images     : alamat foto di CDN Tokopedia (tanpa tanda tangan). Diunduh oleh: php artisan produk:unduh-foto
 * tokopedia  : halaman produk (cadangan bila foto tidak bisa diunduh langsung).
 *
 * Aman diedit: bila ada yang salah, ubah di sini lalu jalankan ulang seeder, atau langsung ubah lewat /admin.
 */

return [
    'categories' => [
        'souvenir-miniatur' => ['name_id' => 'Souvenir Miniatur', 'name_en' => 'Miniature Souvenirs', 'group' => 'souvenir', 'sort_order' => 1, 'prefix' => 'SM'],
        'helm-ukir' => ['name_id' => 'Helm Ukir', 'name_en' => 'Carved Helmets', 'group' => 'souvenir', 'sort_order' => 2, 'prefix' => 'HU'],
        'hiasan-dinding' => ['name_id' => 'Hiasan Dinding', 'name_en' => 'Wall Decor', 'group' => 'souvenir', 'sort_order' => 3, 'prefix' => 'HD'],
        'hiasan-meja' => ['name_id' => 'Hiasan Meja', 'name_en' => 'Table Decor', 'group' => 'souvenir', 'sort_order' => 4, 'prefix' => 'HM'],
        'plakat' => ['name_id' => 'Plakat', 'name_en' => 'Plaques', 'group' => 'souvenir', 'sort_order' => 5, 'prefix' => 'PL'],
        'bros-pin' => ['name_id' => 'Bros Pin', 'name_en' => 'Brooches & Pins', 'group' => 'perhiasan', 'sort_order' => 6, 'prefix' => 'BP'],
        'perhiasan' => ['name_id' => 'Perhiasan', 'name_en' => 'Jewelry', 'group' => 'perhiasan', 'sort_order' => 7, 'prefix' => 'PH'],
    ],

    'products' => [
        [
            'code' => 'SM-001', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Becak Silver',
            'variants' => [
                ['label' => 'Standar', 'price' => 225000, 'po' => true],
                ['label' => '12 cm', 'price' => 280000, 'po' => true],
                ['label' => '16 cm', 'price' => 500000, 'po' => false],
            ],
            'featured' => true,
            'images' => [
                'img/VqbcmM/2023/11/10/18bfcc21-e98f-4c49-ac5d-220f5c8e42a2.png',
                'img/product-1/2019/7/14/44542407/44542407_af476cc9-982b-4a4f-8cef-1e74e5fa3312_2048_2048',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/souvenir-miniatur-becak-silver-16cm-khas-kerajinan-kotagede-yogyakarta-1732224351164401610',
        ],
        [
            'code' => 'SM-002', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Wayang Rama Shinta Besar',
            'variants' => [
                ['label' => '23 cm', 'price' => 955000, 'po' => true],
                ['label' => 'Standar', 'price' => 1750000, 'po' => false],
            ],
            'images' => [
                'img/VqbcmM/2024/6/28/c6c61d2e-94e4-4c27-b611-210ac2f134b2.jpg',
                'img/VqbcmM/2020/10/25/1382f3da-9a98-481a-bd18-5f6a29deb3cc.png',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-wayang-rama-shinta-besar-23cm-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-003', 'category' => 'souvenir-miniatur', 'name' => 'Souvenir Miniatur Candi Borobudur Silver',
            'variants' => [
                ['label' => '8 x 8 cm', 'price' => 325000, 'po' => true],
                ['label' => '10 x 10 cm', 'price' => 375000, 'po' => false],
                ['label' => '12 x 12 cm', 'price' => 530000, 'po' => false],
                ['label' => '14 x 14 cm', 'price' => 600000, 'po' => false],
                ['label' => '16 x 16 cm', 'price' => 700000, 'po' => false],
                ['label' => '16 x 16 cm + Alas Kayu', 'price' => 915000, 'po' => false],
                ['label' => '20 x 20 cm', 'price' => 1350000, 'po' => false],
                ['label' => '27 x 27 cm + Box Profile', 'price' => 5200000, 'po' => true],
            ],
            'featured' => true,
            'images' => [
                'img/VqbcmM/2022/9/5/daa27306-4e42-4a4e-bbdf-65f670362748.jpg',
                'img/product-1/2019/12/21/44542407/44542407_b184df4e-df5e-47f3-89c2-196182ef662c_1278_1278',
                'img/VqbcmM/2023/11/19/0b3b96c0-f673-4094-914c-54191bf0bb11.png',
                'img/product-1/2019/7/14/44542407/44542407_7fa962ee-5641-4de0-9798-723e4d570c3c_471_471',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/souvenir-miniatur-candi-borobudur-silver-27x27cm-box-profile',
        ],
        [
            'code' => 'SM-004', 'category' => 'souvenir-miniatur', 'name' => 'Aksesoris Box Akrilik untuk Miniatur',
            'variants' => [
                ['label' => 'Untuk miniatur kecil', 'price' => 70000, 'po' => false],
                ['label' => 'Standar', 'price' => 100000, 'po' => false],
                ['label' => 'Untuk miniatur besar', 'price' => 250000, 'po' => false],
            ],
            'images' => [
                'img/VqbcmM/2023/11/15/bb811277-bee3-4f2c-8152-f7b48efa6a0e.png',
                'img/VqbcmM/2023/11/15/71c007b5-5365-4820-9229-6fe60a416c7c.png',
                'img/product-1/2019/12/21/44542407/44542407_757726fe-5d0b-470a-a08f-6e53c091d2ce_700_700',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/aksesoris-box-akrilik-untuk-miniatur-besar',
        ],
        [
            'code' => 'SM-005', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Kapal Konstitusi',
            'variants' => [
                ['label' => 'Silver', 'price' => 430000, 'po' => false],
                ['label' => 'Panjang 32 cm', 'price' => 4500000, 'po' => false],
            ],
            'images' => [
                'img/VqbcmM/2020/11/6/49af3195-23aa-4a98-88a4-1f2f071e30c2.jpg',
                'img/product-1/2019/7/15/44542407/44542407_f55468b2-9d81-4db2-bb07-cc4b72464b10_640_640',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-kapal-konstitusi-p32cm-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-006', 'category' => 'souvenir-miniatur', 'name' => 'Souvenir Miniatur Candi Prambanan',
            'variants' => [
                ['label' => 'Standar', 'price' => 560000, 'po' => false],
                ['label' => 'Tinggi 14 cm', 'price' => 650000, 'po' => true],
                ['label' => 'Tinggi 15 cm', 'price' => 850000, 'po' => true],
                ['label' => 'Tinggi 18 cm', 'price' => 1020000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/11/44542407/44542407_2fc8cf63-7e06-4122-aa97-1d720019da97_800_800',
                'img/VqbcmM/2023/11/15/8d698d8e-466b-4cbb-a469-0fbe141688ad.jpg',
                'img/VqbcmM/2023/11/15/81ffc87b-87f6-4abe-b1a4-061931f308be.jpg',
                'img/product-1/2019/7/15/44542407/44542407_1f525c65-96b0-43d9-bea5-7c672dd4feb6_300_300',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/souvenir-miniatur-candi-prambanan-t18cm-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'SM-007', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Rumah Gadang',
            'variants' => [
                ['label' => '22 cm', 'price' => 1500003, 'po' => true],
                ['label' => '26 cm', 'price' => 2050000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2020/1/20/44542407/44542407_b372e990-3752-410f-99cb-2ae51f0f0953_1000_1000',
                'img/VqbcmM/2023/11/6/bf57f0aa-5ed1-43fd-842d-f7cc09ad9f00.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-rumah-gadang-26cm-khas-kerajinan-perak-kotagede-silver-yogya',
        ],
        [
            'code' => 'SM-008', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur England Sailing Ship',
            'price' => 2000000, 'dimensions' => '30 cm', 'po' => false,
            'images' => [
                'img/product-1/2020/1/17/44542407/44542407_184a2929-7b5f-459d-9966-700cfa0a447b_404_404',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-england-sailing-ship-30cm-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-009', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Masjid Istiqlal Jakarta',
            'variants' => [
                ['label' => 'Kecil', 'price' => 1000000, 'po' => true],
                ['label' => 'Standar', 'price' => 2500000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/13/44542407/44542407_2e58beac-1729-4969-9459-a6a129c6a55d_959_959',
                'img/product-1/2019/11/10/44542407/44542407_9952bae8-463f-4fd9-b919-3004c62f06ff_1280_1280',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-masjid-istiqlal-jakarta-kecil-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'SM-010', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Wayang Gunungan',
            'price' => 466000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2020/1/13/44542407/44542407_112a22b5-aa80-43cd-9f4b-6256463f6553_959_959',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-wayang-gunungan-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-011', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Ikan Arwana Silver',
            'variants' => [
                ['label' => '14 cm', 'price' => 600000, 'po' => true],
                ['label' => '20 cm', 'price' => 1150000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/13/44542407/44542407_06a84d24-e2fb-436e-a634-f6bab968c299_700_700',
                'img/VqbcmM/2023/11/9/d120ad71-a64a-49c3-a691-91b435ec472e.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-ikan-arwana-silver-20cm-khas-kerajinan-perak-kotagede-yogya',
        ],
        [
            'code' => 'SM-012', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Dokar/ Delman Silver Plated',
            'price' => 375000, 'dimensions' => null, 'po' => false,
            'material' => 'plated',
            'images' => [
                'img/product-1/2020/1/12/44542407/44542407_182019a0-e4d0-48aa-8541-af481e8f5fab_850_850',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-dokar-delman-silver-plated-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'SM-013', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Pedati 2 Sapi Silver Plated',
            'price' => 425000, 'dimensions' => null, 'po' => false,
            'material' => 'plated',
            'images' => [
                'img/product-1/2020/1/12/44542407/44542407_086c5872-e519-4c09-901a-4da2422d7f20_850_850',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-pedati-2-sapi-silver-plated-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'SM-014', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Andong Silver Plated',
            'variants' => [
                ['label' => '1 kuda', 'price' => 350000, 'po' => false],
                ['label' => '2 kuda', 'price' => 700000, 'po' => false],
                ['label' => '4 kuda', 'price' => 950000, 'po' => false],
            ],
            'material' => 'plated',
            'featured' => true,
            'images' => [
                'img/product-1/2020/1/12/44542407/44542407_f8573bf1-c9d2-4472-aadc-01dc1c5ba3a5_2048_2048',
                'img/product-1/2020/1/12/44542407/44542407_41d224ff-c4d9-4ffd-a573-afcfae3a05de_1200_1200',
                'img/product-1/2019/7/14/44542407/44542407_b02d0674-0962-494d-b224-c7dc8b6f4195_600_600',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-andong-4-kuda-silver-plated-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'SM-015', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Kapal Naga',
            'price' => 1200000, 'dimensions' => '23,5 x 8 x 20 cm', 'po' => true,
            'images' => [
                'img/product-1/2020/1/3/44542407/44542407_ccc2e27b-c0ac-4080-b911-f8057ca16da6_1836_1836',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-kapal-naga-ukuran-23-5x8x20cm-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-016', 'category' => 'souvenir-miniatur', 'name' => 'Gantungan Kunci Wayang',
            'variants' => [
                ['label' => 'Paket 50 pcs', 'price' => 20000, 'po' => true],
                ['label' => 'Satuan', 'price' => 35000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/2/44542407/44542407_9921266c-c469-4ce5-a6a7-550a65a4ba01_700_700',
                'img/VqbcmM/2023/10/20/25b76ca5-e640-4265-b6b9-627aba14a68c.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/gantungan-kunci-wayang-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-017', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Kapal Layar Box',
            'variants' => [
                ['label' => '18 x 7,5 cm', 'price' => 450000, 'po' => false],
                ['label' => '21 x 8,5 cm', 'price' => 700000, 'po' => false],
            ],
            'images' => [
                'img/VqbcmM/2023/11/16/a462db9c-fd08-4480-a42a-ebb8593c354f.jpg',
                'img/product-1/2019/7/21/44542407/44542407_28be78e8-1d7d-42e4-bafb-6ec419c2b560_933_933',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-kapal-layar-box-21x8-5cm-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-018', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Sepeda MTB',
            'variants' => [
                ['label' => 'Cewek', 'price' => 260000, 'po' => false],
                ['label' => 'Cowok', 'price' => 260000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2019/12/25/44542407/44542407_cf4e8b73-12ca-43ea-a616-431b28037185_563_563',
                'img/product-1/2019/12/25/44542407/44542407_091b7844-b737-45d4-a2e7-b6c9cd9100de_563_563',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-sepeda-mtb-cewek-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-019', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Sepeda Ontel Cowok',
            'variants' => [
                ['label' => 'Kecil', 'price' => 180000, 'po' => false],
                ['label' => 'Besar', 'price' => 280000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2019/12/17/44542407/44542407_8c258a0b-88c5-449d-a2be-88ca9ac4055e_562_562',
                'img/product-1/2019/12/17/44542407/44542407_236b85e1-0ec2-428d-abb0-ce050255580c_562_562',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-sepeda-ontel-cowok-kecil-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-020', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Sepeda Akrobat',
            'price' => 160000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/16/44542407/44542407_4989870b-9a7e-48d1-ad72-5f4be5220a0d_560_560',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-sepeda-akrobat-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-021', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Motor Harly Davidson Klasik',
            'price' => 300000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/16/44542407/44542407_90f26342-f0ba-4095-be0e-eb9f363a37b0_561_561',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-motor-harly-davidson-klasik-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-022', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Motor Honda Klasik',
            'price' => 300000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/16/44542407/44542407_ffe016dd-53ca-42d0-8221-f87ace77e467_526_526',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-motor-honda-klasik-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-023', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Pedati Kerbau',
            'price' => 540000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/16/44542407/44542407_d50da619-19f2-4136-8c74-7fc65bbf966b_560_560',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-pedati-kerbau-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-024', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Dokar Mini',
            'price' => 500000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/15/44542407/44542407_87fb751e-ab1b-48bd-a7c5-4e9d2d7aaab2_561_561',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-dokar-mini-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-025', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Becak Medan',
            'price' => 340000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/15/44542407/44542407_dd244607-a779-4999-988a-3e082ae64960_582_582',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-becak-medan-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-026', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Becak KW1 Antik',
            'price' => 800000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/15/44542407/44542407_8f79790e-9c01-4885-b816-f203a2b33920_556_556',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-becak-kw1-antik-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-027', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Becak Cor',
            'price' => 260000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/15/44542407/44542407_66f3c7ff-3ddc-45fe-9169-44d63451c5af_532_532',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-becak-cor-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-028', 'category' => 'souvenir-miniatur', 'name' => 'Souvenir Wayang',
            'price' => 200000, 'dimensions' => '14 x 14 cm', 'po' => false,
            'images' => [
                'img/product-1/2019/12/12/44542407/44542407_d9173ef5-12a2-48d8-b9a6-1e7b3a659574_959_959',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/souvenir-wayang-14x14cm-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-029', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Jembatan Suramadu',
            'price' => 725000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2019/12/11/44542407/44542407_31d41a53-d017-4cf3-b7a5-509196fa78bd_854_854',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-jembatan-suramadu-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-030', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Wayang Rama Shinta',
            'price' => 525000, 'dimensions' => null, 'po' => false,
            'featured' => true,
            'images' => [
                'img/VqbcmM/2023/1/6/237e01eb-4359-4c2d-9b55-d71a74b0c56f.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-wayang-rama-shinta-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-031', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Monas Silver',
            'variants' => [
                ['label' => '19 cm', 'price' => 750000, 'po' => true],
                ['label' => '25 cm', 'price' => 1250000, 'po' => true],
            ],
            'images' => [
                'img/VqbcmM/2023/10/25/5b2da90a-f4f1-4794-9f8d-6ae6f1000712.jpg',
                'img/product-1/2019/11/10/44542407/44542407_edb13e87-9aae-41a6-96af-c083c41806ae_890_890',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-monas-silver-25cm-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-032', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Harly Davidson Silver',
            'price' => 1500000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2019/10/22/44542407/44542407_3471f212-3c82-449e-8448-cf1af1b67e39_960_960',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-harly-davidson-silver-khas-kotagede-yogyarta',
        ],
        [
            'code' => 'SM-033', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Kuda Jingkrak',
            'price' => 650000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/10/20/44542407/44542407_260f5138-f92f-458f-a9d8-9d1d20a16328_536_536',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-kuda-jingkrak-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-034', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Kereta Kencana',
            'variants' => [
                ['label' => '5 kuda', 'price' => 1500000, 'po' => true],
                ['label' => '7 kuda', 'price' => 1700000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2019/10/20/44542407/44542407_94eef824-30fb-431e-8a0d-f2ccb5bd6b4f_1040_1040',
                'img/product-1/2019/10/20/44542407/44542407_59b41581-21ed-421f-966e-359fadc13cca_1040_1040',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-kereta-kencana-7-kuda-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-035', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Kapal Pinishi Silver',
            'price' => 700000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/VqbcmM/2023/11/16/0865b44c-62b9-44f6-91d6-22f0e3f1be34.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-kapal-pinishi-silver-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-036', 'category' => 'souvenir-miniatur', 'name' => 'Miniatur Tugu Jam Gadang Silver',
            'price' => 1200000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2019/7/17/44542407/44542407_90e2a068-110f-4367-9718-b26178470ad3_300_300',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/miniatur-tugu-jam-gadang-silver-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'SM-037', 'category' => 'souvenir-miniatur', 'name' => 'Souvenir Miniatur Gerobak Sapi Silver',
            'price' => 320000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2019/7/15/44542407/44542407_066bb96e-d338-43b3-981f-b247a807b28f_300_300',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/souvenir-miniatur-gerobak-sapi-silver-khas-kotagede-yogya',
        ],
        [
            'code' => 'HU-001', 'category' => 'helm-ukir', 'name' => 'Helm Ukir Mini',
            'variants' => [
                ['label' => 'Aluminium', 'price' => 1065000, 'po' => true],
                ['label' => 'Tembaga / Kuningan', 'price' => 1175000, 'po' => true],
                ['label' => 'Silver Plated', 'price' => 1285000, 'po' => true],
                ['label' => 'Gold Plated', 'price' => 1740000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/6/44542407/44542407_bd8dd75e-af10-4857-bed5-f70777a8175e_457_457',
                'img/product-1/2020/1/6/44542407/44542407_7b2dab6c-48e6-4f93-a1ad-0ac9714b55e7_1280_1280',
                'img/product-1/2020/1/6/44542407/44542407_5922d341-13a8-43d2-968f-26f8a3133b40_1032_1032',
                'img/VqbcmM/2023/11/7/fa784deb-623f-430f-88f0-ab2c2f954f27.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/helm-ukir-mini-almunium-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'HU-002', 'category' => 'helm-ukir', 'name' => 'Helm Ukir Demang',
            'variants' => [
                ['label' => 'Aluminium · Ø 30 cm', 'price' => 1735000, 'po' => true],
                ['label' => 'Kuningan Tembaga · Ø 30 cm', 'price' => 2635000, 'po' => true],
                ['label' => 'Silver Plated', 'price' => 2855000, 'po' => true],
                ['label' => 'Gold Plated · Ø 30 cm', 'price' => 4535000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/7/44542407/44542407_2a0a5c04-fef7-4cde-93f7-45ec3a9aa4e2_320_320',
                'img/product-1/2020/1/6/44542407/44542407_0ea15528-dc3d-471e-a35d-7c68d9cf9ec6_1176_1176',
                'img/attachment/2019/7/14/156311702405691/156311702405691_f9fc56c2-fe10-42e4-8e79-6b0d3efca226.png',
                'img/attachment/2019/7/14/156311702405649/156311702405649_427a9587-1f9e-4987-8ee9-f4b1b61aa5f1.png',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/helm-ukir-demang-gold-plated-d30cm-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'HU-003', 'category' => 'helm-ukir', 'name' => 'Helm Ukir Cup Proyek',
            'variants' => [
                ['label' => 'Aluminium', 'price' => 1515000, 'po' => true],
                ['label' => 'Tembaga', 'price' => 2415000, 'po' => true],
                ['label' => 'Silver Plated', 'price' => 2635000, 'po' => true],
                ['label' => 'Gold Plated', 'price' => 4315000, 'po' => true],
            ],
            'featured' => true,
            'images' => [
                'img/product-1/2020/1/7/44542407/44542407_7765809b-c588-416f-b5ff-da4c01ae3843_882_882',
                'img/product-1/2020/1/7/44542407/44542407_a78d832a-d59e-4473-bba5-fc93e4e6c22a_745_745',
                'img/product-1/2020/1/6/44542407/44542407_6329fb9e-86f1-459d-8967-b67ec0747bc7_933_933',
                'img/product-1/2020/1/6/44542407/44542407_9920ddff-de7f-41ea-8c05-0b4a170b45dc_640_640',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/helm-ukir-cup-proyek-tembaga-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'HU-004', 'category' => 'helm-ukir', 'name' => 'Box untuk Helm Ukir',
            'variants' => [
                ['label' => 'Box kaca + alas kayu', 'price' => 300000, 'po' => true],
                ['label' => 'Box akrilik + alas kayu', 'price' => 610000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/4/44542407/44542407_d4fa6a68-b3cc-41ee-b787-ebe211a49f8d_1024_1024',
                'img/attachment/2020/1/4/157812304516793/157812304516793_8a077d08-3c4b-407b-bbc4-9a11c55411bd.png',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/box-kaca-dan-alas-kayu-untuk-helm-ukir',
        ],
        [
            'code' => 'HD-001', 'category' => 'hiasan-dinding', 'name' => 'Frame Wayang Pandawa Gunungan',
            'price' => 955000, 'dimensions' => null, 'po' => false,
            'images' => [
                'c9657058ed2f43809c85e0c77062fe05',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-wayang-pandawa-gunungan-khas-kerajinan-kotagede-yogyakarta-1734418269625419722',
        ],
        [
            'code' => 'HD-002', 'category' => 'hiasan-dinding', 'name' => 'Frame Kuda Jingkrak',
            'price' => 900000, 'dimensions' => '33 x 39 x 4,5 cm', 'po' => false,
            'images' => [
                'img/VqbcmM/2024/8/8/c44b4277-e1a4-47ba-974f-b084fb8503b9.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-kuda-jingkrak-33x39x4-5cm-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-003', 'category' => 'hiasan-dinding', 'name' => 'Bingkai Arwana Silver 925',
            'variants' => [
                ['label' => '32 x 22 cm', 'price' => 2100000, 'po' => false],
                ['label' => '38 x 25 cm', 'price' => 3700000, 'po' => false],
                ['label' => '43 x 26 cm', 'price' => 5700000, 'po' => false],
                ['label' => '50 x 30 cm', 'price' => 7700000, 'po' => false],
            ],
            'material' => 'silver-925',
            'images' => [
                'img/VqbcmM/2023/11/28/9423bdf3-260f-4547-92a6-e0217a7007be.jpg',
                'img/VqbcmM/2023/11/28/6bc933dd-b820-40df-8be2-29b71f80863d.jpg',
                'img/VqbcmM/2023/11/28/4aa9bc4d-1d70-408b-ba84-276eb01fc699.jpg',
                'img/VqbcmM/2023/11/17/df8db5b9-e9b1-4a1e-bb74-b60f0331811a.png',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/bingkai-arwana-silver-925-frame-50x30cm-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'HD-004', 'category' => 'hiasan-dinding', 'name' => 'Bingkai Topeng Kayu',
            'variants' => [
                ['label' => '19 x 23 cm', 'price' => 350000, 'po' => true],
                ['label' => '25 x 28 cm', 'price' => 500000, 'po' => true],
            ],
            'images' => [
                'img/VqbcmM/2023/7/7/bd7cf56a-7d56-4513-8b73-8a956350748a.jpg',
                'img/VqbcmM/2023/7/7/fba71841-02a2-4c6c-8e75-4f6740abbd74.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/bingkai-topeng-kayu-25x28cm-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-005', 'category' => 'hiasan-dinding', 'name' => 'Hiasan Wayang Jejer Pandawa',
            'variants' => [
                ['label' => 'Tanpa gunungan', 'price' => 1120000, 'po' => false],
                ['label' => 'Plus gunungan', 'price' => 1395000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2019/8/8/44542407/44542407_8c46cf4b-3baa-43bc-96a8-3e9621ad6a30_452_452',
                'img/product-1/2020/8/12/44542407/44542407_cc756c40-d365-40c7-8341-94e69b8a3fbf_568_568',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/hiasan-wayang-jejer-pandawa-gunungan-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'HD-006', 'category' => 'hiasan-dinding', 'name' => 'Frame 3D Putra-Putri Bali Tembaga',
            'variants' => [
                ['label' => 'Model 1', 'price' => 550000, 'po' => false],
                ['label' => 'Model 2', 'price' => 550000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2020/7/29/44542407/44542407_39b6f191-9141-4707-8feb-fc5c1d8b5aa0_484_484',
                'img/VqbcmM/2023/11/8/24f7cf63-6cbd-4e7a-a0c9-58c540979ced.png',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-3d-putra-putri-bali-tembaga-2-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-007', 'category' => 'hiasan-dinding', 'name' => 'Frame Kaligrapi Allah',
            'price' => 700000, 'dimensions' => '35 x 25 cm', 'po' => false,
            'images' => [
                'img/product-1/2020/5/18/44542407/44542407_f3f54506-843b-4c3e-9594-73d2014eed46_950_950',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-kaligrapi-allah-35x25cm-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'HD-008', 'category' => 'hiasan-dinding', 'name' => 'Frame Kaligrapi Surat Yasin Plus Jam',
            'price' => 800000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2020/5/18/44542407/44542407_8b63c81e-f679-48d6-b7aa-651ab37e79fb_1280_1280',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-kaligrapi-surat-yasin-plus-jam-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'HD-009', 'category' => 'hiasan-dinding', 'name' => 'Garuda Pancasila 3D',
            'variants' => [
                ['label' => 'Kuningan 80 cm', 'price' => 17500000, 'po' => true],
                ['label' => 'Gold Plate 80 cm', 'price' => 35000000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/23/44542407/44542407_6d8b9eb9-3d8d-417f-81fc-c0f79a129ef7_699_699',
                'img/product-1/2020/1/23/44542407/44542407_686b3369-c229-4d8f-a39f-361606cd91ac_447_447',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/garuda-pancasila-3d-gold-plate-80cm-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-010', 'category' => 'hiasan-dinding', 'name' => 'Frame Tari Bali Filigri Silver',
            'price' => 550000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2020/1/14/44542407/44542407_76bd1f62-385b-4dca-bcb7-d69208343bc2_556_556',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-tari-bali-filigri-silver-khas-kerajinan-perak-kotagede-yogyarta',
        ],
        [
            'code' => 'HD-011', 'category' => 'hiasan-dinding', 'name' => 'Frame Pigura Becak Filigri Silver',
            'price' => 450000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2020/1/14/44542407/44542407_67a25d33-cbca-4ca4-93c3-320300d30f36_959_959',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-pigura-becak-filigri-silver-khas-kerajinan-kotagede-yogyarta',
        ],
        [
            'code' => 'HD-012', 'category' => 'hiasan-dinding', 'name' => 'Pigura Wayang Jejer Pandawa 5',
            'price' => 738000, 'dimensions' => '30 x 25 cm', 'po' => false,
            'images' => [
                'img/product-1/2020/1/13/44542407/44542407_3057b1f7-4a2e-4ebe-a61e-933289a53e4c_897_897',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/pigura-wayang-jejer-pandawa-5-30x25cm-khas-kerajinan-kotagede-yogya',
        ],
        [
            'code' => 'HD-013', 'category' => 'hiasan-dinding', 'name' => 'Frame Candi Borobudur Perak',
            'variants' => [
                ['label' => '30 x 20 cm', 'price' => 650000, 'po' => false],
                ['label' => '33 x 23,5 cm', 'price' => 800000, 'po' => true],
                ['label' => '40 x 30 cm', 'price' => 1050000, 'po' => false],
            ],
            'images' => [
                'img/VqbcmM/2023/11/16/b2e07a9b-d318-414b-93fd-ab1aedea5e18.jpg',
                'img/product-1/2019/8/13/44542407/44542407_a5b02434-16b6-41b3-aff3-32bf51fcda41_1280_1280',
                'img/VqbcmM/2023/11/16/b6c6bb74-f562-41a4-92ff-f85a4d0725f7.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-30x20cm-candi-borobudur-perak-khas-kotagede-silver-yogyakarta',
        ],
        [
            'code' => 'HD-014', 'category' => 'hiasan-dinding', 'name' => 'Frame Wayang Filigri Silver',
            'price' => 450000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/11/44542407/44542407_5ea9a66c-c934-4134-a3b8-2865540de688_512_512',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-wayang-filigri-silver-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-015', 'category' => 'hiasan-dinding', 'name' => 'Frame Rumah Adat Toraja',
            'price' => 700000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2019/12/11/44542407/44542407_9ae8df36-7e1e-4774-b1f4-70bd1ec0df97_381_381',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-rumah-adat-toraja-khas-kerajinan-perak-kotagede-silver-yogya',
        ],
        [
            'code' => 'HD-016', 'category' => 'hiasan-dinding', 'name' => 'Frame Bingkai Andong',
            'price' => 825000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/11/44542407/44542407_20d18259-2aa1-4f27-b945-a5cdaf1671c7_465_465',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-bingkai-andong-khas-kerajinan-perak-kotagede-silver-yogyakarta',
        ],
        [
            'code' => 'HD-017', 'category' => 'hiasan-dinding', 'name' => 'Frame Custom Wajah Logam 5R',
            'price' => 1620000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/VqbcmM/2023/10/19/08b4207e-398b-4c3c-842e-63b3d5bc27a4.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-custom-wajah-logam-5r-khas-kerajinan-perak-kotagede-yogya',
        ],
        [
            'code' => 'HD-018', 'category' => 'hiasan-dinding', 'name' => 'Hiasan Jam Wayang Rama Shinta',
            'price' => 1395000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/12/10/44542407/44542407_da0a3874-ea9b-4233-b4c1-53b3634e054a_792_792',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/hiasan-jam-wayang-rama-shinta-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-019', 'category' => 'hiasan-dinding', 'name' => 'Frame Gunungan Wayang Silver',
            'price' => 520000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2020/1/21/44542407/44542407_931f3cdc-2a8d-4c2b-a26f-d975884b78c7_1040_1040',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-gunungan-wayang-silver-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-020', 'category' => 'hiasan-dinding', 'name' => 'Frame Panji Jejer',
            'price' => 450000, 'dimensions' => '33 x 5 x 32 cm', 'po' => false,
            'images' => [
                'img/product-1/2019/11/17/44542407/44542407_0c79bbad-e3e6-4c3e-8f68-87f49b31dc68_468_468',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-panji-jejer-33x5x32cm-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-021', 'category' => 'hiasan-dinding', 'name' => 'Frame Kaligrapi Allah Muhammad',
            'price' => 600000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/11/11/44542407/44542407_a1c01919-dacf-4edf-ab69-fac0ab0ff871_632_632',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-kaligrapi-allah-muhammad-khas-kerajinan-perak-kotagede-yogya',
        ],
        [
            'code' => 'HD-022', 'category' => 'hiasan-dinding', 'name' => 'Bingkai Frame Wayang Silver',
            'price' => 520000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/11/11/44542407/44542407_57e4e6fc-eb89-40ff-8710-225959cef987_426_426',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/bingkai-frame-wayang-silver-khas-kerajinan-perak-kotagede-yogyakarta-1731216381647292362',
        ],
        [
            'code' => 'HD-023', 'category' => 'hiasan-dinding', 'name' => 'Frame Bingkai Masjid Istiqlal',
            'price' => 2200000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2019/11/10/44542407/44542407_55fc457e-b902-4355-a833-6a09b32d835f_1280_1280',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/frame-bingkai-masjid-istiqlal-khas-kotagede-silver-yogyakarta',
        ],
        [
            'code' => 'HD-024', 'category' => 'hiasan-dinding', 'name' => 'Bingkai Frame Keris Silver',
            'variants' => [
                ['label' => '20 cm', 'price' => 510000, 'po' => true],
                ['label' => '29 cm', 'price' => 875000, 'po' => true],
            ],
            'images' => [
                'img/VqbcmM/2023/11/7/9548c4c6-cdd6-4cd6-87d1-ad1fc3921e1b.png',
                'img/product-1/2019/10/21/44542407/44542407_79457ffe-12bc-4f82-8f12-29d46e13d459_384_384',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/bingkai-frame-keris-silver-29cm-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-025', 'category' => 'hiasan-dinding', 'name' => 'Bingkai Arwana Silver Strip Emas',
            'variants' => [
                ['label' => '31 cm', 'price' => 800000, 'po' => true],
                ['label' => '50 cm', 'price' => 1300000, 'po' => true],
            ],
            'featured' => true,
            'images' => [
                'img/product-1/2019/7/21/44542407/44542407_327c08be-1472-4094-9e5e-f0d0de42f597_684_684',
                'img/VqbcmM/2023/11/17/c13fbbc2-9b28-4025-9895-d6a36a49213d.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/bingkai-50cm-arwana-silver-strip-emas-khas-kotagede-silver-yogyakarta-1731009852840707974',
        ],
        [
            'code' => 'HD-026', 'category' => 'hiasan-dinding', 'name' => 'Bingkai Frame Kapal Layar Silver',
            'variants' => [
                ['label' => '29 x 25 cm', 'price' => 490000, 'po' => false],
                ['label' => '36 x 29 cm', 'price' => 650000, 'po' => false],
                ['label' => '37 x 32 cm', 'price' => 800000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2019/10/19/44542407/44542407_ae7de1fd-93c8-4405-bcde-bb3d054d85be_952_952',
                'img/VqbcmM/2023/11/15/545e3936-f8c8-4c86-b11e-0a6b45065db4.jpg',
                'img/VqbcmM/2023/11/15/c7ec1f16-2897-4b5d-bd2e-99624bc4e571.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/bingkai-frame-37-x-32-cm-kapal-layar-silver-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'HD-027', 'category' => 'hiasan-dinding', 'name' => 'Hiasan Wayang Jejer Punakawan',
            'price' => 1010000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/8/10/44542407/44542407_ac0fa92d-77de-4be3-b867-c1628d33126c_439_439',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/hiasan-wayang-jejer-punakawan-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-001', 'category' => 'hiasan-meja', 'name' => 'Pisau Pembuka Surat Wayang',
            'price' => 25000, 'dimensions' => '7 cm', 'po' => true,
            'images' => [
                'img/VqbcmM/2023/11/19/049233cc-5474-4934-aa20-aad396a79190.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/pisau-pembuka-surat-wayang-p7cm-khas-kerajinan-perak-kotagede-yogya',
        ],
        [
            'code' => 'HM-002', 'category' => 'hiasan-meja', 'name' => 'Pen Stand Jam Wayang',
            'price' => 575000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2020/1/20/44542407/44542407_87fcb9be-83df-4064-8e74-2747ed255c38_847_847',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/pen-stand-jam-wayang-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-003', 'category' => 'hiasan-meja', 'name' => 'Pajangan Stand Wayang Pandawa Lima',
            'price' => 1120000, 'dimensions' => null, 'po' => true,
            'featured' => true,
            'images' => [
                'img/product-1/2020/1/14/44542407/44542407_2ef08474-bd7d-4233-9af2-960a1ab8a264_500_500',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/pajangan-stand-wayang-pandawa-lima-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-004', 'category' => 'hiasan-meja', 'name' => 'Pajangan Wayang Pandawa Gunungan',
            'price' => 1120000, 'dimensions' => null, 'po' => true,
            'images' => [
                'img/product-1/2020/1/14/44542407/44542407_ea0c0690-5d34-46de-9087-5887dfb9539b_500_500',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/pajangan-wayang-pandawa-gunungan-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-005', 'category' => 'hiasan-meja', 'name' => 'Tempat Pulpen Wayang',
            'price' => 275000, 'dimensions' => null, 'po' => false,
            'featured' => true,
            'images' => [
                'img/product-1/2020/1/12/44542407/44542407_0f725083-5690-4453-b640-279e7fbf5abd_1040_1040',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/tempat-pulpen-wayang-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-006', 'category' => 'hiasan-meja', 'name' => 'Stand Anak Putra Bali',
            'variants' => [
                ['label' => 'Gold', 'price' => 400000, 'po' => false],
                ['label' => 'Silver', 'price' => 400000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2019/12/9/44542407/44542407_8bbc7527-c853-42b4-8ed1-2167ad097b00_475_475',
                'img/product-1/2019/12/9/44542407/44542407_b8747c64-c91f-4a2a-b4c1-3c9960f0c9a1_475_475',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/stand-anak-putra-bali-gold-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-007', 'category' => 'hiasan-meja', 'name' => 'Stand Anak Putri Bali',
            'variants' => [
                ['label' => 'Gold', 'price' => 400000, 'po' => false],
                ['label' => 'Silver', 'price' => 400000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2019/12/9/44542407/44542407_da5761e3-56e8-443d-9edb-1eb23dca962c_475_475',
                'img/product-1/2019/12/9/44542407/44542407_e684c5aa-7fb9-489d-aaac-4951ce2f711f_475_475',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/stand-anak-putri-bali-silver-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-008', 'category' => 'hiasan-meja', 'name' => 'Wayang Klitik',
            'price' => 350000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/11/17/44542407/44542407_8857d2db-babf-4f5f-9e1b-49ada21aef3a_475_475',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/wayang-klitik-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-009', 'category' => 'hiasan-meja', 'name' => 'Name Card Pen Holder Wayang',
            'price' => 450000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/8/7/44542407/44542407_ea9bc972-4b42-4b6b-85d8-4a59b0bfa1a3_381_381',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/name-card-pen-holder-wayang-khas-kotagede-yogyakarta',
        ],
        [
            'code' => 'HM-010', 'category' => 'hiasan-meja', 'name' => 'Pen Stand Wayang',
            'price' => 303000, 'dimensions' => null, 'po' => false,
            'images' => [
                'img/product-1/2019/8/7/44542407/44542407_a71cf3f4-e855-4768-a0cf-f945e4e84f42_406_406',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/pen-stand-wayang-khas-kerajinan-perak-kotagede-yogyakarta',
        ],
        [
            'code' => 'PL-001', 'category' => 'plakat', 'name' => 'Plakat Wayang Gunungan',
            'variants' => [
                ['label' => 'Kecil', 'price' => 466000, 'po' => false],
                ['label' => 'Besar', 'price' => 630000, 'po' => false],
            ],
            'images' => [
                'img/product-1/2020/1/11/44542407/44542407_1af57a06-0cf2-4abb-a8ab-29662ca47fc3_855_855',
                'img/product-1/2020/1/13/44542407/44542407_2cd59913-4160-47d3-90a9-815bac84dd32_485_485',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/plakat-wayang-gunungan-besar-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'PL-002', 'category' => 'plakat', 'name' => 'Plakat Piring Batik',
            'variants' => [
                ['label' => 'Aluminium', 'price' => 800000, 'po' => true],
                ['label' => 'Silver Plated', 'price' => 1650000, 'po' => true],
                ['label' => 'Tembaga', 'price' => 2250000, 'po' => true],
            ],
            'images' => [
                'img/product-1/2020/1/9/44542407/44542407_4bbff008-092b-4e02-ba00-a126c00e1b3c_1280_1280',
                'img/VqbcmM/2023/11/15/c46738b4-4efd-408e-8ff2-ec1e9ca63992.jpg',
                'img/product-1/2020/1/8/44542407/44542407_77e0c982-28f2-44b9-88e5-158675b55b4d_1280_1280',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/plakat-piring-batik-tembaga-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'PL-003', 'category' => 'plakat', 'name' => 'Plakat Candi Borobudur',
            'price' => 525000, 'dimensions' => '16 x 10 cm', 'po' => true,
            'images' => [
                'img/product-1/2019/12/12/44542407/44542407_5734b5de-eaf2-49ca-94ee-4adffd90502e_369_369',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/plakat-candi-borobudur-16x10cm-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'BP-001', 'category' => 'bros-pin', 'name' => 'Bros Kupu-kupu Silver Plated',
            'price' => 50000, 'dimensions' => null, 'po' => false,
            'material' => 'plated',
            'images' => [
                'img/product-1/2020/1/12/44542407/44542407_ef8d5f6b-e056-4a24-a80a-9e3874b402ea_481_481',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/bros-kupu-kupu-silver-plated-khas-kerajinan-kotagede-yogyakarta',
        ],
        [
            'code' => 'PH-001', 'category' => 'perhiasan', 'name' => 'Liontin Bunga Silver 925 LD01',
            'price' => 380000, 'dimensions' => null, 'po' => false,
            'material' => 'silver-925',
            'images' => [
                'img/VqbcmM/2020/11/29/2d87b010-fa32-4522-ae02-01cb42e30e38.jpg',
            ],
            'tokopedia' => 'https://www.tokopedia.com/kotagedesilver/liontin-bunga-silver-925-ld01-khas-kotagede-yogyakarta',
        ],
    ],
];
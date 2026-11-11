# Database

MySQL di produksi, SQLite untuk test. Skema ada di `database/migrations`; **jangan mengubah migrasi lama** (sudah dipakai
database lain). Perubahan skema = migrasi baru.

## Tabel
| Tabel | Isi | Kolom penting |
|---|---|---|
| `categories` | Kategori produk | `name_id`, `name_en`, `slug` (unik), `group` (kelompok menu: perhiasan/souvenir/tas), `image` (foto kotak beranda, opsional), `sort_order` |
| `products` | Produk | `category_id` (FK, tidak bisa dihapus bila masih dipakai), `code` (unik), `name`, `slug` (unik), `description_id/en`, `material`, `dimensions`, `weight`, `price` (kosong = "Hubungi kami"), `variants` (JSON), `images` (JSON, path di `storage/app/public`), `is_featured`, `is_active`, `is_preorder`, `preorder_note`, `sort_order`. Index `(is_active, category_id)` |
| `articles` | Artikel | `title_id/en`, `slug`, `body_id/en` (HTML dari editor), `cover`, `is_published`, `published_at` |
| `pages` | Halaman informasi tetap | `slug` (tentang-kami, cara-belanja, pembayaran, pengiriman, perizinan), `title_id/en`, `body_id/en` |
| `testimonials` | Testimoni | `name`, `city`, `body`, `is_published`, `sort_order` |
| `shipments` | Kiriman terakhir | `product_name`, `destination`, `courier`, `tracking_number` (hanya di admin), `shipped_on`, `is_public` |
| `faqs` | FAQ | `question_id/en`, `answer_id/en`, `sort_order` |
| `slides` | Teks hero beranda | `title_id/en`, `text_id/en`, `button_label_id/en`, `button_url`, `image`, `is_active`, `sort_order` |
| `settings` | Pengaturan situs | `key` (unik), `label`, `value`, `value_en` |
| `users`, `sessions`, `cache`, `jobs` | Bawaan Laravel | `users` hanya berisi admin |

## Format JSON
- `products.images`: `["produk/abc.jpg", "produk/def.jpg"]`. Foto pertama = foto utama.
- `products.variants`: `[{"label": "Ukuran 10 cm", "price": 500000, "is_preorder": false}, ...]`.

## Kunci `settings`
`whatsapp`, `phone`, `email`, `address`, `company`, `tagline`, `instagram`, `facebook`, `couriers`, `banks`.
Dibaca lewat `setting('key', $default)`. Seeder tidak menimpa nilai yang sudah diubah pemilik.

## Data awal (seeder)
`php artisan migrate --seed` menjalankan `CatalogSeeder` (pengaturan, halaman, FAQ, slide, kiriman) dan `TokopediaSeeder`
(7 kategori dan 83 produk). Aman dijalankan ulang. **Foto tidak ikut seeder.** Akun admin dibuat dengan
`php artisan make:filament-user`.

## Foto
Disimpan di `storage/app/public/produk` (dan `kategori`, `artikel` bila ada), diakses lewat symlink `public/storage`
(`php artisan storage:link`). Versi kecil: subfolder `_w480`, `_w900`, `_og`. Foto tidak masuk Git.

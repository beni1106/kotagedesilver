<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Support\CatalogCache;
use App\Support\ImageVariants;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasTranslations;

    /** Pilihan bahan: kunci => label (diterjemahkan lewat lang/en.json). */
    public const MATERIALS = [
        'silver-925' => 'Silver 925',
        'plated' => 'Berlapis perak (plated)',
        'brass' => 'Kuningan (brass)',
    ];

    protected $fillable = [
        'category_id', 'code', 'name', 'slug',
        'description_id', 'description_en',
        'material', 'dimensions', 'weight', 'price',
        'variants', 'images', 'is_featured', 'is_active', 'is_preorder', 'preorder_note', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'variants' => 'array',
            'price' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'is_preorder' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Slug dibuat sekali dari nama dan tidak berubah saat nama diedit,
        // supaya URL produk yang sudah terindeks Google tetap sama.
        static::saving(function (Product $product) {
            if (blank($product->slug)) {
                $base = Str::slug($product->name) ?: 'produk';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $product->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $product->slug = $slug;
            }
        });

        // Foto baru: buat versi kecilnya. Data yang dibaca beranda, menu, dan katalog di-cache, jadi dihapus di sini.
        static::saved(function (Product $product) {
            ImageVariants::generateMany((array) $product->images);
            CatalogCache::flush();
        });

        static::deleted(fn () => CatalogCache::flush());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Hanya kolom yang dipakai kartu produk (tanpa deskripsi panjang dan kolom lain). */
    public function scopeForCard(Builder $query): Builder
    {
        return $query->select(['id', 'category_id', 'code', 'name', 'slug', 'price', 'variants', 'images', 'is_preorder']);
    }

    /** Path foto tanpa entri kosong; urutannya sama dengan image_urls. */
    private function imagePaths(): array
    {
        return array_values(array_filter((array) $this->images, fn ($path) => filled($path)));
    }

    /** URL versi kecil foto ke-$index ('sm', 'md', 'og'); null bila produk tidak punya foto itu. */
    public function imageVariant(int $index, string $variant = 'sm'): ?string
    {
        return media_variant($this->imagePaths()[$index] ?? null, $variant);
    }

    public function imageSrcset(int $index = 0): ?string
    {
        return media_srcset($this->imagePaths()[$index] ?? null);
    }

    /** Semua URL foto, sesuai urutan yang diatur di admin. */
    protected function imageUrls(): Attribute
    {
        return Attribute::get(fn () => array_values(array_filter(
            array_map(fn ($path) => media_url($path), (array) $this->images)
        )));
    }

    protected function mainImage(): Attribute
    {
        return Attribute::get(fn () => $this->image_urls[0] ?? null);
    }

    protected function description(): Attribute
    {
        return Attribute::get(fn () => $this->tr('description'));
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Pilihan ukuran yang sudah dirapikan: [['label', 'price', 'price_label', 'is_preorder'], ...].
     * is_preorder sudah memperhitungkan PO tingkat produk (berlaku untuk semua ukuran).
     */
    protected function variantList(): Attribute
    {
        return Attribute::get(function () {
            return collect(array_values((array) $this->variants))
                ->filter(fn ($v) => filled($v['label'] ?? null))
                ->map(function ($v) {
                    $price = filled($v['price'] ?? null) ? (int) $v['price'] : null;

                    return [
                        'label' => (string) $v['label'],
                        'price' => $price ?: null,
                        'price_label' => $price ? self::formatRupiah($price) : null,
                        'is_preorder' => $this->is_preorder || (bool) ($v['is_preorder'] ?? false),
                    ];
                })
                ->values()
                ->all();
        });
    }

    /** Benar bila produk PO, atau salah satu ukurannya PO. */
    protected function isPreorderAny(): Attribute
    {
        return Attribute::get(fn () => $this->is_preorder
            || collect($this->variant_list)->contains('is_preorder', true));
    }

    /**
     * "Rp 1.250.000"; "Mulai dari Rp 500.000" bila ukuran-ukurannya beda harga;
     * null bila harga belum diisi (tampil sebagai "Hubungi kami").
     */
    protected function priceLabel(): Attribute
    {
        return Attribute::get(function () {
            $prices = collect($this->variant_list)->pluck('price')->filter()->values();

            if ($prices->isNotEmpty()) {
                $prefix = $prices->unique()->count() > 1 ? __('Mulai dari').' ' : '';

                return $prefix.self::formatRupiah($prices->min());
            }

            return $this->price ? self::formatRupiah($this->price) : null;
        });
    }

    /** Pesan awal WhatsApp; $variant diisi salah satu elemen variant_list. */
    public function whatsappMessage(?array $variant = null): string
    {
        $params = ['name' => $this->name, 'code' => $this->code, 'size' => $variant['label'] ?? ''];
        $preorder = $variant ? $variant['is_preorder'] : $this->is_preorder;

        if ($variant) {
            return $preorder
                ? __('Halo, saya ingin pre-order :name (kode produk :code), ukuran :size', $params)
                : __('Halo, saya tertarik dengan :name (kode produk :code), ukuran :size', $params);
        }

        return $preorder
            ? __('Halo, saya ingin pre-order :name (kode produk :code)', $params)
            : __('Halo, saya tertarik dengan :name (kode produk :code)', $params);
    }

    protected function materialLabel(): Attribute
    {
        return Attribute::get(fn () => $this->material
            ? __(self::MATERIALS[$this->material] ?? $this->material)
            : null);
    }
}
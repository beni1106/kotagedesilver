<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasSlug;
use App\Support\CatalogCache;
use App\Support\ImageVariants;

class Category extends Model
{
    use HasSlug, HasTranslations;

    /** Kelompok menu di header: kunci => label (diterjemahkan lewat lang/en.json). */
    public const GROUPS = [
        'perhiasan' => 'Perhiasan',
        'souvenir' => 'Souvenir & Dekorasi',
        'tas' => 'Tas & Peralatan',
    ];

    protected $fillable = ['name_id', 'name_en', 'slug', 'group', 'image', 'sort_order'];

    protected function slugSource(): string
    {
        return 'name_id';
    }

    protected function slugFallback(): string
    {
        return 'kategori';
    }

    protected static function booted(): void
    {
        static::saved(function (Category $category) {
            ImageVariants::generate($category->image);
            CatalogCache::flush();
        });

        static::deleted(fn () => CatalogCache::flush());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->tr('name'));
    }
}

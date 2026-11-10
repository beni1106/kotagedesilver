<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\CatalogCache;
use App\Support\ImageVariants;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasTranslations;

    /** Kelompok menu di header: kunci => label (diterjemahkan lewat lang/en.json). */
    public const GROUPS = [
        'perhiasan' => 'Perhiasan',
        'souvenir' => 'Souvenir & Dekorasi',
        'tas' => 'Tas & Peralatan',
    ];

    protected $fillable = ['name_id', 'name_en', 'slug', 'group', 'image', 'sort_order'];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (blank($category->slug)) {
                $base = Str::slug($category->name_id) ?: 'kategori';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $category->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $category->slug = $slug;
            }
        });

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

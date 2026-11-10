<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Slug unik yang dibuat SEKALI dari satu kolom dan tidak berubah saat kolom itu diedit,
 * supaya alamat halaman yang sudah terindeks Google tetap sama.
 *
 * Model wajib menyediakan slugSource() (nama kolom sumber) dan boleh mengganti slugFallback()
 * (dipakai bila sumbernya kosong atau hanya berisi simbol).
 */
trait HasSlug
{
    abstract protected function slugSource(): string;

    protected function slugFallback(): string
    {
        return 'item';
    }

    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $model->slug = static::uniqueSlug(
                    (string) $model->{$model->slugSource()},
                    $model->slugFallback(),
                    $model->getKey(),
                );
            }
        });
    }

    /** Slug dari $text; bila sudah dipakai ditambah -2, -3, dan seterusnya. */
    public static function uniqueSlug(string $text, string $fallback = 'item', mixed $ignoreId = null): string
    {
        $base = Str::slug($text) ?: $fallback;
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}

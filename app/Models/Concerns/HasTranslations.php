<?php

namespace App\Models\Concerns;

/**
 * Kolom berbahasa dibuat berpasangan: name_id / name_en, title_id / title_en, dst.
 * tr('name') mengembalikan versi bahasa aktif dan jatuh ke bahasa Indonesia
 * bila terjemahan Inggris belum diisi.
 */
trait HasTranslations
{
    public function tr(string $field): ?string
    {
        $value = $this->getAttribute($field.'_'.app()->getLocale());

        return filled($value) ? $value : $this->getAttribute($field.'_id');
    }
}

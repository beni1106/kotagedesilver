<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title_id', 'title_en', 'text_id', 'text_en',
        'button_label_id', 'button_label_en', 'button_url',
        'image', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn () => $this->tr('title'));
    }

    protected function text(): Attribute
    {
        return Attribute::get(fn () => $this->tr('text'));
    }

    protected function buttonLabel(): Attribute
    {
        return Attribute::get(fn () => $this->tr('button_label'));
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => media_url($this->image));
    }

    /**
     * Tautan tombol. Alamat penuh (https:, tel:, mailto:) dipakai apa adanya;
     * alamat internal seperti "/katalog" otomatis diberi awalan /en pada bahasa Inggris.
     */
    protected function buttonHref(): Attribute
    {
        return Attribute::get(function () {
            $url = trim((string) $this->button_url);

            if ($url === '') {
                return null;
            }

            if (preg_match('#^(https?:|tel:|mailto:)#i', $url)) {
                return $url;
            }

            $prefix = app()->getLocale() === 'en' ? '/en' : '';

            return url($prefix.'/'.ltrim($url, '/'));
        });
    }
}

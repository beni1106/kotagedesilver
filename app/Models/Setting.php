<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'label', 'value', 'value_en'];

    /**
     * Nilai pengaturan sesuai bahasa aktif (versi Inggris bila ada, jika tidak
     * versi Indonesia). Seluruh tabel di-cache sampai ada perubahan di admin.
     */
    public static function read(string $key, ?string $default = null): ?string
    {
        try {
            $all = Cache::rememberForever('site_settings', fn () => static::query()
                ->get(['key', 'value', 'value_en'])
                ->mapWithKeys(fn ($row) => [$row->key => ['value' => $row->value, 'value_en' => $row->value_en]])
                ->all());
        } catch (\Throwable) {
            // Tabel atau cache belum siap (sebelum migrate): pakai nilai bawaan.
            return $default;
        }

        $row = $all[$key] ?? null;

        if (! $row) {
            return $default;
        }

        $value = (app()->getLocale() === 'en' && filled($row['value_en'])) ? $row['value_en'] : $row['value'];

        return filled($value) ? $value : $default;
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
        static::deleted(fn () => Cache::forget('site_settings'));
    }
}

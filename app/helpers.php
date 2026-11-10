<?php

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    /** Pengaturan situs yang diubah pemilik lewat dashboard (kontak, rekening, dll). */
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::read($key, $default);
    }
}

if (! function_exists('lr')) {
    /** Buat URL rute sesuai bahasa aktif: lr('product.show', ['product' => $p]). */
    function lr(string $name, array $parameters = [], bool $absolute = true): string
    {
        $prefix = app()->getLocale() === 'en' ? 'en.' : '';

        return route($prefix . $name, $parameters, $absolute);
    }
}

if (! function_exists('lang_url')) {
    /** URL halaman yang sedang dibuka, dalam bahasa lain. Null jika tidak ada padanannya. */
    function lang_url(string $locale): ?string
    {
        $route = request()->route();

        if (! $route || ! $route->getName()) {
            return null;
        }

        $name = Str::after($route->getName(), 'en.');
        $target = ($locale === 'en' ? 'en.' : '') . $name;

        if (! Route::has($target)) {
            return null;
        }

        $parameters = Arr::only($route->parameters(), $route->parameterNames());
        $query = request()->getQueryString();

        return route($target, $parameters) . ($query ? '?' . $query : '');
    }
}

if (! function_exists('media_url')) {
    /**
     * Alamat gambar yang SELALU absolut: path di storage publik, alamat lengkap, atau path absolut di situs.
     * Harus absolut karena dipakai di og:image dan JSON-LD (WhatsApp, Facebook, dan Google tidak
     * menerima alamat relatif). Host mengikuti request, bukan APP_URL, supaya tidak salah saat
     * dibuka lewat localhost/127.0.0.1.
     */
    function media_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, '/')) {
            return url($path);
        }

        // Disk publik dipaksa "/storage" (relatif) di AppServiceProvider agar pratinjau admin tidak macet;
        // url() menjadikannya absolut, dan membiarkan alamat lengkap (CDN/S3) apa adanya.
        return url(Storage::disk('public')->url($path));
    }
}

if (! function_exists('wa_link')) {
    /** Tautan WhatsApp dengan pesan awal yang sudah terisi. */
    function wa_link(string $message = ''): string
    {
        $number = preg_replace('/\D+/', '', (string) setting('whatsapp', config('site.whatsapp')));

        return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
    }
}

if (! function_exists('page_title')) {
    function page_title(?string $title = null): string
    {
        $site = 'Kotagede Silver';

        return $title ? $title . ' | ' . $site : $site . ' | ' . __('Manufaktur dan Ritel Kerajinan Perak Kotagede - Yogyakarta');
    }
}

if (! function_exists('safe_html')) {
    /** HTML dari editor admin, disaring dengan daftar putih sebelum ditampilkan (lihat App\Support\HtmlSanitizer). */
    function safe_html(?string $html): string
    {
        return \App\Support\HtmlSanitizer::clean($html);
    }
}

if (! function_exists('media_variant')) {
    /** URL foto versi kecil ('sm' 480 px, 'md' 900 px, 'og' 1200 px JPEG); foto asli bila versinya belum dibuat. */
    function media_variant(?string $path, string $variant = 'sm'): ?string
    {
        return \App\Support\ImageVariants::url($path, $variant);
    }
}

if (! function_exists('media_srcset')) {
    /** Atribut srcset untuk foto (480 px dan 900 px); null bila versinya belum lengkap. */
    function media_srcset(?string $path): ?string
    {
        return \App\Support\ImageVariants::srcset($path);
    }
}

if (! function_exists('bank_names')) {
    /**
     * Nama bank dari pengaturan "Rekening bank" di admin (satu bank per baris, kolom pertama sebelum "|").
     * Bila kosong, memakai config('site.banks').
     *
     * @return list<string>
     */
    function bank_names(): array
    {
        $names = collect(preg_split('/\R/', (string) setting('banks', '')))
            ->map(fn ($line) => trim(explode('|', $line)[0]))
            ->filter()
            ->values()
            ->all();

        return $names ?: config('site.banks');
    }
}

if (! function_exists('bank_names_text')) {
    /** "BCA, BRI, atau Mandiri" (id) / "BCA, BRI, or Mandiri" (en); dua bank: "BCA atau BRI". */
    function bank_names_text(): string
    {
        $names = bank_names();
        $last = array_pop($names);

        if ($names === []) {
            return (string) $last;
        }

        $joiner = count($names) > 1 ? ', ' : ' ';

        return implode(', ', $names).$joiner.__('atau').' '.$last;
    }
}

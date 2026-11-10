<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Versi foto yang lebih kecil dari foto asli (1600 px, ±230 KB) untuk kartu katalog, galeri, dan pratinjau berbagi.
 *
 *   sm : lebar 480 px, WebP    -> kartu produk, kotak kategori, thumbnail
 *   md : lebar 900 px, WebP    -> foto utama produk, sampul artikel
 *   og : lebar 1200 px, JPEG   -> og:image (WhatsApp dan Facebook lebih andal dengan JPEG di bawah ±300 KB)
 *
 * Versi disimpan di samping foto asli, mis. produk/abc.jpg -> produk/_w480/abc.webp, sehingga ikut terlayani
 * lewat symlink /storage yang sama. Foto asli tidak pernah diubah. Bila versi belum ada (foto lama yang belum
 * diproses), tampilan memakai foto asli, jadi tidak ada foto yang hilang.
 */
final class ImageVariants
{
    public const VARIANTS = [
        'sm' => ['dir' => '_w480', 'width' => 480, 'format' => 'webp', 'quality' => 80],
        'md' => ['dir' => '_w900', 'width' => 900, 'format' => 'webp', 'quality' => 80],
        'og' => ['dir' => '_og', 'width' => 1200, 'format' => 'jpg', 'quality' => 82],
    ];

    /** Batas piksel yang diproses GD agar tidak kehabisan memori di hosting bersama (±25 megapiksel). */
    private const MAX_PIXELS = 25_000_000;

    /** Path relatif di disk publik, mis. "produk/abc.jpg". Menolak URL, path absolut, dan "..". */
    public static function isLocalPath(?string $path): bool
    {
        if ($path === null || $path === '' || str_contains($path, '://') || str_starts_with($path, '/')) {
            return false;
        }

        return ! in_array('..', explode('/', str_replace('\\', '/', $path)), true);
    }

    public static function variantPath(string $path, string $variant): string
    {
        $config = self::VARIANTS[$variant];
        $dir = pathinfo($path, PATHINFO_DIRNAME);
        $name = pathinfo($path, PATHINFO_FILENAME);

        return ($dir === '.' ? '' : $dir.'/').$config['dir'].'/'.$name.'.'.$config['format'];
    }

    /**
     * Inti pengolahan gambar (murni GD, tanpa Laravel): kecilkan ke lebar maksimum $width, tanpa memperbesar,
     * lalu kembalikan isi file ber-format $format ('webp' atau 'jpg'). Null bila bukan gambar atau terlalu besar.
     */
    public static function render(string $binary, int $width, string $format, int $quality): ?string
    {
        if (! self::looksLikeImage($binary)) {
            return null;
        }

        $info = @getimagesizefromstring($binary);

        if ($info === false || $info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > self::MAX_PIXELS) {
            return null;
        }

        $image = @imagecreatefromstring($binary);

        if ($image === false) {
            return null;
        }

        imagepalettetotruecolor($image);

        if ($info[2] === IMAGETYPE_JPEG) {
            $image = self::applyExifOrientation($image, $binary);
        }

        if (imagesx($image) > $width) {
            $scaled = imagescale($image, $width, -1, IMG_BICUBIC);
            if ($scaled !== false) {
                $image = $scaled;
            }
        }

        if ($format === 'jpg') {
            // JPEG tidak punya transparansi: ratakan di atas latar putih.
            $flat = imagecreatetruecolor(imagesx($image), imagesy($image));
            imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
            imagecopy($flat, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
            $image = $flat;
        } else {
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        ob_start();
        $ok = $format === 'jpg' ? imagejpeg($image, null, $quality) : imagewebp($image, null, $quality);
        $out = ob_get_clean();

        return ($ok && is_string($out) && $out !== '') ? $out : null;
    }

    /** Tanda pengenal awal berkas JPEG, PNG, WebP, atau GIF. SVG, teks, dan berkas lain ditolak lebih awal. */
    private static function looksLikeImage(string $binary): bool
    {
        return str_starts_with($binary, "\xFF\xD8\xFF")
            || str_starts_with($binary, "\x89PNG")
            || str_starts_with($binary, 'GIF8')
            || (strlen($binary) > 12 && str_starts_with($binary, 'RIFF') && substr($binary, 8, 4) === 'WEBP');
    }

    /** Putar gambar sesuai tag orientasi EXIF (foto dari kamera HP), bila ekstensi exif tersedia. */
    private static function applyExifOrientation(\GdImage $image, string $binary): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $binary);
        rewind($stream);
        $exif = @exif_read_data($stream);
        fclose($stream);

        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);

        return $rotated !== false ? $rotated : $image;
    }

    /** Buat semua versi untuk satu foto. Mengembalikan jumlah file baru. Tidak pernah melempar error. */
    public static function generate(?string $path, bool $force = false): int
    {
        if (! self::isLocalPath($path)) {
            return 0;
        }

        try {
            $disk = Storage::disk('public');

            if (! $disk->exists($path)) {
                return 0;
            }

            $binary = null;
            $made = 0;

            foreach (self::VARIANTS as $name => $config) {
                $target = self::variantPath($path, $name);

                if (! $force && $disk->exists($target)) {
                    continue;
                }

                $binary ??= $disk->get($path);
                $out = self::render($binary, $config['width'], $config['format'], $config['quality']);

                if ($out === null) {
                    continue;
                }

                $disk->put($target, $out, 'public');
                $made++;
            }

            return $made;
        } catch (Throwable $e) {
            // Pembuatan versi kecil tidak boleh menggagalkan penyimpanan di admin.
            report($e);

            return 0;
        }
    }

    /** @param  iterable<string|null>  $paths */
    public static function generateMany(iterable $paths, bool $force = false): int
    {
        $made = 0;

        foreach ($paths as $path) {
            $made += self::generate(is_string($path) ? $path : null, $force);
        }

        return $made;
    }

    /** URL versi $variant bila sudah ada; jika belum, URL foto asli. Null bila $path kosong. */
    public static function url(?string $path, string $variant): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (self::isLocalPath($path)) {
            $target = self::variantPath($path, $variant);

            if (Storage::disk('public')->exists($target)) {
                return media_url($target);
            }
        }

        return media_url($path);
    }

    /** Nilai atribut srcset ("url 480w, url 900w"); null bila versinya belum lengkap (pakai src saja). */
    public static function srcset(?string $path, array $variants = ['sm', 'md']): ?string
    {
        if (! self::isLocalPath($path)) {
            return null;
        }

        $parts = [];

        foreach ($variants as $variant) {
            if (Storage::disk('public')->exists(self::variantPath($path, $variant))) {
                $parts[] = media_url(self::variantPath($path, $variant)).' '.self::VARIANTS[$variant]['width'].'w';
            }
        }

        return count($parts) > 1 ? implode(', ', $parts) : null;
    }
}

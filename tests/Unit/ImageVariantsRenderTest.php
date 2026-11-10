<?php

namespace Tests\Unit;

use App\Support\ImageVariants;
use PHPUnit\Framework\TestCase;

class ImageVariantsRenderTest extends TestCase
{
    private function jpeg(int $w, int $h): string
    {
        $image = imagecreatetruecolor($w, $h);
        imagefill($image, 0, 0, imagecolorallocate($image, 200, 120, 40));
        ob_start();
        imagejpeg($image, null, 90);

        return (string) ob_get_clean();
    }

    private function pngWithAlpha(int $w, int $h): string
    {
        $image = imagecreatetruecolor($w, $h);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 10, 20, 30, 127));
        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    public function test_large_photo_is_scaled_down_to_webp_keeping_aspect_ratio(): void
    {
        $out = ImageVariants::render($this->jpeg(1600, 1200), 480, 'webp', 80);

        $info = getimagesizefromstring($out);
        $this->assertSame(480, $info[0]);
        $this->assertSame(360, $info[1]);
        $this->assertSame('image/webp', $info['mime']);
    }

    public function test_small_photo_is_not_enlarged(): void
    {
        $out = ImageVariants::render($this->jpeg(300, 200), 900, 'webp', 80);

        $info = getimagesizefromstring($out);
        $this->assertSame(300, $info[0]);
        $this->assertSame(200, $info[1]);
    }

    public function test_og_variant_is_a_jpeg(): void
    {
        $out = ImageVariants::render($this->pngWithAlpha(1600, 1600), 1200, 'jpg', 82);

        $info = getimagesizefromstring($out);
        $this->assertSame('image/jpeg', $info['mime']);
        $this->assertSame(1200, $info[0]);
    }

    public function test_png_transparency_is_kept_in_webp(): void
    {
        $out = ImageVariants::render($this->pngWithAlpha(100, 100), 480, 'webp', 80);

        $image = imagecreatefromstring($out);
        $alpha = (imagecolorat($image, 50, 50) >> 24) & 0x7F;
        $this->assertGreaterThan(100, $alpha, 'piksel transparan harus tetap transparan');
    }

    public function test_file_that_is_not_an_image_returns_null(): void
    {
        $this->assertNull(ImageVariants::render('ini bukan gambar', 480, 'webp', 80));
        $this->assertNull(ImageVariants::render('<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>', 480, 'webp', 80));
        $this->assertNull(ImageVariants::render('', 480, 'webp', 80));
    }

    public function test_variant_paths(): void
    {
        $this->assertSame('produk/_w480/abc.webp', ImageVariants::variantPath('produk/abc.jpg', 'sm'));
        $this->assertSame('produk/_w900/abc.webp', ImageVariants::variantPath('produk/abc.png', 'md'));
        $this->assertSame('produk/_og/abc.jpg', ImageVariants::variantPath('produk/abc.webp', 'og'));
        $this->assertSame('_w480/abc.webp', ImageVariants::variantPath('abc.jpg', 'sm'));
    }

    public function test_only_relative_paths_are_local(): void
    {
        $this->assertTrue(ImageVariants::isLocalPath('produk/abc.jpg'));
        $this->assertFalse(ImageVariants::isLocalPath(null));
        $this->assertFalse(ImageVariants::isLocalPath(''));
        $this->assertFalse(ImageVariants::isLocalPath('https://cdn.contoh.com/a.jpg'));
        $this->assertFalse(ImageVariants::isLocalPath('/storage/produk/a.jpg'));
        $this->assertFalse(ImageVariants::isLocalPath('produk/../../.env'));
    }
}

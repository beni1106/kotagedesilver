<?php

namespace Tests\Unit;

use App\Support\PageStory;
use PHPUnit\Framework\TestCase;

class PageStoryTest extends TestCase
{
    public function test_splits_intro_steps_and_outro(): void
    {
        $story = PageStory::parse('<p>Pembuka.</p><ol><li><strong>Pilih</strong> produk.</li><li><strong>Bayar</strong> lewat transfer.</li></ol><p>Penutup.</p>');

        $this->assertSame('<p>Pembuka.</p>', $story['intro']);
        $this->assertSame(['<strong>Pilih</strong> produk.', '<strong>Bayar</strong> lewat transfer.'], $story['steps']);
        $this->assertSame('<p>Penutup.</p>', $story['outro']);
    }

    public function test_returns_null_without_a_numbered_list_or_with_one_step(): void
    {
        $this->assertNull(PageStory::parse('<p>Hanya teks.</p>'));
        $this->assertNull(PageStory::parse(''));
        $this->assertNull(PageStory::parse('<ol><li>Satu saja</li></ol>'));
    }

    public function test_keeps_utf8_text(): void
    {
        $story = PageStory::parse('<ol><li>Kirim «pesanan» Anda.</li><li>Terima paket ✓</li></ol>');

        $this->assertSame('Kirim «pesanan» Anda.', $story['steps'][0]);
        $this->assertSame('Terima paket ✓', $story['steps'][1]);
    }
}

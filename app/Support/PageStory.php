<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Memecah isi halaman statis (HTML dari editor admin) menjadi bab cerita:
 * pembuka (sebelum daftar bernomor), langkah (tiap <li> dari <ol> pertama), dan penutup (sesudahnya).
 * Dipakai halaman "Cara Belanja" agar tetap bisa diedit di dashboard tetapi tampil sebagai cerita.
 * Masukan harus sudah disaring (safe_html); keluaran disaring lagi saat ditampilkan.
 */
class PageStory
{
    /** @return array{intro: string, steps: list<string>, outro: string}|null null bila isinya bukan daftar bernomor */
    public static function parse(?string $html): ?array
    {
        $html = trim((string) $html);
        if ($html === '' || stripos($html, '<ol') === false) {
            return null;
        }

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div id="story-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('story-root');
        if (! $root) {
            return null;
        }

        $intro = '';
        $outro = '';
        $steps = [];
        $seenList = false;

        foreach (iterator_to_array($root->childNodes) as $node) {
            if (! $seenList && $node instanceof DOMElement && strtolower($node->tagName) === 'ol') {
                $seenList = true;
                foreach ($node->childNodes as $li) {
                    if ($li instanceof DOMElement && strtolower($li->tagName) === 'li') {
                        $steps[] = trim(self::inner($dom, $li));
                    }
                }

                continue;
            }

            if ($seenList) {
                $outro .= $dom->saveHTML($node);
            } else {
                $intro .= $dom->saveHTML($node);
            }
        }

        $steps = array_values(array_filter($steps, fn ($step) => $step !== ''));
        if (count($steps) < 2) {
            return null;
        }

        return ['intro' => trim($intro), 'steps' => $steps, 'outro' => trim($outro)];
    }

    private static function inner(DOMDocument $dom, DOMNode $node): string
    {
        $out = '';
        foreach ($node->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return $out;
    }
}

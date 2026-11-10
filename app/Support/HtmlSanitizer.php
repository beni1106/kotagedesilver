<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/**
 * Penyaring HTML berbasis daftar putih (allowlist) untuk isi Artikel dan Halaman Informasi.
 *
 * Isi dari editor admin disimpan apa adanya dan disaring SAAT DITAMPILKAN, jadi data lama tetap
 * utuh dan aturan bisa diperketat kapan saja. Hanya tag dan atribut yang tercantum di bawah yang lolos:
 *  - tag berbahaya (script, style, iframe, form, svg, ...) dibuang beserta isinya;
 *  - tag lain yang tidak dikenal dibuang, tetapi teks di dalamnya dipertahankan;
 *  - atribut selain daftar putih (onclick, onerror, class, ...) dibuang;
 *  - alamat (href/src) hanya boleh http, https, mailto, tel, atau alamat relatif;
 *  - style hanya boleh text-align.
 */
final class HtmlSanitizer
{
    /** tag => atribut yang boleh */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'hr' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'del' => [],
        'mark' => [], 'sub' => [], 'sup' => [], 'small' => [], 'code' => [], 'pre' => [],
        'blockquote' => [],
        'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
        'ul' => [], 'ol' => ['start'], 'li' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'figure' => [], 'figcaption' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tfoot' => [], 'tr' => [],
        'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
    ];

    /** Tag yang dibuang beserta seluruh isinya. */
    private const DROP = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form',
        'input', 'button', 'select', 'textarea', 'option', 'svg', 'math', 'link', 'meta', 'base',
        'noscript', 'template', 'title', 'head', 'audio', 'video', 'source', 'canvas', 'dialog',
    ];

    /** Tag yang boleh memakai style="text-align: ...". */
    private const ALIGNABLE = ['p', 'h2', 'h3', 'h4', 'h5', 'h6', 'li', 'td', 'th', 'blockquote'];

    private const ALIGN_VALUES = ['left', 'right', 'center', 'justify', 'start', 'end'];

    private const URL_SCHEMES = ['http', 'https', 'mailto', 'tel'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->loadHTML(
            '<?xml encoding="UTF-8"?><html><body><div>'.$html.'</div></body></html>',
            LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR,
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementsByTagName('div')->item(0);

        if (! $root) {
            return '';
        }

        self::cleanChildren($doc, $root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    private static function cleanChildren(DOMDocument $doc, DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof DOMText) {
                continue;
            }

            if (! $node instanceof DOMElement) {
                // komentar, instruksi pemrosesan, CDATA
                $parent->removeChild($node);

                continue;
            }

            $tag = strtolower($node->localName ?? $node->nodeName);

            if (in_array($tag, self::DROP, true)) {
                $parent->removeChild($node);

                continue;
            }

            if ($tag === 'h1') {
                // Halaman sudah punya satu <h1> (judul); isi artikel dimulai dari <h2>.
                $node = self::rename($doc, $node, 'h2');
                $tag = 'h2';
            }

            if (! array_key_exists($tag, self::ALLOWED)) {
                // Tag tidak dikenal: buang pembungkusnya, pertahankan isinya (yang juga disaring).
                self::cleanChildren($doc, $node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            self::cleanAttributes($node, $tag);
            self::cleanChildren($doc, $node);
        }
    }

    private static function rename(DOMDocument $doc, DOMElement $node, string $name): DOMElement
    {
        $new = $doc->createElement($name);

        while ($node->firstChild) {
            $new->appendChild($node->firstChild);
        }

        $node->parentNode->replaceChild($new, $node);

        return $new;
    }

    private static function cleanAttributes(DOMElement $node, string $tag): void
    {
        $allowed = self::ALLOWED[$tag];
        $names = [];

        foreach ($node->attributes as $attribute) {
            $names[] = $attribute->nodeName;
        }

        foreach ($names as $name) {
            $lower = strtolower($name);
            $value = $node->getAttribute($name);

            if ($lower === 'style' && in_array($tag, self::ALIGNABLE, true)) {
                $align = self::textAlign($value);
                $node->removeAttribute($name);
                if ($align !== null) {
                    $node->setAttribute('style', 'text-align: '.$align);
                }

                continue;
            }

            if (! in_array($lower, $allowed, true)) {
                $node->removeAttribute($name);

                continue;
            }

            switch ($lower) {
                case 'href':
                case 'src':
                    if (! self::safeUrl($value)) {
                        $node->removeAttribute($name);
                    }
                    break;
                case 'target':
                    if ($value !== '_blank') {
                        $node->removeAttribute($name);
                    }
                    break;
                case 'width':
                case 'height':
                case 'colspan':
                case 'rowspan':
                case 'start':
                    if (! ctype_digit($value) || (int) $value > 5000) {
                        $node->removeAttribute($name);
                    }
                    break;
                case 'rel':
                    // diatur ulang di bawah
                    $node->removeAttribute($name);
                    break;
            }
        }

        if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
            $node->setAttribute('rel', 'noopener noreferrer');
        }

        if ($tag === 'img') {
            if (! $node->hasAttribute('src')) {
                $node->parentNode?->removeChild($node);

                return;
            }
            $node->setAttribute('loading', 'lazy');
        }
    }

    /** Alamat aman: http(s), mailto, tel, atau relatif. Menolak javascript:, data:, vbscript:, dan sejenisnya. */
    private static function safeUrl(string $url): bool
    {
        // Browser mengabaikan spasi, tab, dan baris baru di dalam alamat ("java\tscript:").
        $compact = preg_replace('/[\x00-\x20\x7f]+/u', '', $url);

        if ($compact === null || $compact === '') {
            return false;
        }

        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $compact, $m)) {
            return in_array(strtolower($m[1]), self::URL_SCHEMES, true);
        }

        // Alamat tanpa skema: relatif (/path, path, #bagian, ?query). Tolak "//host" dan "\\host".
        return ! preg_match('#^[/\\\\]{2}#', $compact);
    }

    private static function textAlign(string $style): ?string
    {
        foreach (explode(';', $style) as $declaration) {
            [$property, $value] = array_pad(explode(':', $declaration, 2), 2, '');

            if (strtolower(trim($property)) === 'text-align') {
                $value = strtolower(trim($value));

                return in_array($value, self::ALIGN_VALUES, true) ? $value : null;
            }
        }

        return null;
    }
}

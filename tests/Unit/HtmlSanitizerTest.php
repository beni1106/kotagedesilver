<?php

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_script_and_its_content_are_removed(): void
    {
        $out = HtmlSanitizer::clean('<p>Halo</p><script>alert(1)</script>');

        $this->assertSame('<p>Halo</p>', $out);
    }

    public function test_dangerous_container_tags_are_removed_with_content(): void
    {
        foreach (['iframe', 'style', 'form', 'object', 'embed', 'svg', 'textarea', 'noscript', 'template'] as $tag) {
            $out = HtmlSanitizer::clean("<p>aman</p><{$tag}>RAHASIA-{$tag}</{$tag}>");

            $this->assertSame('<p>aman</p>', $out, "tag <{$tag}> harus dibuang beserta isinya");
        }
    }

    public function test_event_handler_attributes_are_stripped(): void
    {
        $out = HtmlSanitizer::clean('<p onclick="x()" onmouseover="y()">Teks</p><img src="/a.jpg" onerror="alert(1)" alt="foto">');

        $this->assertStringNotContainsString('onclick', $out);
        $this->assertStringNotContainsString('onmouseover', $out);
        $this->assertStringNotContainsString('onerror', $out);
        $this->assertStringContainsString('<img src="/a.jpg" alt="foto" loading="lazy">', $out);
    }

    public function test_javascript_and_data_urls_are_removed_from_links(): void
    {
        $payloads = [
            'javascript:alert(1)',
            'JaVaScRiPt:alert(1)',
            "java\tscript:alert(1)",
            "java\nscript:alert(1)",
            ' javascript:alert(1)',
            '&#106;avascript:alert(1)',
            'data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==',
            'vbscript:msgbox(1)',
        ];

        foreach ($payloads as $payload) {
            $out = HtmlSanitizer::clean('<a href="'.$payload.'">klik</a>');

            $this->assertStringNotContainsString('href', $out, 'href harus dibuang: '.addcslashes($payload, "\t\n"));
            $this->assertStringContainsString('klik', $out);
        }
    }

    public function test_safe_links_are_kept(): void
    {
        $out = HtmlSanitizer::clean(
            '<a href="https://contoh.com/a?b=1">a</a><a href="/produk/x">b</a><a href="mailto:a@b.co">c</a><a href="tel:+6285">d</a><a href="#bawah">e</a>'
        );

        $this->assertStringContainsString('href="https://contoh.com/a?b=1"', $out);
        $this->assertStringContainsString('href="/produk/x"', $out);
        $this->assertStringContainsString('href="mailto:a@b.co"', $out);
        $this->assertStringContainsString('href="tel:+6285"', $out);
        $this->assertStringContainsString('href="#bawah"', $out);
    }

    public function test_protocol_relative_links_are_removed(): void
    {
        $out = HtmlSanitizer::clean('<a href="//jahat.example/x">x</a>');

        $this->assertStringNotContainsString('href', $out);
    }

    public function test_target_blank_gets_noopener(): void
    {
        $out = HtmlSanitizer::clean('<a href="https://contoh.com" target="_blank" rel="opener">x</a>');

        $this->assertStringContainsString('target="_blank"', $out);
        $this->assertStringContainsString('rel="noopener noreferrer"', $out);
        $this->assertStringNotContainsString('rel="opener"', $out);
    }

    public function test_unknown_tags_are_unwrapped_but_text_is_kept(): void
    {
        $out = HtmlSanitizer::clean('<div class="x"><span style="position:fixed">isi <strong>penting</strong></span></div>');

        $this->assertSame('isi <strong>penting</strong>', $out);
    }

    public function test_style_only_allows_text_align(): void
    {
        $out = HtmlSanitizer::clean('<p style="text-align: center; position: fixed; background: url(javascript:x)">a</p>');

        $this->assertSame('<p style="text-align: center">a</p>', $out);

        $bad = HtmlSanitizer::clean('<p style="color:red; position:fixed">a</p>');

        $this->assertSame('<p>a</p>', $bad);
    }

    public function test_h1_becomes_h2(): void
    {
        $this->assertSame('<h2>Judul</h2>', HtmlSanitizer::clean('<h1>Judul</h1>'));
    }

    public function test_comments_and_cdata_are_removed(): void
    {
        $out = HtmlSanitizer::clean('<p>a</p><!-- <script>x</script> --><p>b</p>');

        $this->assertSame('<p>a</p><p>b</p>', $out);
    }

    public function test_img_without_safe_src_is_removed(): void
    {
        $this->assertSame('', HtmlSanitizer::clean('<img src="javascript:alert(1)">'));
        $this->assertSame('', HtmlSanitizer::clean('<img src="data:image/svg+xml;base64,AAAA">'));
    }

    public function test_tables_lists_and_formatting_from_the_editor_survive(): void
    {
        $html = '<h2>Judul</h2><p>Teks <strong>tebal</strong> dan <em>miring</em></p>'
            .'<ul><li>satu</li><li>dua</li></ul><ol start="3"><li>tiga</li></ol>'
            .'<table><thead><tr><th colspan="2">Bank</th></tr></thead><tbody><tr><td>BCA</td><td>123</td></tr></tbody></table>';

        $out = HtmlSanitizer::clean($html);

        $this->assertStringContainsString('<h2>Judul</h2>', $out);
        $this->assertStringContainsString('<strong>tebal</strong>', $out);
        $this->assertStringContainsString('<ul><li>satu</li><li>dua</li></ul>', $out);
        $this->assertStringContainsString('<ol start="3"><li>tiga</li></ol>', $out);
        $this->assertStringContainsString('<th colspan="2">Bank</th>', $out);
        $this->assertStringContainsString('<td>BCA</td>', $out);
    }

    public function test_utf8_text_is_preserved(): void
    {
        $this->assertSame('<p>Perak Kotagede — “925” é 銀</p>', HtmlSanitizer::clean('<p>Perak Kotagede — “925” é 銀</p>'));
    }

    public function test_plain_text_and_empty_input(): void
    {
        $this->assertSame('', HtmlSanitizer::clean(null));
        $this->assertSame('', HtmlSanitizer::clean('   '));
        $this->assertSame('Teks &lt;biasa&gt; &amp; polos', HtmlSanitizer::clean('Teks &lt;biasa&gt; &amp; polos'));
    }

    public function test_malformed_html_cannot_break_out(): void
    {
        $out = HtmlSanitizer::clean('<p>a<img src=x onerror=alert(1)//><b><script>alert(2)</script>');

        $this->assertStringNotContainsString('<script', $out);
        $this->assertStringNotContainsString('onerror', $out);
    }
}

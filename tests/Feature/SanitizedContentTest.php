<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SanitizedContentTest extends TestCase
{
    use RefreshDatabase;

    private const MALICIOUS = '<p>Isi aman</p><script>alert("xss")</script>'
        .'<img src="/x.jpg" onerror="alert(1)" alt="foto">'
        .'<a href="javascript:alert(1)">klik</a>'
        .'<iframe src="https://jahat.example"></iframe>';

    public function test_article_body_is_sanitized_when_rendered(): void
    {
        $article = Article::create([
            'title_id' => 'Artikel Uji',
            'body_id' => self::MALICIOUS,
            'is_published' => true,
        ]);

        $response = $this->get('/artikel/'.$article->slug);

        $response->assertOk()
            ->assertSee('Isi aman')
            ->assertDontSee('alert("xss")', false)
            ->assertDontSee('onerror=', false)
            ->assertDontSee('javascript:alert', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_page_body_is_sanitized_when_rendered(): void
    {
        Page::create([
            'slug' => 'tentang-kami',
            'title_id' => 'Tentang Kami',
            'body_id' => self::MALICIOUS,
        ]);

        $response = $this->get('/tentang-kami');

        $response->assertOk()
            ->assertSee('Isi aman')
            ->assertDontSee('alert("xss")', false)
            ->assertDontSee('onerror=', false)
            ->assertDontSee('javascript:alert', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_normal_editor_content_is_not_damaged(): void
    {
        Page::create([
            'slug' => 'pembayaran',
            'title_id' => 'Pembayaran',
            'body_id' => '<h2>Transfer</h2><p>Bayar ke <strong>BCA</strong> lewat <a href="https://contoh.com">tautan</a></p><ul><li>satu</li></ul>',
        ]);

        $this->get('/pembayaran')->assertOk()
            ->assertSee('<h2>Transfer</h2>', false)
            ->assertSee('<strong>BCA</strong>', false)
            ->assertSee('<a href="https://contoh.com">tautan</a>', false)
            ->assertSee('<li>satu</li>', false);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

/** /sitemap.xml: semua halaman publik dalam dua bahasa, lengkap dengan hreflang. */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $entries = [];

        $push = function (string $route, mixed $params = [], $lastmod = null) use (&$entries) {
            $urls = ['id' => route($route, $params), 'en' => route('en.'.$route, $params)];

            foreach ($urls as $loc) {
                $entries[] = ['loc' => $loc, 'alt' => $urls, 'lastmod' => $lastmod?->toAtomString()];
            }
        };

        foreach (['home', 'catalog.index', 'articles.index', 'testimonials', 'shipments', 'faq', 'contact'] as $route) {
            $push($route);
        }

        foreach (PageController::SLUGS as $slug) {
            $push('page.'.$slug);
        }

        foreach (Category::all() as $category) {
            $push('catalog.category', $category, $category->updated_at);
        }

        foreach (Product::active()->get(['id', 'slug', 'updated_at']) as $product) {
            $push('product.show', $product, $product->updated_at);
        }

        foreach (Article::published()->get(['id', 'slug', 'updated_at']) as $article) {
            $push('articles.show', $article, $article->updated_at);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ($entries as $entry) {
            $xml .= "  <url>\n    <loc>".e($entry['loc'])."</loc>\n";

            if ($entry['lastmod']) {
                $xml .= '    <lastmod>'.e($entry['lastmod'])."</lastmod>\n";
            }

            foreach ($entry['alt'] as $lang => $href) {
                $xml .= '    <xhtml:link rel="alternate" hreflang="'.$lang.'" href="'.e($href).'"/>'."\n";
            }

            $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'.e($entry['alt']['id']).'"/>'."\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}

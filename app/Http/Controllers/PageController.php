<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    /** Halaman statis yang isinya diedit pemilik di dashboard (menu "Halaman"). */
    public const SLUGS = ['tentang-kami', 'cara-belanja', 'pembayaran', 'pengiriman', 'perizinan'];

    public function show(string $slug)
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        return view('page', ['page' => $page]);
    }
}

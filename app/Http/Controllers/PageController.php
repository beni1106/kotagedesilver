<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Shipment;

class PageController extends Controller
{
    /** Halaman statis yang isinya diedit pemilik di dashboard (menu "Halaman"). */
    public const SLUGS = ['tentang-kami', 'cara-belanja', 'pembayaran', 'pengiriman', 'perizinan'];

    public function show(string $slug)
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        // Pengiriman menampilkan tiga kiriman terakhir (tanpa nama pembeli) sebagai bukti; halaman lain tidak butuh query ini.
        $latest = $slug === 'pengiriman'
            ? Shipment::query()->where('is_public', true)->orderByDesc('shipped_on')->orderByDesc('id')->limit(3)->get()
            : collect();

        return view('page', ['page' => $page, 'latestShipments' => $latest]);
    }
}

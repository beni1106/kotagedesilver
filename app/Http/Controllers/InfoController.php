<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Shipment;
use App\Models\Testimonial;

class InfoController extends Controller
{
    public function testimonials()
    {
        return view('testimonials', [
            'testimonials' => Testimonial::query()->where('is_published', true)
                ->orderBy('sort_order')->orderByDesc('id')->paginate(12),
        ]);
    }

    public function faq()
    {
        return view('faq', [
            'faqs' => Faq::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function shipments()
    {
        return view('shipments', [
            'shipments' => Shipment::query()->where('is_public', true)
                ->orderByDesc('shipped_on')->orderByDesc('id')->paginate(30),
        ]);
    }

    public function contact()
    {
        return view('contact');
    }
}

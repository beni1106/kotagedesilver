@extends('layouts.app')

@section('title', page_title(__('Hubungi Kami')))
@section('description', __('Hubungi Kotagede Silver lewat WhatsApp, telepon, atau email, atau kunjungi showroom kami di Jl. Mondorakan, Kotagede, Yogyakarta.'))

@section('content')
    @php
        $address = (string) setting('address', config('site.address'));
        $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode(str_replace("\n", ', ', $address));
        $phone = (string) setting('phone');
        $email = (string) setting('email');
    @endphp
    <div class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
        <x-page-header :title="__('Hubungi Kami')" />

        {{-- Dua kolom setinggi sama: kiri jalur tercepat (WhatsApp), kanan tiga baris kontak dengan struktur seragam --}}
        <div class="grid gap-5 pt-4 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-6">
            <section data-reveal="left" class="ks-card-soft relative flex flex-col justify-between gap-12 overflow-hidden p-8 sm:p-10">
                <div class="ks-kawung-soft" aria-hidden="true"></div>
                <div class="relative">
                    <span class="grid size-16 place-items-center border border-primary/50 text-secondary"><x-ks-icon name="whatsapp" class="size-8" /></span>
                    <h2 class="mt-8 font-display text-4xl font-semibold leading-tight md:text-5xl">{{ __('Cara tercepat: WhatsApp') }}</h2>
                    <p class="mt-4 max-w-md text-[17px] leading-relaxed text-neutral-content">{{ __('Cara tercepat untuk menanyakan harga, ketersediaan, dan pesanan custom.') }}</p>
                </div>
                <div class="relative flex flex-wrap gap-3">
                    <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-gold"><x-ks-icon name="whatsapp" class="size-[18px]" /> {{ __('Chat WhatsApp') }}</a>
                    @if ($phone !== '')
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="ks-btn ks-btn-ghost"><x-ks-icon name="phone" class="size-[18px]" /> {{ __('Telepon') }}</a>
                    @endif
                </div>
            </section>

            <div data-reveal-group data-reveal-stagger="0.14" class="grid gap-5 lg:gap-6">
                @if ($phone !== '')
                    <section class="ks-card-soft flex items-start gap-5 p-7">
                        <span class="grid size-12 flex-none place-items-center border border-primary/50 text-secondary"><x-ks-icon name="phone" class="size-6" /></span>
                        <div class="min-w-0">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-content">{{ __('Telepon & SMS') }}</h2>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="mt-1.5 block font-display text-3xl font-semibold lining-nums tabular-nums transition-colors hover:text-secondary">{{ $phone }}</a>
                        </div>
                    </section>
                @endif
                @if ($email !== '')
                    <section class="ks-card-soft flex items-start gap-5 p-7">
                        <span class="grid size-12 flex-none place-items-center border border-primary/50 text-secondary"><x-ks-icon name="mail" class="size-6" /></span>
                        <div class="min-w-0">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-content">Email</h2>
                            <a href="mailto:{{ $email }}" class="mt-1.5 block break-all font-display text-2xl font-semibold transition-colors hover:text-secondary sm:text-3xl">{{ $email }}</a>
                        </div>
                    </section>
                @endif
                <section class="ks-card-soft flex items-start gap-5 p-7">
                    <span class="grid size-12 flex-none place-items-center border border-primary/50 text-secondary"><x-ks-icon name="pin" class="size-6" /></span>
                    <div class="min-w-0">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-content">{{ __('Showroom') }}</h2>
                        <p class="mt-1.5 text-lg leading-relaxed">{!! nl2br(e($address)) !!}</p>
                        <a class="ks-link mt-3 inline-flex items-center gap-2 text-[15px]" target="_blank" rel="noopener" href="{{ $mapUrl }}">{{ __('Buka di Google Maps') }} <x-ks-icon name="arrow-right" class="size-4" /></a>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

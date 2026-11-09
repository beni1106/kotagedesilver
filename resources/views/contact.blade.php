@extends('layouts.app')

@section('title', page_title(__('Hubungi Kami')))
@section('description', __('Hubungi Kotagede Silver lewat WhatsApp, telepon, atau email, atau kunjungi showroom kami di Jl. Mondorakan, Kotagede, Yogyakarta.'))

@section('content')
    <div class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li>{{ __('Hubungi Kami') }}</li>
            </ul>
        </div>

        <h1 class="mb-8 font-display text-4xl font-medium leading-tight md:text-5xl">{{ __('Hubungi Kami') }}</h1>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="card ks-card-soft border border-base-300">
                <div class="card-body gap-3">
                    <x-ks-icon name="whatsapp" class="size-7 text-accent" />
                    <h2 class="card-title">WhatsApp</h2>
                    <p class="text-base-content/70">{{ __('Cara tercepat untuk menanyakan harga, ketersediaan, dan pesanan custom.') }}</p>
                    <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="btn btn-accent mt-2">{{ __('Chat WhatsApp') }}</a>
                </div>
            </div>
            <div class="card ks-card-soft border border-base-300">
                <div class="card-body gap-3">
                    <x-ks-icon name="phone" class="size-7 text-primary" />
                    <h2 class="card-title">{{ __('Telepon & SMS') }}</h2>
                    <p class="text-lg font-semibold">{{ setting('phone') }}</p>
                    <h3 class="mt-2 font-semibold">Email</h3>
                    <a class="link inline-flex items-center gap-2" href="mailto:{{ setting('email') }}"><x-ks-icon name="mail" class="size-4" /> {{ setting('email') }}</a>
                </div>
            </div>
            <div class="card ks-card-soft border border-base-300">
                <div class="card-body gap-3">
                    <x-ks-icon name="pin" class="size-7 text-primary" />
                    <h2 class="card-title">{{ __('Showroom') }}</h2>
                    <p class="leading-relaxed">{!! nl2br(e(setting('address', ''))) !!}</p>
                    <a class="btn btn-outline btn-secondary mt-2" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/search/?api=1&query={{ urlencode(str_replace("\n", ', ', (string) setting('address', 'Jl. Mondorakan No. 3, Kotagede, Yogyakarta'))) }}">{{ __('Buka di Google Maps') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
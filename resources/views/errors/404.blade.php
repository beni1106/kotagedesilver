@extends('layouts.app')

@section('title', page_title(__('Halaman tidak ditemukan')))

@section('content')
    <div class="mx-auto flex max-w-2xl flex-col items-center gap-6 px-6 py-28 text-center">
        <span class="font-display text-7xl text-primary">404</span>
        <h1 class="font-display text-3xl font-medium md:text-4xl">{{ __('Halaman tidak ditemukan') }}</h1>
        <p class="text-lg leading-relaxed text-base-content/70">{{ __('Alamat yang Anda buka tidak tersedia atau produknya sudah tidak dijual. Silakan telusuri katalog kami.') }}</p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ lr('catalog.index') }}" class="btn btn-primary">{{ __('Lihat produk') }}</a>
            <a href="{{ lr('home') }}" class="btn btn-outline btn-secondary">{{ __('Ke beranda') }}</a>
        </div>
    </div>
@endsection

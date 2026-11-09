@extends('layouts.app')

@php
    $heading = $category ? $category->name : __('Semua produk');
    $baseUrl = $category ? lr('catalog.category', ['category' => $category]) : lr('catalog.index');
@endphp

@section('title', page_title($heading . ($products->currentPage() > 1 ? ' - ' . __('Halaman') . ' ' . $products->currentPage() : '')))
@section('description', $category
    ? __('Koleksi :name perak Kotagede, Yogyakarta. Silver 925 buatan pengrajin kami sendiri.', ['name' => $category->name])
    : __('Katalog kerajinan perak Kotagede: miniatur, hiasan dinding dan meja, tas filigri, dan perhiasan Silver 925.'))

@if ($term !== '')
    @section('robots', 'noindex, follow')
@endif

@section('content')
    <div class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li><a href="{{ lr('catalog.index') }}">{{ __('Produk') }}</a></li>
                @if ($category)<li>{{ $category->name }}</li>@endif
            </ul>
        </div>

        <div class="flex flex-col gap-3 border-b border-base-300 pb-8">
            <h1 class="font-display text-4xl font-medium leading-tight md:text-5xl">{{ $heading }}</h1>
            <p class="max-w-2xl text-lg leading-relaxed text-base-content/70">
                @if ($term !== '')
                    {{ __('Hasil pencarian untuk') }} “{{ $term }}”.
                @else
                    {{ __('Kerajinan perak Kotagede dari miniatur dan hiasan sampai tas filigri dan perhiasan. Hubungi kami untuk harga dan ketersediaan.') }}
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-start gap-x-12 gap-y-10 pt-8">
            {{-- Filter --}}
            <aside class="w-full flex-none lg:w-60" aria-label="{{ __('Filter produk') }}">
                <form method="get" action="{{ $baseUrl }}" class="flex flex-col gap-8">
                    @if ($term !== '') <input type="hidden" name="q" value="{{ $term }}"> @endif
                    @if ($sort !== '') <input type="hidden" name="urut" value="{{ $sort }}"> @endif

                    <div>
                        <h2 class="mb-3 text-xs font-semibold uppercase tracking-[0.14em] text-base-content/70">{{ __('Kategori') }}</h2>
                        <ul class="menu w-full p-0">
                            <li><a href="{{ lr('catalog.index', array_filter(['q' => $term, 'urut' => $sort])) }}" @class(['menu-active' => ! $category])>{{ __('Semua produk') }}</a></li>
                            @foreach ($categories as $cat)
                                <li>
                                    <a href="{{ lr('catalog.category', array_filter(['category' => $cat, 'q' => $term, 'urut' => $sort])) }}" @class(['menu-active' => $category?->id === $cat->id])>
                                        {{ $cat->name }} <span class="text-xs opacity-60">{{ $cat->products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($materialOptions->isNotEmpty())
                        <fieldset>
                            <legend class="mb-3 text-xs font-semibold uppercase tracking-[0.14em] text-base-content/70">{{ __('Bahan') }}</legend>
                            <div class="flex flex-col">
                                @foreach ($materialOptions as $option)
                                    <label class="flex min-h-11 cursor-pointer items-center gap-3">
                                        <input type="checkbox" name="bahan[]" value="{{ $option }}" class="checkbox checkbox-primary checkbox-sm" @checked(in_array($option, $materials, true))>
                                        <span>{{ __(\App\Models\Product::MATERIALS[$option]) }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-outline btn-secondary btn-sm mt-3">{{ __('Terapkan') }}</button>
                        </fieldset>
                    @endif
                </form>

                <div class="mt-8 flex flex-col gap-3 rounded-box border border-base-300 p-5">
                    <span class="font-semibold">{{ __('Cari produk custom?') }}</span>
                    <span class="text-sm leading-relaxed text-base-content/70">{{ __('Kirim gambar desain Anda lewat WhatsApp.') }}</span>
                    <a href="{{ wa_link(__('Halo, saya ingin pesan produk custom')) }}" target="_blank" rel="noopener" class="btn btn-accent">{{ __('Chat WhatsApp') }}</a>
                </div>
            </aside>

            {{-- Daftar produk --}}
            <section class="min-w-0 flex-1 basis-[34rem]" aria-label="{{ __('Daftar produk') }}">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                    <span class="text-base-content/70">{{ __('Menampilkan :count produk', ['count' => $products->total()]) }}</span>
                    <form method="get" action="{{ $baseUrl }}" class="flex items-center gap-3">
                        @if ($term !== '') <input type="hidden" name="q" value="{{ $term }}"> @endif
                        @foreach ($materials as $m) <input type="hidden" name="bahan[]" value="{{ $m }}"> @endforeach
                        <label for="urut" class="text-sm text-base-content/70">{{ __('Urutkan') }}</label>
                        <select id="urut" name="urut" class="select min-w-48" onchange="this.form.submit()">
                            <option value="" @selected($sort === '')>{{ __('Produk terbaru') }}</option>
                            <option value="nama" @selected($sort === 'nama')>{{ __('Nama A–Z') }}</option>
                            <option value="kode" @selected($sort === 'kode')>{{ __('Kode produk') }}</option>
                        </select>
                        <noscript><button class="btn btn-sm">{{ __('Terapkan') }}</button></noscript>
                    </form>
                </div>

                @if ($products->isEmpty())
                    <div class="rounded-box border border-base-300 p-10 text-center">
                        <p class="mb-2 text-lg font-semibold">{{ __('Produk tidak ditemukan.') }}</p>
                        <p class="mb-6 text-base-content/70">{{ __('Coba kata kunci lain, atau tanyakan langsung kepada kami.') }}</p>
                        <a href="{{ wa_link(__('Halo, saya mencari produk perak')) }}" target="_blank" rel="noopener" class="btn btn-accent">{{ __('Chat WhatsApp') }}</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    {{ $products->links() }}
                @endif
            </section>
        </div>
    </div>
@endsection

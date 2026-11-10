@extends('layouts.app')

@php
    $images = $product->image_urls;
    $variants = $product->variant_list;
    $first = $variants[0] ?? null;
    $isPo = $first ? $first['is_preorder'] : $product->is_preorder;
    $message = $product->whatsappMessage($first);
    $poText = $product->preorder_note ?: __('Produk ini pre-order (dikerjakan setelah pemesanan).');
    $metaDescription = $product->description
        ? \Illuminate\Support\Str::limit(strip_tags($product->description), 155)
        : __(':name, :category perak Kotagede, Yogyakarta. Kode produk :code. Hubungi kami untuk harga dan ketersediaan.', [
            'name' => $product->name, 'category' => $product->category->name, 'code' => $product->code,
        ]);
@endphp

@section('title', page_title($product->name . ' - ' . $product->category->name))
@section('description', $metaDescription)
@section('og_type', 'product')
@if ($images)
    @section('og_image', $product->imageVariant(0, 'og'))
@endif

@push('schema')
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'sku' => $product->code,
        'category' => $product->category->name,
        'description' => $metaDescription,
        'image' => $images ?: null,
        'brand' => ['@type' => 'Brand', 'name' => 'Kotagede Silver'],
        'offers' => $variants
            ? array_map(fn ($v) => array_filter([
                '@type' => 'Offer',
                'name' => $v['label'],
                'priceCurrency' => 'IDR',
                'price' => $v['price'],
                'availability' => $v['is_preorder'] ? 'https://schema.org/PreOrder' : 'https://schema.org/InStock',
                'url' => lr('product.show', ['product' => $product]),
            ]), $variants)
            : ($product->price ? [
                '@type' => 'Offer',
                'priceCurrency' => 'IDR',
                'price' => $product->price,
                'availability' => $product->is_preorder ? 'https://schema.org/PreOrder' : 'https://schema.org/InStock',
                'url' => lr('product.show', ['product' => $product]),
            ] : null),
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <div class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li><a href="{{ lr('catalog.index') }}">{{ __('Produk') }}</a></li>
                <li><a href="{{ lr('catalog.category', ['category' => $product->category]) }}">{{ $product->category->name }}</a></li>
                <li>{{ $product->name }}</li>
            </ul>
        </div>

        <div class="flex flex-wrap items-start gap-x-16 gap-y-10 pt-2">
            {{-- Galeri --}}
            <div data-gallery class="flex min-w-72 flex-1 basis-[30rem] flex-col gap-4">
                <div class="aspect-square w-full overflow-hidden bg-base-200">
                    @if ($images)
                        <img data-gallery-main src="{{ $product->imageVariant(0, 'md') }}" alt="{{ $product->name }}" width="900" height="900" class="size-full object-cover">
                    @endif
                </div>
                @if (count($images) > 1)
                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($images as $i => $image)
                            <button type="button" data-gallery-thumb data-src="{{ $product->imageVariant($i, 'md') }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                    aria-label="{{ __('Foto') }} {{ $i + 1 }}"
                                    class="aspect-square overflow-hidden border-2 border-transparent bg-base-200 aria-[current=true]:border-primary">
                                <img src="{{ $product->imageVariant($i, 'sm') }}" alt="" loading="lazy" decoding="async" class="size-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Informasi --}}
            <div class="flex min-w-72 flex-1 basis-[26rem] flex-col gap-6">
                <div class="flex flex-col gap-3">
                    <a href="{{ lr('catalog.category', ['category' => $product->category]) }}" class="text-xs uppercase tracking-[0.2em] text-base-content/70 hover:underline">{{ $product->category->name }}</a>
                    <h1 class="font-display text-4xl font-medium leading-tight md:text-5xl">{{ $product->name }}</h1>
                    <span class="text-base-content/70">{{ __('Kode produk') }} {{ $product->code }}</span>
                </div>

                @if ($variants)
                    <div class="flex flex-col gap-3">
                        <span class="text-[13px] uppercase tracking-[0.12em] text-base-content/70">{{ __('Pilih ukuran') }}</span>
                        <div class="flex flex-wrap gap-2" role="group" aria-label="{{ __('Pilih ukuran') }}">
                            @foreach ($variants as $i => $v)
                                <button type="button" data-variant
                                        data-price="{{ $v['price_label'] ?? __('Hubungi kami') }}"
                                        data-po="{{ $v['is_preorder'] ? '1' : '0' }}"
                                        data-wa="{{ wa_link($product->whatsappMessage($v)) }}"
                                        aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                        class="min-h-11 rounded border border-base-300 bg-base-100 px-4 text-sm font-semibold hover:border-primary aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-primary-content">
                                    {{ $v['label'] }}@if ($v['is_preorder']) <span class="text-xs font-normal opacity-80">· PO</span>@endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex flex-col gap-1.5 border-y border-base-300 py-5">
                    <span class="text-[13px] uppercase tracking-[0.12em] text-base-content/70">{{ __('Harga') }}</span>
                    <span data-price-out class="text-2xl font-semibold">{{ $first ? ($first['price_label'] ?? __('Hubungi kami')) : ($product->price_label ?? __('Hubungi kami')) }}</span>
                    @if ($product->is_preorder_any)
                        <div data-po-note @class(['mt-2 flex items-start gap-2 text-sm', 'hidden' => ! $isPo])>
                            <span class="badge badge-neutral gap-1"><x-ks-icon name="clock" class="size-3" /> {{ __('Pre-Order') }}</span>
                            <span class="text-base-content/80">{{ $poText }}</span>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col gap-3">
                    <a href="{{ wa_link($message) }}" target="_blank" rel="noopener" class="btn btn-accent btn-lg"
                       data-wa-link data-label-po="{{ __('Pre-order lewat WhatsApp') }}" data-label-ready="{{ __('Tanya harga lewat WhatsApp') }}">
                        <x-ks-icon name="whatsapp" class="size-5" /> <span data-wa-label>{{ $isPo ? __('Pre-order lewat WhatsApp') : __('Tanya harga lewat WhatsApp') }}</span>
                    </a>
                    @if (setting('phone'))
                        <a href="tel:{{ preg_replace('/\s+/', '', setting('phone')) }}" class="btn btn-outline btn-secondary btn-lg">{{ __('Telepon') }} {{ setting('phone') }}</a>
                    @endif
                </div>

                <ul class="flex flex-col gap-3.5 leading-normal">
                    <li class="flex items-start gap-3"><x-ks-icon name="truck" class="mt-0.5 size-[22px] flex-none text-primary" /><span>{{ __('Pengiriman beransuransi dengan nomor pelacakan.') }}</span></li>
                    <li class="flex items-start gap-3"><x-ks-icon name="gem" class="mt-0.5 size-[22px] flex-none text-primary" /><span>{{ __('Dikerjakan pengrajin kami sendiri di Kotagede.') }}</span></li>
                    <li class="flex items-start gap-3"><x-ks-icon name="banknotes" class="mt-0.5 size-[22px] flex-none text-primary" /><span>{{ __('Pembayaran lewat transfer :banks.', ['banks' => bank_names_text()]) }}</span></li>
                </ul>

                {{-- Akordeon --}}
                <div class="border-b border-base-300">
                    @if ($product->description)
                        <details class="collapse collapse-plus rounded-none border-t border-base-300" open>
                            <summary class="collapse-title font-semibold">{{ __('Deskripsi') }}</summary>
                            <div class="collapse-content"><p class="whitespace-pre-line leading-relaxed text-base-content/80">{{ $product->description }}</p></div>
                        </details>
                    @endif
                    <details class="collapse collapse-plus rounded-none border-t border-base-300" @if (! $product->description) open @endif>
                        <summary class="collapse-title font-semibold">{{ __('Spesifikasi') }}</summary>
                        <div class="collapse-content">
                            <dl class="grid grid-cols-[8rem_1fr] gap-x-4 gap-y-2.5">
                                <dt class="text-base-content/70">{{ __('Kode produk') }}</dt><dd>{{ $product->code }}</dd>
                                <dt class="text-base-content/70">{{ __('Kategori') }}</dt><dd>{{ $product->category->name }}</dd>
                                @if ($product->material_label)<dt class="text-base-content/70">{{ __('Bahan') }}</dt><dd>{{ $product->material_label }}</dd>@endif
                                @if ($variants)<dt class="text-base-content/70">{{ __('Ukuran') }}</dt><dd>{{ collect($variants)->pluck('label')->implode(', ') }}</dd>@elseif ($product->dimensions)<dt class="text-base-content/70">{{ __('Ukuran') }}</dt><dd>{{ $product->dimensions }}</dd>@endif
                                @if ($product->weight)<dt class="text-base-content/70">{{ __('Berat') }}</dt><dd>{{ $product->weight }}</dd>@endif
                            </dl>
                        </div>
                    </details>
                    <details class="collapse collapse-plus rounded-none border-t border-base-300">
                        <summary class="collapse-title font-semibold">{{ __('Pengiriman & pembayaran') }}</summary>
                        <div class="collapse-content">
                            <p class="leading-relaxed text-base-content/80">{{ __('Barang dikirim lewat :couriers dengan nomor resi dan asuransi. Pembayaran lewat transfer bank.', ['couriers' => setting('couriers', 'JNE, TIKI')]) }}
                                <a class="link" href="{{ lr('page.pengiriman') }}">{{ __('Selengkapnya') }}</a></p>
                        </div>
                    </details>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-24">
                <div class="mb-8 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                    <h2 class="font-display text-3xl font-medium md:text-4xl">{{ __('Produk terkait') }}</h2>
                    <a class="link link-hover font-semibold" href="{{ lr('catalog.category', ['category' => $product->category]) }}">{{ __('Lihat semua') }} {{ $product->category->name }}</a>
                </div>
                <div class="grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
@extends('layouts.app')

@section('title', page_title())

@push('schema')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Store',
        'name' => 'Kotagede Silver',
        'description' => __('Manufaktur dan Ritel Kerajinan Perak Kotagede - Yogyakarta'),
        'url' => lr('home'),
        'telephone' => setting('phone'),
        'email' => setting('email'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => config('site.street_address'),
            'addressLocality' => config('site.locality'),
            'addressCountry' => 'ID',
        ],
        'parentOrganization' => ['@type' => 'Organization', 'name' => setting('company', config('site.company'))],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    {{-- Hero: judul + mosaik koleksi (tanpa carousel). Teks diambil dari slide pertama (Beranda > Slide). --}}
    @php
        $hero = $slides->first();
        $tiles = $categories->take(5);
        $rest = $categories->slice(5);
    @endphp
    <section class="border-b border-base-300">
        <div class="mx-auto max-w-7xl px-6 pb-10 pt-10 md:pb-14 md:pt-14">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-x-12 gap-y-6 md:mb-10">
                <div class="max-w-3xl">
                    <span class="mb-4 block text-xs uppercase tracking-[0.24em] text-base-content/70">{{ __('Manufaktur & ritel kerajinan perak · Kotagede') }}</span>
                    <h1 class="font-display text-4xl font-medium leading-[1.08] tracking-tight md:text-6xl">{{ $hero?->title ?? __('Perak 925 asli dari Kotagede, Yogyakarta') }}</h1>
                </div>
                <div class="flex max-w-md flex-col gap-5">
                    @if ($hero?->text)
                        <p class="text-lg leading-relaxed text-base-content/80">{{ $hero->text }}</p>
                    @endif
                    <div class="flex flex-wrap gap-3">
                        @if ($hero?->button_href && $hero?->button_label)
                            <a href="{{ $hero->button_href }}" class="btn btn-secondary btn-lg"
                               @if (str_starts_with($hero->button_href, 'http')) target="_blank" rel="noopener" @endif>{{ $hero->button_label }}</a>
                        @else
                            <a href="{{ lr('catalog.index') }}" class="btn btn-secondary btn-lg">{{ __('Lihat produk') }}</a>
                        @endif
                        <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="btn btn-outline btn-secondary btn-lg">
                            <x-ks-icon name="whatsapp" class="size-5" /> {{ __('Tanya lewat WhatsApp') }}
                        </a>
                    </div>
                </div>
            </div>

            @if ($tiles->isNotEmpty())
                <div class="grid grid-cols-2 gap-3 md:h-[34rem] md:grid-cols-4 md:grid-rows-2 md:gap-4">
                    @foreach ($tiles as $i => $category)
                        <x-category-tile :category="$category" :large="$i === 0" />
                    @endforeach
                </div>
            @endif

            <p class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-[15px]">
                @if ($rest->isNotEmpty())
                    <span class="text-base-content/70">{{ __('Juga tersedia') }}:</span>
                    @foreach ($rest as $category)
                        <a class="link link-hover font-semibold" href="{{ lr('catalog.category', ['category' => $category]) }}">{{ $category->name }}</a>
                    @endforeach
                @endif
                <a class="link link-hover ml-auto inline-flex items-center gap-1 font-semibold" href="{{ lr('catalog.index') }}">{{ __('Lihat semua produk') }} <x-ks-icon name="arrow-right" class="size-4" /></a>
            </p>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section class="border-b border-base-300">
        <div class="mx-auto grid max-w-7xl gap-0 px-6 md:grid-cols-3">
            <div class="flex items-start gap-4 py-8 md:pr-6">
                <x-ks-icon name="gem" class="size-8 flex-none text-primary" />
                <div><div class="mb-1 text-lg font-semibold">{{ __('Kadar perak 92,5%') }}</div><p class="text-sm leading-relaxed text-base-content/70">{{ __('Warna tidak berubah menjadi hitam, kecuali produk berlapis perak (plated).') }}</p></div>
            </div>
            <div class="flex items-start gap-4 border-base-300 py-8 md:border-l md:px-6">
                <x-ks-icon name="tag" class="size-8 flex-none text-primary" />
                <div><div class="mb-1 text-lg font-semibold">{{ __('Lebih terjangkau') }}</div><p class="text-sm leading-relaxed text-base-content/70">{{ __('Kami punya pengrajin profesional sendiri, tanpa rantai perantara.') }}</p></div>
            </div>
            <div class="flex items-start gap-4 border-base-300 py-8 md:border-l md:pl-6">
                <x-ks-icon name="shield" class="size-8 flex-none text-primary" />
                <div><div class="mb-1 text-lg font-semibold">{{ __('Asuransi pengiriman') }}</div><p class="text-sm leading-relaxed text-base-content/70">{{ __('Nomor pelacakan dan asuransi untuk menghindari kerusakan dan kehilangan.') }}</p></div>
            </div>
        </div>
    </section>

    {{-- Produk pilihan --}}
    @if ($featured->isNotEmpty())
        <section class="mx-auto max-w-7xl px-6 pb-20 pt-16" data-scroller>
            <div class="mb-8 flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                <h2 class="font-display text-3xl font-medium md:text-4xl">{{ __('Produk pilihan') }}</h2>
                <div class="flex gap-2">
                    <button type="button" data-scroll="-1" class="btn btn-outline btn-secondary btn-square" aria-label="{{ __('Sebelumnya') }}"><x-ks-icon name="chevron-left" class="size-[18px]" /></button>
                    <button type="button" data-scroll="1" class="btn btn-outline btn-secondary btn-square" aria-label="{{ __('Berikutnya') }}"><x-ks-icon name="chevron-right" class="size-[18px]" /></button>
                </div>
            </div>
            <div data-scroller-track class="carousel carousel-start w-full gap-6 pb-4">
                @foreach ($featured as $product)
                    <div class="carousel-item w-60"><x-product-card :product="$product" /></div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Untuk setiap kebutuhan --}}
    <section class="bg-base-200">
        <div class="mx-auto max-w-7xl px-6 py-20">
            <h2 class="mb-2 font-display text-3xl font-medium md:text-4xl">{{ __('Untuk setiap kebutuhan') }}</h2>
            <p class="mb-8 max-w-2xl text-lg text-base-content/70">{{ __('Dari oleh-oleh khas Yogyakarta sampai pesanan khusus perusahaan dan perorangan.') }}</p>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $needs = [
                        ['t' => 'Souvenir & oleh-oleh Yogyakarta', 'd' => 'Miniatur candi, kapal, becak, dan ikon Nusantara dalam perak.', 'a' => 'Lihat souvenir', 'href' => isset($categories) && ($c = $categories->firstWhere('slug', 'souvenir-miniatur')) ? lr('catalog.category', ['category' => $c]) : lr('catalog.index'), 'wa' => false],
                        ['t' => 'Hadiah perusahaan', 'd' => 'Tempat pulpen dan kartu nama wayang, pin universitas, dan souvenir kantor.', 'a' => 'Tanya lewat WhatsApp', 'href' => wa_link(__('Halo, saya ingin bertanya tentang hadiah perusahaan')), 'wa' => true],
                        ['t' => 'Pesanan custom', 'd' => 'Anting dan set perhiasan sesuai desain Anda, dikerjakan pengrajin kami.', 'a' => 'Pesan lewat WhatsApp', 'href' => wa_link(__('Halo, saya ingin pesan produk custom')), 'wa' => true],
                        ['t' => 'Hiasan rumah', 'd' => 'Bingkai wayang 3D dan hiasan meja dari perak Kotagede.', 'a' => 'Lihat hiasan', 'href' => isset($categories) && ($c = $categories->firstWhere('slug', 'hiasan-dinding')) ? lr('catalog.category', ['category' => $c]) : lr('catalog.index'), 'wa' => false],
                    ];
                @endphp
                @foreach ($needs as $need)
                    <a href="{{ $need['href'] }}" @if ($need['wa']) target="_blank" rel="noopener" @endif class="group card ks-card border border-base-300 bg-base-100">
                        <div class="card-body gap-2">
                            <h3 class="card-title font-display text-xl font-medium leading-snug">{{ __($need['t']) }}</h3>
                            <p class="flex-1 text-[15px] leading-relaxed text-base-content/70">{{ __($need['d']) }}</p>
                            <span class="mt-2 inline-flex items-center gap-1 text-sm font-semibold">{{ __($need['a']) }} <x-ks-icon name="arrow-right" class="size-4 transition-transform duration-200 group-hover:translate-x-1" /></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tentang kami + rekor MURI --}}
    <section class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-20 gap-y-12 px-6 py-24">
        <div class="aspect-[5/4] min-w-72 flex-1 basis-[28rem] bg-base-200">
            <img src="{{ asset('gambar/TuguMonumen.jpg') }}"
         alt="{{ __('Tugu Monumen Kotagede') }}"
         class="size-full object-cover"
         loading="lazy">

        </div>
        <div class="flex min-w-72 flex-1 basis-[28rem] flex-col gap-5">
            <span class="text-xs uppercase tracking-[0.2em] text-base-content/70">{{ __('Tentang kami') }}</span>
            <h2 class="font-display text-3xl font-medium leading-tight md:text-4xl">{{ __('Dari Kotagede, kota perak Yogyakarta') }}</h2>
            <p class="text-lg leading-relaxed text-base-content/80">{{ __('KotagedeSilver.com adalah manufaktur dan ritel kerajinan perak di bawah naungan UD. LA Silver. Setiap produk dikerjakan oleh pengrajin profesional kami sendiri di Kotagede.') }}</p>
            <div class="rounded-box border border-base-300 p-6">
                <div class="mb-4 text-xs uppercase tracking-[0.16em] text-base-content/70">{{ __('Penghargaan') }} · {{ __('Rekor MURI') }} No. 1823/R.MURI/2006</div>
                <div class="stats w-full">
                    <div class="stat px-0"><div class="stat-value font-display text-3xl font-medium">75 cm</div><div class="stat-desc">{{ __('tinggi') }}</div></div>
                    <div class="stat"><div class="stat-value font-display text-3xl font-medium">185 cm</div><div class="stat-desc">{{ __('lebar') }}</div></div>
                    <div class="stat"><div class="stat-value font-display text-3xl font-medium">2006</div><div class="stat-desc">{{ __('tahun rekor') }}</div></div>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-base-content/80">{{ __('Pemrakarsa dan pembuat miniatur Candi Borobudur dari perak dengan sistem trap (khas Kotagede) terbesar.') }}</p>
            </div>
            <a href="{{ lr('page.tentang-kami') }}" class="link link-hover font-semibold">{{ __('Selengkapnya tentang kami') }}</a>
        </div>
    </section>

    {{-- Cara memesan --}}
    <section class="bg-base-200">
        <div class="mx-auto max-w-7xl px-6 py-20">
            <h2 class="mb-10 font-display text-3xl font-medium md:text-4xl">{{ __('Cara memesan') }}</h2>
            <ol class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['01', 'Pilih produk', 'Telusuri katalog dan catat kode produknya.'],
                    ['02', 'Hubungi kami', 'Tanya harga dan ketersediaan lewat WhatsApp atau telepon.'],
                    ['03', 'Bayar lewat transfer', __('Transfer ke rekening :banks.', ['banks' => bank_names_text()])],
                    ['04', 'Kami kirim', 'Barang dikirim dengan nomor resi dan asuransi pengiriman.'],
                ] as [$no, $title, $text])
                    <li class="flex flex-col gap-3 border-t-2 border-primary pt-4">
                        <span class="font-display text-3xl leading-none text-primary">{{ $no }}</span>
                        <span class="text-lg font-semibold">{{ __($title) }}</span>
                        <span class="leading-relaxed text-base-content/80">{{ __($text) }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Kiriman terakhir --}}
    @if ($shipments->isNotEmpty())
        <section class="mx-auto max-w-7xl px-6 py-20">
            <div class="mb-6 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                <h2 class="font-display text-3xl font-medium md:text-4xl">{{ __('Kiriman terakhir') }}</h2>
                <a class="link link-hover font-semibold" href="{{ lr('shipments') }}">{{ __('Lihat semua pengiriman') }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table min-w-[34rem]">
                    <thead>
                        <tr class="border-b-secondary text-xs uppercase tracking-wider">
                            <th class="pl-0">{{ __('Produk') }}</th>
                            <th>{{ __('Tujuan') }}</th>
                            <th class="pr-0">{{ __('Pengiriman') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($shipments as $shipment)
                            <tr>
                                <td class="pl-0 font-semibold">{{ $shipment->product_name }}</td>
                                <td>{{ $shipment->destination }}</td>
                                <td class="pr-0">{{ $shipment->courier }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- Ajakan WhatsApp --}}
    <section class="bg-primary text-primary-content">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-12 gap-y-6 px-6 py-16">
            <div class="flex min-w-72 flex-1 basis-[26rem] flex-col gap-3">
                <h2 class="font-display text-3xl font-medium leading-tight md:text-4xl">{{ __('Belum menemukan yang Anda cari?') }}</h2>
                <p class="text-lg leading-relaxed text-primary-content/90">{{ __('Kami menerima pesanan custom. Kirim gambar atau ide desain Anda, tim kami akan membalas.') }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ wa_link(__('Halo, saya ingin pesan produk custom')) }}" target="_blank" rel="noopener" class="btn btn-lg btn-accent"><x-ks-icon name="whatsapp" class="size-5" /> {{ __('Chat WhatsApp') }}</a>
                @if (setting('phone'))
                    <a href="tel:{{ preg_replace('/\s+/', '', setting('phone')) }}" class="btn btn-lg btn-outline border-white text-white hover:border-white hover:bg-white hover:text-neutral">{{ __('Telepon') }} {{ setting('phone') }}</a>
                @endif
            </div>
        </div>
    </section>
@endsection
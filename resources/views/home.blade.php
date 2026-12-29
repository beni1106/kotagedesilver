@extends('layouts.app')

@section('title', page_title())

{{-- Layar loading (preloader): hanya di beranda dan hanya sekali per sesi. Gerbangnya (public/js/preload-gate.js) memasang kelas ks-preload di <html>
     sebelum paint pertama; resources/js/preloader.js menunggu aset penting hero lalu membukanya. Tanpa JS atau dengan prefers-reduced-motion tidak tampil. --}}
@push('head')
    <script src="{{ asset('js/preload-gate.js') }}"></script>
    <link rel="preload" href="{{ asset('images/kereta-kencana-5-kuda.webp') }}" as="image" fetchpriority="high">
@endpush

@push('body-start')
    <div class="ks-preloader" data-preloader role="status" aria-label="{{ __('Memuat Kotagede Silver') }}">
        <div class="ks-kawung" aria-hidden="true"></div>
        <div class="ks-pre-orb" aria-hidden="true">
            <svg class="ks-pre-ring" viewBox="0 0 100 100">
                <circle class="ks-pre-track" cx="50" cy="50" r="48.5" />
                <circle class="ks-pre-arc" data-pre-arc cx="50" cy="50" r="48.5" pathLength="100" />
            </svg>
            <p class="ks-pre-face ks-pre-name ks-gold-text font-display" data-pre-name>Kotagede<br>Silver</p>
            <div class="ks-pre-face ks-pre-ride" data-pre-ride>
                <img src="{{ asset('images/kereta-kencana-5-kuda.webp') }}" width="1883" height="764" alt="" decoding="async" fetchpriority="high" data-pre-img>
            </div>
        </div>
    </div>
@endpush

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
    @php
        $tiles = $categories->take(3);
        $rest = $categories->slice(3);
        $heading = 'text-4xl md:text-5xl lg:text-[3.75rem]';
    @endphp

    {{-- Hero: satu section penuh. Hanya eyebrow dan judul emas di atas Batik Kawung; kereta 5 kuda melaju ke kanan
         sesuai seberapa jauh pengunjung men-scroll (scrub GSAP, lihat resources/js/motion.js). --}}
    <section data-carriage-hero class="relative flex min-h-[calc(100svh-var(--header-h))] flex-col overflow-hidden">
        <div class="ks-kawung" aria-hidden="true"></div>
        <div data-hero-copy class="relative mx-auto w-full max-w-[1440px] px-4 pt-12 sm:px-6 lg:px-20 lg:pt-[76px]">
            <div class="mb-6 flex items-center gap-3.5">
                <span class="ks-hero-line h-px w-10 bg-primary" aria-hidden="true"></span>
                <span class="ks-hero-eyebrow text-xs font-semibold uppercase tracking-[0.18em] text-secondary">{{ __('Kotagede • Yogyakarta') }}</span>
            </div>
            <h1 class="ks-hero-title font-display text-[2.75rem] font-semibold leading-[0.98] tracking-[-0.015em] lining-nums sm:text-6xl lg:text-[5.25rem]">{{ __('Perak 925 asli dari Kotagede, Yogyakarta') }}</h1>
        </div>
        <x-hero-carriage />
        <x-parang-band class="relative" />
    </section>

    {{-- Koleksi: daftar kategori editorial, bukan mosaik seragam --}}
    <section class="px-4 pb-20 pt-20 sm:px-6 lg:px-20 lg:pb-24 lg:pt-28">
            <div class="mx-auto max-w-[1280px]">
                <div data-reveal class="mb-10 flex flex-wrap items-end justify-between gap-x-12 gap-y-4 lg:mb-11">
                    <x-section-title :size="$heading">{{ __('Koleksi') }}</x-section-title>
                    <p class="max-w-md text-[17px] leading-relaxed text-base-content/80">{{ __('Dari miniatur ikon Nusantara sampai perhiasan pesanan khusus, semuanya buatan pengrajin kami.') }}</p>
                </div>
                @if ($tiles->isNotEmpty())
                    <div data-reveal-group data-reveal-stagger="0.14" class="grid grid-cols-2 gap-3 md:h-[40rem] md:grid-cols-[7fr_5fr] md:grid-rows-2 md:gap-5">
                        @foreach ($tiles as $i => $category)
                            <x-category-tile :category="$category" :large="$i === 0" />
                        @endforeach
                    </div>
                @endif
                <p data-reveal class="mt-7 flex flex-wrap items-baseline gap-x-7 gap-y-2 text-[15.5px]">
                    @if ($rest->isNotEmpty())
                        <span class="text-neutral-content">{{ __('Juga tersedia') }}</span>
                        @foreach ($rest as $category)
                            <a class="ks-navlink py-1" href="{{ lr('catalog.category', ['category' => $category]) }}">{{ $category->name }}</a>
                        @endforeach
                    @endif
                    <a class="ks-link ml-auto" href="{{ lr('catalog.index') }}">{{ __('Lihat semua produk') }}</a>
                </p>
            </div>
        </section>

    {{-- Produk pilihan --}}
    @if ($featured->isNotEmpty())
        <section class="border-y border-primary/20 bg-base-200 px-4 py-20 sm:px-6 lg:px-20 lg:py-24" data-scroller>
            <div class="mx-auto max-w-[1280px]">
                <div data-reveal class="mb-10 flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                    <x-section-title>{{ __('Produk pilihan') }}</x-section-title>
                    <div class="flex gap-2.5">
                        <button type="button" data-scroll="-1" class="grid size-12 place-items-center border border-primary/50 transition-colors hover:bg-primary/15" aria-label="{{ __('Sebelumnya') }}"><x-ks-icon name="chevron-left" class="size-[18px]" /></button>
                        <button type="button" data-scroll="1" class="grid size-12 place-items-center border border-primary/50 transition-colors hover:bg-primary/15" aria-label="{{ __('Berikutnya') }}"><x-ks-icon name="chevron-right" class="size-[18px]" /></button>
                    </div>
                </div>
                <div data-scroller-track data-reveal-group data-reveal-stagger="0.08" class="carousel carousel-start w-full gap-6 pb-4">
                    @foreach ($featured as $product)
                        <div class="carousel-item w-64 sm:w-72"><x-product-card :product="$product" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Warisan: foto Tugu, kisah Kotagede, Keris garis emas. Ornamen budaya hanya di seksi ini dan footer. --}}
    <section class="relative bg-[linear-gradient(180deg,#17130f_0,rgb(112_70_43/0.24)_38%,rgb(112_70_43/0.2)_70%,#17130f_100%)] px-4 py-24 sm:px-6 lg:px-20 lg:py-32">
        <div class="ks-kawung-soft" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-[1280px] items-center gap-16 lg:grid-cols-[5fr_7fr] lg:gap-[72px]">
            <div data-reveal-group>
                <x-section-title class="mb-7">{{ __('Dari Kotagede, kota perak Yogyakarta') }}</x-section-title>
                <p class="mb-5 max-w-[32.5rem] text-lg leading-[1.75] text-base-content/85">{{ __('Kotagede adalah ibu kota pertama Kerajaan Mataram pada abad ke-16. Dari kampung pengrajin itulah kerajinan perak filigri Yogyakarta tumbuh.') }}</p>
                <p class="mb-8 max-w-[32.5rem] text-lg leading-[1.75] text-base-content/85">{{ __('KotagedeSilver.com adalah manufaktur dan ritel kerajinan perak di bawah naungan UD. LA Silver. Setiap produk dikerjakan oleh pengrajin profesional kami sendiri di Kotagede.') }}</p>
                <div class="mb-8 max-w-[32.5rem] border-t border-primary/40 pt-5">
                    <div class="font-display text-[26px] font-semibold leading-tight text-secondary lining-nums">{{ __('Rekor MURI') }} No. 1823/R.MURI/2006</div>
                    <p class="mt-2 text-[15px] leading-relaxed text-neutral-content">{{ __('Pemrakarsa dan pembuat miniatur Candi Borobudur dari perak dengan sistem trap (khas Kotagede) terbesar.') }} {{ ucfirst(__('tinggi')) }} 75 cm, {{ __('lebar') }} 185 cm.</p>
                </div>
                <a href="{{ lr('page.tentang-kami') }}" class="ks-link">{{ __('Selengkapnya tentang kami') }}</a>
            </div>
            <div class="flex items-center justify-center gap-10 lg:justify-start lg:gap-16">
                <x-gold-frame data-reveal="clip" class="aspect-[13/12] w-full max-w-[32.5rem] flex-1">
                    <div class="size-full overflow-hidden">
                        <img data-parallax-img src="{{ asset('images/tugu-yogyakarta.webp') }}" alt="{{ __('Tugu Monumen Kotagede') }}" width="1400" height="1000" loading="lazy" decoding="async"
                             class="size-full object-cover brightness-[0.78] contrast-105 saturate-75 sepia-50">
                    </div>
                    <span class="absolute inset-0 bg-gradient-to-b from-base-100/5 from-40% to-base-100/55" aria-hidden="true"></span>
                </x-gold-frame>
                <x-ornament.keris data-draw class="hidden h-[30rem] w-auto flex-none text-[#c9a04a] sm:block lg:h-[36rem]" />
            </div>
        </div>
    </section>

    {{-- Keahlian dan kebutuhan --}}
    <x-parang-band height="h-8" />
    <section class="px-4 py-20 sm:px-6 lg:px-20 lg:py-[104px]">
        <div class="mx-auto grid max-w-[1280px] gap-20 lg:grid-cols-2 lg:gap-[104px]">
            <div>
                <x-section-title data-reveal size="text-4xl lg:text-[2.875rem]" class="mb-9">{{ __('Dikerjakan sendiri, tanpa perantara') }}</x-section-title>
                <dl data-reveal-group class="border-b border-primary/30">
                    @foreach ([
                        ['Kadar perak 92,5%', 'Warna tidak berubah menjadi hitam, kecuali produk berlapis perak (plated).'],
                        ['Lebih terjangkau', 'Kami punya pengrajin profesional sendiri, tanpa rantai perantara.'],
                        ['Asuransi pengiriman', 'Nomor pelacakan dan asuransi untuk menghindari kerusakan dan kehilangan.'],
                    ] as [$term, $desc])
                        <div class="grid gap-x-6 gap-y-2 border-t border-primary/30 py-6 sm:grid-cols-[13rem_1fr]">
                            <dt class="font-display text-[30px] font-semibold leading-[1.1] text-secondary">{{ __($term) }}</dt>
                            <dd class="leading-[1.7] text-base-content/80">{{ __($desc) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
            <div>
                <x-section-title data-reveal size="text-4xl lg:text-[2.875rem]" class="mb-9">{{ __('Untuk setiap kebutuhan') }}</x-section-title>
                @php
                    $needs = [
                        ['t' => 'Souvenir & oleh-oleh Yogyakarta', 'd' => 'Miniatur candi, kapal, becak, dan ikon Nusantara dalam perak.', 'a' => 'Lihat souvenir', 'href' => isset($categories) && ($c = $categories->firstWhere('slug', 'souvenir-miniatur')) ? lr('catalog.category', ['category' => $c]) : lr('catalog.index'), 'wa' => false],
                        ['t' => 'Hadiah perusahaan', 'd' => 'Tempat pulpen dan kartu nama wayang, pin universitas, dan souvenir kantor.', 'a' => 'Tanya lewat WhatsApp', 'href' => wa_link(__('Halo, saya ingin bertanya tentang hadiah perusahaan')), 'wa' => true],
                        ['t' => 'Pesanan custom', 'd' => 'Anting dan set perhiasan sesuai desain Anda, dikerjakan pengrajin kami.', 'a' => 'Pesan lewat WhatsApp', 'href' => wa_link(__('Halo, saya ingin pesan produk custom')), 'wa' => true],
                        ['t' => 'Hiasan rumah', 'd' => 'Bingkai wayang 3D dan hiasan meja dari perak Kotagede.', 'a' => 'Lihat hiasan', 'href' => isset($categories) && ($c = $categories->firstWhere('slug', 'hiasan-dinding')) ? lr('catalog.category', ['category' => $c]) : lr('catalog.index'), 'wa' => false],
                    ];
                @endphp
                <div data-reveal-group class="border-b border-primary/30">
                    @foreach ($needs as $need)
                        <div class="grid grid-cols-[1fr_auto] items-baseline gap-x-6 gap-y-1.5 border-t border-primary/30 py-[22px]">
                            <h3 class="font-display text-[27px] font-semibold leading-[1.15]">{{ __($need['t']) }}</h3>
                            <a href="{{ $need['href'] }}" @if ($need['wa']) target="_blank" rel="noopener" @endif class="ks-link text-sm">{{ __($need['a']) }}</a>
                            <p class="col-span-full text-[15.5px] leading-relaxed text-neutral-content">{{ __($need['d']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Cara memesan: urutan langkah yang sungguhan, jadi bernomor --}}
    <section class="border-t border-primary/20 bg-base-200 px-4 py-20 sm:px-6 lg:px-20 lg:py-24">
        <div class="mx-auto max-w-[1280px]">
            <x-section-title data-reveal class="mb-14">{{ __('Cara memesan') }}</x-section-title>
            <ol data-reveal-group data-reveal-stagger="0.16" class="grid gap-x-10 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['1', 'Pilih produk', 'Telusuri katalog dan catat kode produknya.'],
                    ['2', 'Hubungi kami', 'Tanya harga dan ketersediaan lewat WhatsApp atau telepon.'],
                    ['3', 'Bayar lewat transfer', __('Transfer ke rekening :banks.', ['banks' => bank_names_text()])],
                    ['4', 'Kami kirim', 'Barang dikirim dengan nomor resi dan asuransi pengiriman.'],
                ] as [$no, $title, $text])
                    <li class="relative border-t border-primary/50 pt-8">
                        <span class="absolute -top-[5px] left-0 size-[9px] rotate-45 bg-primary" aria-hidden="true"></span>
                        <div class="font-display text-6xl font-semibold leading-none text-[#c9a04a] lining-nums">{{ $no }}</div>
                        <div class="mb-2 mt-3.5 text-[19px] font-semibold">{{ __($title) }}</div>
                        <p class="text-[15.5px] leading-relaxed text-neutral-content">{{ __($text) }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Kiriman terakhir --}}
    @if ($shipments->isNotEmpty())
        <section class="px-4 pb-20 pt-20 sm:px-6 lg:px-20 lg:pb-[88px] lg:pt-24">
            <div class="mx-auto max-w-[1280px]">
                <div data-reveal class="mb-7 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                    <x-section-title>{{ __('Kiriman terakhir') }}</x-section-title>
                    <a class="ks-link" href="{{ lr('shipments') }}">{{ __('Lihat semua pengiriman') }}</a>
                </div>
                <div data-reveal class="overflow-x-auto">
                    <table class="w-full min-w-[34rem] border-collapse text-left text-base">
                        <thead>
                            <tr class="text-[12.5px] uppercase tracking-[0.1em] text-neutral-content">
                                <th scope="col" class="border-b border-primary/50 py-3.5 font-semibold">{{ __('Produk') }}</th>
                                <th scope="col" class="border-b border-primary/50 py-3.5 font-semibold">{{ __('Tujuan') }}</th>
                                <th scope="col" class="border-b border-primary/50 py-3.5 font-semibold">{{ __('Pengiriman') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shipments as $shipment)
                                <tr>
                                    <td class="border-b border-primary/20 py-[18px] pr-4 font-semibold">{{ $shipment->product_name }}</td>
                                    <td class="border-b border-primary/20 py-[18px] pr-4 text-base-content/85">{{ $shipment->destination }}</td>
                                    <td class="border-b border-primary/20 py-[18px] text-base-content/85">{{ $shipment->courier }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif

    <x-wa-cta />
@endsection

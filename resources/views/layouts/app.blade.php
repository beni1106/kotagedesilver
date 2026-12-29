<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="kotagede">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Harus paling awal: skrip gerbang layar loading (hanya beranda) dimuat sebelum stylesheet apa pun agar tidak tertunda --}}
    @stack('head')
    {{-- Font dihosting sendiri (public/fonts), tanpa Google Fonts: lebih cepat dan tidak ada permintaan ke pihak ketiga. --}}
    <link rel="preload" href="{{ asset('fonts/figtree-latin-wght.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/cormorant-garamond-latin-wght.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/ks-fonts.css') }}">
    <title>@yield('title', page_title())</title>
    <meta name="description" content="@yield('description', __('Kerajinan perak Silver 925 dari Kotagede, Yogyakarta: miniatur, hiasan, tas filigri, dan perhiasan buatan pengrajin kami sendiri.'))">
    <link rel="canonical" href="{{ url()->current() }}">
    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @endif
    @php
        $idUrl = lang_url('id');
        $enUrl = lang_url('en');
    @endphp
    @if ($idUrl && $enUrl)
        <link rel="alternate" hreflang="id" href="{{ $idUrl }}">
        <link rel="alternate" hreflang="en" href="{{ $enUrl }}">
        <link rel="alternate" hreflang="x-default" href="{{ $idUrl }}">
    @endif
    <meta property="og:site_name" content="Kotagede Silver">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', page_title())">
    <meta property="og:description" content="@yield('description', __('Kerajinan perak Silver 925 dari Kotagede, Yogyakarta: miniatur, hiasan, tas filigri, dan perhiasan buatan pengrajin kami sendiri.'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'id_ID' }}">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('schema')
</head>
<body class="bg-base-100 font-sans text-base-content antialiased">
@stack('body-start')
<a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:bg-base-100 focus:px-4 focus:py-2">{{ __('Lompat ke isi halaman') }}</a>

{{-- Garis kemajuan scroll (diisi resources/js/motion.js) --}}
<div data-scroll-progress class="pointer-events-none fixed inset-x-0 top-0 z-[60] h-0.5 scale-x-0 bg-secondary" aria-hidden="true"></div>

<div class="drawer">
    <input id="nav-drawer" type="checkbox" class="drawer-toggle" aria-label="{{ __('Buka menu') }}">

    <div class="drawer-content flex min-h-screen flex-col overflow-clip">
        {{-- Header: bar ringkas, garis bawah emas. Header menempel di atas saat halaman digulir (sticky). Pencarian membuka panel (popover bawaan browser), bahasa berupa teks ID | EN. --}}
        <header data-site-header class="sticky top-0 z-30 border-b border-primary/25 bg-base-200/[0.97] shadow-[0_10px_24px_-14px_rgb(0_0_0/0.7)]">
            @php
                $navLink = 'ks-navlink relative flex h-full items-center px-[17px] text-[14.5px] font-medium text-base-content/90 after:absolute after:inset-x-[17px] after:bottom-0 after:h-px after:origin-center after:scale-x-0 after:bg-secondary after:transition-transform after:duration-200 hover:after:scale-x-100 aria-[current=page]:text-secondary aria-[current=page]:after:scale-x-100';
                $subLink = 'relative inline-flex items-center gap-1 py-1.5 text-[15px] text-base-content/90 transition-colors duration-200 hover:text-secondary focus-visible:text-secondary';
                $langLink = 'px-1 py-3 text-[13px] font-semibold tracking-wider text-neutral-content transition-colors duration-200 hover:text-secondary aria-[current=true]:text-base-content aria-[current=true]:underline aria-[current=true]:decoration-primary aria-[current=true]:underline-offset-[10px]';
            @endphp
            <div class="mx-auto grid h-[var(--header-h)] max-w-[1440px] grid-cols-[auto_1fr_auto] items-center gap-x-3 px-4 sm:px-6 lg:grid-cols-[1fr_auto_1fr] lg:px-20">
                <div class="flex items-center gap-1">
                    <label for="nav-drawer" class="grid size-11 cursor-pointer place-items-center lg:hidden" aria-label="{{ __('Buka menu') }}">
                        <x-ks-icon name="menu" class="size-6" />
                    </label>
                    <a href="{{ lr('home') }}" class="font-display text-[26px] font-semibold leading-none tracking-[0.03em] text-base-content sm:text-3xl" aria-label="Kotagede Silver, {{ __('beranda') }}">Kotagede Silver</a>
                </div>

                {{-- Menu utama (layar lebar): Produk dengan mega menu + halaman layanan --}}
                <nav aria-label="{{ __('Menu utama') }}" class="hidden h-full lg:block">
                    <ul class="flex h-full">
                        <li class="group flex items-stretch">
                            <a href="{{ lr('catalog.index') }}" aria-haspopup="true"
                               @if (request()->routeIs('*catalog.*', '*product.show')) aria-current="page" @endif
                               class="{{ $navLink }} gap-1.5 group-hover:text-secondary group-hover:after:scale-x-100 group-focus-within:text-secondary group-focus-within:after:scale-x-100">
                                {{ __('Produk') }}
                                <x-ks-icon name="chevron-down" class="size-3.5 transition-transform duration-200 group-hover:rotate-180 group-focus-within:rotate-180" />
                            </a>

                            {{-- Mega menu: muncul halus, tetap terbuka sebentar saat kursor bergeser, halaman di bawahnya diredupkan --}}
                            <div data-mega
                                 class="invisible absolute inset-x-0 top-full z-30 -translate-y-1 border-b border-primary/40 bg-base-200 opacity-0 shadow-2xl transition-[opacity,transform,visibility] delay-150 duration-200 ease-out before:pointer-events-none before:absolute before:inset-x-0 before:top-full before:h-screen before:bg-black/55 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-hover:delay-75 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-focus-within:delay-75">
                                <div class="mx-auto flex max-w-[1440px] flex-wrap gap-x-14 gap-y-8 px-20 py-10">
                                    @foreach (\App\Models\Category::GROUPS as $key => $label)
                                        @php $items = $menuGroups[$key] ?? collect(); @endphp
                                        @continue($items->isEmpty())
                                        <div class="min-w-52">
                                            <div class="mb-3 border-b border-primary/30 pb-2 font-display text-xl font-semibold text-secondary">{{ __($label) }}</div>
                                            <ul>
                                                @foreach ($items as $cat)
                                                    <li><a class="{{ $subLink }}" href="{{ lr('catalog.category', ['category' => $cat]) }}">{{ $cat->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                    <div class="min-w-52">
                                        <div class="mb-3 border-b border-primary/30 pb-2 font-display text-xl font-semibold text-secondary">{{ __('Lainnya') }}</div>
                                        <ul>
                                            <li><a class="{{ $subLink }} group/sub font-semibold" href="{{ lr('catalog.index') }}">{{ __('Semua produk') }} <x-ks-icon name="chevron-right" class="size-3.5 transition-transform duration-200 group-hover/sub:translate-x-0.5" /></a></li>
                                            <li><a class="{{ $subLink }}" target="_blank" rel="noopener" href="{{ wa_link(__('Halo, saya ingin pesan produk custom')) }}">{{ __('Pesan custom') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="flex items-stretch"><a class="{{ $navLink }}" @if (request()->routeIs('*page.cara-belanja')) aria-current="page" @endif href="{{ lr('page.cara-belanja') }}">{{ __('Cara Belanja') }}</a></li>
                        <li class="flex items-stretch"><a class="{{ $navLink }}" @if (request()->routeIs('*page.pembayaran')) aria-current="page" @endif href="{{ lr('page.pembayaran') }}">{{ __('Pembayaran') }}</a></li>
                        <li class="flex items-stretch"><a class="{{ $navLink }}" @if (request()->routeIs('*page.pengiriman')) aria-current="page" @endif href="{{ lr('page.pengiriman') }}">{{ __('Pengiriman') }}</a></li>
                        <li class="flex items-stretch"><a class="{{ $navLink }}" @if (request()->routeIs('*faq')) aria-current="page" @endif href="{{ lr('faq') }}">{{ __('FAQ') }}</a></li>
                        <li class="flex items-stretch"><a class="{{ $navLink }}" @if (request()->routeIs('*contact')) aria-current="page" @endif href="{{ lr('contact') }}">{{ __('Hubungi Kami') }}</a></li>
                    </ul>
                </nav>

                <div class="flex items-center justify-end gap-1 sm:gap-3 lg:gap-5">
                    <button type="button" popovertarget="cari-panel" class="grid size-11 place-items-center text-base-content transition-colors hover:text-secondary" aria-label="{{ __('Cari produk') }}">
                        <x-ks-icon name="search" class="size-5" />
                    </button>
                    <div class="hidden items-center gap-1.5 lg:flex" role="group" aria-label="{{ __('Bahasa') }}">
                        <a href="{{ $idUrl ?? route('home') }}" hreflang="id" lang="id" title="Bahasa Indonesia" class="{{ $langLink }}" @if (app()->getLocale() === 'id') aria-current="true" @endif>ID</a>
                        <span class="text-primary/70" aria-hidden="true">|</span>
                        <a href="{{ $enUrl ?? route('en.home') }}" hreflang="en" lang="en" title="English" class="{{ $langLink }}" @if (app()->getLocale() === 'en') aria-current="true" @endif>EN</a>
                    </div>
                    <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-ghost ks-btn-sm" aria-label="{{ __('Chat WhatsApp') }}">
                        <x-ks-icon name="whatsapp" class="size-[18px] text-secondary" />
                        <span class="hidden sm:inline">{{ __('Chat WhatsApp') }}</span>
                    </a>
                </div>
            </div>

            {{-- Panel pencarian --}}
            <div id="cari-panel" popover class="ks-search-panel">
                <form action="{{ lr('catalog.index') }}" method="get" role="search" class="mx-auto flex max-w-3xl gap-3">
                    <label for="cari" class="sr-only">{{ __('Cari produk') }}</label>
                    <input id="cari" type="search" name="q" autofocus value="{{ is_string(request()->query('q')) ? request()->query('q') : '' }}" placeholder="{{ __('Cari nama produk atau kode produk') }}" class="input input-lg w-full flex-1 border-primary/50 bg-base-100">
                    <button type="submit" class="ks-btn ks-btn-gold"><x-ks-icon name="search" class="size-[18px]" /><span class="hidden sm:inline">{{ __('Cari') }}</span></button>
                </form>
            </div>
        </header>

        <main id="isi" class="flex-1">
            @yield('content')
        </main>

        {{-- Footer: siluet Tugu dan pendopo dalam garis emas --}}
        <footer class="bg-base-200 text-neutral-content">
            <div class="flex justify-center px-6 pt-2 text-primary">
                <x-ornament.tugu class="h-auto w-[440px] max-w-full" />
            </div>
            @php $footHead = 'mb-1 font-display text-[21px] font-semibold leading-tight text-base-content'; @endphp
            <div class="border-t border-primary/35">
                <div class="mx-auto grid max-w-[1440px] gap-x-11 gap-y-10 px-6 pb-12 pt-14 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1.3fr_1fr_2fr] lg:px-20">
                    <div class="flex flex-col gap-3">
                        <span class="font-display text-3xl font-semibold tracking-[0.03em] text-base-content">Kotagede Silver</span>
                        <p class="max-w-xs text-[14.5px] leading-relaxed">{{ setting('tagline', __('Manufaktur dan Ritel Kerajinan Perak Kotagede - Yogyakarta')) }}. {{ __('Di bawah naungan') }} {{ setting('company', 'UD. LA Silver') }}.</p>
                        <div class="mt-2 flex gap-2">
                            @php $soc = 'grid size-11 place-items-center border border-primary/50 text-base-content transition-colors duration-200 hover:border-primary hover:bg-primary hover:text-primary-content'; @endphp
                            <a class="{{ $soc }}" target="_blank" rel="noopener" href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" aria-label="WhatsApp"><x-ks-icon name="whatsapp" class="size-5" /></a>
                            @if (setting('instagram')) <a class="{{ $soc }}" target="_blank" rel="noopener" href="{{ setting('instagram') }}" aria-label="Instagram"><x-ks-icon name="instagram" class="size-5" /></a> @endif
                            @if (setting('facebook')) <a class="{{ $soc }}" target="_blank" rel="noopener" href="{{ setting('facebook') }}" aria-label="Facebook"><x-ks-icon name="facebook" class="size-5" /></a> @endif
                        </div>
                    </div>

                    <div class="flex flex-col gap-2.5 text-[14.5px]">
                        <span class="{{ $footHead }}">{{ __('Perusahaan') }}</span>
                        <a class="ks-navlink" href="{{ lr('page.tentang-kami') }}">{{ __('Tentang kami') }}</a>
                        <a class="ks-navlink" href="{{ lr('articles.index') }}">{{ __('Artikel') }}</a>
                        <a class="ks-navlink" href="{{ lr('testimonials') }}">{{ __('Testimonial') }}</a>
                        <a class="ks-navlink" href="{{ lr('page.perizinan') }}">{{ __('Perizinan resmi') }}</a>
                    </div>

                    <div class="flex flex-col gap-2.5 text-[14.5px]">
                        <span class="{{ $footHead }}">{{ __('Layanan pelanggan') }}</span>
                        <a class="ks-navlink" href="{{ lr('page.cara-belanja') }}">{{ __('Cara belanja') }}</a>
                        <a class="ks-navlink" href="{{ lr('page.pembayaran') }}">{{ __('Pembayaran') }}</a>
                        <a class="ks-navlink" href="{{ lr('page.pengiriman') }}">{{ __('Pengiriman') }}</a>
                        <a class="ks-navlink" href="{{ lr('faq') }}">{{ __('FAQ') }}</a>
                        <a class="ks-navlink" href="{{ lr('contact') }}">{{ __('Hubungi kami') }}</a>
                    </div>

                    <div class="flex flex-col gap-2.5 text-[14.5px]">
                        <span class="{{ $footHead }}">{{ __('Kategori') }}</span>
                        @foreach (collect($menuGroups)->flatten() as $cat)
                            <a class="ks-navlink" href="{{ lr('catalog.category', ['category' => $cat]) }}">{{ $cat->name }}</a>
                        @endforeach
                        <a class="ks-navlink" href="{{ lr('catalog.index') }}">{{ __('Semua produk') }}</a>
                    </div>

                    <div class="flex flex-col gap-2.5 text-[14.5px] leading-relaxed">
                        <span class="{{ $footHead }}">{{ __('Showroom') }}</span>
                        <span>{!! nl2br(e(setting('address', ''))) !!}</span>
                        <span>{{ __('Telepon & SMS') }}: {{ setting('phone') }}<br>{{ setting('email') }}</span>
                    </div>
                </div>
            </div>
            <div class="border-t border-primary/20">
                <div class="mx-auto flex max-w-[1440px] flex-wrap justify-between gap-x-8 gap-y-2 px-6 py-5 text-[13px] lg:px-20">
                    <span>{{ __('Transfer bank') }}: {{ implode(' · ', bank_names()) }} &nbsp;|&nbsp; {{ __('Kurir') }}: {{ setting('couriers', config('site.couriers')) }}</span>
                    <span>© 2010–{{ date('Y') }} KotagedeSilver.com</span>
                </div>
            </div>
        </footer>
    </div>

    {{-- Menu untuk ponsel dan tablet --}}
    <div class="drawer-side z-50">
        <label for="nav-drawer" aria-label="{{ __('Tutup menu') }}" class="drawer-overlay"></label>
        <ul class="menu min-h-full w-80 border-r border-primary/30 bg-base-200 p-4 text-base">
            <li class="menu-title">{{ __('Produk') }}</li>
            @foreach (\App\Models\Category::GROUPS as $key => $label)
                @php $items = $menuGroups[$key] ?? collect(); @endphp
                @continue($items->isEmpty())
                <li>
                    <details>
                        <summary>{{ __($label) }}</summary>
                        <ul>
                            @foreach ($items as $cat)
                                <li><a href="{{ lr('catalog.category', ['category' => $cat]) }}">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </details>
                </li>
            @endforeach
            <li><a href="{{ lr('catalog.index') }}">{{ __('Semua produk') }}</a></li>
            <li class="menu-title mt-4">{{ __('Informasi') }}</li>
            <li><a href="{{ lr('page.cara-belanja') }}">{{ __('Cara Belanja') }}</a></li>
            <li><a href="{{ lr('page.pembayaran') }}">{{ __('Pembayaran') }}</a></li>
            <li><a href="{{ lr('page.pengiriman') }}">{{ __('Pengiriman') }}</a></li>
            <li><a href="{{ lr('faq') }}">{{ __('FAQ') }}</a></li>
            <li><a href="{{ lr('contact') }}">{{ __('Hubungi Kami') }}</a></li>
            <li><a target="_blank" rel="noopener" href="{{ wa_link(__('Halo, saya ingin pesan produk custom')) }}">{{ __('Pesan Custom') }}</a></li>
            <li><a href="{{ lr('articles.index') }}">{{ __('Artikel') }}</a></li>
            <li><a href="{{ lr('testimonials') }}">{{ __('Testimonial') }}</a></li>
            <li class="menu-title mt-4">{{ __('Bahasa') }}</li>
            <li><a href="{{ $idUrl ?? route('home') }}" hreflang="id" lang="id" @class(['menu-active' => app()->getLocale() === 'id'])>ID · Indonesia</a></li>
            <li><a href="{{ $enUrl ?? route('en.home') }}" hreflang="en" lang="en" @class(['menu-active' => app()->getLocale() === 'en'])>EN · English</a></li>
        </ul>
    </div>
</div>
</body>
</html>
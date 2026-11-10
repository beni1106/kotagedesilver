<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="kotagede">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Font dihosting sendiri (public/fonts), tanpa Google Fonts: lebih cepat dan tidak ada permintaan ke pihak ketiga. --}}
    <link rel="preload" href="{{ asset('fonts/figtree-latin-wght.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/bodoni-moda-latin-opsz.woff2') }}" as="font" type="font/woff2" crossorigin>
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
<a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:bg-base-100 focus:px-4 focus:py-2">{{ __('Lompat ke isi halaman') }}</a>

<div class="drawer">
    <input id="nav-drawer" type="checkbox" class="drawer-toggle" aria-label="{{ __('Buka menu') }}">

    <div class="drawer-content flex min-h-screen flex-col">
        {{-- Header --}}
        <header class="relative border-b border-base-300 bg-base-100">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-8 gap-y-4 px-6 py-5">
                <label for="nav-drawer" class="btn btn-ghost btn-square lg:hidden" aria-label="{{ __('Buka menu') }}">
                    <x-ks-icon name="menu" class="size-6" />
                </label>

                <a href="{{ lr('home') }}" class="flex flex-col gap-0.5" aria-label="Kotagede Silver, {{ __('beranda') }}">
                    <span class="font-display text-2xl font-semibold leading-none tracking-[0.14em] sm:text-3xl">KOTAGEDE SILVER</span>
                    <span class="text-[11px] uppercase tracking-[0.2em] text-base-content/70">{{ __('Perak 925 · Yogyakarta') }}</span>
                </a>

                <form action="{{ lr('catalog.index') }}" method="get" role="search" class="order-last flex w-full flex-1 lg:order-none lg:mx-auto lg:max-w-lg">
                    <div class="join w-full">
                        <label for="cari" class="sr-only">{{ __('Cari produk') }}</label>
                        <input id="cari" type="search" name="q" value="{{ is_string(request()->query('q')) ? request()->query('q') : '' }}" placeholder="{{ __('Cari nama produk atau kode produk') }}" class="input join-item w-full">
                        <button type="submit" class="btn btn-primary join-item" aria-label="{{ __('Cari') }}"><x-ks-icon name="search" /></button>
                    </div>
                </form>

                <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="btn btn-accent ml-auto lg:ml-0">
                    <x-ks-icon name="whatsapp" class="size-[18px]" />
                    <span class="hidden sm:inline">{{ __('Chat WhatsApp') }}</span>
                </a>
            </div>

            {{-- Menu utama (layar lebar): Produk dengan mega menu + halaman layanan + pilihan bahasa --}}
            <nav aria-label="{{ __('Menu utama') }}" class="hidden border-t border-base-300 lg:block">
                @php
                    // Tautan menu utama: garis bawah tumbuh dari tengah saat hover, tetap tampil di halaman aktif
                    $navLink = 'relative flex h-[52px] items-center px-[18px] text-[13px] font-semibold uppercase tracking-wider transition-colors duration-200 hover:text-primary after:absolute after:inset-x-[18px] after:bottom-0 after:h-0.5 after:origin-center after:scale-x-0 after:bg-primary after:transition-transform after:duration-200 hover:after:scale-x-100 aria-[current=page]:after:scale-x-100';
                    // Tautan di dalam dropdown: garis bawah tumbuh dari kiri
                    $subLink = 'relative inline-flex items-center gap-1 py-1.5 text-[15px] transition-colors duration-200 hover:text-primary focus-visible:text-primary after:absolute after:bottom-1 after:left-0 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-current after:transition-transform after:duration-200 hover:after:scale-x-100 focus-visible:after:scale-x-100';
                @endphp
                <div class="mx-auto grid max-w-7xl grid-cols-[1fr_auto_1fr] items-center px-6">
                    <div aria-hidden="true"></div>

                    <ul class="flex flex-wrap justify-center">
                        <li class="group flex items-stretch">
                            <a href="{{ lr('catalog.index') }}" aria-haspopup="true"
                               @if (request()->routeIs('*catalog.*', '*product.show')) aria-current="page" @endif
                               class="{{ $navLink }} gap-1.5 group-hover:text-primary group-hover:after:scale-x-100 group-focus-within:text-primary group-focus-within:after:scale-x-100">
                                {{ __('Produk') }}
                                <x-ks-icon name="chevron-down" class="size-3.5 transition-transform duration-200 group-hover:rotate-180 group-focus-within:rotate-180" />
                            </a>

                            {{-- Mega menu: muncul halus, tetap terbuka sebentar saat kursor bergeser, halaman di bawahnya diredupkan --}}
                            <div data-mega
                                 class="invisible absolute inset-x-0 top-full z-30 -translate-y-1 border-y border-base-300 bg-base-100 opacity-0 shadow-xl transition-[opacity,transform,visibility] delay-150 duration-200 ease-out before:pointer-events-none before:absolute before:inset-x-0 before:top-full before:h-screen before:bg-neutral/30 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-hover:delay-75 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-focus-within:delay-75">
                                <div class="mx-auto flex max-w-7xl flex-wrap gap-x-14 gap-y-8 px-6 py-8">
                                    @foreach (\App\Models\Category::GROUPS as $key => $label)
                                        @php $items = $menuGroups[$key] ?? collect(); @endphp
                                        @continue($items->isEmpty())
                                        <div class="min-w-52">
                                            <div class="mb-3 border-b border-base-300 pb-2 text-xs font-semibold uppercase tracking-widest text-base-content/70">{{ __($label) }}</div>
                                            <ul>
                                                @foreach ($items as $cat)
                                                    <li><a class="{{ $subLink }}" href="{{ lr('catalog.category', ['category' => $cat]) }}">{{ $cat->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                    <div class="min-w-52">
                                        <div class="mb-3 border-b border-base-300 pb-2 text-xs font-semibold uppercase tracking-widest text-base-content/70">{{ __('Lainnya') }}</div>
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

                    {{-- Pilihan bahasa dengan bendera --}}
                    @php
                        $langLink = 'group/lang relative inline-flex items-center gap-1.5 px-2.5 py-3 text-[13px] font-semibold tracking-wider transition-colors duration-200 hover:text-primary after:absolute after:inset-x-2.5 after:bottom-1 after:h-0.5 after:origin-center after:scale-x-0 after:bg-primary after:transition-transform after:duration-200 hover:after:scale-x-100 aria-[current=true]:after:scale-x-100';
                    @endphp
                    <div class="flex items-center justify-self-end" role="group" aria-label="{{ __('Bahasa') }}">
                        <a href="{{ $idUrl ?? route('home') }}" hreflang="id" lang="id" title="Bahasa Indonesia" class="{{ $langLink }}" @if (app()->getLocale() === 'id') aria-current="true" @endif>
                            <x-flag name="id" class="h-3.5 w-5 transition-transform duration-200 group-hover/lang:scale-110" /> ID
                        </a>
                        <a href="{{ $enUrl ?? route('en.home') }}" hreflang="en" lang="en" title="English" class="{{ $langLink }}" @if (app()->getLocale() === 'en') aria-current="true" @endif>
                            <x-flag name="en" class="h-3.5 w-5 transition-transform duration-200 group-hover/lang:scale-110" /> EN
                        </a>
                    </div>
                </div>
            </nav>
        </header>

        <main id="isi" class="flex-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="bg-neutral text-neutral-content">
            <div class="mx-auto flex max-w-7xl flex-wrap gap-x-12 gap-y-10 px-6 pb-10 pt-16">
                <div class="flex min-w-64 flex-[2] flex-col gap-3">
                    <span class="font-display text-2xl font-semibold tracking-[0.14em] text-white">KOTAGEDE SILVER</span>
                    <p class="max-w-xs text-sm leading-relaxed">{{ setting('tagline', __('Manufaktur dan Ritel Kerajinan Perak Kotagede - Yogyakarta')) }}. {{ __('Di bawah naungan') }} {{ setting('company', 'UD. LA Silver') }}.</p>
                    <div class="mt-2 flex gap-2">
                        @php $soc = 'grid size-10 place-items-center border border-white/25 text-white transition-colors duration-200 hover:border-white hover:bg-white hover:text-neutral'; @endphp
                        <a class="{{ $soc }}" target="_blank" rel="noopener" href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" aria-label="WhatsApp"><x-ks-icon name="whatsapp" class="size-5" /></a>
                        @if (setting('instagram')) <a class="{{ $soc }}" target="_blank" rel="noopener" href="{{ setting('instagram') }}" aria-label="Instagram"><x-ks-icon name="instagram" class="size-5" /></a> @endif
                        @if (setting('facebook')) <a class="{{ $soc }}" target="_blank" rel="noopener" href="{{ setting('facebook') }}" aria-label="Facebook"><x-ks-icon name="facebook" class="size-5" /></a> @endif
                    </div>
                </div>

                <div class="flex min-w-40 flex-1 flex-col gap-2.5 text-sm">
                    <span class="text-xs font-semibold uppercase tracking-wider text-white">{{ __('Perusahaan') }}</span>
                    <a class="hover:underline" href="{{ lr('page.tentang-kami') }}">{{ __('Tentang kami') }}</a>
                    <a class="hover:underline" href="{{ lr('articles.index') }}">{{ __('Artikel') }}</a>
                    <a class="hover:underline" href="{{ lr('testimonials') }}">{{ __('Testimonial') }}</a>
                    <a class="hover:underline" href="{{ lr('page.perizinan') }}">{{ __('Perizinan resmi') }}</a>
                </div>

                <div class="flex min-w-40 flex-1 flex-col gap-2.5 text-sm">
                    <span class="text-xs font-semibold uppercase tracking-wider text-white">{{ __('Layanan pelanggan') }}</span>
                    <a class="hover:underline" href="{{ lr('page.cara-belanja') }}">{{ __('Cara belanja') }}</a>
                    <a class="hover:underline" href="{{ lr('page.pembayaran') }}">{{ __('Pembayaran') }}</a>
                    <a class="hover:underline" href="{{ lr('page.pengiriman') }}">{{ __('Pengiriman') }}</a>
                    <a class="hover:underline" href="{{ lr('faq') }}">{{ __('FAQ') }}</a>
                    <a class="hover:underline" href="{{ lr('contact') }}">{{ __('Hubungi kami') }}</a>
                </div>

                <div class="flex min-w-40 flex-1 flex-col gap-2.5 text-sm">
                    <span class="text-xs font-semibold uppercase tracking-wider text-white">{{ __('Kategori') }}</span>
                    @foreach (collect($menuGroups)->flatten() as $cat)
                        <a class="hover:underline" href="{{ lr('catalog.category', ['category' => $cat]) }}">{{ $cat->name }}</a>
                    @endforeach
                    <a class="hover:underline" href="{{ lr('catalog.index') }}">{{ __('Semua produk') }}</a>
                </div>

                <div class="flex min-w-60 flex-[2] flex-col gap-2.5 text-sm leading-relaxed">
                    <span class="text-xs font-semibold uppercase tracking-wider text-white">{{ __('Showroom') }}</span>
                    <span>{!! nl2br(e(setting('address', ''))) !!}</span>
                    <span>{{ __('Telepon & SMS') }}: {{ setting('phone') }}<br>{{ setting('email') }}</span>
                </div>
            </div>
            <div class="border-t border-white/15">
                <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-x-8 gap-y-2 px-6 py-5 text-[13px] text-neutral-content/80">
                    <span>{{ __('Transfer bank') }}: {{ implode(' · ', bank_names()) }} &nbsp;|&nbsp; {{ __('Kurir') }}: {{ setting('couriers', config('site.couriers')) }}</span>
                    <span>© 2010–{{ date('Y') }} KotagedeSilver.com</span>
                </div>
            </div>
        </footer>
    </div>

    {{-- Menu untuk ponsel dan tablet --}}
    <div class="drawer-side z-50">
        <label for="nav-drawer" aria-label="{{ __('Tutup menu') }}" class="drawer-overlay"></label>
        <ul class="menu min-h-full w-80 bg-base-100 p-4 text-base">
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
            <li><a href="{{ $idUrl ?? route('home') }}" hreflang="id" lang="id" @class(['menu-active' => app()->getLocale() === 'id'])><x-flag name="id" class="h-3.5 w-5" /> Indonesia</a></li>
            <li><a href="{{ $enUrl ?? route('en.home') }}" hreflang="en" lang="en" @class(['menu-active' => app()->getLocale() === 'en'])><x-flag name="en" class="h-3.5 w-5" /> English</a></li>
        </ul>
    </div>
</div>
</body>
</html>
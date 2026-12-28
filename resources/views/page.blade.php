@extends('layouts.app')

@section('title', page_title($page->title))
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags((string) $page->body)), 155))

@section('content')
    @php
        $body = safe_html($page->body);
        // Cara Belanja tampil sebagai cerita bila isinya memuat daftar bernomor; halaman lain rata tengah biasa.
        $story = $page->slug === 'cara-belanja' ? \App\Support\PageStory::parse($body) : null;
        $stepIcons = ['search', 'whatsapp', 'banknotes', 'truck'];
        $banks = collect();
        $services = collect();
        if ($page->slug === 'pengiriman') {
            // Satu paket per baris: Nama | Kepanjangan | Estimasi | Keterangan | standar
            $services = collect(preg_split('/\R/', (string) setting('shipping_services', '')))
                ->map(fn ($line) => array_map('trim', explode('|', $line)))
                ->filter(fn ($cols) => count($cols) >= 4 && $cols[0] !== '')
                ->values();
        }
        if ($page->slug === 'pembayaran') {
            $banks = collect(preg_split('/\R/', (string) setting('banks', '')))
                ->map(fn ($line) => array_map('trim', explode('|', $line)))
                ->filter(fn ($cols) => count($cols) >= 3 && $cols[0] !== '')
                ->values();
        }
    @endphp

    @if ($story)
        @php $total = count($story['steps']); @endphp
        {{-- Cara Belanja sebagai onboarding bertahap, selebar dan setinggi layar (bukan kartu), seluruh isinya rata tengah: satu langkah per layar,
             Lanjut/Kembali, panah keyboard, swipe, diakhiri layar "Selesai". Latarnya sama dengan hero beranda (Batik Kawung tipis). Saat berganti langkah, kereta kuda dari hero
             beranda melaju melintasi panggung (Lanjut ke kanan, Kembali ke kiri). Langkah diambil dari daftar bernomor di admin; geraknya di
             resources/js/motion.js (initOnboarding). --}}
        @php $icons = ['search', 'whatsapp', 'banknotes', 'truck', 'box', 'gem']; @endphp
        <section data-onboard class="ks-onb relative isolate overflow-clip border-y border-primary/25" aria-label="{{ $page->title }}">
            <div class="ks-kawung" aria-hidden="true"></div>
            <div class="ks-onb-inner relative flex w-full flex-col">
                <header class="ks-onb-wrap ks-onb-head">
                    <nav class="breadcrumbs py-0 text-sm text-neutral-content" aria-label="{{ __('Jejak halaman') }}">
                        <ul><li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li><li>{{ $page->title }}</li></ul>
                    </nav>
                    <h1 class="mt-2 font-display text-3xl font-semibold leading-none md:text-5xl">{{ $page->title }}</h1>
                    @if ($story['intro'] !== '')
                        <div class="mx-auto mt-2 line-clamp-2 max-w-xl text-[15px] italic leading-relaxed text-neutral-content sm:line-clamp-none [&_p]:m-0">{!! safe_html($story['intro']) !!}</div>
                    @endif
                </header>

                <div class="ks-onb-top ks-onb-wrap">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-secondary" aria-live="polite">
                        <span data-onb-step-label>{{ __('Langkah') }} <span data-onb-current class="lining-nums">1</span> / {{ $total }}</span>
                        <span data-onb-done-label hidden>{{ __('Selesai') }}</span>
                    </p>
                    <ol class="flex w-48 gap-2 sm:w-64">
                        @for ($i = 1; $i <= $total + 1; $i++)
                            <li class="flex-1">
                                <button type="button" data-onb-dot class="ks-onb-dot" aria-label="{{ $i <= $total ? __('Ke langkah :n', ['n' => $i]) : __('Selesai') }}">
                                    <span class="ks-onb-track"><span class="ks-onb-fill"></span></span>
                                </button>
                            </li>
                        @endfor
                    </ol>
                </div>

                <div data-onb-stage class="ks-onb-stage">
                    @foreach ($story['steps'] as $step)
                        <section data-onb-slide class="ks-onb-slide" aria-label="{{ __('Langkah') }} {{ $loop->iteration }}">
                            <div class="ks-onb-copy">
                                <span data-onb-pop class="ks-onb-gem" aria-hidden="true"><span><x-ks-icon :name="$icons[$loop->index % count($icons)]" class="size-7 md:size-8" /></span></span>
                                <div data-onb-pop class="ks-onb-text font-display font-medium{{ mb_strlen(strip_tags($step)) > 70 ? ' is-long' : '' }}">{!! safe_html($step) !!}</div>
                            </div>
                        </section>
                    @endforeach

                    {{-- Layar terakhir: penutup dari admin dan ajakan bertindak --}}
                    <section data-onb-slide class="ks-onb-slide" aria-label="{{ __('Selesai') }}">
                        <div class="ks-onb-copy">
                            <span data-onb-pop class="ks-onb-gem" aria-hidden="true"><span><x-ks-icon name="check" class="size-7 md:size-8" /></span></span>
                            <h2 data-onb-pop class="font-display text-4xl font-semibold leading-tight md:text-6xl">{{ __('Anda siap berbelanja') }}</h2>
                            <div data-onb-pop class="prose-ks mx-auto mt-3 max-w-xl text-base md:mt-4 md:text-lg">
                                @if ($story['outro'] !== '')
                                    {!! safe_html($story['outro']) !!}
                                @else
                                    <p>{{ __('Selamat berbelanja di Kotagede Silver.') }}</p>
                                @endif
                            </div>
                            <div data-onb-pop class="mt-5 flex flex-wrap justify-center gap-3 md:mt-7">
                                <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-gold"><x-ks-icon name="whatsapp" class="size-[18px]" /> {{ __('Tanya lewat WhatsApp') }}</a>
                                <a href="{{ lr('catalog.index') }}" class="ks-btn ks-btn-ghost">{{ __('Lihat produk') }}</a>
                            </div>
                            <button type="button" data-onb-pop data-onb-restart class="ks-link mt-4 text-[15px] md:mt-6">{{ __('Mulai dari awal') }}</button>
                        </div>
                    </section>

                    {{-- Kereta kuda dari hero beranda (aset dan ukuran yang sama): melintas saat berganti langkah. Tersembunyi sampai dipakai. --}}
                    <div data-onb-carriage class="ks-onb-carriage" aria-hidden="true">
                        <div data-onb-bob>
                            <img src="{{ asset('images/kereta-kencana-5-kuda.webp') }}" width="1883" height="764" alt="" decoding="async" loading="lazy">
                        </div>
                    </div>
                </div>

                <div class="ks-onb-controls ks-onb-wrap">
                    <button type="button" data-onb-prev class="ks-btn ks-btn-ghost disabled:pointer-events-none disabled:opacity-35"><x-ks-icon name="chevron-left" class="size-4" /> {{ __('Kembali') }}</button>
                    <button type="button" data-onb-next data-label-next="{{ __('Lanjut') }}" data-label-last="{{ __('Selesai') }}" class="ks-btn ks-btn-gold"><span data-onb-next-text>{{ __('Lanjut') }}</span> <x-ks-icon name="arrow-right" class="size-4" /></button>
                </div>
            </div>
        </section>
    @elseif ($banks->isNotEmpty())
        {{-- Pembayaran: isi dari admin sebagai pembuka, rekening sebagai kartu (bukan tabel, supaya nyaman di ponsel), lalu langkah sesudah transfer --}}
        <div class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
            <x-page-header :title="$page->title" />

            @if (trim(strip_tags($body)) !== '')
                <div data-reveal class="prose-ks prose-ks-center mb-14 text-lg">{!! $body !!}</div>
            @endif

            <div data-reveal class="mb-7 flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                <x-section-title size="text-3xl md:text-4xl">{{ __('Rekening transfer') }}</x-section-title>
                <p class="text-[15px] text-neutral-content">{{ __('Pastikan nama penerima dan nomor rekening sudah benar sebelum transfer.') }}</p>
            </div>

            <div data-reveal-group data-reveal-stagger="0.13" class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($banks as $bank)
                    <article class="ks-card-soft flex flex-col p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="font-display text-4xl font-semibold leading-none">{{ $bank[0] }}</h3>
                                <p class="mt-2 text-sm text-neutral-content">{{ __('Cabang') }}: {{ ($bank[3] ?? '') !== '' ? $bank[3] : '-' }}</p>
                            </div>
                            <x-ks-icon name="banknotes" class="size-7 flex-none text-secondary" />
                        </div>

                        <div class="mb-7 mt-9">
                            <div class="text-xs font-semibold uppercase tracking-[0.14em] text-neutral-content">{{ __('Nomor rekening') }}</div>
                            <div class="mt-2 break-all font-display text-[1.7rem] font-semibold leading-tight tracking-wide text-secondary lining-nums tabular-nums">{{ $bank[2] }}</div>
                        </div>

                        <div class="mt-auto flex items-end justify-between gap-4 border-t border-primary/25 pt-5">
                            <div class="min-w-0">
                                <div class="text-xs font-semibold uppercase tracking-[0.14em] text-neutral-content">{{ __('Atas nama') }}</div>
                                <div class="mt-1 truncate font-semibold">{{ $bank[1] }}</div>
                            </div>
                            <button type="button" data-copy="{{ preg_replace('/\D+/', '', $bank[2]) }}" data-copied-label="{{ __('Tersalin') }}" class="ks-btn ks-btn-ghost ks-btn-sm ks-copy flex-none" aria-live="polite">
                                <x-ks-icon name="copy" class="size-4" />
                                <span data-copy-label>{{ __('Salin') }}</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Sesudah transfer --}}
            <div class="mt-20">
                <x-section-title data-reveal size="text-3xl md:text-4xl" class="mb-10">{{ __('Setelah transfer') }}</x-section-title>
                <ol data-reveal-group data-reveal-stagger="0.16" class="grid gap-x-10 gap-y-10 md:grid-cols-3">
                    @foreach ([
                        ['Transfer', 'Kirim sesuai total pesanan ke salah satu rekening di atas.'],
                        ['Konfirmasi lewat WhatsApp', 'Kirim bukti transfer dan kode produk agar pesanan segera kami proses.'],
                        ['Kami proses dan kirim', 'Pesanan dikemas dan dikirim dengan nomor resi dan asuransi.'],
                    ] as [$stepTitle, $stepText])
                        <li class="relative border-t border-primary/50 pt-8">
                            <span class="absolute -top-[5px] left-0 size-[9px] rotate-45 bg-primary" aria-hidden="true"></span>
                            <div class="font-display text-6xl font-semibold leading-none text-[#c9a04a] lining-nums">{{ $loop->iteration }}</div>
                            <div class="mb-2 mt-3.5 text-[19px] font-semibold">{{ __($stepTitle) }}</div>
                            <p class="text-[15.5px] leading-relaxed text-neutral-content">{{ __($stepText) }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div data-reveal class="mt-16 flex flex-wrap justify-center gap-3">
                <a href="{{ wa_link(__('Halo, saya sudah transfer dan ingin konfirmasi pembayaran')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-gold"><x-ks-icon name="whatsapp" class="size-[18px]" /> {{ __('Konfirmasi lewat WhatsApp') }}</a>
                <a href="{{ lr('catalog.index') }}" class="ks-btn ks-btn-ghost">{{ __('Lihat produk') }}</a>
            </div>
        </div>
    @elseif ($services->isNotEmpty())
        {{-- Pengiriman: isi pembuka dari admin, paket layanan sebagai tiga kolom (paket andalan disorot), bobot volumetrik, lalu bukti kiriman terakhir --}}
        @php
            $couriers = array_filter(array_map('trim', explode('·', (string) setting('couriers', ''))));
            $parts = preg_split('/(?=<h2)/i', $body, 2);
            $lead = $parts[0];
            $more = $parts[1] ?? '';
        @endphp
        <div class="relative overflow-clip">
            <div class="ks-kawung-soft" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-6xl px-4 pb-24 sm:px-6">
                <x-page-header :title="$page->title">
                    <div class="mx-auto mt-8 max-w-2xl text-lg leading-relaxed text-neutral-content [&_p]:m-0">{!! $lead !!}</div>
                </x-page-header>

                {{-- Tiga jaminan singkat --}}
                <ul data-reveal-group data-reveal-stagger="0.12" class="mb-20 grid gap-px border border-primary/30 bg-primary/25 sm:grid-cols-3">
                    @foreach ([
                        ['globe', 'Seluruh Indonesia dan luar negeri', implode(' · ', $couriers)],
                        ['search', 'Nomor resi untuk setiap pesanan', 'Paket bisa Anda lacak sendiri.'],
                        ['shield', 'Diasuransikan', 'Untuk menghindari kerusakan dan kehilangan.'],
                    ] as [$icon, $title, $text])
                        <li class="flex items-start gap-4 bg-base-100 p-6">
                            <x-ks-icon :name="$icon" class="mt-0.5 size-7 flex-none text-secondary" />
                            <div>
                                <div class="font-semibold">{{ __($title) }}</div>
                                <p class="mt-1 text-[15px] text-neutral-content">{{ __($text) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                {{-- Paket layanan JNE --}}
                <div data-reveal class="mb-8 flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                    <x-section-title size="text-3xl md:text-4xl">{{ __('Paket layanan JNE') }}</x-section-title>
                    <p class="text-[15px] text-neutral-content">{{ __('Pilih sesuai kebutuhan Anda; kami bantu hitung ongkirnya lewat WhatsApp.') }}</p>
                </div>
                <div data-reveal-group data-reveal-stagger="0.13" class="grid gap-5 md:grid-cols-3">
                    @foreach ($services as $svc)
                        @php $std = ($svc[4] ?? '') === 'standar'; @endphp
                        <article class="ks-card-soft relative flex flex-col p-7 {{ $std ? 'border-primary shadow-[0_0_0_1px_var(--color-primary)]' : '' }}">
                            @if ($std)
                                <span class="absolute -top-3 left-7 bg-primary px-3 py-1 text-xs font-semibold uppercase tracking-[0.14em] text-primary-content">{{ __('Paket andalan kami') }}</span>
                            @endif
                            <h3 class="font-display text-5xl font-semibold leading-none {{ $std ? 'ks-gold-text' : '' }}">{{ $svc[0] }}</h3>
                            <p class="mt-2 text-sm text-neutral-content">{{ $svc[1] }}</p>
                            <div class="mt-8 flex items-start gap-3 border-t border-primary/25 pt-5">
                                <x-ks-icon name="clock" class="mt-0.5 size-5 flex-none text-secondary" />
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-[0.14em] text-neutral-content">{{ __('Estimasi tiba') }}</div>
                                    <div class="mt-1 font-display text-2xl font-semibold leading-snug text-secondary lining-nums">{{ $svc[2] }}</div>
                                </div>
                            </div>
                            <p class="mt-5 text-[15.5px] leading-relaxed text-neutral-content">{{ $svc[3] }}</p>
                        </article>
                    @endforeach
                </div>

                {{-- Bobot volumetrik: penjelasan dari admin + diagram sederhana "yang lebih besar yang dipakai" --}}
                @if (trim(strip_tags($more)) !== '')
                    <div class="mt-24 grid items-center gap-10 md:grid-cols-[1fr_auto] md:gap-16">
                        <div data-reveal="left" class="prose-ks max-w-2xl">{!! $more !!}</div>
                        <div data-reveal="right" class="mx-auto w-full max-w-xs border border-primary/30 bg-base-200 p-6" aria-hidden="true">
                            <div class="flex items-end justify-center gap-4">
                                <div class="text-center">
                                    <span class="mx-auto grid size-14 place-items-center border border-primary/50 text-secondary"><x-ks-icon name="box" class="size-7" /></span>
                                    <div class="mt-2 text-xs font-semibold uppercase tracking-[0.12em] text-neutral-content">{{ __('Bobot sebenarnya') }}</div>
                                </div>
                                <span class="mb-9 font-display text-3xl text-primary">vs</span>
                                <div class="text-center">
                                    <span class="mx-auto grid size-24 place-items-center border border-dashed border-primary text-secondary"><x-ks-icon name="box" class="size-10" /></span>
                                    <div class="mt-2 text-xs font-semibold uppercase tracking-[0.12em] text-neutral-content">{{ __('Bobot volumetrik') }}</div>
                                </div>
                            </div>
                            <p class="mt-5 border-t border-primary/25 pt-4 text-center text-sm font-semibold text-secondary">{{ __('Yang lebih besar yang dihitung') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Bukti: kiriman terakhir (tanpa nama pembeli) --}}
                @if ($latestShipments->isNotEmpty())
                    <div class="mt-24">
                        <div data-reveal class="mb-7 flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                            <x-section-title size="text-3xl md:text-4xl">{{ __('Kiriman terakhir') }}</x-section-title>
                            <a href="{{ lr('shipments') }}" class="ks-link inline-flex items-center gap-1.5 text-[15px]">{{ __('Lihat semua') }} <x-ks-icon name="arrow-right" class="size-4" /></a>
                        </div>
                        <ul data-reveal-group data-reveal-stagger="0.12" class="grid gap-px border border-primary/30 bg-primary/25 md:grid-cols-3">
                            @foreach ($latestShipments as $shipment)
                                <li class="flex items-start gap-4 bg-base-100 p-6">
                                    <x-ks-icon name="truck" class="mt-0.5 size-6 flex-none text-secondary" />
                                    <div class="min-w-0">
                                        <div class="font-semibold leading-snug">{{ $shipment->product_name }}</div>
                                        <p class="mt-1 text-sm text-neutral-content">{{ $shipment->destination }} · {{ $shipment->courier }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div data-reveal class="mt-20 flex flex-wrap justify-center gap-3">
                    <a href="{{ wa_link(__('Halo, saya ingin menanyakan ongkos kirim ke kota saya')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-gold"><x-ks-icon name="whatsapp" class="size-[18px]" /> {{ __('Tanya ongkos kirim') }}</a>
                    <a href="{{ lr('catalog.index') }}" class="ks-btn ks-btn-ghost">{{ __('Lihat produk') }}</a>
                </div>
            </div>
        </div>
    @else
        <div class="mx-auto max-w-7xl px-6 pb-24">
            <x-page-header :title="$page->title" />

            <div data-reveal class="prose-ks prose-ks-center">
                {!! $body !!}
            </div>

            <div data-reveal class="mt-12 flex flex-wrap justify-center gap-3">
                <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-gold"><x-ks-icon name="whatsapp" class="size-[18px]" /> {{ __('Tanya lewat WhatsApp') }}</a>
                <a href="{{ lr('catalog.index') }}" class="ks-btn ks-btn-ghost">{{ __('Lihat produk') }}</a>
            </div>
        </div>
    @endif
@endsection

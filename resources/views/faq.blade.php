@extends('layouts.app')

@section('title', page_title(__('Pertanyaan yang sering diajukan')))
@section('description', __('Jawaban atas pertanyaan umum tentang produk perak, pemesanan, pembayaran, dan pengiriman Kotagede Silver.'))

@push('schema')
    @if ($faqs->isNotEmpty())
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
            ])->values()->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
@endpush

@section('content')
    <div class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
        <x-page-header :title="__('Pertanyaan yang sering diajukan')" />

        <div class="grid gap-12 pt-4 lg:grid-cols-[minmax(0,4fr)_minmax(0,7fr)] lg:gap-20">
            {{-- Daftar pertanyaan: rata kiri, bernomor, tinggi panel dianimasikan (motion.js, initAccordions) --}}
            <div class="lg:order-2">
                @forelse ($faqs as $faq)
                    <details data-faq class="ks-faq group border-t border-primary/25 last:border-b" @if ($loop->first) open @endif>
                        <summary class="flex cursor-pointer items-center gap-5 py-6 sm:gap-6">
                            <span class="w-8 flex-none font-display text-xl font-semibold text-secondary/70 lining-nums sm:w-10 sm:text-2xl" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="ks-faq-q min-w-0 flex-1 font-display text-[1.375rem] font-semibold leading-snug transition-colors duration-300 sm:text-[1.625rem]">{{ $faq->question }}</span>
                            <span class="ks-faq-icon" aria-hidden="true"></span>
                        </summary>
                        <div data-faq-panel>
                            <p class="whitespace-pre-line pb-8 pl-[3.25rem] pr-2 text-[16.5px] leading-[1.8] text-base-content/80 sm:pl-[4rem] sm:pr-16">{{ $faq->answer }}</p>
                        </div>
                    </details>
                @empty
                    <p class="text-lg text-base-content/70">{{ __('Belum ada pertanyaan. Silakan tanyakan langsung kepada kami.') }}</p>
                @endforelse
            </div>

            {{-- Panel bantuan: menempel di samping daftar pada layar lebar --}}
            <aside class="lg:order-1">
                {{-- sticky ada di pembungkus: .ks-card-soft mengatur position: relative dan akan menimpa sticky bila dipasang di kartunya --}}
                <div class="lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                <div data-reveal class="ks-card-soft p-8">
                    <x-ks-icon name="question" class="size-9 text-secondary" />
                    <p class="mt-5 font-display text-3xl font-semibold leading-tight">{{ __('Pertanyaan Anda belum terjawab?') }}</p>
                    <p class="mt-3 leading-relaxed text-neutral-content">{{ __('Cara tercepat untuk menanyakan harga, ketersediaan, dan pesanan custom.') }}</p>
                    <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-gold mt-7 w-full"><x-ks-icon name="whatsapp" class="size-[18px]" /> {{ __('Tanya lewat WhatsApp') }}</a>
                    <a href="{{ lr('contact') }}" class="ks-link mt-5 inline-flex items-center gap-2 text-[15px]">{{ __('Hubungi Kami') }} <x-ks-icon name="arrow-right" class="size-4" /></a>
                </div>
                </div>
            </aside>
        </div>
    </div>
@endsection

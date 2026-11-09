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
    <div class="mx-auto max-w-4xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li>{{ __('FAQ') }}</li>
            </ul>
        </div>

        <h1 class="mb-8 font-display text-4xl font-medium leading-tight md:text-5xl">{{ __('Pertanyaan yang sering diajukan') }}</h1>

        @forelse ($faqs as $faq)
            <details class="collapse collapse-plus rounded-none border-t border-base-300 last:border-b" @if ($loop->first) open @endif>
                <summary class="collapse-title text-lg font-semibold">{{ $faq->question }}</summary>
                <div class="collapse-content"><p class="whitespace-pre-line leading-relaxed text-base-content/80">{{ $faq->answer }}</p></div>
            </details>
        @empty
            <p class="text-lg text-base-content/70">{{ __('Belum ada pertanyaan. Silakan tanyakan langsung kepada kami.') }}</p>
        @endforelse

        <div class="mt-12">
            <p class="mb-4 text-lg">{{ __('Pertanyaan Anda belum terjawab?') }}</p>
            <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="btn btn-accent"><x-ks-icon name="whatsapp" class="size-5" /> {{ __('Tanya lewat WhatsApp') }}</a>
        </div>
    </div>
@endsection

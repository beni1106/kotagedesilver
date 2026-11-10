@extends('layouts.app')

@section('title', page_title($page->title))
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags((string) $page->body)), 155))

@section('content')
    <div class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li>{{ $page->title }}</li>
            </ul>
        </div>

        <h1 class="mb-8 font-display text-4xl font-medium leading-tight md:text-5xl">{{ $page->title }}</h1>

        <div class="prose-ks">
            {!! safe_html($page->body) !!}

            @if ($page->slug === 'pembayaran')
                @php
                    $banks = collect(preg_split('/\R/', (string) setting('banks', '')))
                        ->map(fn ($line) => array_map('trim', explode('|', $line)))
                        ->filter(fn ($cols) => count($cols) >= 3 && $cols[0] !== '');
                @endphp
                @if ($banks->isNotEmpty())
                    <h2>{{ __('Rekening transfer') }}</h2>
                    <div class="overflow-x-auto">
                        <table>
                            <thead><tr><th>{{ __('Bank') }}</th><th>{{ __('Atas nama') }}</th><th>{{ __('Nomor rekening') }}</th><th>{{ __('Cabang') }}</th></tr></thead>
                            <tbody>
                                @foreach ($banks as $bank)
                                    <tr>
                                        <td><strong>{{ $bank[0] }}</strong></td>
                                        <td>{{ $bank[1] }}</td>
                                        <td>{{ $bank[2] }}</td>
                                        <td>{{ $bank[3] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>

        <div class="mt-12 flex flex-wrap gap-3">
            <a href="{{ wa_link(__('Halo, saya ingin bertanya tentang produk Kotagede Silver')) }}" target="_blank" rel="noopener" class="btn btn-accent"><x-ks-icon name="whatsapp" class="size-5" /> {{ __('Tanya lewat WhatsApp') }}</a>
            <a href="{{ lr('catalog.index') }}" class="btn btn-outline btn-secondary">{{ __('Lihat produk') }}</a>
        </div>
    </div>
@endsection

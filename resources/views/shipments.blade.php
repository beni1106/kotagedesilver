@extends('layouts.app')

@section('title', page_title(__('Kiriman terakhir')))
@section('description', __('Daftar pesanan terakhir yang sudah kami kirim ke berbagai kota di Indonesia dan luar negeri.'))

@section('content')
    <div class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li>{{ __('Kiriman terakhir') }}</li>
            </ul>
        </div>

        <h1 class="mb-3 font-display text-4xl font-medium leading-tight md:text-5xl">{{ __('Kiriman terakhir') }}</h1>
        <p class="mb-8 max-w-2xl text-lg text-base-content/70">{{ __('Setiap pesanan dikirim dengan nomor resi dan asuransi pengiriman.') }}</p>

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
                    @forelse ($shipments as $shipment)
                        <tr>
                            <td class="pl-0 font-semibold">{{ $shipment->product_name }}</td>
                            <td>{{ $shipment->destination }}</td>
                            <td class="pr-0">{{ $shipment->courier }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="pl-0 text-base-content/70">{{ __('Belum ada data pengiriman.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $shipments->links() }}
    </div>
@endsection

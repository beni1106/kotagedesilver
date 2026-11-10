@props(['product'])
@php
    $first = $product->imageVariant(0, 'sm');
    $second = $product->imageVariant(1, 'sm');
    $sizes = '(min-width: 1024px) 22vw, (min-width: 640px) 30vw, 46vw';
@endphp
<article class="group flex flex-col gap-3">
    <a href="{{ lr('product.show', ['product' => $product]) }}" class="relative block aspect-square overflow-hidden bg-base-200" tabindex="-1" aria-hidden="true">
        @if ($first)
            <img src="{{ $first }}" @if ($srcset = $product->imageSrcset(0)) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="" loading="lazy" decoding="async" width="600" height="600"
                 class="size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                 onerror="this.remove()">
        @endif
        {{-- Foto kedua (bila ada) muncul halus saat kursor di atas kartu --}}
        @if ($second)
            <img src="{{ $second }}" @if ($srcset = $product->imageSrcset(1)) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="" loading="lazy" decoding="async" width="600" height="600"
                 class="absolute inset-0 size-full object-cover opacity-0 transition-[opacity,transform] duration-500 ease-out group-hover:scale-105 group-hover:opacity-100"
                 onerror="this.remove()">
        @endif
        @if ($product->is_preorder_any)
            <span class="badge badge-neutral absolute left-2 top-2 z-10 gap-1"><x-ks-icon name="clock" class="size-3" /> {{ __('Pre-Order') }}</span>
        @endif
        {{-- Pita "Lihat detail" naik dari bawah foto --}}
        <span class="pointer-events-none absolute inset-x-0 bottom-0 z-10 flex translate-y-full items-center justify-center gap-1 bg-base-100/95 py-3 text-xs font-semibold uppercase tracking-[0.14em] transition-transform duration-300 ease-out group-hover:translate-y-0 group-focus-within:translate-y-0">
            {{ __('Lihat detail') }} <x-ks-icon name="chevron-right" class="size-3.5" />
        </span>
    </a>
    <div class="flex flex-1 flex-col gap-1">
        <a href="{{ lr('product.show', ['product' => $product]) }}" class="text-base font-semibold leading-snug underline decoration-transparent decoration-1 underline-offset-4 transition-colors duration-200 group-hover:decoration-current hover:text-primary">{{ $product->name }}</a>
        <span class="text-sm text-base-content/70">{{ __('Kode produk') }} {{ $product->code }}</span>
        @if ($product->price_label)
            <span class="mt-1 text-sm font-semibold">{{ $product->price_label }}</span>
        @endif
    </div>
    <a href="{{ wa_link($product->whatsappMessage()) }}"
       target="_blank" rel="noopener" class="btn btn-outline btn-secondary">{{ $product->is_preorder ? __('Pre-Order') : __('Tanya harga') }}</a>
</article>
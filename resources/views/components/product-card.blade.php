@props(['product'])
@php
    $first = $product->imageVariant(0, 'sm');
    $second = $product->imageVariant(1, 'sm');
    $sizes = '(min-width: 1024px) 22vw, (min-width: 640px) 30vw, 46vw';
@endphp
<article class="ks-card group flex h-full w-full flex-col">
    <a href="{{ lr('product.show', ['product' => $product]) }}" class="relative block aspect-square overflow-hidden bg-[radial-gradient(ellipse_at_50%_45%,#3a2a1c,#1b1612_75%)]" tabindex="-1" aria-hidden="true">
        @if ($first)
            <img src="{{ $first }}" @if ($srcset = $product->imageSrcset(0)) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="" loading="lazy" decoding="async" width="600" height="600"
                 class="size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                 data-hide-on-error>
        @endif
        {{-- Foto kedua (bila ada) muncul halus saat kursor di atas kartu --}}
        @if ($second)
            <img src="{{ $second }}" @if ($srcset = $product->imageSrcset(1)) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="" loading="lazy" decoding="async" width="600" height="600"
                 class="absolute inset-0 size-full object-cover opacity-0 transition-[opacity,transform] duration-500 ease-out group-hover:scale-105 group-hover:opacity-100"
                 data-hide-on-error>
        @endif
        @if ($product->is_preorder_any)
            <span class="absolute left-3 top-3 z-10 inline-flex items-center gap-1 bg-info px-2.5 py-1.5 text-xs font-semibold tracking-wide text-info-content"><x-ks-icon name="clock" class="size-3" /> {{ __('Pre-Order') }}</span>
        @endif
        {{-- Pita "Lihat detail" naik dari bawah foto --}}
        <span class="pointer-events-none absolute inset-x-0 bottom-0 z-10 flex translate-y-full items-center justify-center gap-1 border-t border-primary/40 bg-base-200/95 py-3 text-xs font-semibold tracking-wider text-secondary transition-transform duration-300 ease-out group-hover:translate-y-0 group-focus-within:translate-y-0">
            {{ __('Lihat detail') }} <x-ks-icon name="chevron-right" class="size-3.5" />
        </span>
    </a>
    <div class="flex flex-1 flex-col gap-1 p-5">
        <a href="{{ lr('product.show', ['product' => $product]) }}" class="text-[17px] font-semibold leading-snug transition-colors duration-200 hover:text-secondary">{{ $product->name }}</a>
        <span class="text-[13px] text-neutral-content">{{ __('Kode produk') }} {{ $product->code }}</span>
        @if ($product->price_label)
            <span class="mt-1 text-[15px] font-semibold text-secondary">{{ $product->price_label }}</span>
        @endif
        <div class="mt-auto pt-4">
            <a href="{{ wa_link($product->whatsappMessage()) }}"
               target="_blank" rel="noopener" class="ks-btn ks-btn-ghost ks-btn-sm w-full">{{ $product->is_preorder ? __('Pre-Order') : __('Tanya harga') }}</a>
        </div>
    </div>
</article>

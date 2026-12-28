@props(['as' => 'h2', 'size' => 'text-4xl md:text-5xl'])
{{-- Judul seksi: Cormorant Garamond SemiBold. --}}
<{{ $as }} {{ $attributes->class(['font-display font-semibold leading-[1.02] tracking-[-0.01em] lining-nums', $size]) }}>{{ $slot }}</{{ $as }}>

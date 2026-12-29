@props(['title'])
{{-- Kepala halaman rata tengah: jejak halaman, judul Cormorant, pembatas berlian emas, lalu (opsional) pembuka. --}}
<header data-reveal-group data-reveal-stagger="0.12" {{ $attributes->class(['mx-auto max-w-3xl px-4 pb-10 pt-8 text-center sm:px-6']) }}>
    <nav class="breadcrumbs mb-6 flex justify-center text-sm text-neutral-content" aria-label="{{ __('Jejak halaman') }}">
        <ul class="justify-center">
            <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
            <li>{{ $title }}</li>
        </ul>
    </nav>
    <h1 class="font-display text-5xl font-semibold leading-[1.05] tracking-[-0.01em] text-balance md:text-6xl">{{ $title }}</h1>
    <div class="mx-auto mt-7 flex items-center justify-center gap-3" aria-hidden="true">
        <span class="h-px w-16 bg-primary/50"></span>
        <span class="size-2 rotate-45 bg-primary"></span>
        <span class="h-px w-16 bg-primary/50"></span>
    </div>
    {{ $slot }}
</header>

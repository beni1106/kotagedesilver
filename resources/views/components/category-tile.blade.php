@props(['category', 'large' => false])
@php
    $coverPath = $category->cover[0] ?? null;
    $cover = media_variant($coverPath, $large ? 'md' : 'sm');
    $srcset = media_srcset($coverPath);
@endphp
{{-- Kotak koleksi: foto zoom pelan, pita Parang muncul di tepi atas saat hover --}}
<a href="{{ lr('catalog.category', ['category' => $category]) }}"
   @class([
       'ks-card group isolate flex overflow-hidden bg-[radial-gradient(ellipse_at_40%_35%,#52391f,#1f1812_72%)] text-base-content',
       'col-span-2 aspect-[4/3] md:col-span-1 md:row-span-2 md:aspect-auto' => $large,
       'aspect-square md:aspect-auto' => ! $large,
   ])>
    @if ($cover)
        <img src="{{ $cover }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $large ? '(min-width: 768px) 55vw, 100vw' : '(min-width: 768px) 35vw, 50vw' }}" @endif alt="" loading="{{ $large ? 'eager' : 'lazy' }}" decoding="async" width="800" height="800"
             class="absolute inset-0 -z-20 size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
             data-hide-on-error>
    @endif
    <span class="absolute inset-x-0 bottom-0 -z-10 h-3/5 bg-gradient-to-t from-base-100/95 to-transparent" aria-hidden="true"></span>
    <span class="mt-auto flex w-full items-end justify-between gap-4 p-5 md:p-6">
        <span @class(['font-display font-semibold leading-none', 'text-4xl md:text-5xl' => $large, 'text-3xl md:text-4xl' => ! $large])>{{ $category->name }}</span>
        <span @class(['size-10 flex-none place-items-center border border-primary/60 text-secondary transition-colors duration-300 group-hover:bg-primary group-hover:text-primary-content', 'grid' => $large, 'hidden sm:grid' => ! $large])>
            <x-ks-icon name="arrow-right" class="size-5 transition-transform duration-300 group-hover:translate-x-0.5" />
        </span>
    </span>
</a>

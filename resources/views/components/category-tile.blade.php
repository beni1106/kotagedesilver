 @props(['category', 'large' => false])
@php
    $coverPath = $category->cover[0] ?? null;
    $cover = media_variant($coverPath, $large ? 'md' : 'sm');
    $srcset = media_srcset($coverPath);
@endphp
{{-- Kotak koleksi di hero: foto zoom pelan, lapisan gelap menguat, panah terisi saat hover --}}
<a href="{{ lr('catalog.category', ['category' => $category]) }}"
   @class([
       'group relative isolate flex overflow-hidden bg-neutral bg-[radial-gradient(circle_at_25%_15%,rgb(255_255_255/0.10),transparent_60%)] text-white',
       'col-span-2 aspect-[4/3] md:aspect-auto md:row-span-2' => $large,
       'aspect-square md:aspect-auto' => ! $large,
   ])>
    @if ($cover)
        <img src="{{ $cover }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $large ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 768px) 25vw, 50vw' }}" @endif alt="" loading="{{ $large ? 'eager' : 'lazy' }}" decoding="async" width="800" height="800"
             class="absolute inset-0 -z-20 size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
             onerror="this.remove()">
    @endif
    <span class="absolute inset-0 -z-10 bg-gradient-to-t from-black/75 via-black/15 to-transparent transition-opacity duration-300 group-hover:opacity-90" aria-hidden="true"></span>
    <span class="mt-auto flex w-full items-end justify-between gap-4 p-5 md:p-6">
        <span @class(['font-display font-medium leading-tight', 'text-3xl md:text-5xl' => $large, 'text-xl md:text-2xl' => ! $large])>{{ $category->name }}</span>
        <span class="grid size-10 flex-none place-items-center border border-white/60 transition-colors duration-300 group-hover:border-white group-hover:bg-white group-hover:text-neutral">
            <x-ks-icon name="arrow-right" class="size-5 transition-transform duration-300 group-hover:translate-x-0.5" />
        </span>
    </span>
</a>
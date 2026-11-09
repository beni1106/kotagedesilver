@if ($paginator->hasPages())
    <nav aria-label="{{ __('Halaman') }}" class="mt-16 flex justify-center">
        <div class="join">
            @if ($paginator->onFirstPage())
                <span class="btn join-item btn-disabled" aria-hidden="true"><x-ks-icon name="chevron-left" class="size-4" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn join-item" aria-label="{{ __('Halaman sebelumnya') }}"><x-ks-icon name="chevron-left" class="size-4" /></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="btn join-item btn-disabled" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn join-item btn-primary" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="btn join-item" aria-label="{{ __('Halaman') }} {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn join-item" aria-label="{{ __('Halaman berikutnya') }}"><x-ks-icon name="chevron-right" class="size-4" /></a>
            @else
                <span class="btn join-item btn-disabled" aria-hidden="true"><x-ks-icon name="chevron-right" class="size-4" /></span>
            @endif
        </div>
    </nav>
@endif

@extends('layouts.app')

@section('title', page_title(__('Testimonial')))
@section('description', __('Apa kata pelanggan tentang produk dan layanan Kotagede Silver.'))

@section('content')
    <div class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li>{{ __('Testimonial') }}</li>
            </ul>
        </div>

        <h1 class="mb-8 font-display text-4xl font-medium leading-tight md:text-5xl">{{ __('Testimonial') }}</h1>

        @if ($testimonials->isEmpty())
            <p class="text-lg text-base-content/70">{{ __('Belum ada testimonial.') }}</p>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($testimonials as $item)
                    <figure class="card ks-card-soft border border-base-300">
                        <blockquote class="card-body gap-4">
                            <p class="whitespace-pre-line text-lg leading-relaxed">“{{ $item->body }}”</p>
                            <figcaption class="text-sm font-semibold">{{ $item->name }}@if ($item->city) <span class="font-normal text-base-content/70">· {{ $item->city }}</span>@endif</figcaption>
                        </blockquote>
                    </figure>
                @endforeach
            </div>
            {{ $testimonials->links() }}
        @endif
    </div>
@endsection
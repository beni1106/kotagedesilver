@extends('layouts.app')

@section('title', page_title($article->title))
@section('description', $article->excerpt)
@section('og_type', 'article')
@if ($article->cover_url)
    @section('og_image', $article->coverVariant('og'))
@endif

@push('schema')
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'datePublished' => $article->published_at?->toAtomString(),
        'dateModified' => $article->updated_at?->toAtomString(),
        'image' => $article->cover_url,
        'author' => ['@type' => 'Organization', 'name' => 'Kotagede Silver'],
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <article class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li><a href="{{ lr('articles.index') }}">{{ __('Artikel') }}</a></li>
                <li>{{ $article->title }}</li>
            </ul>
        </div>

        <header class="mb-8 max-w-3xl">
            <time class="text-xs uppercase tracking-widest text-base-content/70" datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('j F Y') }}</time>
            <h1 class="mt-2 font-display text-4xl font-medium leading-tight md:text-5xl">{{ $article->title }}</h1>
        </header>

        @if ($article->cover_url)
            <img src="{{ $article->coverVariant('md') }}" alt="" class="mb-10 aspect-[16/8] w-full max-w-4xl object-cover" onerror="this.remove()">
        @endif

        <div class="prose-ks">{!! safe_html($article->body) !!}</div>

        @if ($others->isNotEmpty())
            <section class="mt-20 border-t border-base-300 pt-10">
                <h2 class="mb-6 font-display text-2xl font-medium">{{ __('Artikel lainnya') }}</h2>
                <ul class="grid gap-4 md:grid-cols-3">
                    @foreach ($others as $other)
                        <li><a class="link link-hover text-lg font-semibold" href="{{ lr('articles.show', ['article' => $other]) }}">{{ $other->title }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
@endsection

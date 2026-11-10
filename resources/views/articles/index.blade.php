@extends('layouts.app')

@section('title', page_title(__('Artikel')))
@section('description', __('Artikel dan cerita seputar kerajinan perak Kotagede, perawatan perak, dan tips memilih perhiasan.'))

@section('content')
    <div class="mx-auto max-w-7xl px-6 pb-24">
        <div class="breadcrumbs py-6 text-sm text-base-content/70">
            <ul>
                <li><a href="{{ lr('home') }}">{{ __('Beranda') }}</a></li>
                <li>{{ __('Artikel') }}</li>
            </ul>
        </div>

        <h1 class="mb-8 font-display text-4xl font-medium leading-tight md:text-5xl">{{ __('Artikel') }}</h1>

        @if ($articles->isEmpty())
            <p class="text-lg text-base-content/70">{{ __('Belum ada artikel.') }}</p>
        @else
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <a href="{{ lr('articles.show', ['article' => $article]) }}" class="group card ks-card border border-base-300">
                        <figure class="aspect-[4/3] overflow-hidden bg-base-200">
                            @if ($article->cover_url)
                                <img src="{{ $article->coverVariant('sm') }}" @if ($srcset = media_srcset($article->cover)) srcset="{{ $srcset }}" sizes="(min-width: 1024px) 30vw, (min-width: 640px) 46vw, 100vw" @endif alt="" loading="lazy" decoding="async" class="size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" onerror="this.remove()">
                            @endif
                        </figure>
                        <div class="card-body gap-2">
                            <time class="text-xs uppercase tracking-widest text-base-content/70" datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('j F Y') }}</time>
                            <h2 class="card-title font-display text-xl font-medium leading-snug underline decoration-transparent decoration-1 underline-offset-4 transition-colors duration-200 group-hover:decoration-current">{{ $article->title }}</h2>
                            <p class="text-[15px] leading-relaxed text-base-content/70">{{ $article->excerpt }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            {{ $articles->links() }}
        @endif
    </div>
@endsection
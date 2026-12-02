@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div class="wrap page-head__grid">
            <div>
                <p class="label" style="margin-bottom: 1rem;">
                    <span class="head__n">01</span>
                    {{ __('site.nav.work') }}
                </p>
                <h1 class="page-head__title">{{ __('site.work.title') }}</h1>
            </div>
            <p class="page-head__lead lead">{{ __('site.work.lead') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap" x-data="{ filter: new URLSearchParams(window.location.search).get('category') || 'all' }">
            <div class="filters" role="group" aria-label="{{ __('site.work.filter') }}">
                @foreach ($categories as $category)
                    <button
                        class="chip"
                        type="button"
                        :class="filter === '{{ $category['slug'] }}' ? 'is-on' : ''"
                        :aria-pressed="filter === '{{ $category['slug'] }}'"
                        @click="filter = '{{ $category['slug'] }}'"
                    >
                        {{ \App\Support\Content::pick($category['label']) }}
                    </button>
                @endforeach
            </div>

            <div class="album-cards">
                @foreach ($albums as $album)
                    <a
                        class="album-card"
                        href="{{ \App\Support\Locale::route('work.album', $album['slug']) }}"
                        x-show="filter === 'all' || filter === '{{ $album['category'] }}'"
                        x-transition.opacity
                    >
                        <div class="album-card__mosaic">
                            @foreach ($album['photos'] as $base)
                                @php($eager = $loop->parent->index < 2)
                                <img
                                    src="{{ $base }}-800.webp"
                                    srcset="{{ $base }}-800.webp 800w, {{ $base }}-1200.webp 1200w"
                                    sizes="(max-width: 700px) 50vw, 25vw"
                                    alt="{{ \App\Support\Content::pick($album['title']) }} {{ $loop->iteration }}"
                                    loading="{{ $eager ? 'eager' : 'lazy' }}"
                                    decoding="async"
                                    width="800"
                                    height="600"
                                >
                            @endforeach
                        </div>

                        <div class="album-card__meta">
                            <div>
                                <b>{{ \App\Support\Content::pick($album['title']) }}</b>
                                <span>{{ \App\Support\Content::pick($album['category_label']) }} · {{ \App\Support\Content::pick($album['city']) }} · {{ $album['year'] }}</span>
                            </div>
                            <span class="label">{{ count($album['photos']) }} {{ __('site.work.photos') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <div class="cta-panel">
                <div>
                    <h2 class="h3" style="margin: 0;">{{ __('site.services.cta_title') }}</h2>
                    <p class="muted" style="margin: 0.5rem 0 0;">{{ __('site.services.cta_lead') }}</p>
                </div>
                <a class="btn btn--accent" href="{{ route('whatsapp', ['source' => 'work-cta', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                    {{ __('site.actions.whatsapp') }}
                    <span class="btn__arrow"><x-icon name="arrow" /></span>
                </a>
            </div>
        </div>
    </section>
@endsection

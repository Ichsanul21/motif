@extends('layouts.app')

@section('content')
    @php($locale = \App\Support\Content::locale())

    <section class="page-head">
        <div class="wrap">
            <a class="lnk" href="{{ \App\Support\Locale::route('work') }}">
                <x-icon name="arrow" style="transform: rotate(180deg);" />
                {{ __('site.actions.back_portfolio') }}
            </a>

            <p class="label" style="margin-top: 2rem;">
                {{ \App\Support\Content::pick($album['category_label'], $locale) }} · {{ \App\Support\Content::pick($album['city'], $locale) }} · {{ $album['year'] }}
            </p>

            <h1 class="page-head__title" style="margin-top: 1rem;">
                {{ \App\Support\Content::pick($album['title'], $locale) }}
            </h1>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="album-grid">
                @foreach ($album['photos'] as $base)
                    <a class="album-photo" href="{{ $base }}-1600.webp" target="_blank" rel="noopener">
                        <img
                            src="{{ $base }}-1200.webp"
                            srcset="{{ $base }}-800.webp 800w, {{ $base }}-1200.webp 1200w, {{ $base }}-1600.webp 1600w"
                            sizes="(max-width: 700px) 100vw, 50vw"
                            alt="{{ \App\Support\Content::pick($album['title'], $locale) }} {{ $loop->iteration }}"
                            loading="lazy"
                            decoding="async"
                            width="1200"
                            height="900"
                        >
                    </a>
                @endforeach
            </div>

            <div class="cta-panel" style="margin-top: clamp(2rem, 4vw, 3rem);">
                <div>
                    <h2 class="h3" style="margin: 0;">{{ __('site.album.cta_title') }}</h2>
                    <p class="muted" style="margin: 0.5rem 0 0;">{{ __('site.album.cta_lead') }}</p>
                </div>
                <a class="btn btn--accent" href="{{ route('whatsapp', ['source' => 'album-cta', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                    {{ __('site.actions.whatsapp') }}
                    <span class="btn__arrow"><x-icon name="arrow" /></span>
                </a>
            </div>
        </div>
    </section>
@endsection

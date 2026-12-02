@extends('layouts.app')

@section('content')
    @php($locale = \App\Support\Content::locale())

    <section class="hero">
        <div class="hero__grid">
            <div class="hero__copy">
                <p class="hero__eyebrow label">{{ \App\Support\Content::pick($hero['eyebrow'], $locale) }}</p>

                <h1 class="hero__title">
                    {{ \App\Support\Content::pick($hero['title'], $locale) }}
                    <span class="accent">{{ \App\Support\Content::pick($hero['accent'], $locale) }}</span>
                </h1>

                <p class="hero__lead">{{ \App\Support\Content::pick($hero['lead'], $locale) }}</p>

                <div class="hero__actions">
                    <a class="btn btn--accent" href="{{ route('whatsapp', ['source' => 'hero', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                        {{ __('site.nav.cta') }}
                        <span class="btn__arrow"><x-icon name="arrow" /></span>
                    </a>
                    <a class="btn btn--line" href="{{ \App\Support\Locale::route('work') }}">
                        {{ __('site.actions.view_work') }}
                    </a>
                </div>

                <p class="hero__note">{{ __('site.home.hero_note') }}</p>
            </div>

            <div class="hero__media">
                <video
                    class="hero__video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    poster="{{ $hero['poster'] }}"
                    aria-label="{{ \App\Support\Content::pick($hero['media_label'], $locale) }}"
                >
                    <source src="{{ $hero['video'] }}" type="video/mp4">
                </video>

                <div class="hero__media-caption">
                    <div>
                        <b>{{ \App\Support\Content::pick($hero['media_label'], $locale) }}</b>
                        <span>{{ \App\Support\Content::pick($hero['media_note'], $locale) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero__clocks">
            <x-city-clocks :cities="$cities" />

            <span class="hero__scroll label">
                <span class="hero__scroll-line" aria-hidden="true"></span>
                {{ \App\Support\Content::pick($hero['scroll'], $locale) }}
            </span>
        </div>
    </section>

    <x-proof-strip :stats="$stats" />

    <div class="marquee" aria-hidden="true">
        <div class="marquee__track">
            @foreach ([1, 2] as $group)
                @foreach (\App\Support\Content::marquee() as $item)
                    <span class="marquee__item">
                        {{ \App\Support\Content::pick($item, $locale) }}
                        <span style="color: var(--color-accent);">✦</span>
                    </span>
                @endforeach
            @endforeach
        </div>
    </div>

    <section class="section section--paper" id="about">
        <div class="wrap">
            <x-section-head
                number="01"
                :label="__('site.home.about_label')"
                :title="\App\Support\Content::pick($about['title'], $locale)"
                :accent="\App\Support\Content::pick($about['accent'], $locale)"
            />

            <div class="about__grid">
                <div class="about__text about__text--wide">
                    @foreach ($about['paragraphs'] as $paragraph)
                        <p>{{ \App\Support\Content::pick($paragraph, $locale) }}</p>
                    @endforeach

                    <a class="lnk" href="{{ \App\Support\Locale::route('about') }}" style="margin-top: 1.5rem;">
                        {{ __('site.actions.contact_us') }}
                        <x-icon name="arrow" />
                    </a>
                </div>
            </div>

            <div class="about__photos">
                @foreach ($about['photos'] as $base)
                    <div class="photo-card">
                        <img
                            src="{{ $base }}-1200.webp"
                            srcset="{{ $base }}-800.webp 800w, {{ $base }}-1200.webp 1200w, {{ $base }}-1600.webp 1600w"
                            sizes="(max-width: 900px) 100vw, 33vw"
                            alt="{{ __('site.home.photo_note') }} {{ $loop->iteration }}"
                            loading="lazy"
                            decoding="async"
                            width="1200"
                            height="900"
                        >
                        <span class="photo-card__cap">{{ __('site.home.photo_note') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="services">
        <div class="wrap">
            <x-section-head
                number="02"
                :label="__('site.home.services_label')"
                :title="__('site.home.services_title')"
                :accent="__('site.home.services_accent')"
                :lead="__('site.home.services_lead')"
            />

            <x-services-list :services="$services" />
        </div>
    </section>

    <section class="section" id="work">
        <div class="wrap">
            <x-section-head
                number="03"
                :label="__('site.home.work_label')"
                :title="__('site.home.work_title')"
                :accent="__('site.home.work_accent')"
                :lead="__('site.home.work_lead')"
            />

            <div class="home-gallery-head">
                <span class="label">{{ count($albums) }} {{ __('site.home.album_count') }}</span>
                <a class="lnk" href="{{ \App\Support\Locale::route('work') }}">
                    {{ __('site.actions.view_all_work') }}
                    <x-icon name="arrow" />
                </a>
            </div>

            <div class="home-gallery">
                @foreach ($albums as $album)
                    @php($cover = $album['photos'][0])
                    <a class="album-tile" href="{{ \App\Support\Locale::route('work.album', $album['slug']) }}">
                        <div class="album-tile__media">
                            <img
                                src="{{ $cover }}-1200.webp"
                                srcset="{{ $cover }}-800.webp 800w, {{ $cover }}-1200.webp 1200w, {{ $cover }}-1600.webp 1600w"
                                sizes="(max-width: 900px) 100vw, 33vw"
                                alt="{{ \App\Support\Content::pick($album['title'], $locale) }}"
                                loading="lazy"
                                decoding="async"
                                width="1200"
                                height="900"
                            >
                        </div>
                        <div class="album-tile__meta">
                            <b>{{ \App\Support\Content::pick($album['title'], $locale) }}</b>
                            <span>{{ \App\Support\Content::pick($album['city'], $locale) }} · {{ $album['year'] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--paper" id="clients">
        <div class="wrap">
            <x-section-head
                number="04"
                :label="__('site.home.clients_label')"
                :title="__('site.home.clients_title')"
                :accent="__('site.home.clients_accent')"
            />

            <div class="quotes" x-data="{ active: 0, total: {{ count($testimonials) }} }">
                <div class="quotes__index" role="tablist" aria-label="{{ __('site.home.clients_label') }}">
                    @foreach ($testimonials as $index => $testimonial)
                        <button
                            class="quotes__btn"
                            type="button"
                            :class="active === {{ $index }} ? 'is-on' : ''"
                            @click="active = {{ $index }}"
                            role="tab"
                            :aria-selected="active === {{ $index }}"
                            aria-controls="quote-{{ $index }}"
                        >
                            <span class="quotes__num">0{{ $index + 1 }}</span>
                            <span>
                                <b>{{ $testimonial['name'] }}</b>
                                <span>{{ \App\Support\Content::pick($testimonial['role'], $locale) }} · {{ \App\Support\Content::pick($testimonial['city'], $locale) }}</span>
                            </span>
                            <span class="quotes__go" aria-hidden="true">
                                <x-icon name="arrow-up-right" :size="12" />
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="quotes__body">
                    <div class="quote-card">
                        <span class="quote-card__ghost" aria-hidden="true" x-text="String(active + 1).padStart(2, '0')">01</span>

                        <div class="quote-card__top">
                            <span class="label">{{ __('site.home.clients_label') }}</span>
                            <div class="quote-card__arrows">
                                <button
                                    class="quote-card__btn"
                                    type="button"
                                    @click="active = active === 0 ? total - 1 : active - 1"
                                    aria-label="{{ __('site.common.previous') }}"
                                >←</button>
                                <button
                                    class="quote-card__btn"
                                    type="button"
                                    @click="active = active === total - 1 ? 0 : active + 1"
                                    aria-label="{{ __('site.common.next') }}"
                                >→</button>
                            </div>
                        </div>

                        <div class="quote-card__stage" aria-live="polite">
                            @foreach ($testimonials as $index => $testimonial)
                                <blockquote
                                    class="quote"
                                    id="quote-{{ $index }}"
                                    :class="{ 'is-active': active === {{ $index }} }"
                                    :aria-hidden="active !== {{ $index }}"
                                    :inert="active !== {{ $index }}"
                                >
                                    <span class="quote__mark" aria-hidden="true">“</span>
                                    <p class="quote__text">{{ \App\Support\Content::pick($testimonial['quote'], $locale) }}</p>
                                    <div class="quote__meta">
                                        <span class="label">{{ $testimonial['name'] }} · {{ \App\Support\Content::pick($testimonial['role'], $locale) }}</span>
                                        <span class="label">{{ \App\Support\Content::pick($testimonial['city'], $locale) }}</span>
                                    </div>
                                </blockquote>
                            @endforeach
                        </div>

                        <div class="quote-card__bottom">
                            <span class="quote-card__count">
                                <span x-text="String(active + 1).padStart(2, '0')">01</span> / 0{{ count($testimonials) }}
                            </span>
                            <span class="quote-card__progress" aria-hidden="true">
                                <i :style="{ transform: 'scaleX(' + ((active + 1) / total) + ')' }"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <noscript>
                <style>
                    .quote:first-of-type { opacity: 1; visibility: visible; transform: none; }
                </style>
            </noscript>

            <p class="label" style="margin: 2.5rem 0 1rem;">{{ __('site.home.client_sectors') }}</p>

            <ul class="logos" aria-label="{{ __('site.home.client_sectors') }}">
                @foreach ($clients as $client)
                    <li>
                        <b>{{ $client['sector'] }}</b>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section cta" id="contact">
        <div class="wrap">
            <p class="label" style="margin-bottom: 1.25rem;">
                <span class="head__n">05</span>
                {{ __('site.home.contact_label') }}
            </p>

            <div class="cta__grid">
                <div class="cta__copy">
                    <h2 class="cta__title">
                        {{ __('site.home.contact_title') }}
                        <span class="accent">{{ __('site.home.contact_accent') }}</span>
                    </h2>
                    <p class="lead" style="margin-top: 1.5rem;">{{ __('site.home.contact_lead') }}</p>
                </div>

                <div class="cta__actions">
                    <a class="btn btn--accent" href="{{ route('whatsapp', ['source' => 'home-cta', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                        {{ __('site.actions.whatsapp') }}
                        <span class="btn__arrow"><x-icon name="arrow" /></span>
                    </a>
                    <a class="lnk" href="{{ \App\Support\Locale::route('contact') }}">
                        {{ __('site.nav.contact') }}
                        <x-icon name="arrow" />
                    </a>
                </div>
            </div>

            <div class="cta__clocks">
                <x-city-clocks :cities="$cities" />
            </div>
        </div>
    </section>
@endsection




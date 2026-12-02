@extends('layouts.app')

@section('content')
    @php($locale = \App\Support\Content::locale())

    <section class="page-head">
        <div class="wrap page-head__grid">
            <div>
                <p class="label" style="margin-bottom: 1rem;">
                    <span class="head__n">01</span>
                    {{ __('site.nav.about') }}
                </p>
                <h1 class="page-head__title">{{ __('site.about.title') }}</h1>
            </div>
            <p class="page-head__lead lead">{{ __('site.about.lead') }}</p>
        </div>
    </section>

    <section class="section section--paper">
        <div class="wrap">
            <x-section-head
                number="02"
                :label="__('site.about.manifesto_label')"
                :title="\App\Support\Content::pick($about['title'], $locale)"
                :accent="\App\Support\Content::pick($about['accent'], $locale)"
            />

            <div class="about__grid">
                <div class="about__text">
                    @foreach ($about['paragraphs'] as $paragraph)
                        <p>{{ \App\Support\Content::pick($paragraph, $locale) }}</p>
                    @endforeach
                </div>

                <div class="about__stats stats">
                    @foreach ($stats as $stat)
                        <div class="stat">
                            <span class="stat__n">
                                <span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><span class="stat__suffix">{{ $stat['suffix'] }}</span>
                            </span>
                            <span class="stat__l label">{{ \App\Support\Content::pick($stat['label'], $locale) }}</span>
                        </div>
                    @endforeach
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

    <section class="section section--paper" style="padding-top: 0;">
        <div class="wrap">
            <x-section-head
                number="03"
                :label="__('site.about.values_label')"
                :title="__('site.about.values_title')"
                :accent="__('site.about.values_accent')"
            />

            <div class="values">
                @foreach ($values as $value)
                    <div class="value">
                        <span class="value__n">{{ $value['number'] }}</span>
                        <h3 class="value__t">{{ \App\Support\Content::pick($value['title'], $locale) }}</h3>
                        <p class="value__b">{{ \App\Support\Content::pick($value['body'], $locale) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <x-section-head
                number="04"
                :label="__('site.about.cities_label')"
                :title="__('site.about.cities_title')"
                :accent="__('site.about.cities_accent')"
                :lead="__('site.about.cities_lead')"
            />

            <div class="city-groups">
                @foreach ([
                    ['status' => 'done', 'label' => __('site.about.done_label')],
                    ['status' => 'next', 'label' => __('site.about.next_label')],
                ] as $group)
                    <div class="city-group">
                        <p class="label city-group__label">{{ $group['label'] }}</p>
                        <div class="city-grid">
                            @foreach (collect($cities)->where('status', $group['status']) as $city)
                                <div class="city">
                                    <span class="city__code">{{ $city['code'] }}</span>
                                    <span class="city__name">{{ $city['name'] }}</span>
                                    <span class="city__time"><span data-clock="{{ $city['tz'] }}">--:--</span> {{ $city['zone'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="wrap">
            <x-section-head
                number="05"
                :label="__('site.about.process_label')"
                :title="__('site.about.process_title')"
                :accent="__('site.about.process_accent')"
            />

            <div class="process">
                @foreach ($process as $step)
                    <div class="process__item">
                        <span class="process__n">{{ $step['number'] }}</span>
                        <h3 class="process__t">{{ \App\Support\Content::pick($step['title'], $locale) }}</h3>
                        <p class="process__b">{{ \App\Support\Content::pick($step['body'], $locale) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <div class="cta-panel">
                <div>
                    <h2 class="h3" style="margin: 0;">{{ __('site.home.contact_title') }} {{ __('site.home.contact_accent') }}</h2>
                    <p class="muted" style="margin: 0.5rem 0 0;">{{ __('site.home.contact_lead') }}</p>
                </div>
                <a class="btn btn--accent" href="{{ route('whatsapp', ['source' => 'about-cta', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                    {{ __('site.actions.whatsapp') }}
                    <span class="btn__arrow"><x-icon name="arrow" /></span>
                </a>
            </div>
        </div>
    </section>
@endsection

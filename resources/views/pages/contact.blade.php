@extends('layouts.app')

@section('content')
    @php($locale = \App\Support\Content::locale())

    <section class="page-head">
        <div class="wrap page-head__grid">
            <div>
                <p class="label" style="margin-bottom: 1rem;">
                    <span class="head__n">01</span>
                    {{ __('site.nav.contact') }}
                </p>
                <h1 class="page-head__title">{{ __('site.contact.title') }}</h1>
            </div>
            <p class="page-head__lead lead">{{ __('site.contact.lead') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap contact-grid">
            <div class="contact-form-wrap">
                <h2 class="h3" style="margin: 0;">{{ __('site.contact.cta_title') }}</h2>
                <p class="lead" style="margin-top: 1rem;">{{ __('site.contact.cta_lead') }}</p>

                <a class="btn btn--accent" style="margin-top: 1.5rem;" href="{{ route('whatsapp', ['source' => 'contact', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                    {{ __('site.actions.whatsapp') }}
                    <span class="btn__arrow"><x-icon name="arrow" /></span>
                </a>

                <div class="contact-details">
                    <div class="aside-block">
                        <span class="label">{{ __('site.contact.direct') }}</span>
                        <p><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></p>
                        <p><a href="tel:{{ $contact['phone_href'] }}">{{ $contact['phone_display'] }}</a></p>
                    </div>

                    <div class="aside-block">
                        <span class="label">{{ __('site.contact.address') }}</span>
                        <p>{{ \App\Support\Content::pick($contact['address'], $locale) }}</p>
                        <a
                            class="lnk"
                            style="margin-top: 0.5rem;"
                            href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode(\App\Support\Content::pick($contact['address'], $locale)) }}"
                            target="_blank"
                            rel="noopener"
                        >
                            {{ __('site.contact.map') }}
                            <x-icon name="arrow-up-right" :size="12" />
                        </a>
                    </div>
                </div>
            </div>

            <aside class="contact-aside">
                <div class="aside-block">
                    <span class="label">{{ __('site.contact.city') }}</span>
                    <div class="city-grid" style="grid-template-columns: 1fr 1fr; margin-top: 0.75rem;">
                        @foreach ($cities as $city)
                            <div class="city">
                                <span class="city__code">{{ $city['code'] }}</span>
                                <span class="city__name">{{ $city['name'] }}</span>
                                <span class="city__time"><span data-clock="{{ $city['tz'] }}">--:--</span> {{ $city['zone'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="aside-block">
                    <span class="label">{{ __('site.contact.hours') }}</span>
                    <p>{{ \App\Support\Content::pick($contact['hours'], $locale) }}</p>
                </div>
            </aside>
        </div>
    </section>

    <section class="section section--paper">
        <div class="wrap">
            <x-section-head
                number="02"
                :label="__('site.contact.faq_label')"
                :title="__('site.contact.faq_title')"
                :accent="__('site.contact.faq_accent')"
            />

            <x-faq-list :faqs="$faqs" />
        </div>
    </section>
@endsection

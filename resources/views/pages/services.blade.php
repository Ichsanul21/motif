@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div class="wrap page-head__grid">
            <div>
                <p class="label" style="margin-bottom: 1rem;">
                    <span class="head__n">01</span>
                    {{ __('site.nav.services') }}
                </p>
                <h1 class="page-head__title">{{ __('site.services.title') }}</h1>
            </div>
            <p class="page-head__lead lead">{{ __('site.services.lead') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <x-services-list :services="$services" />
        </div>
    </section>

    <section class="section section--paper">
        <div class="wrap">
            <x-section-head
                number="02"
                :label="__('site.services.process_label')"
                :title="__('site.services.process_title')"
                :accent="__('site.services.process_accent')"
            />

            <div class="process">
                @foreach ($process as $step)
                    <div class="process__item">
                        <span class="process__n">{{ $step['number'] }}</span>
                        <h3 class="process__t">{{ \App\Support\Content::pick($step['title']) }}</h3>
                        <p class="process__b">{{ \App\Support\Content::pick($step['body']) }}</p>
                    </div>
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
                <a class="btn btn--accent" href="{{ route('whatsapp', ['source' => 'services-cta', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                    {{ __('site.actions.whatsapp') }}
                    <span class="btn__arrow"><x-icon name="arrow" /></span>
                </a>
            </div>
        </div>
    </section>
@endsection


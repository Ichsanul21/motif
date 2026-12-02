@php
    $title = __('site.errors.not_found').' | Motif 27';
    $description = __('site.errors.not_found_lead');
@endphp

@extends('layouts.app')

@section('content')
    <section class="page-head" style="min-height: 72vh; display: grid; align-items: center;">
        <div class="wrap" style="text-align: center;">
            <p class="label">404</p>

            <h1 class="page-head__title" style="max-width: 14ch; margin: 1rem auto 0;">
                {{ __('site.errors.not_found') }}
            </h1>

            <p class="lead" style="margin: 1.5rem auto 0; text-align: center;">
                {{ __('site.errors.not_found_lead') }}
            </p>

            <a class="btn btn--accent" href="{{ \App\Support\Locale::route('home') }}" style="margin-top: 2rem;">
                {{ __('site.errors.back_home') }}
                <span class="btn__arrow"><x-icon name="arrow" /></span>
            </a>
        </div>
    </section>
@endsection

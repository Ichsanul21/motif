@props(['services'])

<div class="services" x-data="{ active: 0 }">
    @foreach ($services as $index => $service)
        @php
            $accent = $service['accent'] === 'papaya'
                ? 'var(--color-accent)'
                : 'var(--color-'.$service['accent'].')';
            $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $filter = in_array($service['slug'], ['corporate-event', 'brand-activation', 'mice', 'internal-gathering', 'exhibition-roadshow'], true)
                ? ['category' => $service['slug']]
                : [];
        @endphp

        <div class="service" :class="{ 'is-open': active === {{ $index }} }" id="{{ $service['slug'] }}" style="--svc: {{ $accent }}">
            <button
                class="service__head"
                type="button"
                @click="active = active === {{ $index }} ? null : {{ $index }}"
                :aria-expanded="active === {{ $index }}"
                aria-controls="service-panel-{{ $index }}"
            >
                <span class="service__n">{{ $number }}</span>
                <span class="service__title">
                    <span class="service__dot" aria-hidden="true"></span>
                    {{ \App\Support\Content::pick($service['title']) }}
                </span>
                <span class="service__plus" aria-hidden="true"></span>
            </button>

            <div
                class="service__panel"
                id="service-panel-{{ $index }}"
                role="region"
                :inert="active !== {{ $index }}"
                :aria-hidden="active !== {{ $index }}"
            >
                <div class="service__panel-inner">
                    <div class="service__body">
                        <div class="service__intro">
                            <span class="service__tag label">{{ \App\Support\Content::pick($service['tagline']) }}</span>
                            <p class="muted">{{ \App\Support\Content::pick($service['description']) }}</p>
                        </div>

                        <div class="service__deliverables">
                            <span class="label">{{ __('site.services.deliverables') }}</span>
                            <ul class="service__list">
                                @foreach (\App\Support\Content::pick($service['deliverables']) as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="service__link">
                            <a
                                class="lnk"
                                href="{{ \App\Support\Locale::route('work', $filter) }}"
                                data-verb="{{ __('site.actions.view_portfolio') }}"
                            >
                                {{ __('site.actions.view_portfolio') }}
                                <x-icon name="arrow" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<noscript>
    <style>
        .service__panel { grid-template-rows: 1fr; }
        .service__body { opacity: 1; transform: none; }
    </style>
</noscript>

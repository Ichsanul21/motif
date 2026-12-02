@php
    $current = request()->route()?->getName() ?? '';
    $services = \App\Support\Content::services();
@endphp

<div x-data="{ open: false }" x-effect="document.body.classList.toggle('menu-open', open)" @keydown.escape.window="open = false">
    <header class="nav" data-nav>
        <div class="nav__bar">
            <a class="nav__logo" href="{{ \App\Support\Locale::route('home') }}" aria-label="Motif 27">
                MOTIF <span class="nav__logo-num">27</span>
            </a>

            <div class="nav__right">
                <nav class="nav__links" aria-label="{{ __('site.nav.menu') }}">
                    <div
                        class="nav__item"
                        x-data="{ drop: false }"
                        @mouseenter="drop = true"
                        @mouseleave="drop = false"
                        @focusin="drop = true"
                        @focusout="drop = false"
                    >
                        <a
                            href="{{ \App\Support\Locale::route('services') }}"
                            class="{{ str_contains($current, 'services') ? 'is-active' : '' }}"
                            :aria-expanded="drop"
                        >
                            {{ __('site.nav.services') }}
                            <x-icon name="chevron" :size="10" />
                        </a>

                        <div class="nav__drop" x-show="drop" x-cloak x-transition.opacity>
                            @foreach ($services as $service)
                                <a href="{{ \App\Support\Locale::route('services') }}#{{ $service['slug'] }}">
                                    {{ \App\Support\Content::pick($service['title']) }}
                                    <x-icon name="arrow-up-right" />
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @foreach (\App\Support\Content::nav() as $item)
                        @continue($item['route'] === 'services')

                        <div class="nav__item">
                            <a
                                href="{{ \App\Support\Locale::route($item['route']) }}"
                                class="{{ str_contains($current, $item['route']) ? 'is-active' : '' }}"
                            >
                                {{ \App\Support\Content::pick($item['label']) }}
                            </a>
                        </div>
                    @endforeach
                </nav>

                <div class="lang" aria-label="{{ __('site.common.language') }}">
                    <a
                        href="{{ \App\Support\Locale::alternate('id') }}"
                        class="{{ \App\Support\Locale::isEnglish() ? '' : 'is-on' }}"
                        hreflang="id"
                    >ID</a>
                    <a
                        href="{{ \App\Support\Locale::alternate('en') }}"
                        class="{{ \App\Support\Locale::isEnglish() ? 'is-on' : '' }}"
                        hreflang="en"
                    >EN</a>
                </div>

                <a class="btn btn--accent btn--sm nav__cta" href="{{ route('whatsapp', ['source' => 'nav', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">
                    {{ __('site.nav.cta') }}
                    <span class="btn__arrow"><x-icon name="arrow" /></span>
                </a>

                <button
                    class="nav__burger"
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open"
                    aria-controls="site-menu"
                >
                    <span>{{ __('site.nav.menu') }}</span>
                    <span class="nav__burger-ico" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </header>

    <div
        class="menu"
        id="site-menu"
        :class="{ 'is-open': open }"
        :aria-hidden="!open"
        :inert="!open"
    >
        <ul class="menu__links">
            @foreach (\App\Support\Content::nav() as $item)
                <li>
                    <a href="{{ \App\Support\Locale::route($item['route']) }}" @click="open = false">
                        {{ \App\Support\Content::pick($item['label']) }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="menu__foot">
            @php($contact = \App\Support\Content::contact())
            <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
            <a href="tel:{{ $contact['phone_href'] }}">{{ $contact['phone_display'] }}</a>
            <div class="lang">
                <a href="{{ \App\Support\Locale::alternate('id') }}" class="{{ \App\Support\Locale::isEnglish() ? '' : 'is-on' }}">ID</a>
                <a href="{{ \App\Support\Locale::alternate('en') }}" class="{{ \App\Support\Locale::isEnglish() ? 'is-on' : '' }}">EN</a>
            </div>
        </div>
    </div>
</div>

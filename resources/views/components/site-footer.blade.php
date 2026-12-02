@php
    $contact = \App\Support\Content::contact();
    $year = date('Y');
@endphp

<footer class="footer">
    <div class="wrap">
        <div class="footer__grid">
            <div class="footer__brand">
                <p class="label">{{ \App\Support\Content::pick(['id' => 'Event organizer korporat', 'en' => 'Corporate event organizer']) }}</p>
                <p class="h3" style="margin: 0.75rem 0 0; max-width: 18ch;">{{ __('site.footer.tagline') }}</p>
            </div>

            <div class="footer__col">
                <h3 class="label">{{ __('site.footer.explore') }}</h3>
                <ul>
                    @foreach (\App\Support\Content::nav() as $item)
                        <li>
                            <a href="{{ \App\Support\Locale::route($item['route']) }}">
                                {{ \App\Support\Content::pick($item['label']) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="footer__col">
                <h3 class="label">{{ __('site.footer.contact') }}</h3>
                <ul>
                    <li><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                    <li><a href="tel:{{ $contact['phone_href'] }}">{{ $contact['phone_display'] }}</a></li>
                    <li><a href="{{ route('whatsapp', ['source' => 'footer', 'locale' => app()->getLocale(), 'page' => request()->path()]) }}" target="_blank" rel="noopener">{{ __('site.actions.whatsapp') }}</a></li>
                    <li style="color: var(--txt-3); font-size: 0.875rem; line-height: 1.5;">
                        {{ \App\Support\Content::pick($contact['address']) }}
                    </li>
                </ul>
            </div>
        </div>

        <p class="footer__wordmark" aria-hidden="true">MOTIF 27</p>

        <div class="footer__bottom">
            <span>© {{ $year }} Motif 27. {{ __('site.common.rights') }}</span>
            <span>{{ __('site.footer.made') }}</span>
        </div>
    </div>
</footer>

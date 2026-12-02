@props(['cities'])

<div class="clocks" role="group" aria-label="{{ __('site.contact.city') }}">
    @foreach ($cities as $city)
        <span class="clock">
            <span>{{ $city['code'] }}</span>
            <b data-clock="{{ $city['tz'] }}">--:--</b>
            <span>{{ $city['zone'] }}</span>
        </span>
    @endforeach
</div>

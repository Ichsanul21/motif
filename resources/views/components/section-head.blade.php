@props(['number', 'label', 'title', 'accent' => null, 'lead' => null, 'aside' => null])

<div class="head">
    <p class="head__k label">
        <span class="head__n">{{ $number }}</span>
        {{ $label }}
    </p>

    <h2 class="head__t h2">
        {{ $title }}
        @if ($accent)
            <span class="head__accent">{{ $accent }}</span>
        @endif
    </h2>

    @if ($lead)
        <p class="head__lead lead">{{ $lead }}</p>
    @endif

    @if ($aside)
        <div class="head__aside">{{ $aside }}</div>
    @endif
</div>

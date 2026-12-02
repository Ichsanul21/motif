@props(['stats'])

<section class="proof" aria-label="{{ __('site.site.name') }}">
    <div class="wrap proof__grid">
        @foreach ($stats as $stat)
            <div class="proof__item">
                <span class="proof__n">
                    <span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><span class="proof__suffix">{{ $stat['suffix'] }}</span>
                </span>
                <span class="proof__l label">{{ \App\Support\Content::pick($stat['label']) }}</span>
            </div>
        @endforeach
    </div>
</section>

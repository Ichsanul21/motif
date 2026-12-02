@props(['faqs'])

<div class="faq" x-data="{ active: 0 }">
    @foreach ($faqs as $index => $faq)
        <div class="faq__item" :class="{ 'is-open': active === {{ $index }} }">
            <button
                class="faq__head"
                type="button"
                @click="active = active === {{ $index }} ? null : {{ $index }}"
                :aria-expanded="active === {{ $index }}"
                aria-controls="faq-panel-{{ $index }}"
            >
                <span class="faq__q">{{ \App\Support\Content::pick($faq['q']) }}</span>
                <span class="faq__plus" aria-hidden="true"></span>
            </button>

            <div
                class="faq__panel"
                id="faq-panel-{{ $index }}"
                role="region"
                :inert="active !== {{ $index }}"
                :aria-hidden="active !== {{ $index }}"
            >
                <div class="faq__panel-inner">
                    <p class="faq__a">{{ \App\Support\Content::pick($faq['a']) }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<noscript>
    <style>
        .faq__panel { grid-template-rows: 1fr; }
        .faq__a { opacity: 1; transform: none; }
    </style>
</noscript>

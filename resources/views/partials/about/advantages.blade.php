@php($adv = $page['advantages'])
<section class="ab-section" aria-labelledby="ab-adv-title">
    <x-section-heading id="ab-adv-title" :title="$adv['title']" :subtitle="$adv['subtitle']" />

    <div class="ab-adv">
        <x-grid-sep edge="top" class="ab-adv__sep" />
        @foreach ($adv['items'] as $item)
            <article class="ab-adv__item" style="--glow: #5fc2db">
                <x-icon :name="$item['icon']" size="32" class="glow-icon" />
                <h3 class="ab-adv__title" dir="auto">{{ $item['title'] }}</h3>
                <p class="ab-adv__text">{{ $item['text'] }}</p>
            </article>
            @unless ($loop->last)
                {{-- Row breaks: after every 4th item on desktop, every 3rd on tablet, every item on mobile. --}}
                <x-grid-sep :class="\Illuminate\Support\Arr::toCssClasses(['ab-adv__sep', 'is-r4' => $loop->iteration % 4 === 0, 'is-r3' => $loop->iteration % 3 === 0])" />
            @endunless
        @endforeach
        <x-grid-sep edge="bottom" class="ab-adv__sep" />
    </div>
</section>

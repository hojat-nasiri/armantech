<section class="section solutions" id="solutions" aria-labelledby="solutions-title">
    <div class="container">
        <x-section-heading id="solutions-title" :title="$solutions['title']" :subtitle="$solutions['subtitle']" />

        <ul class="solutions__grid">
            @foreach ($solutions['items'] as $item)
                <li>
                    <a href="{{ $item['href'] }}" class="solution-card" style="--glow: {{ $item['glow'] }}">
                        <span class="solution-card__top">
                            <x-icon :name="$item['icon']" size="32" class="solution-card__icon glow-icon" />
                            <x-icon name="arrow-left" size="16" class="solution-card__arrow" />
                        </span>
                        <span class="solution-card__body">
                            <span class="solution-card__title">{{ $item['title'] }}</span>
                            <span class="solution-card__text">{{ $item['text'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

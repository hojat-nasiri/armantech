<section class="section why" aria-labelledby="why-title">
    <div class="container">
        <x-section-heading id="why-title" :title="$why['title']" :subtitle="$why['subtitle']" />

        <ul class="why__grid">
            @foreach ($why['items'] as $item)
                <li class="why-card" style="--glow: {{ $item['glow'] }}">
                    <x-icon :name="$item['icon']" size="40" class="why-card__icon glow-icon" />
                    <div class="why-card__body">
                        <h3 class="why-card__title">{{ $item['title'] }}</h3>
                        <p class="why-card__text">{{ $item['text'] }}</p>
                    </div>
                    <a href="{{ $item['href'] }}" class="btn btn--ghost btn--sm">
                        <span>{{ $item['link'] }}</span>
                        <x-icon name="arrow-left" size="20" />
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

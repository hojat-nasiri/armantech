<section class="hero" aria-labelledby="hero-title">
    <div class="hero__stage" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/hero.webp') }}" type="image/webp">
            <img class="hero__photo" src="{{ asset('images/hero.jpg') }}" width="1440" height="720" alt="" fetchpriority="high">
        </picture>
        <div class="hero__rings">
            <img src="{{ asset('images/hero-rings.png') }}" width="426" height="417" alt="">
            @foreach ($hero['dots'] as [$x, $y, $variant])
                <span @class(['hero__dot', 'hero__dot--b' => $variant === 'b']) style="--x: {{ $x }}%; --y: {{ $y }}%"></span>
            @endforeach
        </div>
        <span class="hero__led"></span>
    </div>

    <div class="container hero__content">
        <div class="hero__body">
            <div class="hero__head">
                <span class="badge-icon"><x-icon name="shield" size="24" /></span>
                <h1 class="hero__title" id="hero-title">{{ $hero['title'] }}</h1>
                <p class="hero__subtitle">{{ $hero['subtitle'] }}</p>
            </div>

            <span class="hero__divider" aria-hidden="true"></span>

            <ul class="hero__features">
                @foreach ($hero['features'] as $feature)
                    <li>
                        <x-icon :name="$feature['icon']" size="20" />
                        <span>{{ $feature['label'] }}</span>
                    </li>
                @endforeach
            </ul>

            <a class="btn btn--light btn--lg hero__cta" href="{{ $hero['cta']['href'] }}">
                <x-icon name="headset" size="20" />
                <span>{{ $hero['cta']['label'] }}</span>
            </a>
        </div>
    </div>
</section>

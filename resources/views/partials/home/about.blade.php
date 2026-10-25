<section class="section about" id="about" aria-labelledby="about-title">
    <div class="container about__inner">
        <div class="about__media" aria-hidden="true">
            <span class="about__outline about__outline--1"></span>
            <span class="about__outline about__outline--2"></span>
            <div class="about__photo">
                <img src="{{ asset('images/about.jpg') }}" width="346" height="678" loading="lazy" alt="">
            </div>
            <span class="glow-dot glow-dot--lg" style="--x: 24.7px; --y: 329px"></span>
            <span class="glow-dot glow-dot--sm" style="--x: 232px; --y: 321px"></span>
        </div>

        <div class="about__body">
            <div class="about__content">
                <div class="about__head">
                    <img class="about__badge" src="{{ asset('images/brand/badge.png') }}" width="44" height="44" alt="">
                    <h2 class="about__title" id="about-title">
                        <span class="about__kicker">{{ $about['kicker'] }}</span>
                        <span class="about__name">{{ $about['title'] }}</span>
                    </h2>
                </div>
                <div class="about__text">
                    @foreach ($about['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <a class="btn btn--dark btn--lg about__cta" href="{{ $about['cta']['href'] }}">{{ $about['cta']['label'] }}</a>
        </div>
    </div>
</section>

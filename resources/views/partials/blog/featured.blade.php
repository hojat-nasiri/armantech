<section class="blog-featured" aria-label="مقالات برگزیده">
    <article class="blog-lead">
        <a class="blog-lead__media" href="{{ $featuredMain['href'] }}" tabindex="-1" aria-hidden="true">
            <img src="{{ asset($featuredMain['image']) }}" width="700" height="400" alt="" fetchpriority="high">
        </a>
        <div class="blog-lead__body">
            <h2 class="blog-lead__title"><a href="{{ $featuredMain['href'] }}">{{ $featuredMain['title'] }}</a></h2>
            @if ($featuredMain['subtitle'])
                <p class="blog-lead__subtitle">{{ $featuredMain['subtitle'] }}</p>
            @endif
            <p class="blog-lead__text">{{ $featuredMain['excerpt'] }}</p>
        </div>
    </article>

    <ul class="blog-featured__list">
        @foreach ($featuredList as $article)
            <li>
                <a class="feature-row" href="{{ $article['href'] }}">
                    <img class="feature-row__image" src="{{ asset($article['image']) }}" width="143" height="80" alt="">
                    <span class="feature-row__body">
                        <span class="feature-row__title">{{ $article['title'] }}</span>
                        <span class="feature-row__excerpt">{{ $article['excerpt'] }}</span>
                    </span>
                    <x-icon name="arrow-left" size="16" class="feature-row__arrow" />
                </a>
            </li>
        @endforeach
    </ul>
</section>

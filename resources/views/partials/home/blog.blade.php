<section class="section blog" id="blog" aria-label="مقالات">
    <div class="container">
        <ul class="blog__grid">
            @foreach ($posts as $post)
                <li>
                    <a href="{{ $post['href'] }}" class="post-card">
                        <img class="post-card__image" src="{{ asset($post['image']) }}" width="532" height="640" loading="lazy" alt="">
                        <h3 class="post-card__title">{{ $post['title'] }}</h3>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="blog__more">
            <a class="btn btn--light btn--sm blog__cta" href="{{ $postsCta['href'] }}">
                <span>{{ $postsCta['label'] }}</span>
                <x-icon name="arrow-left" size="20" />
            </a>
        </div>
    </div>
</section>

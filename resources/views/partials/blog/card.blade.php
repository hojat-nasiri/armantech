<a class="blog-card" href="{{ $article['href'] }}">
    <img class="blog-card__image" src="{{ asset($article['image']) }}" width="333" height="187" alt="" loading="lazy">
    <span class="blog-card__body">
        <span class="blog-card__title">{{ $article['title'] }}</span>
        <span class="blog-card__excerpt">{{ $article['excerpt'] }}</span>
        <x-icon name="arrow-left" size="16" class="blog-card__arrow" />
    </span>
</a>

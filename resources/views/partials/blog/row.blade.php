<a class="blog-row" href="{{ $article['href'] }}">
    <img class="blog-row__image" src="{{ asset($article['image']) }}" width="178" height="100" alt="" loading="lazy">
    <span class="blog-row__body">
        <span class="blog-row__title">{{ $article['title'] }}</span>
        <span class="blog-row__excerpt">{{ $article['excerpt'] }}</span>
    </span>
</a>

@php
    $selected = collect($product['gallery'])->search(fn ($item) => $item['selected'] ?? false) ?: 0;
    $current = $product['gallery'][$selected];
@endphp
<section class="pd-hero" aria-labelledby="pd-title">
    <div class="pd-hero__info">
        <div class="pd-hero__text">
            <h1 class="pd-hero__title" id="pd-title"><bdi>{{ $product['name'] }}</bdi></h1>
            <p class="pd-hero__desc">{{ $product['description'] }}</p>
        </div>
        <a class="btn btn--dark btn--lg pd-hero__cta" href="{{ $product['cta']['href'] }}">
            <x-icon name="headset" size="20" />
            <span>{{ $product['cta']['label'] }}</span>
        </a>
    </div>

    <div class="pd-gallery" data-gallery>
        <figure class="pd-gallery__main">
            <img src="{{ asset($current['image']) }}" width="640" height="640" alt="{{ $current['alt'] }}" data-gallery-main fetchpriority="high">
            <span class="pd-play pd-play--lg" data-gallery-play @unless (array_key_exists('video', $current)) hidden @endunless aria-hidden="true">
                @include('partials.product.play-icon')
            </span>
        </figure>

        <div class="pd-thumbs" data-thumbs>
            <button type="button" class="pd-thumbs__arrow pd-thumbs__arrow--prev" data-thumbs-prev aria-label="تصویرهای بعدی">
                <x-icon name="chevron-left" size="24" />
            </button>
            <ul class="pd-thumbs__track" data-thumbs-track>
                @foreach ($product['gallery'] as $i => $item)
                    <li>
                        <button type="button" @class(['pd-thumb', 'is-active' => $i === $selected, 'pd-thumb--video' => array_key_exists('video', $item)])
                            data-gallery-item data-src="{{ asset($item['image']) }}" data-alt="{{ $item['alt'] }}"
                            @if (array_key_exists('video', $item)) data-video="{{ $item['video'] }}" @endif
                            aria-label="{{ $item['alt'] }}" aria-pressed="{{ $i === $selected ? 'true' : 'false' }}">
                            <img src="{{ asset($item['image']) }}" width="640" height="640" alt="" loading="lazy">
                            @if (array_key_exists('video', $item))
                                <span class="pd-play" aria-hidden="true">@include('partials.product.play-icon')</span>
                            @endif
                        </button>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="pd-thumbs__arrow pd-thumbs__arrow--next" data-thumbs-next aria-label="تصویرهای قبلی">
                <x-icon name="chevron-left" size="24" />
            </button>
        </div>
    </div>

    <div class="pd-highlights">
        <h2 class="pd-highlights__title">ویژگی‌های اصلی</h2>
        <dl class="pd-highlights__list">
            @foreach ($product['highlights'] as $item)
                <div class="pd-highlights__row">
                    <dt>{{ $item['label'] }}</dt>
                    <dd><bdi>{{ $item['value'] }}</bdi></dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

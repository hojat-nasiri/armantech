@props([
    'title',
    'text',
    'cta',
    'image',
    'imageMobile' => null,
    'width' => 779,
    'height' => 494,
    'titleId' => null,
])
{{-- Dark call-to-action banner: copy on the start side, artwork bleeding off the end side. --}}
<div {{ $attributes->class(['banner']) }}>
    <div class="banner__media" aria-hidden="true">
        <picture>
            @if ($imageMobile)
                <source media="(max-width: 767.98px)" srcset="{{ asset($imageMobile) }}">
            @endif
            <img src="{{ asset($image) }}" width="{{ $width }}" height="{{ $height }}" loading="lazy" alt="">
        </picture>
    </div>
    <div class="banner__body">
        <h2 class="banner__title" @if ($titleId) id="{{ $titleId }}" @endif>{{ $title }}</h2>
        <p class="banner__text">{{ $text }}</p>
        <a class="btn btn--light btn--sm btn--shadow banner__cta" href="{{ $cta['href'] }}">
            <x-icon name="headset" size="20" />
            <span>{{ $cta['label'] }}</span>
        </a>
    </div>
</div>

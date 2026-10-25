@php
    // Keep hyphenated model numbers (FG-60F, CCR1036-12G-4S, …) on one line.
    $title = preg_replace('/[A-Za-z0-9]+(?:-[A-Za-z0-9]+)+/', '<span class="nobr">$0</span>', e($product['title']));
@endphp
<li class="product-grid__item">
    <a href="{{ $product['href'] }}" class="product-card">
        <img class="product-card__image" src="{{ asset($product['image']) }}" width="300" height="300" loading="lazy" alt="">
        <span class="product-card__title">{!! $title !!}</span>
        <x-icon name="chevron-left" size="24" class="product-card__chevron" />
    </a>
</li>

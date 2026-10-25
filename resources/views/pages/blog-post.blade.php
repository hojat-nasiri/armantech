@extends('layouts.app')

@section('title', $post['title'].' | مقالات آرمان تک')
@section('description', $post['lead'])
@section('body-class', 'page-post')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/blog-post.css') }}?v={{ @filemtime(public_path('css/blog-post.css')) ?: '1' }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/blog-post.js') }}?v={{ @filemtime(public_path('js/blog-post.js')) ?: '1' }}" defer></script>
@endpush

@section('content')
    <div class="page-lines page-lines--full" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    <div class="container post-page">
        <x-breadcrumb class="post-breadcrumb breadcrumb--scroll" :items="[
            ['label' => 'مقالات', 'href' => route('blog.index'), 'accent' => true],
            ['label' => $post['title']],
        ]" />

        <div class="post-layout">
            <article class="post" aria-labelledby="post-title">
                <header class="post__header">
                    <div class="post__heading">
                        <h1 class="post__title" id="post-title">{{ $post['title'] }}</h1>
                        <p class="post__subtitle">{{ $post['subtitle'] }}</p>
                    </div>

                    <ul class="post__meta">
                        <li class="post__meta-item post__meta-item--category">
                            <x-icon name="portfolio" size="16" />
                            <span>دسته‌بندی:</span>
                            <a href="{{ $post['category']['href'] }}">{{ $post['category']['label'] }}</a>
                        </li>
                        <li class="post__meta-item">
                            <x-icon name="duration" size="16" />
                            <span>زمان مطالعه: {{ $post['readingTime'] }}</span>
                        </li>
                        <li class="post__meta-item">
                            <x-icon name="calendar" size="16" />
                            <span>تاریخ انتشار: <time datetime="{{ $post['dateIso'] }}">{{ $post['date'] }}</time></span>
                        </li>
                    </ul>

                    <figure class="post__hero">
                        <img src="{{ asset($post['hero']) }}" width="829" height="400" alt="" fetchpriority="high">
                    </figure>
                </header>

                <p class="post__lead">{{ $post['lead'] }}</p>

                @foreach ($post['sections'] as $section)
                    @php($image = $section['image'] ?? null)
                    <section @class(['post__section', 'post__section--'.($image['layout'] ?? 'text')]) id="{{ $section['id'] }}" aria-labelledby="{{ $section['id'] }}-title">
                        @if ($image)
                            <figure class="post__figure">
                                <picture>
                                    @if (! empty($image['mobile']))
                                        <source media="(max-width: 767.98px)" srcset="{{ asset($image['mobile']) }}">
                                    @endif
                                    <img src="{{ asset($image['src']) }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}" alt="" loading="lazy">
                                </picture>
                            </figure>
                        @endif
                        <div class="post__section-body">
                            <h2 class="post__section-title" id="{{ $section['id'] }}-title">{{ $section['title'] }}</h2>
                            @foreach ($section['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                {{-- Tablet & mobile: floating "table of contents" button --}}
                <div class="toc-fab" data-toc>
                    <div class="toc-fab__backdrop" hidden data-toc-backdrop></div>
                    <div class="toc-fab__panel" id="toc-panel" role="dialog" aria-modal="true" aria-labelledby="toc-panel-title" hidden data-toc-panel>
                        <button class="toc-fab__back" type="button" data-toc-close>
                            <x-icon name="arrow-right" size="16" />
                            <span>بازگشت</span>
                        </button>
                        <p class="toc-fab__title" id="toc-panel-title">
                            <x-icon name="paper-list" size="20" />
                            <span>فهرست مطالب</span>
                        </p>
                        @include('partials.blog.toc-list', ['sections' => $post['sections']])
                    </div>
                    <button class="toc-fab__toggle" type="button" aria-expanded="false" aria-controls="toc-panel" data-toc-toggle>
                        <x-icon name="paper-list" size="20" />
                        <span>فهرست مطالب</span>
                        <x-icon name="chevron-down" size="16" class="toc-fab__chevron" />
                        <x-icon name="close" size="16" class="toc-fab__x" />
                    </button>
                </div>
            </article>

            <aside class="post-toc" aria-labelledby="post-toc-title">
                <p class="post-toc__title" id="post-toc-title">
                    <x-icon name="paper-list" size="20" />
                    <span>فهرست مطالب</span>
                </p>
                @include('partials.blog.toc-list', ['sections' => $post['sections']])
            </aside>
        </div>

        <section class="post-promo" aria-labelledby="post-promo-title">
            <picture class="post-promo__media">
                <source media="(max-width: 767.98px)" srcset="{{ asset('images/blog/post/promo-m.jpg') }}">
                <img src="{{ asset('images/blog/post/promo.jpg') }}" width="477" height="324" alt="" loading="lazy">
            </picture>
            <div class="post-promo__body">
                <h2 class="post-promo__title" id="post-promo-title">{{ $post['promo']['title'] }}</h2>
                <p class="post-promo__text">{{ $post['promo']['text'] }}</p>
                <a class="btn btn--light btn--shadow post-promo__cta" href="{{ $post['promo']['cta']['href'] }}">
                    <x-icon name="headset" size="20" />
                    <span>{{ $post['promo']['cta']['label'] }}</span>
                </a>
            </div>
        </section>

        <section class="post-products" aria-labelledby="post-products-title" data-carousel>
            <h2 class="post-products__title" id="post-products-title">{{ $post['productsTitle'] }}</h2>
            <ul class="post-products__track" data-carousel-track>
                @foreach ($post['products'] as $product)
                    <li class="post-products__item">
                        <a class="product-tile" href="{{ $product['href'] }}">
                            <img class="product-tile__image" src="{{ asset($product['image']) }}" width="139" height="140" alt="" loading="lazy">
                            <span class="product-tile__name">{!! \App\Support\Blog::latinRuns($product['title']) !!}</span>
                            <x-icon name="chevron-left" size="24" class="product-tile__chevron" />
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="post-products__nav" data-carousel-nav hidden>
                <button type="button" class="customers__arrow customers__arrow--prev" aria-label="محصول قبلی" data-carousel-prev>
                    <x-slider-arrow />
                </button>
                <div class="customers__dots" data-carousel-dots></div>
                <button type="button" class="customers__arrow customers__arrow--next" aria-label="محصول بعدی" data-carousel-next>
                    <x-slider-arrow />
                </button>
            </div>
        </section>
    </div>
@endsection

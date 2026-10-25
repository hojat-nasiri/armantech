@extends('layouts.app')

@section('title', $category['title'].' | آرمان تک')
@section('description', \Illuminate\Support\Str::limit($category['description'], 155))
@section('body-class', 'page-catalog')

@push('head')
    <script>document.documentElement.classList.add('js')</script>
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}?v={{ @filemtime(public_path('css/catalog.css')) ?: '1' }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/catalog.js') }}?v={{ @filemtime(public_path('js/catalog.js')) ?: '1' }}" defer></script>
@endpush

@section('content')
    <div class="page-lines page-lines--full" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    <div class="container catalog">
        <x-breadcrumb :items="[
            ['label' => 'محصولات', 'href' => '#'],
            ['label' => $category['breadcrumb']],
        ]" />

        <section class="catalog-intro" aria-labelledby="catalog-title">
            <div class="catalog-intro__text" data-expandable>
                <h1 class="catalog-intro__title" id="catalog-title"><bdi>{{ $category['title'] }}</bdi></h1>
                <div class="catalog-intro__desc" id="catalog-desc">
                    <p>{{ $category['description'] }}</p>
                </div>
                <button type="button" class="catalog-intro__toggle" data-expandable-toggle aria-expanded="false" aria-controls="catalog-desc" aria-label="نمایش کامل توضیحات">
                    <x-icon name="chevron-down" size="24" />
                </button>
            </div>

            <a class="btn btn--dark btn--lg catalog-intro__cta" href="{{ $category['cta']['href'] }}">
                <x-icon name="headset" size="20" />
                <span>{{ $category['cta']['label'] }}</span>
            </a>
        </section>

        <div class="catalog-body">
            @include('partials.catalog.filters')

            <section class="catalog-products" aria-label="محصولات" data-catalog-results>
                <button type="button" class="filter-toggle" data-filters-open aria-controls="catalog-filters" aria-expanded="false">
                    <x-icon name="filters" size="16" class="filter-toggle__icon" />
                    <span class="filter-toggle__sep" aria-hidden="true"></span>
                    <span class="filter-toggle__label">فیلتر محصولات</span>
                    <x-icon name="chevron-down" size="16" />
                </button>

                @if (count($products))
                    <ul class="product-grid" data-product-list @if ($collapsed) data-collapsed @endif>
                        @foreach ($products as $product)
                            @include('partials.catalog.product-card')
                        @endforeach
                    </ul>
                @else
                    <p class="catalog-empty">محصولی با این فیلترها پیدا نشد.</p>
                @endif

                @if ($moreUrl)
                    <a class="catalog-more" href="{{ $moreUrl }}" data-load-more data-next="{{ $nextPageUrl }}">
                        <span>نمایش بیشتر</span>
                        <x-icon name="chevron-down" size="20" />
                    </a>
                @endif
            </section>
        </div>
    </div>
@endsection

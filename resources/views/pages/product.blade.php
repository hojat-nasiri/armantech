@extends('layouts.app')

@section('title', $product['name'].' | آرمان تک')
@section('description', \Illuminate\Support\Str::limit($product['description'], 155))
@section('body-class', 'page-product')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}?v={{ @filemtime(public_path('css/product.css')) ?: '1' }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/product.js') }}?v={{ @filemtime(public_path('js/product.js')) ?: '1' }}" defer></script>
@endpush

@section('content')
    <div class="page-lines page-lines--full" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    <div class="container pd">
        <x-breadcrumb class="breadcrumb--scroll" :items="[
            ['label' => 'محصولات', 'href' => '#'],
            ['label' => $category['breadcrumb'], 'href' => route('products.category', $category['slug']), 'accent' => true],
            ['label' => $product['brand']['label'], 'href' => route('products.category', ['category' => $category['slug'], 'filtered' => 1, 'brand' => [$product['brand']['value']]]), 'accent' => true],
            ['label' => $product['name']],
        ]" />

        @include('partials.product.hero')

        <div class="pd-body">
            @include('partials.product.tabs')

            <div class="pd-sections">
                @include('partials.product.models')
                @include('partials.product.hardware')

                <div class="pd-specs" id="specs" data-spy-section>
                    @foreach ($product['specs'] as $block)
                        @include('partials.product.spec-block')
                    @endforeach

                    @include('partials.product.poe')
                    @include('partials.product.license')
                </div>

                @include('partials.product.guide')
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', ($query !== '' ? 'جستجوی «'.$query.'» در مقالات' : 'مقالات').' | آرمان تک')
@section('description', 'مقالات آرمان تک درباره امنیت شبکه، مراکز داده، زیرساخت، پشتیبانی و رایانش ابری')
@section('body-class', 'page-blog')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}?v={{ @filemtime(public_path('css/blog.css')) ?: '1' }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/blog.js') }}?v={{ @filemtime(public_path('js/blog.js')) ?: '1' }}" defer></script>
@endpush

@section('content')
    <div class="page-lines page-lines--full" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    <div class="container blog-page">
        <h1 class="sr-only">مقالات آرمان تک</h1>

        @include('partials.blog.search')
        @include('partials.blog.featured')

        <section class="blog-archive" id="articles" aria-label="فهرست مقالات" data-blog-results>
            <nav class="blog-chips" aria-label="دسته‌بندی مقالات">
                <ul class="blog-chips__list">
                    @foreach ($categories as $slug => $label)
                        <li>
                            <a class="blog-chip @if ($slug === $category && $query === '') is-active @endif" href="{{ $chipUrl($slug) }}" data-blog-chip
                               @if ($slug === $category && $query === '') aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="blog-archive__content">
                @if ($filtered)
                    <p class="blog-archive__status" role="status">
                        @if ($query !== '')
                            نتیجه جستجو برای «<bdi>{{ $query }}</bdi>»{{ $category !== '' ? ' در '.$categories[$category] : '' }}:
                        @else
                            مقالات {{ $categories[$category] }}:
                        @endif
                        <strong>{{ \App\Support\Blog::faDigits($total) }} مقاله</strong>
                    </p>
                @endif

                @if (count($grid))
                    <ul class="blog-grid">
                        @foreach ($grid as $article)
                            <li>@include('partials.blog.card', ['article' => $article])</li>
                        @endforeach
                    </ul>
                @endif

                @if (count($list))
                    <ul @class(['blog-list', 'blog-list--rtl' => $filtered]) data-blog-list>
                        @foreach ($list as $article)
                            <li>@include('partials.blog.row', ['article' => $article])</li>
                        @endforeach
                    </ul>
                @elseif ($filtered)
                    <div class="blog-empty">
                        <img src="{{ asset('images/blog/empty-box.png') }}" width="144" height="122" alt="">
                        <p>برای عبارت موردنظر شما مطلبی پیدا نشد.</p>
                    </div>
                @endif
            </div>

            @if ($moreUrl)
                <a class="btn btn--light blog-more" href="{{ $moreUrl }}" data-blog-more>
                    <span>نمایش بیشتر</span>
                    <x-icon name="chevron-down" size="20" />
                </a>
            @endif
        </section>
    </div>
@endsection

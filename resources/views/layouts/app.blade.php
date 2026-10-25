@php
    $assetVersion = fn (string $path) => asset($path).'?v='.(@filemtime(public_path($path)) ?: '1');
@endphp
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'آرمان تک؛ ارائه راهکارهای پیشرفته امنیت شبکه و زیرساخت سازمانی در برابر تهدیدات سایبری')">
    <meta name="theme-color" content="#0a3856">
    <title>@yield('title', 'آرمان تک | امنیت شبکه و زیرساخت سازمانی')</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preload" href="{{ asset('fonts/vazirmatn/Vazirmatn-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/vazirmatn/Vazirmatn-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ $assetVersion('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ $assetVersion('css/app.css') }}">
    @stack('head')
</head>
<body class="@yield('body-class')">
    <a class="skip-link" href="#main">پرش به محتوای اصلی</a>

    @include('partials.header')
    @include('partials.drawer')

    <main id="main" class="site-main">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.icon-sprite')

    <script src="{{ $assetVersion('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>

@extends('layouts.app')

@section('title', 'درباره آرمان تک')
@section('description', $page['intro']['paragraphs'][0])
@section('body-class', 'page-about')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}?v={{ @filemtime(public_path('css/about.css')) ?: '1' }}">
@endpush

@section('content')
    <div class="page-lines page-lines--full" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    <div class="container ab">
        @include('partials.about.intro')
        @include('partials.about.pillars')
        @include('partials.about.expertise')
        @include('partials.about.services')
        @include('partials.about.advantages')
        @include('partials.about.industries')
        @include('partials.about.team')
        @include('partials.about.certificates')
        @include('partials.about.commitment')
    </div>
@endsection

@extends('layouts.app')

@section('body-class', 'page-home')

@section('content')
    @include('partials.home.hero')

    <div class="page-lines" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    @include('partials.home.about')
    @include('partials.home.solutions')
    @include('partials.home.banner')
    @include('partials.home.why')
    @include('partials.home.customers')
    @include('partials.home.blog')
@endsection

@extends('layouts.app')

@section('title', $page['title'].' | آرمان تک')
@section('description', $page['text'])
@section('body-class', 'page-request')

@push('head')
    <script>document.documentElement.classList.add('js')</script>
    <link rel="stylesheet" href="{{ asset('css/consultation.css') }}?v={{ @filemtime(public_path('css/consultation.css')) ?: '1' }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/consultation.js') }}?v={{ @filemtime(public_path('js/consultation.js')) ?: '1' }}" defer></script>
@endpush

@section('content')
    <div class="page-lines page-lines--full" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    <div class="container req">
        <x-breadcrumb class="breadcrumb--scroll" :items="$page['breadcrumb']" />

        <div class="req__grid">
            @include('partials.consultation.info')
            @include('partials.consultation.form')
        </div>
    </div>
@endsection

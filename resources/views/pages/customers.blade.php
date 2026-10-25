@extends('layouts.app')

@section('title', 'مشتریان | آرمان تک')
@section('description', $page['subtitle'])
@section('body-class', 'page-customers')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/customers.css') }}?v={{ @filemtime(public_path('css/customers.css')) ?: '1' }}">
@endpush

@section('content')
    <div class="page-lines page-lines--full" aria-hidden="true">
        <div class="container page-lines__grid"><span></span><span></span><span></span><span></span></div>
    </div>

    <div class="container clients">
        <section class="clients__intro" aria-labelledby="clients-title">
            <x-section-heading id="clients-title" :title="$page['title']" :subtitle="$page['subtitle']" />

            <div class="logo-wall" role="list">
                @foreach ($page['logos'] as $logo)
                    <div class="logo-wall__item" role="listitem" style="--tw: {{ $logo['tw'] ?? $logo['w'] }}px">
                        <img src="{{ asset('images/customers/'.$logo['file']) }}" width="{{ $logo['w'] }}" height="{{ $logo['h'] }}" alt="{{ $logo['name'] }}" loading="lazy">
                    </div>
                    @unless ($loop->last)
                        {{-- Divider between items; on 4-column layouts only the one closing each row shows. --}}
                        <div @class(['logo-wall__sep', 'logo-wall__sep--row' => $loop->iteration % 4 === 0]) aria-hidden="true">
                            <span class="logo-wall__mark logo-wall__mark--edge-start"></span>
                            <span class="logo-wall__mark logo-wall__mark--a"></span>
                            <span class="logo-wall__mark logo-wall__mark--b"></span>
                            <span class="logo-wall__mark logo-wall__mark--c"></span>
                            <span class="logo-wall__mark logo-wall__mark--edge-end"></span>
                        </div>
                    @endunless
                @endforeach
            </div>
        </section>

        <section class="clients__cta" aria-labelledby="clients-cta-title">
            <x-cta-banner
                class="banner--clients"
                title-id="clients-cta-title"
                :title="$page['banner']['title']"
                :text="$page['banner']['text']"
                :cta="$page['banner']['cta']"
                image="images/customers-cta.jpg"
                image-mobile="images/customers-cta-m.jpg"
                :width="779"
                :height="494"
            />
        </section>
    </div>
@endsection

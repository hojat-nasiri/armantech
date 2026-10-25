@php($intro = $page['intro'])
<section class="ab-split ab-intro" aria-labelledby="ab-title">
    <div class="ab-split__body">
        <div class="ab-split__head">
            <span class="ab-badge ab-badge--logo" aria-hidden="true"><x-icon name="logo-mark" size="24" /></span>
            <p class="ab-split__kicker">{{ $intro['kicker'] }}</p>
            <h1 class="ab-split__title" id="ab-title">{{ $intro['title'] }}</h1>
        </div>
        @foreach ($intro['paragraphs'] as $paragraph)
            <p class="ab-split__text">{{ $paragraph }}</p>
        @endforeach
    </div>
    <figure class="ab-split__media">
        <img src="{{ asset('images/about/office.jpg') }}" width="690" height="549" alt="دفتر آرمان تک" fetchpriority="high">
    </figure>
</section>

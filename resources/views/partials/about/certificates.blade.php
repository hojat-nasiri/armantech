@php($certs = $page['certificates'])
<section class="ab-certs" aria-labelledby="ab-certs-title">
    <div class="ab-certs__head">
        <h2 class="ab-certs__title" id="ab-certs-title">{{ $certs['title'] }}</h2>
        <p class="ab-certs__subtitle">{{ $certs['subtitle'] }}</p>
    </div>

    <ul class="ab-certs__grid">
        @foreach ($certs['items'] as $cert)
            <li dir="ltr">{{ $cert }}</li>
        @endforeach
    </ul>

    <hr class="ab-certs__divider">

    <p class="ab-certs__text">{{ $certs['text'] }}</p>

    <a class="btn btn--light btn--lg ab-certs__cta" href="{{ $certs['cta']['href'] }}">
        <x-icon name="headset" size="20" />
        <span>{{ $certs['cta']['label'] }}</span>
    </a>
</section>

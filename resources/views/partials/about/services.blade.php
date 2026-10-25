@php($services = $page['services'])
<section class="ab-services" aria-labelledby="ab-services-title">
    <x-section-heading id="ab-services-title" :title="$services['title']" :subtitle="$services['subtitle']" />

    <div class="ab-services__body">
        <div class="ab-robot" aria-hidden="true">
            <span class="ab-robot__outline ab-robot__outline--1"></span>
            <span class="ab-robot__outline ab-robot__outline--2"></span>
            <span class="ab-robot__photo"><img src="{{ asset('images/about/services-robot.jpg') }}" width="330" height="678" alt="" loading="lazy"></span>
            <span class="glow-dot glow-dot--lg" style="--x: 8.8%; --y: 62.1%"></span>
            <span class="glow-dot glow-dot--sm" style="--x: 81%; --y: 60.6%"></span>
        </div>

        <div class="ab-services__content">
            <ul class="ab-services__list">
                @foreach ($services['items'] as $item)
                    <li>
                        <x-icon :name="$item['icon']" size="24" />
                        <span>{{ $item['label'] }}</span>
                    </li>
                @endforeach
            </ul>
            <a class="btn btn--dark btn--lg ab-services__cta" href="{{ $services['cta']['href'] }}">
                <x-icon name="headset" size="20" />
                <span>{{ $services['cta']['label'] }}</span>
            </a>
        </div>
    </div>
</section>

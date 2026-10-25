@php($ind = $page['industries'])
<section class="ab-section" aria-labelledby="ab-ind-title">
    <x-section-heading id="ab-ind-title" :title="$ind['title']" :subtitle="$ind['subtitle']" />

    <ul class="ab-ind">
        @foreach ($ind['items'] as $item)
            <li class="ab-ind__card">
                <picture>
                    <source media="(max-width: 1023.98px)" srcset="{{ asset('images/about/industries/'.$item['image'].'-wide.jpg') }}" width="618" height="540">
                    <img src="{{ asset('images/about/industries/'.$item['image'].'.jpg') }}" width="426" height="640" alt="" loading="lazy">
                </picture>
                <div class="ab-ind__label">
                    <x-icon :name="$item['icon']" size="32" />
                    <h3>{{ $item['label'] }}</h3>
                </div>
            </li>
        @endforeach
    </ul>
</section>

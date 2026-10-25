<section class="section customers-section" id="customers" aria-labelledby="customers-title">
    <div class="container">
        <div class="customers" data-slider>
            <x-section-heading id="customers-title" :title="$customers['title']" :subtitle="$customers['subtitle']" />

            <div class="customers__viewport" data-slider-viewport>
                <ul class="customers__track" data-slider-track>
                    @foreach ($customers['logos'] as $logo)
                        <li class="customers__logo" data-slider-item>
                            <img src="{{ asset('images/customers/'.$logo['file']) }}" width="{{ $logo['w'] }}" height="{{ $logo['h'] }}" loading="lazy" alt="{{ $logo['name'] }}">
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="customers__nav">
                <button type="button" class="customers__arrow customers__arrow--prev" data-slider-prev aria-label="مشتری قبلی">
                    <x-slider-arrow />
                </button>
                <div class="customers__dots" data-slider-dots role="tablist" aria-label="صفحه‌های اسلایدر"></div>
                <button type="button" class="customers__arrow customers__arrow--next" data-slider-next aria-label="مشتری بعدی">
                    <x-slider-arrow />
                </button>
            </div>
        </div>
    </div>
</section>

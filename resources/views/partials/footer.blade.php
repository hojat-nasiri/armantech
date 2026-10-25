@php($footer = $site['footer'])
<footer class="site-footer" id="contact">
    {{-- Consultation band --}}
    <section class="footer-cta" aria-labelledby="footer-cta-title">
        <div class="container footer-cta__inner">
            <div class="footer-cta__media">
                <img src="{{ asset('images/footer-cta.jpg') }}" width="433" height="274" loading="lazy" alt="">
            </div>
            <div class="footer-cta__body">
                <h2 class="footer-cta__title" id="footer-cta-title">
                    @foreach ($footer['cta']['title'] as $line)
                        <span>{{ $line }}</span>
                    @endforeach
                </h2>
                <p class="footer-cta__text">{{ $footer['cta']['text'] }}</p>
                <a class="btn btn--dark btn--sm" href="{{ $footer['cta']['button']['href'] }}">
                    <x-icon name="headset" size="20" />
                    <span>{{ $footer['cta']['button']['label'] }}</span>
                </a>
            </div>
        </div>
    </section>

    <div class="footer-main">
        <div class="container footer-grid">
            <div class="footer-links">
                <div class="footer-cols">
                    @foreach ($footer['columns'] as $i => $column)
                        <div class="footer-col" data-accordion data-accordion-group="footer" data-accordion-max="1023">
                            <h3 class="footer-col__title">
                                <button type="button" class="footer-col__toggle" data-accordion-toggle aria-expanded="false" aria-controls="footer-col-{{ $i }}">
                                    <span>{{ $column['title'] }}</span>
                                    <x-icon name="chevron-down" size="24" class="footer-col__chevron" />
                                </button>
                            </h3>
                            <ul class="footer-col__list" id="footer-col-{{ $i }}" data-accordion-panel>
                                @foreach ($column['links'] as $link)
                                    <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                <div class="footer-col footer-col--security" data-accordion data-accordion-group="footer" data-accordion-max="1023">
                    <h3 class="footer-col__title">
                        <button type="button" class="footer-col__toggle" data-accordion-toggle aria-expanded="false" aria-controls="footer-col-security">
                            <span>{{ $footer['security']['title'] }}</span>
                            <x-icon name="chevron-down" size="24" class="footer-col__chevron" />
                        </button>
                    </h3>
                    <div class="footer-security" id="footer-col-security" data-accordion-panel>
                        @foreach ($footer['security']['columns'] as $column)
                            <ul class="footer-col__list">
                                @foreach ($column as $link)
                                    <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="footer-brand">
                <a href="{{ url('/') }}" class="footer-brand__logo" aria-label="آرمان تک - صفحه اصلی">
                    <img src="{{ asset('images/brand/logo-white.png') }}" width="231" height="52" loading="lazy" alt="فن آوری اطلاعات و ارتباطات آرمان تندیس ایرانیان">
                </a>
                <p>{{ $footer['about'] }}</p>
            </div>

            <div class="footer-social">
                <ul class="footer-social__icons">
                    @foreach ($footer['social'] as $social)
                        <li>
                            <a href="{{ $social['href'] }}" aria-label="{{ $social['label'] }}" rel="noopener">
                                <x-icon :name="$social['icon']" size="24" />
                            </a>
                        </li>
                    @endforeach
                </ul>
                <ul class="footer-social__links">
                    @foreach ($footer['links'] as $link)
                        <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <hr class="footer-divider">

            <p class="footer-copy">{{ $footer['copyright'] }}</p>
        </div>
    </div>
</footer>

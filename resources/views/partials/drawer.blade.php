{{-- Tablet & mobile navigation drawer (Figma: "Burger Menu - Mobile"). --}}
<div class="drawer" id="drawer" data-drawer aria-hidden="true">
    <div class="drawer__backdrop" data-drawer-close></div>

    <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="منوی اصلی">
        <div class="drawer__head">
            <a class="brand" href="{{ url('/') }}" aria-label="آرمان تک - صفحه اصلی">
                <img src="{{ asset('images/brand/logo.png') }}" width="150" height="34" alt="فن آوری اطلاعات و ارتباطات آرمان تندیس ایرانیان">
            </a>
            <button type="button" class="drawer__close" data-drawer-close aria-label="بستن منو">
                <x-icon name="close" size="32" />
            </button>
        </div>

        <nav class="drawer-nav" aria-label="منوی موبایل">
            @foreach ($site['navigation'] as $item)
                @isset($item['mega'])
                    @php($menu = $site['mega'][$item['mega']])
                    <div class="drawer-acc" data-accordion data-accordion-group="drawer">
                        <button type="button" class="drawer-acc__toggle" data-accordion-toggle aria-expanded="false" aria-controls="drawer-{{ $item['mega'] }}">
                            <x-icon :name="$item['icon']" size="20" />
                            <span>{{ $item['label'] }}</span>
                            <x-icon name="chevron-down" size="20" class="drawer-acc__chevron" />
                        </button>

                        <div class="drawer-acc__panel" id="drawer-{{ $item['mega'] }}" data-accordion-panel hidden>
                            @if ($menu['type'] === 'products')
                                <div class="drawer-products" data-subnav>
                                    <ul class="drawer-products__list" data-subnav-root>
                                        @foreach ($menu['categories'] as $index => $category)
                                            <li>
                                                <button type="button" class="drawer-products__cat" data-subnav-open="cat-{{ $index }}">
                                                    <span dir="ltr">{{ $category['title'] }}</span>
                                                    <x-icon name="chevron-left" size="16" />
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>

                                    @foreach ($menu['categories'] as $index => $category)
                                        <div class="drawer-products__view" data-subnav-view="cat-{{ $index }}" hidden>
                                            <button type="button" class="drawer-products__back" data-subnav-back>
                                                <x-icon name="arrow-right" size="16" />
                                                <span>بازگشت</span>
                                            </button>
                                            <p class="drawer-products__label" dir="ltr">{{ $category['title'] }}</p>
                                            <ul class="drawer-products__items">
                                                @foreach ($category['items'] as $product)
                                                    <li>
                                                        <a href="#" class="drawer-products__link">
                                                            <span class="bullet" aria-hidden="true"></span>
                                                            <span dir="ltr">{{ $product }}</span>
                                                            <x-icon name="arrow-left" size="12" />
                                                        </a>
                                                    </li>
                                                @endforeach
                                                <li>
                                                    <a href="{{ $menu['all']['href'] }}" class="drawer-products__link">
                                                        <span class="bullet" aria-hidden="true"></span>
                                                        <span>{{ $menu['all']['label'] }}</span>
                                                        <x-icon name="arrow-left" size="12" />
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <ul class="drawer-links">
                                    @foreach ($menu['items'] as $link)
                                        <li>
                                            <a href="{{ $link['href'] }}" class="drawer-links__link">
                                                <span class="icon-chip"><x-icon :name="$link['icon']" size="16" /></span>
                                                <span>{{ $link['label'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @else
                    <a class="drawer-nav__link" href="{{ $item['href'] }}" data-drawer-close-link>
                        <x-icon :name="$item['icon']" size="20" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endisset
            @endforeach
        </nav>

        <div class="drawer__lang">
            <span class="drawer__lang-label">
                <x-icon name="products" size="20" />
                <span>انتخاب زبان</span>
            </span>
            <div class="lang-switch" role="group" aria-label="انتخاب زبان">
                <a href="{{ url('/') }}" class="lang-switch__option is-active" lang="fa" aria-current="true">فا</a>
                <a href="#" class="lang-switch__option" lang="en">EN</a>
            </div>
        </div>

        <div class="drawer__cta">
            <p>برای دریافت خدمات و یا خرید محصولات نیاز به راهنمایی دارید؟</p>
            <a class="btn btn--dark btn--lg btn--block btn--shadow" href="#contact" data-drawer-close-link>
                <x-icon name="headset" size="20" />
                <span>تماس با ما</span>
            </a>
        </div>
    </div>
</div>

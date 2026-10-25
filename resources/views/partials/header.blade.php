{{-- Site header: floating glass bar over the hero. Desktop (≥1024px) shows the full navigation with mega menus,
     smaller screens show the burger button that opens the drawer (partials/drawer). --}}
<header class="site-header" data-header>
    <div class="site-header__inner container">
        <div class="site-header__bar">
            <button type="button" class="site-header__burger" data-drawer-open aria-controls="drawer" aria-expanded="false" aria-label="باز کردن منو">
                <x-icon name="burger-menu" size="24" />
            </button>

            <a class="brand" href="{{ url('/') }}" aria-label="آرمان تک - صفحه اصلی">
                <img src="{{ asset('images/brand/logo.png') }}" width="150" height="34" alt="فن آوری اطلاعات و ارتباطات آرمان تندیس ایرانیان">
            </a>

            <div class="site-header__actions">
                <a class="site-header__phone" href="{{ $site['phoneHref'] }}" dir="ltr">{{ $site['phone'] }}</a>

                <div class="lang" data-dropdown>
                    <button type="button" class="lang__toggle" data-dropdown-toggle aria-expanded="false" aria-haspopup="true" aria-controls="lang-menu" aria-label="انتخاب زبان">
                        <x-icon name="language" size="16" />
                        <span class="lang__sep" aria-hidden="true"></span>
                        <span class="lang__current">فا</span>
                        <x-icon name="chevron-down" size="16" class="lang__chevron" />
                    </button>
                    <div class="lang__menu" id="lang-menu" data-dropdown-menu hidden>
                        <a href="{{ url('/') }}" lang="fa" aria-current="true">فارسی</a>
                        <span class="lang__divider" aria-hidden="true"></span>
                        <a href="#" lang="en" dir="ltr">English</a>
                    </div>
                </div>

                <a class="btn btn--dark btn--sm btn--shadow" href="#contact">
                    <x-icon name="headset" size="20" />
                    <span>تماس با ما</span>
                </a>
            </div>
        </div>

        <span class="site-header__divider" aria-hidden="true"></span>

        <nav class="main-nav" aria-label="منوی اصلی">
            <ul class="main-nav__list">
                @foreach ($site['navigation'] as $item)
                    <li class="main-nav__item">
                        @isset($item['mega'])
                            <button type="button" class="main-nav__link" data-mega-toggle="{{ $item['mega'] }}" aria-expanded="false" aria-controls="mega-{{ $item['mega'] }}">
                                <x-icon :name="$item['icon']" size="16" />
                                <span>{{ $item['label'] }}</span>
                                <x-icon name="chevron-down" size="16" class="main-nav__chevron" />
                            </button>
                        @else
                            <a class="main-nav__link" href="{{ $item['href'] }}">
                                <x-icon :name="$item['icon']" size="16" />
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endisset
                    </li>
                @endforeach
            </ul>
        </nav>

        @foreach ($site['mega'] as $key => $menu)
            <div class="mega mega--{{ $menu['type'] }}" id="mega-{{ $key }}" data-mega="{{ $key }}" hidden>
                @if ($menu['type'] === 'products')
                    <div class="mega-products">
                        @foreach ($menu['categories'] as $category)
                            <section class="mega-cat">
                                <h3 class="mega-cat__head">
                                    <a href="#" class="mega-cat__title-link">
                                        <span class="icon-chip icon-chip--lg"><x-icon :name="$category['icon']" size="20" /></span>
                                        <span dir="ltr">{{ $category['title'] }}</span>
                                    </a>
                                </h3>
                                @if (count($category['items']))
                                    <ul class="mega-cat__items">
                                        @foreach ($category['items'] as $product)
                                            <li>
                                                <a href="#" class="mega-cat__link">
                                                    <span class="bullet" aria-hidden="true"></span>
                                                    <span dir="ltr">{{ $product }}</span>
                                                    <x-icon name="arrow-left" size="12" />
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </section>
                        @endforeach
                    </div>
                    <a href="{{ $menu['all']['href'] }}" class="mega-all">
                        <span>{{ $menu['all']['label'] }}</span>
                        <x-icon name="arrow-left" size="20" />
                    </a>
                @else
                    <ul @class(['mega-links', 'mega-links--cols-'.$menu['columns'], 'mega-links--ltr' => $menu['ltr'] ?? false])>
                        @foreach ($menu['items'] as $link)
                            <li @if ($link['offset'] ?? false) class="mega-links__offset" @endif>
                                <a href="{{ $link['href'] }}" class="mega-link">
                                    <span class="icon-chip"><x-icon :name="$link['icon']" size="16" /></span>
                                    <span class="mega-link__label">{{ $link['label'] }}</span>
                                    <x-icon name="arrow-left" size="12" class="mega-link__arrow" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>
</header>
<div class="mega-backdrop" data-mega-backdrop hidden></div>

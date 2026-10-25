<nav class="pd-tabs" aria-label="بخش‌های صفحه محصول" data-tabs>
    <ul class="pd-tabs__list">
        @foreach ($product['tabs'] as $tab)
            <li>
                <a href="#{{ $tab['id'] }}" @class(['pd-tabs__link', 'is-active' => $loop->first]) data-tab="{{ $tab['id'] }}" @if ($loop->first) aria-current="true" @endif>{{ $tab['label'] }}</a>
            </li>
        @endforeach
    </ul>
</nav>

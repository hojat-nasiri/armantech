@props(['items' => []])
{{-- Home › item › … › current page. Items: ['label' => …, 'href' => …, 'accent' => bool] --}}
<nav {{ $attributes->class('breadcrumb') }} aria-label="مسیر صفحه">
    <ol class="breadcrumb__list">
        <li class="breadcrumb__item">
            <a class="breadcrumb__home" href="{{ route('home') }}" aria-label="صفحه اصلی"><x-icon name="home" size="16" /></a>
        </li>
        @foreach ($items as $item)
            <li class="breadcrumb__item" @if ($loop->last) aria-current="page" @endif>
                <x-icon name="chevron-left" size="16" class="breadcrumb__sep" />
                @if (! $loop->last && ! empty($item['href']))
                    <a href="{{ $item['href'] }}" @if ($item['accent'] ?? false) class="breadcrumb__accent" @endif><bdi>{{ $item['label'] }}</bdi></a>
                @else
                    <bdi>{{ $item['label'] }}</bdi>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

@props(['title', 'subtitle' => null, 'id' => null])
<header {{ $attributes->class(['section-heading']) }}>
    <h2 class="section-heading__title" @if ($id) id="{{ $id }}" @endif>{{ $title }}</h2>
    @if ($subtitle)
        <p class="section-heading__subtitle">{{ $subtitle }}</p>
    @endif
</header>

@props(['name', 'size' => 24])
<svg {{ $attributes->class(['icon', 'icon--'.$name]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><use href="#{{ \App\Support\Icons::use($name) }}"/></svg>

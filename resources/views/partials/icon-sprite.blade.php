{{-- Every icon used on the page, emitted once and referenced by <x-icon> through <use>. Must be included after all icons render. --}}
<svg class="icon-sprite" width="0" height="0" aria-hidden="true" focusable="false">
    @foreach (\App\Support\Icons::flush() as $name => $paths)
        <symbol id="icon-{{ $name }}" viewBox="0 0 24 24">@foreach ($paths as $d)<path d="{{ $d }}"/>@endforeach</symbol>
    @endforeach
</svg>

@props(['edge' => null])
{{-- Hairline row divider with "+" marks where it crosses the page guide lines. edge: top | bottom | null --}}
<div {{ $attributes->class(['grid-sep', 'grid-sep--'.$edge => $edge]) }} aria-hidden="true">
    <span class="grid-sep__mark grid-sep__mark--edge-start"></span>
    <span class="grid-sep__mark grid-sep__mark--a"></span>
    <span class="grid-sep__mark grid-sep__mark--b"></span>
    <span class="grid-sep__mark grid-sep__mark--c"></span>
    <span class="grid-sep__mark grid-sep__mark--edge-end"></span>
</div>

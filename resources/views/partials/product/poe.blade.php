@php($poe = $product['poe'])
<section class="pd-section" aria-labelledby="poe-title">
    <h2 class="pd-section__title" id="poe-title">{{ $poe['title'] }}</h2>

    <div class="pd-poe">
        <div class="pd-poe__head" aria-hidden="true">
            @foreach ($poe['columns'] as $label)
                <span>{{ $label }}</span>
            @endforeach
        </div>

        @foreach ($poe['devices'] as $device)
            <div class="pd-poe__device">
                <div class="pd-poe__model" style="grid-row: span {{ count($device['rows']) }}">
                    <img src="{{ asset($device['image']) }}" width="368" height="200" alt="" loading="lazy">
                    <h3><bdi>{{ $device['model'] }}</bdi></h3>
                </div>
                <ul class="pd-poe__rows">
                    @foreach ($device['rows'] as $row)
                        <li class="pd-poe__row">
                            <div class="pd-poe__cell">
                                <span class="pd-poe__label">{{ $poe['columns']['psu'] }}</span>
                                <span class="pd-poe__value"><bdi>{{ $row['psu'] }}</bdi><small>{{ $row['redundancy'] }}</small></span>
                            </div>
                            <div class="pd-poe__cell">
                                <span class="pd-poe__label">{{ $poe['columns']['power'] }}</span>
                                <span class="pd-poe__value"><bdi>{{ $row['power'] }}</bdi></span>
                            </div>
                            <div class="pd-poe__cell">
                                <span class="pd-poe__label">{{ $poe['columns']['ports'] }}</span>
                                <span class="pd-poe__value"><bdi>{{ $row['ports'] }}</bdi>@if ($row['standard'])<small><bdi>{{ $row['standard'] }}</bdi></small>@endif</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>

@php($hw = $product['hardware'])
<section class="pd-section" id="hardware" data-spy-section aria-labelledby="hardware-title">
    <h2 class="pd-section__title" id="hardware-title">{{ $hw['title'] }}</h2>

    <div class="pd-hw" role="table" aria-label="{{ $hw['title'] }}">
        <div class="pd-hw__labels" role="row">
            <span class="pd-hw__head" role="columnheader">مدل</span>
            @foreach ($hw['labels'] as $label)
                <span class="pd-hw__label" role="columnheader">{{ $label }}</span>
            @endforeach
        </div>

        @foreach ($hw['items'] as $item)
            <div class="pd-hw__plan" role="row">
                <span class="pd-hw__head" role="rowheader"><bdi>{{ $item['model'] }}</bdi></span>
                <div class="pd-hw__values">
                    @foreach ($item['values'] as $i => $value)
                        <span class="pd-hw__value" role="cell">
                            <span class="pd-hw__value-label" aria-hidden="true">{{ $hw['labels'][$i] }}</span>
                            <bdi>{{ $value }}</bdi>
                        </span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="pd-list">
        <h3 class="pd-list__title">{{ $hw['airflow']['title'] }}</h3>
        <ul class="pd-bullets">
            @foreach ($hw['airflow']['items'] as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>
    </div>
</section>

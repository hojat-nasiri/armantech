@php($guide = $product['guide'])
<section class="pd-guide" id="guide" data-spy-section aria-labelledby="guide-title" data-guide>
    <span class="pd-guide__orb pd-guide__orb--green" aria-hidden="true"></span>
    <span class="pd-guide__light" aria-hidden="true"></span>
    <div class="pd-guide__card">
        <div class="pd-guide__head">
            <h2 class="pd-guide__title" id="guide-title">{{ $guide['title'] }}</h2>
            <p class="pd-guide__text">{{ $guide['text'] }}</p>
        </div>

        <label class="pd-select">
            <span class="pd-select__label">{{ $guide['placeholder'] }}</span>
            <span class="pd-select__value" data-guide-value>{{ $guide['options'][0]['label'] }}</span>
            <x-icon name="chevron-down" size="20" class="pd-select__chevron" />
            <select class="pd-select__input" data-guide-select aria-label="{{ $guide['placeholder'] }}">
                @foreach ($guide['options'] as $option)
                    <option value="{{ $option['model'] }}" @selected($loop->first)>{{ $option['label'] }}</option>
                @endforeach
            </select>
        </label>

        <p class="pd-guide__result" aria-live="polite" data-guide-output hidden>
            <span>مدل پیشنهادی:</span>
            <a href="#model-{{ \Illuminate\Support\Str::slug($guide['options'][0]['model']) }}" data-guide-result><bdi>{{ $guide['options'][0]['model'] }}</bdi></a>
        </p>
    </div>
    <span class="pd-guide__orb pd-guide__orb--blue" aria-hidden="true"></span>
</section>

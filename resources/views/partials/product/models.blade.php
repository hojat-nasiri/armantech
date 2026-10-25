<section class="pd-section" id="models" data-spy-section aria-labelledby="models-title">
    <h2 class="pd-section__title" id="models-title">{{ $product['models']['title'] }}</h2>

    <ul class="pd-models">
        @foreach ($product['models']['items'] as $model)
            <li class="pd-model" id="model-{{ \Illuminate\Support\Str::slug($model['model']) }}" data-model="{{ $model['model'] }}">
                <img class="pd-model__image" src="{{ asset($model['image']) }}" width="368" height="200" alt="سوئیچ Cisco Nexus {{ $model['model'] }}" loading="lazy">
                <dl class="pd-model__specs">
                    @foreach ($product['models']['fields'] as $key => $label)
                        <div @class(['pd-model__row', 'pd-model__row--name' => $key === 'model'])>
                            <dt>{{ $label }}</dt>
                            <dd><bdi>{{ $model[$key] }}</bdi></dd>
                        </div>
                    @endforeach
                </dl>
            </li>
        @endforeach
    </ul>
</section>

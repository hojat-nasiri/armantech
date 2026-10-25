@php($expertise = $page['expertise'])
<section class="ab-section" aria-labelledby="ab-expertise-title">
    <x-section-heading id="ab-expertise-title" :title="$expertise['title']" />

    <ul class="ab-acc">
        @foreach ($expertise['items'] as $item)
            @php($id = 'ab-acc-'.$loop->index)
            <li class="ab-acc__item" data-accordion data-accordion-group="expertise">
                <h3 class="ab-acc__heading">
                    <button type="button" class="ab-acc__toggle" data-accordion-toggle aria-expanded="false" aria-controls="{{ $id }}">
                        <span class="ab-acc__chip" aria-hidden="true"><x-icon :name="$item['icon']" size="24" /></span>
                        <span class="ab-acc__title" dir="ltr">{{ $item['title'] }}</span>
                        <x-icon name="chevron-down" size="16" class="ab-acc__chevron" />
                    </button>
                </h3>
                <div class="ab-acc__panel" id="{{ $id }}" data-accordion-panel hidden>
                    <p class="ab-acc__text">{{ $item['text'] }}</p>
                    @foreach ($item['groups'] as $group)
                        <p class="ab-acc__group-title">{{ $group['title'] }}</p>
                        <ul class="ab-acc__list">
                            @foreach ($group['items'] as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </li>
        @endforeach
    </ul>
</section>

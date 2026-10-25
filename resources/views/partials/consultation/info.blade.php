<aside class="req-info" aria-labelledby="req-title">
    <div class="req-info__head">
        <span class="req-info__badge" aria-hidden="true"><x-icon name="support-agent" size="24" /></span>
        <h1 class="req-info__title" id="req-title">{{ $page['title'] }}</h1>
        <p class="req-info__text">{{ $page['text'] }}</p>
    </div>

    <ul class="req-contacts">
        @foreach ($page['contacts'] as $contact)
            <li class="req-contacts__item">
                <p class="req-contacts__label">
                    <x-icon :name="$contact['icon']" size="16" />
                    <span>{{ $contact['label'] }}</span>
                </p>
                <a class="req-contacts__value" href="{{ $contact['href'] }}" dir="{{ $contact['dir'] }}">{{ $contact['value'] }}</a>
            </li>
        @endforeach
    </ul>
</aside>

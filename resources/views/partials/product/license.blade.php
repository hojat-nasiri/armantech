<section class="pd-card" aria-label="لایسنس و انطباق">
    @foreach ($product['license'] as $part)
        <div class="pd-card__part">
            <h2 class="pd-section__title">{{ $part['title'] }}</h2>
            <ul class="pd-bullets">
                @foreach ($part['items'] as $line)
                    <li>{{ $line }}</li>
                @endforeach
            </ul>
        </div>
    @endforeach
</section>

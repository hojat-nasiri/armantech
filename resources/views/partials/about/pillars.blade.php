<section class="ab-pillars" aria-label="چشم‌انداز و مأموریت">
    @foreach ($page['pillars'] as $pillar)
        <article class="ab-pillar ab-pillar--{{ $pillar['key'] }}" style="--glow: {{ $pillar['glow'] }}">
            <x-icon :name="$pillar['icon']" size="40" class="glow-icon" />
            <h2 class="ab-pillar__title">{{ $pillar['title'] }}</h2>
            <p class="ab-pillar__text">{{ $pillar['text'] }}</p>
        </article>
    @endforeach
</section>

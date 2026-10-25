@php($team = $page['team'])
<section class="ab-split ab-team" aria-labelledby="ab-team-title">
    <div class="ab-split__body">
        <div class="ab-split__head">
            <span class="ab-badge ab-badge--team" aria-hidden="true"><x-icon name="users" size="28" /></span>
            <p class="ab-split__kicker">{{ $team['kicker'] }}</p>
            <h2 class="ab-split__title" id="ab-team-title">{{ $team['title'] }}</h2>
        </div>
        @foreach ($team['paragraphs'] as $paragraph)
            <p class="ab-split__text">{{ $paragraph }}</p>
        @endforeach
    </div>
    <figure class="ab-split__media">
        <img src="{{ asset('images/about/team.jpg') }}" width="656" height="520" alt="تیم آرمان تک" loading="lazy">
    </figure>
</section>

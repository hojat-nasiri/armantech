@php($commit = $page['commitment'])
<section class="ab-section ab-commit" aria-labelledby="ab-commit-title">
    <x-section-heading id="ab-commit-title" :title="$commit['title']" />

    <p class="ab-commit__text">{{ $commit['text'] }}</p>

    <ol class="ab-steps">
        @foreach ($commit['steps'] as $step)
            <li class="ab-step">
                <span class="ab-step__dot" aria-hidden="true"></span>
                <div class="ab-step__body">
                    <span class="ab-step__num" aria-hidden="true">{{ strtr((string) $loop->iteration, ['1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', '0' => '۰']) }}</span>
                    <h3 class="ab-step__title">{{ $step['title'] }}</h3>
                    <p class="ab-step__text">{{ $step['text'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>
</section>

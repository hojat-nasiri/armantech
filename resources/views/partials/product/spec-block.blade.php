<section @class(['pd-section', 'pd-section--block', 'pd-section--compact' => $block['compact'] ?? false]) aria-labelledby="spec-{{ $loop->index }}">
    <div class="pd-section__head">
        <h2 class="pd-section__title" id="spec-{{ $loop->index }}">{{ $block['title'] }}</h2>
        @isset($block['intro'])
            <p class="pd-section__intro">{{ $block['intro'] }}</p>
        @endisset
    </div>

    @isset($block['table'])
        @include('partials.product.table', ['table' => $block['table']])
    @endisset

    @isset($block['notes'])
        <ul class="pd-notes">
            @foreach ($block['notes'] as $n => $note)
                <li><span class="pd-note-badge" aria-hidden="true">{{ $n }}</span><span><span class="sr-only">یادداشت {{ $n }}: </span>{{ $note }}</span></li>
            @endforeach
        </ul>
    @endisset

    @isset($block['note'])
        <p class="pd-callout">{{ $block['note'] }}</p>
    @endisset

    @foreach ($block['lists'] ?? [] as $list)
        <div class="pd-list">
            <h3 class="pd-list__title">{{ $list['title'] }}</h3>
            <ul class="pd-bullets">
                @foreach ($list['items'] as $line)
                    <li>{{ $line }}</li>
                @endforeach
            </ul>
        </div>
    @endforeach

    @foreach ($block['subtables'] ?? [] as $sub)
        <div class="pd-subtable">
            <h3 class="pd-list__title">{{ $sub['title'] }}</h3>
            @include('partials.product.table', ['table' => $sub])
        </div>
    @endforeach
</section>

{{--
    Spec table. $table: columns [label, width], rows (cells are strings or ['text', 'note']),
    optional align per column, optional mobile mode: "heading" (default — first column becomes
    the card title on mobile) or "rows" (every column is a label/value line).
--}}
@php
    $total = array_sum(array_column($table['columns'], 'width'));
    $mode = $table['mobile'] ?? 'heading';
@endphp
<div class="pd-table-wrap">
    <table @class(['pd-table', 'pd-table--rows' => $mode === 'rows'])>
        <colgroup>
            @foreach ($table['columns'] as $column)
                <col style="width: {{ round($column['width'] / $total * 100, 3) }}%">
            @endforeach
        </colgroup>
        <thead>
            <tr>
                @foreach ($table['columns'] as $column)
                    <th scope="col">{{ $column['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($table['rows'] as $row)
                <tr>
                    @foreach ($row as $i => $cell)
                        @php($align = $table['align'][$i] ?? null)
                        <td data-label="{{ $table['columns'][$i]['label'] }}" @if ($align) class="is-{{ $align }}" @endif>
                            @if (is_array($cell))
                                <span class="pd-table__value" dir="rtl"><bdi>{{ $cell['text'] }}</bdi><sup class="pd-note-badge" aria-label="یادداشت {{ $cell['note'] }}">{{ $cell['note'] }}</sup>@isset($cell['after']) {{ $cell['after'] }}@endisset</span>
                            @else
                                <span class="pd-table__value" dir="{{ preg_match('/\p{Arabic}/u', $cell) ? 'rtl' : 'ltr' }}">{{ $cell }}</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

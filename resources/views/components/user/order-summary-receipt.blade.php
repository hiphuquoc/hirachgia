@props([
    'totalLabel' => 'Tổng thanh toán',
    'totalValue' => '0 ₫',
    'totalValueId' => null,
])

<div class="orderSummaryBox_body">
    <div class="orderSummaryBox_block orderSummaryBox_block--details">
        {{ $details ?? '' }}
    </div>

    <div class="orderSummaryBox_block orderSummaryBox_block--pricing">
        {{ $pricing ?? '' }}
    </div>

    <div class="orderSummaryBox_total">
        <span class="orderSummaryBox_total_label">{{ $totalLabel }}</span>
        <span class="orderSummaryBox_total_value" @if($totalValueId) id="{{ $totalValueId }}" @endif>{{ $totalValue }}</span>
    </div>

    @isset($meta)
        <div class="orderSummaryBox_meta">
            {{ $meta }}
        </div>
    @endisset

    @isset($below)
        <div class="orderSummaryBox_below">
            {{ $below }}
        </div>
    @endisset
</div>



@props([
    'progress' => 'progress',
    'showNumbers' => true,
])
{{-- Recebimento do pedido — porte de components/pr/OrderProgressBar.tsx.
     $progress é uma expressão Alpine (OrderProgress). --}}
<div x-data="{
        get p() { return {{ $progress }} },
        get pct() { return Math.round(this.p.ratio * 100) },
        get color() { return this.p.complete ? 'bg-success-500' : this.p.late ? 'bg-error-500' : 'bg-warning-500' },
    }"
    class="min-w-[120px]">
    <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
        <div class="h-full rounded-full transition-all" :class="color" :style="`width: ${pct}%`"></div>
    </div>
    @if ($showNumbers)
        <p class="mt-1 text-xs text-muted"
            x-text="$t('orders.receivedOf', { received: $number(p.received), ordered: $number(p.ordered) })"></p>
    @endif
</div>

@props([
    'costCenter' => 'cc',
    'state' => 'state',
    'compact' => false,
])
{{-- Orçamento do centro de custo — porte de components/pr/BudgetBar.tsx.
     $costCenter e $state são expressões Alpine. --}}
<div x-data="{
        get cc() { return {{ $costCenter }} },
        get s() { return {{ $state }} },
        get pct() { return Math.min(100, Math.round(this.s.ratio * 100)) },
        get barColor() { return this.s.over ? 'bg-error-500' : this.s.ratio > 0.85 ? 'bg-warning-500' : 'bg-brand-500' },
    }"
    class="{{ $compact ? '' : 'rounded-xl border border-themed p-4' }}">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <p class="text-sm font-medium text-heading" x-text="`${cc.code} · ${cc.name}`"></p>
        <p class="text-sm font-semibold" :class="s.over ? 'text-error-600 dark:text-error-500' : 'text-heading'">
            <span x-text="$currency(s.committed)"></span>
            <span class="text-xs font-normal text-muted" x-text="' / ' + $currency(s.budget)"></span>
        </p>
    </div>

    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
        <div class="h-full rounded-full transition-all" :class="barColor" :style="`width: ${pct}%`"></div>
    </div>

    <div class="mt-2 flex flex-wrap items-center justify-between gap-x-4 gap-y-1 text-xs text-muted">
        <span x-text="$t('budget.split', { requested: $currency(s.requested), ordered: $currency(s.ordered) })"></span>
        <span :class="s.over ? 'font-semibold text-error-600 dark:text-error-500' : ''"
            x-text="s.over ? $t('budget.overBy', { value: $currency(s.committed - s.budget) }) : $t('budget.available', { value: $currency(s.available) })"></span>
    </div>

    <template x-if="s.over">
        <p class="mt-3 flex items-start gap-2 rounded-lg bg-error-50 px-3 py-2 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
            <x-icon name="alert-triangle" :size="14" class="mt-px" />
            <span x-text="$t('budget.alert', { code: cc.code })"></span>
        </p>
    </template>
</div>

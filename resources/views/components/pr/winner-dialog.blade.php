@props([
    'open' => 'false',
    'close' => '',
    'quote' => 'quote',
    'candidate' => 'candidate',
    'confirm' => 'confirmWinner',
])
{{-- Escolha do vencedor — porte de components/pr/WinnerDialog.tsx. A
     justificativa só é obrigatória quando o escolhido não é o de menor total.
     $candidate é o id do fornecedor (ou null); $confirm recebe (supplierId, note). --}}
<div x-data="{
        note: '',
        touched: false,
        get quote() { return {{ $quote }} },
        get supplierId() { return {{ $candidate }} },
        get map() { return $q.comparisonMap(this.quote) },
        get column() { return this.map.columns.find((c) => c.supplierId === this.supplierId) },
        get supplier() { return $q.supplierById($store.pr.suppliers, this.supplierId) },
        get cheapest() { return $q.supplierById($store.pr.suppliers, this.map.cheapestSupplierId) },
        get isCheapest() { return this.map.cheapestSupplierId !== null && this.map.cheapestSupplierId === this.supplierId },
        get needsNote() { return !this.isCheapest },
        get missing() { return this.needsNote && !this.note.trim() },
        get extra() { return this.column && this.map.cheapestTotal !== null && this.column.complete ? this.column.total - this.map.cheapestTotal : null },
        submit() {
            this.touched = true;
            if (this.missing || this.supplierId === null) return;
            {{ $confirm }}(this.supplierId, this.note);
        },
    }"
    x-effect="if ({{ $open }}) { note = ''; touched = false; }">
    <x-ui.modal open="{{ $open }}" close="{{ $close }}" title="$t('winner.title')" subtitle="supplier?.name" size="lg">
        <div class="space-y-5">
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-themed p-3">
                    <p class="text-xs text-muted" x-text="$t('winner.chosenTotal')"></p>
                    <p class="mt-1 text-lg font-bold text-heading" x-text="column?.complete ? $currency(column.total) : $t('map.incompleteTotal')"></p>
                </div>
                <div class="rounded-xl border border-themed p-3">
                    <p class="text-xs text-muted" x-text="$t('winner.cheapestTotal')"></p>
                    <p class="mt-1 text-lg font-bold text-heading" x-text="map.cheapestTotal !== null ? $currency(map.cheapestTotal) : '—'"></p>
                    <p class="mt-0.5 text-xs text-muted" x-text="cheapest?.name ?? '—'"></p>
                </div>
                <div class="rounded-xl border border-themed p-3">
                    <p class="text-xs text-muted" x-text="$t('winner.leadTerms')"></p>
                    <p class="mt-1 text-sm font-semibold text-heading" x-text="$t('map.lead', { count: column?.leadDays ?? 0 })"></p>
                    <p class="mt-0.5 text-xs text-muted" x-text="column?.terms ? $t('terms.' + column.terms) : $t('map.noTerms')"></p>
                </div>
            </div>

            <template x-if="isCheapest">
                <p class="flex items-start gap-2 rounded-lg bg-success-50 px-4 py-3 text-sm text-success-700 dark:bg-success-500/15 dark:text-success-500">
                    <x-icon name="check-circle" :size="16" class="mt-0.5" />
                    <span x-text="$t('winner.cheapestHint')"></span>
                </p>
            </template>
            <template x-if="!isCheapest">
                <p class="flex items-start gap-2 rounded-lg bg-warning-50 px-4 py-3 text-sm text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">
                    <x-icon name="alert-triangle" :size="16" class="mt-0.5" />
                    <span x-text="extra !== null ? $t('winner.notCheapestHint', { value: $currency(extra) }) : $t('winner.notCheapestHintPlain')"></span>
                </p>
            </template>

            <div class="space-y-1.5">
                <label for="winner-note" class="block text-sm font-medium text-heading" x-text="needsNote ? $t('winner.noteRequired') : $t('winner.noteOptional')"></label>
                <textarea id="winner-note" rows="3" x-model="note" @blur="touched = true" :placeholder="$t('winner.notePlaceholder')"
                    class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                    :class="touched && missing ? 'border-error-500' : 'border-themed'"></textarea>
                <template x-if="touched && missing">
                    <p class="text-xs text-error-500" x-text="$t('winner.noteError')"></p>
                </template>
            </div>
        </div>

        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.cancel')"></button>
            <button type="button" @click="submit()"
                class="flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="trophy" :size="16" />
                <span x-text="$t('winner.confirm')"></span>
            </button>
        </x-slot:footer>
    </x-ui.modal>
</div>

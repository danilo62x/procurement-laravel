@props([
    'quote' => 'quote',
    'suppliers' => 'eligibleSuppliers',
    'submit' => 'submitBid',
])
{{-- Formulário do portal do fornecedor — porte de components/pr/BidForm.tsx.
     A proposta enviada aqui entra na cotação e aparece no mapa comparativo da
     área de compras. $submit recebe `{ supplierId, leadDays, terms, prices }`. --}}
<form x-data="{
        supplierId: ({{ $suppliers }})[0]?.id ?? 0,
        leadDays: 15,
        terms: 'd28',
        prices: {},
        touched: false,
        get quote() { return {{ $quote }} },
        get eligible() { return {{ $suppliers }} },
        get parsed() {
            return this.quote.lines
                .map((l) => ({ itemId: l.itemId, unitPrice: Number(String(this.prices[l.itemId] ?? '').replace(',', '.')) || 0 }))
                .filter((p) => p.unitPrice > 0);
        },
        get total() {
            return this.parsed.reduce((s, p) => {
                const line = this.quote.lines.find((l) => l.itemId === p.itemId);
                return s + p.unitPrice * (line?.qty ?? 0);
            }, 0);
        },
        get invalid() { return this.parsed.length === 0 || this.supplierId === 0; },
        priceOf(itemId) { return this.prices[itemId] ?? ''; },
        setPrice(itemId, value) { this.prices = { ...this.prices, [itemId]: value }; },
        rawOf(itemId) { return Number(String(this.priceOf(itemId)).replace(',', '.')) || 0; },
        submitForm() {
            this.touched = true;
            if (this.invalid) return;
            {{ $submit }}({ supplierId: this.supplierId, leadDays: this.leadDays, terms: this.terms, prices: this.parsed });
            this.prices = {};
            this.touched = false;
        },
    }"
    @submit.prevent="submitForm()" class="space-y-5">
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="space-y-1.5">
            <label for="bid-supplier" class="block text-sm font-medium text-heading" x-text="$t('bid.supplier')"></label>
            <select id="bid-supplier" x-model.number="supplierId"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                <template x-for="s in eligible" :key="s.id">
                    <option :value="s.id" x-text="s.name"></option>
                </template>
            </select>
            <p class="text-xs text-muted" x-text="$t('bid.supplierHint')"></p>
        </div>

        <div class="space-y-1.5">
            <label for="bid-lead" class="block text-sm font-medium text-heading" x-text="$t('bid.leadDays')"></label>
            <input id="bid-lead" type="number" min="1" max="180" x-model.number="leadDays"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
        </div>

        <div class="space-y-1.5">
            <label for="bid-terms" class="block text-sm font-medium text-heading" x-text="$t('bid.terms')"></label>
            <select id="bid-terms" x-model="terms"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                <template x-for="term in $q.TERMS" :key="term">
                    <option :value="term" x-text="$t('terms.' + term)"></option>
                </template>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-themed">
        <table class="w-full min-w-max text-sm">
            <thead>
                <tr class="border-b border-themed text-xs tracking-wide text-muted uppercase">
                    <th class="px-4 py-2.5 text-left" x-text="$t('bid.item')"></th>
                    <th class="px-4 py-2.5 text-right" x-text="$t('bid.qty')"></th>
                    <th class="px-4 py-2.5 text-right" x-text="$t('bid.unitPrice')"></th>
                    <th class="px-4 py-2.5 text-right" x-text="$t('bid.lineTotal')"></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="line in quote.lines" :key="line.itemId">
                    <tr class="border-b border-themed last:border-0">
                        <td class="px-4 py-3">
                            <span class="block font-medium text-heading" x-text="$q.itemById($store.pr.items, line.itemId)?.name ?? '—'"></span>
                            <span class="block text-xs text-muted" x-text="$q.itemById($store.pr.items, line.itemId)?.sku"></span>
                        </td>
                        <td class="px-4 py-3 text-right text-body">
                            <span x-text="$number(line.qty)"></span>
                            <span class="text-xs text-muted" x-text="$q.itemById($store.pr.items, line.itemId) ? $t('units.' + $q.itemById($store.pr.items, line.itemId).unit, { count: line.qty }) : ''"></span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <input type="text" inputmode="decimal" :value="priceOf(line.itemId)"
                                @input="setPrice(line.itemId, $event.target.value)" placeholder="0,00"
                                class="focus-ring w-28 rounded-lg border border-themed bg-transparent px-2 py-1.5 text-right text-sm text-body placeholder:text-muted" />
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-heading"
                            x-text="rawOf(line.itemId) > 0 ? $currency(rawOf(line.itemId) * line.qty) : '—'"></td>
                    </tr>
                </template>
            </tbody>
            <tfoot>
                <tr class="border-t border-themed bg-gray-50 dark:bg-gray-900/40">
                    <td colspan="3" class="px-4 py-3 text-right text-sm font-semibold text-heading" x-text="$t('bid.total')"></td>
                    <td class="px-4 py-3 text-right text-base font-bold text-heading" x-text="$currency(total)"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <template x-if="touched && invalid">
        <p class="rounded-lg bg-error-50 px-4 py-2.5 text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500" x-text="$t('bid.error')"></p>
    </template>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-muted" x-text="$t('bid.partialHint', { covered: parsed.length, total: quote.lines.length })"></p>
        <button type="submit"
            class="flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
            <x-icon name="send" :size="16" />
            <span x-text="$t('bid.submit')"></span>
        </button>
    </div>
</form>

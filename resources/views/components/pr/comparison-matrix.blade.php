@props([
    'quote' => 'quote',
    'suppliers' => '$store.pr.suppliers',
    'items' => '$store.pr.items',
    'choose' => null,
])
{{-- O mapa comparativo — porte de components/pr/ComparisonMatrix.tsx. Uma
     linha por item da cotação, uma coluna por fornecedor. O menor preço de
     cada linha fica marcado, o total de cada coluna é somado e a economia sai
     de `$q.comparisonMap()` — nada disso é gravado. A primeira coluna é
     `sticky` e a tabela rola no próprio contêiner, nunca na página.
     $choose (quando presente) é o nome do método do escopo pai que recebe o
     `supplierId` escolhido. --}}
<div x-data="{
        get quote() { return {{ $quote }} },
        get suppliers() { return {{ $suppliers }} },
        get items() { return {{ $items }} },
        get map() { return $q.comparisonMap(this.quote) },
    }">
    <template x-if="map.columns.length === 0">
        <div class="surface-card rounded-xl border p-8 text-center">
            <x-icon name="table" :size="28" class="mx-auto text-gray-400" />
            <p class="mt-3 text-sm text-muted" x-text="$t('map.noSuppliers')"></p>
        </div>
    </template>

    <template x-if="map.columns.length > 0">
        <div class="surface-card overflow-hidden rounded-xl border">
            <div class="flex flex-col gap-2 border-b border-themed px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('map.title')"></h3>
                    <p class="text-xs text-muted" x-text="$t('map.subtitle', { count: map.columns.length })"></p>
                </div>
                <p class="text-xs text-muted">
                    <x-icon name="chevron-right" :size="12" class="mr-1 inline" />
                    <span x-text="$t('map.scrollHint')"></span>
                </p>
            </div>

            {{-- O mapa é largo de propósito: rola dentro deste contêiner e
                 nunca empurra a página no celular. --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-max border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-themed">
                            <th class="surface-card sticky left-0 z-10 min-w-[220px] px-4 py-3 text-left align-bottom text-xs font-semibold tracking-wide text-muted uppercase"
                                x-text="$t('map.item')"></th>
                            <template x-for="col in map.columns" :key="col.supplierId">
                                <th class="min-w-[190px] border-l border-themed px-4 py-3 text-left align-bottom"
                                    :class="col.supplierId === quote.winnerId ? 'bg-brand-50 dark:bg-brand-500/10' : ''">
                                    <span class="block text-sm font-semibold text-heading"
                                        x-text="$q.supplierById(suppliers, col.supplierId)?.name ?? '—'"></span>
                                    <span class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                        <x-pr.status-pill type="supplier" value="$q.supplierById(suppliers, col.supplierId)?.status" />
                                        <template x-if="col.supplierId === quote.winnerId">
                                            <span class="inline-flex items-center gap-1 rounded-full bg-brand-500 px-2 py-1 text-[11px] font-semibold text-white">
                                                <x-icon name="trophy" :size="11" />
                                                <span x-text="$t('map.winner')"></span>
                                            </span>
                                        </template>
                                    </span>
                                    <span class="mt-2 block text-xs font-normal text-muted"
                                        x-text="$t('map.lead', { count: col.leadDays }) + ' · ' + (col.terms ? $t('terms.' + col.terms) : $t('map.noTerms'))"></span>
                                    <span class="mt-1 block text-xs font-normal"
                                        :class="col.complete ? 'text-muted' : 'text-warning-600 dark:text-warning-500'"
                                        x-text="col.complete ? $t('map.coverageFull') : $t('map.coveragePartial', { covered: col.covered, total: quote.lines.length })"></span>
                                </th>
                            </template>
                        </tr>
                    </thead>

                    <tbody>
                        <template x-for="row in map.rows" :key="row.itemId">
                            <tr class="border-b border-themed last:border-0">
                                <th scope="row" class="surface-card sticky left-0 z-10 min-w-[220px] px-4 py-3 text-left align-top font-normal">
                                    <span class="block text-sm font-medium text-heading" x-text="$q.itemById(items, row.itemId)?.name ?? '—'"></span>
                                    <span class="mt-0.5 block text-xs text-muted"
                                        x-text="($q.itemById(items, row.itemId)?.sku ?? '') + ' · ' + $number(row.qty) + ' ' + ($q.itemById(items, row.itemId) ? $t('units.' + $q.itemById(items, row.itemId).unit, { count: row.qty }) : '')"></span>
                                </th>

                                <template x-for="col in map.columns" :key="col.supplierId">
                                    <td class="border-l border-themed px-4 py-3 align-top"
                                        :class="(row.cells[col.supplierId] && row.bestSupplierId === col.supplierId) ? 'bg-success-50 dark:bg-success-500/10' : ''">
                                        <template x-if="row.cells[col.supplierId]">
                                            <div>
                                                <span class="flex items-center gap-1.5 text-sm font-semibold"
                                                    :class="row.bestSupplierId === col.supplierId ? 'text-success-700 dark:text-success-500' : 'text-heading'">
                                                    <template x-if="row.bestSupplierId === col.supplierId">
                                                        <x-icon name="award" :size="14" />
                                                    </template>
                                                    <span x-text="$currency(row.cells[col.supplierId].unitPrice)"></span>
                                                </span>
                                                <span class="mt-0.5 block text-xs text-muted"
                                                    x-text="$t('map.lineTotal', { value: $currency(row.cells[col.supplierId].unitPrice * row.qty) })"></span>
                                                <template x-if="row.bestSupplierId === col.supplierId">
                                                    <span class="mt-1 inline-block text-[11px] font-medium text-success-700 dark:text-success-500" x-text="$t('map.bestPrice')"></span>
                                                </template>
                                                <template x-if="row.bestSupplierId !== col.supplierId && row.bestUnitPrice !== null && row.bestUnitPrice > 0">
                                                    <span class="mt-1 inline-block text-[11px] text-muted"
                                                        x-text="$t('map.overBest', { pct: Math.round(((row.cells[col.supplierId].unitPrice - row.bestUnitPrice) / row.bestUnitPrice) * 1000) / 10 })"></span>
                                                </template>
                                            </div>
                                        </template>
                                        <template x-if="!row.cells[col.supplierId]">
                                            <span class="text-sm text-gray-400" x-text="$t('map.noBid')"></span>
                                        </template>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>

                    <tfoot>
                        <tr class="border-t-2 border-themed bg-gray-50 dark:bg-gray-900/40">
                            <th scope="row" class="sticky left-0 z-10 bg-gray-50 px-4 py-4 text-left text-sm font-semibold text-heading dark:bg-gray-900/40"
                                x-text="$t('map.total')"></th>
                            <template x-for="col in map.columns" :key="col.supplierId">
                                <td class="border-l border-themed px-4 py-4 align-top">
                                    <template x-if="col.complete">
                                        <div>
                                            <span class="block text-base font-bold" :class="col.cheapest ? 'text-success-700 dark:text-success-500' : 'text-heading'" x-text="$currency(col.total)"></span>
                                            <template x-if="col.cheapest">
                                                <span class="mt-1 inline-flex items-center gap-1 rounded-full bg-success-50 px-2 py-0.5 text-[11px] font-semibold text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                                    <x-icon name="trending-down" :size="11" />
                                                    <span x-text="$t('map.cheapest')"></span>
                                                </span>
                                            </template>
                                            <template x-if="!col.cheapest && map.cheapestTotal !== null">
                                                <span class="mt-1 block text-[11px] text-muted" x-text="$t('map.diffToCheapest', { value: $currency(col.total - map.cheapestTotal) })"></span>
                                            </template>
                                        </div>
                                    </template>
                                    <template x-if="!col.complete">
                                        <span class="block text-xs text-warning-600 dark:text-warning-500" x-text="$t('map.incompleteTotal')"></span>
                                    </template>

                                    @if ($choose)
                                        <button type="button" @click="{{ $choose }}(col.supplierId)" :disabled="col.covered === 0"
                                            class="mt-3 flex h-9 w-full items-center justify-center gap-1.5 rounded-lg bg-brand-500 px-3 text-xs font-semibold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-40">
                                            <x-icon name="trophy" :size="14" />
                                            <span x-text="$t('map.choose')"></span>
                                        </button>
                                    @endif
                                </td>
                            </template>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-themed px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-muted">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-3 w-3 rounded bg-success-100 dark:bg-success-500/25"></span>
                        <span x-text="$t('map.legendBest')"></span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-3 w-3 rounded bg-brand-100 dark:bg-brand-500/25"></span>
                        <span x-text="$t('map.legendWinner')"></span>
                    </span>
                </div>
                <div class="rounded-xl bg-success-50 px-4 py-3 dark:bg-success-500/10">
                    <p class="text-xs font-medium text-success-700 dark:text-success-500"
                        x-text="quote.winnerId !== null ? $t('map.savingsFinal') : $t('map.savingsPreview')"></p>
                    <p class="text-lg font-bold text-success-700 dark:text-success-500" x-text="$currency(map.savings)"></p>
                    <template x-if="map.highestTotal !== null">
                        <p class="mt-0.5 text-[11px] text-muted"
                            x-text="$t('map.savingsFormula', { high: $currency(map.highestTotal), chosen: $currency(map.chosenTotal ?? map.cheapestTotal ?? 0) })"></p>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>

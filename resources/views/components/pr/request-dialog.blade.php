@props([
    'open' => 'false',
    'close' => '',
    'submit' => 'createRequest',
])
{{-- Nova requisição — porte de components/pr/RequestDialog.tsx. A requisição
     em digitação fica no store `pr-cart`: dá para fechar o modal, navegar e
     voltar sem perder a lista. $submit recebe `true`/`false` conforme o botão
     (enviar para aprovação ou salvar rascunho). --}}
<div x-data="{
        search: '',
        categoryId: 0,
        get items() { return $store.pr.items },
        get categories() { return $store.pr.categories },
        get costCenters() { return $store.pr.costCenters },
        get lines() { return $store.cart.lines },
        get catalog() {
            const term = this.search.trim().toLowerCase();
            return this.items
                .filter((i) => this.categoryId === 0 || i.categoryId === Number(this.categoryId))
                .filter((i) => !term || i.name.toLowerCase().includes(term) || i.sku.toLowerCase().includes(term))
                .slice(0, 40);
        },
        get value() {
            return this.lines.reduce((s, l) => s + ($q.itemById(this.items, l.itemId)?.refPrice ?? 0) * l.qty, 0);
        },
        get chain() { return $q.requiredRoles(this.value, $store.pr.members); },
        get costCenter() { return this.costCenters.find((c) => c.id === $store.cart.costCenterId); },
        get budget() {
            return this.costCenter ? $q.budgetState(this.costCenter, $store.pr.requests, $store.pr.orders, $store.pr.quotes, this.items) : null;
        },
        get willExceed() { return this.budget ? this.budget.committed + this.value > this.budget.budget : false; },
        get invalid() { return this.lines.length === 0 || !$store.cart.justification.trim(); },
    }">
    <x-ui.modal open="{{ $open }}" close="{{ $close }}" title="$t('requests.dialogTitle')" subtitle="$t('requests.dialogSubtitle')" size="xl">
        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Catálogo --}}
            <div>
                <p class="mb-3 text-sm font-semibold text-heading" x-text="$t('requests.catalog')"></p>
                <div class="mb-3 flex flex-col gap-2 sm:flex-row">
                    <div class="relative flex-1">
                        <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
                            <x-icon name="search" :size="16" />
                        </span>
                        <input x-model="search" :placeholder="$t('requests.searchItem')"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
                    </div>
                    <select x-model.number="categoryId"
                        class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                        <option value="0" x-text="$t('common.all')"></option>
                        <template x-for="c in categories" :key="c.id">
                            <option :value="c.id" x-text="c.name"></option>
                        </template>
                    </select>
                </div>

                <template x-if="catalog.length === 0">
                    <x-ui.empty-state icon="package" title="$t('requests.noItems')" description="$t('requests.noItemsDesc')" />
                </template>
                <template x-if="catalog.length > 0">
                    <ul class="max-h-72 space-y-1.5 overflow-y-auto pr-1">
                        <template x-for="item in catalog" :key="item.id">
                            <li class="flex items-center justify-between gap-3 rounded-lg border border-themed px-3 py-2">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-heading" x-text="item.name"></p>
                                    <p class="text-xs text-muted" x-text="item.sku + ' · ' + $currency(item.refPrice) + ' / ' + $t('units.' + item.unit, { count: 1 })"></p>
                                </div>
                                <button type="button" @click="$store.cart.add(item.id, 1)" :aria-label="$t('requests.addItem')"
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-white transition hover:bg-brand-600">
                                    <x-icon name="plus" :size="15" />
                                </button>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>

            {{-- Requisição --}}
            <div class="space-y-4">
                <div>
                    <p class="mb-3 text-sm font-semibold text-heading" x-text="$t('requests.linesTitle', { count: lines.length })"></p>
                    <template x-if="lines.length === 0">
                        <p class="rounded-lg border border-dashed border-themed px-4 py-6 text-center text-xs text-muted" x-text="$t('requests.linesEmpty')"></p>
                    </template>
                    <template x-if="lines.length > 0">
                        <ul class="max-h-52 space-y-1.5 overflow-y-auto pr-1">
                            <template x-for="l in lines" :key="l.itemId">
                                <li class="flex items-center gap-2 rounded-lg border border-themed px-3 py-2">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="$q.itemById(items, l.itemId)?.name ?? '—'"></p>
                                        <p class="text-xs text-muted" x-text="$currency(($q.itemById(items, l.itemId)?.refPrice ?? 0) * l.qty)"></p>
                                    </div>
                                    <input type="number" min="1" :value="l.qty"
                                        @input="$store.cart.setQty(l.itemId, Math.max(1, Number($event.target.value) || 1))"
                                        class="focus-ring w-20 rounded-lg border border-themed bg-transparent px-2 py-1.5 text-right text-sm text-body" />
                                    <button type="button" @click="$store.cart.remove(l.itemId)" :aria-label="$t('common.delete')"
                                        class="text-gray-400 transition hover:text-error-500">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </template>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="rq-cc" class="block text-sm font-medium text-heading" x-text="$t('requests.costCenter')"></label>
                        <select id="rq-cc" :value="$store.cart.costCenterId" @change="$store.cart.setCostCenter(Number($event.target.value))"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            <template x-for="c in costCenters" :key="c.id">
                                <option :value="c.id" x-text="c.code + ' · ' + c.name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label for="rq-date" class="block text-sm font-medium text-heading" x-text="$t('requests.neededBy')"></label>
                        <input id="rq-date" type="date" :value="$store.cart.neededBy.slice(0, 10)"
                            @input="$store.cart.setNeededBy($event.target.value)"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="rq-just" class="block text-sm font-medium text-heading" x-text="$t('requests.justification')"></label>
                    <textarea id="rq-just" rows="3" :value="$store.cart.justification"
                        @input="$store.cart.setJustification($event.target.value)"
                        :placeholder="$t('requests.justificationPlaceholder')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"></textarea>
                </div>

                <div class="rounded-xl border border-themed p-4">
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-sm text-muted" x-text="$t('requests.estimated')"></span>
                        <span class="text-lg font-bold text-heading" x-text="$currency(value)"></span>
                    </div>
                    <p class="mt-2 text-xs text-muted" x-text="$t('requests.chainPreview', { roles: chain.map((r) => $t('roles.' + r)).join(' → ') })"></p>
                    <template x-if="willExceed && budget">
                        <p class="mt-3 flex items-start gap-2 rounded-lg bg-warning-50 px-3 py-2 text-xs font-medium text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">
                            <x-icon name="alert-triangle" :size="14" class="mt-px" />
                            <span x-text="$t('requests.budgetWarning', { code: costCenter?.code ?? '', value: $currency((budget?.committed ?? 0) + value - (budget?.budget ?? 0)) })"></span>
                        </p>
                    </template>
                </div>
            </div>
        </div>

        <x-slot:footer>
            <button type="button" @click="{{ $submit }}(false)" :disabled="invalid"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:hover:bg-gray-800"
                x-text="$t('requests.saveDraft')"></button>
            <button type="button" @click="{{ $submit }}(true)" :disabled="invalid"
                class="flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
                <x-icon name="send" :size="16" />
                <span x-text="$t('requests.sendForApproval')"></span>
            </button>
        </x-slot:footer>
    </x-ui.modal>
</div>

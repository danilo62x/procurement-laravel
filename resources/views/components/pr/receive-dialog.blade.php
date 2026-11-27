@props([
    'open' => 'false',
    'close' => '',
    'order' => 'order',
    'confirm' => 'confirmReceive',
])
{{-- Recebimento parcial — porte de components/pr/ReceiveDialog.tsx. Cada
     linha só aceita até o saldo em aberto, e o pedido só vira `recebido`
     quando todas as linhas fecham a quantidade. $confirm recebe a lista de
     `{ itemId, qty }` a lançar. --}}
<div x-data="{
        entries: {},
        get order() { return {{ $order }} },
        get progress() { return this.order ? $q.orderProgress(this.order) : null },
        get total() { return Object.values(this.entries).reduce((s, v) => s + (v || 0), 0) },
        seed() {
            if (!this.progress) return;
            const next = {};
            this.progress.rows.forEach((r) => { next[r.itemId] = r.pending; });
            this.entries = next;
        },
        submit() {
            if (!this.progress) return;
            const list = this.progress.rows
                .map((r) => ({ itemId: r.itemId, qty: Math.min(this.entries[r.itemId] || 0, r.pending) }))
                .filter((e) => e.qty > 0);
            {{ $confirm }}(list);
        },
    }"
    x-effect="if ({{ $open }}) { seed(); }">
    <x-ui.modal open="{{ $open }}" close="{{ $close }}" title="$t('receive.title')"
        subtitle="order ? $t('receive.subtitle', { code: order.code, date: $date(order.dueAt) }) : ''" size="lg">
        <template x-if="order && progress">
            <div class="space-y-4">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-max text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs tracking-wide text-muted uppercase">
                                <th class="px-2 py-2 text-left" x-text="$t('receive.item')"></th>
                                <th class="px-2 py-2 text-right" x-text="$t('receive.ordered')"></th>
                                <th class="px-2 py-2 text-right" x-text="$t('receive.already')"></th>
                                <th class="px-2 py-2 text-right" x-text="$t('receive.pending')"></th>
                                <th class="px-2 py-2 text-right" x-text="$t('receive.now')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="row in progress.rows" :key="row.itemId">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="px-2 py-2.5">
                                        <span class="block font-medium text-heading" x-text="$q.itemById($store.pr.items, row.itemId)?.name ?? '—'"></span>
                                        <span class="block text-xs text-muted" x-text="$q.itemById($store.pr.items, row.itemId)?.sku"></span>
                                    </td>
                                    <td class="px-2 py-2.5 text-right text-body" x-text="$number(row.ordered)"></td>
                                    <td class="px-2 py-2.5 text-right text-body" x-text="$number(row.received)"></td>
                                    <td class="px-2 py-2.5 text-right font-medium" :class="row.pending > 0 ? 'text-warning-600 dark:text-warning-500' : 'text-success-600'" x-text="$number(row.pending)"></td>
                                    <td class="px-2 py-2.5 text-right">
                                        <input type="number" min="0" :max="row.pending" :disabled="row.pending === 0"
                                            :value="entries[row.itemId] ?? 0"
                                            @input="entries = { ...entries, [row.itemId]: Math.max(0, Math.min(row.pending, Number($event.target.value) || 0)) }"
                                            class="focus-ring w-24 rounded-lg border border-themed bg-transparent px-2 py-1.5 text-right text-sm text-body disabled:opacity-40" />
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <p class="flex items-start gap-2 rounded-lg bg-brand-50 px-4 py-3 text-xs text-brand-700 dark:bg-brand-500/10 dark:text-brand-400">
                    <x-icon name="info" :size="14" class="mt-0.5" />
                    <span x-text="$t('receive.hint')"></span>
                </p>
            </div>
        </template>

        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.cancel')"></button>
            <button type="button" @click="submit()" :disabled="total <= 0"
                class="flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
                <x-icon name="inbox" :size="16" />
                <span x-text="$t('receive.confirm')"></span>
            </button>
        </x-slot:footer>
    </x-ui.modal>
</div>

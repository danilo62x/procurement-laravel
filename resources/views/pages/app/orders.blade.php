{{-- Porte de src/pages/app/OrdersPage.tsx. --}}
@php
    $statuses = ['emitido', 'parcial', 'recebido', 'atrasado', 'cancelado'];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="ordersPage()">
        <x-app.page-header title="$t('orders.title')" subtitle="$t('orders.subtitle')" />

        <x-ui.filter-bar search="search" searchPlaceholder="$t('orders.searchPlaceholder')">
            <x-ui.filter-select model="status" label="$t('common.status')">
                <option value="all" x-text="$t('common.all')"></option>
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" x-text="$t('orderStatus.{{ $s }}')"></option>
                @endforeach
            </x-ui.filter-select>
            <x-ui.filter-select model="supplier" label="$t('orders.supplier')">
                <option value="all" x-text="$t('common.all')"></option>
                <template x-for="s in usedSuppliers" :key="s.id">
                    <option :value="s.id" x-text="s.name"></option>
                </template>
            </x-ui.filter-select>
            <x-slot:action>
                <span class="text-sm text-muted" x-text="$t('orders.showing', { count: rows.length })"></span>
            </x-slot:action>
        </x-ui.filter-bar>

        <template x-if="rows.length === 0">
            <x-ui.empty-state icon="truck" title="$t('orders.emptyTitle')" description="filtered ? $t('orders.emptyFiltered') : $t('orders.emptyDesc')">
                <template x-if="filtered">
                    <button type="button" @click="clearFilters()" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.clearFilters')"></button>
                </template>
            </x-ui.empty-state>
        </template>

        <template x-if="rows.length > 0">
            <div>
                <div class="surface-card overflow-hidden rounded-xl border">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-max text-sm">
                            <thead>
                                <tr class="border-b border-themed text-xs tracking-wide text-muted uppercase">
                                    <th class="px-4 py-3 text-left" x-text="$t('orders.code')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('orders.supplier')"></th>
                                    <th class="px-4 py-3 text-right" x-text="$t('orders.value')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('orders.due')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('orders.receipt')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('common.status')"></th>
                                    <th class="px-4 py-3 text-right" x-text="$t('common.actions')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="row in current" :key="row.order.id">
                                    <tr class="border-b border-themed last:border-0">
                                        <td class="px-4 py-3">
                                            <span class="block font-medium text-heading" x-text="row.order.code"></span>
                                            <template x-if="$q.quoteById($store.pr.quotes, row.order.quoteId)">
                                                <a :href="'{{ url('/app/cotacoes') }}/' + row.order.quoteId" class="mt-0.5 block text-xs text-brand-600 hover:underline dark:text-brand-400" x-text="$q.quoteById($store.pr.quotes, row.order.quoteId)?.code"></a>
                                            </template>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="block text-body" x-text="row.supplier?.name ?? '—'"></span>
                                            <span class="mt-0.5 block text-xs text-muted" x-text="$t('orders.issuedOn', { date: $date(row.order.issuedAt) })"></span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-heading" x-text="$currency(row.progress.total)"></td>
                                        <td class="px-4 py-3">
                                            <span class="block text-body" x-text="$date(row.order.dueAt)"></span>
                                            <span class="mt-0.5 block text-xs" :class="row.status === 'atrasado' ? 'text-error-600 dark:text-error-500' : 'text-muted'" x-text="dueLine(row)"></span>
                                        </td>
                                        <td class="px-4 py-3"><x-pr.order-progress-bar progress="row.progress" /></td>
                                        <td class="px-4 py-3">
                                            <x-pr.status-pill type="order" value="row.status" />
                                            <template x-if="row.order.rating !== null">
                                                <span class="mt-1.5 block"><x-pr.rating-stars value="row.order.rating" :size="12" /></span>
                                            </template>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-end gap-2">
                                                <template x-if="row.status !== 'recebido' && row.status !== 'cancelado'">
                                                    <button type="button" @click="receiveId = row.order.id"
                                                        class="flex h-8 items-center gap-1.5 rounded-lg bg-brand-500 px-3 text-xs font-medium text-white transition hover:bg-brand-600">
                                                        <x-icon name="inbox" :size="13" />
                                                        <span x-text="$t('orders.receive')"></span>
                                                    </button>
                                                </template>
                                                <template x-if="row.status === 'recebido'">
                                                    <button type="button" @click="rateId = row.order.id; rating = row.order.rating ?? 5"
                                                        class="flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                                        <x-icon name="star" :size="13" />
                                                        <span x-text="row.order.rating === null ? $t('orders.rate') : $t('orders.rerate')"></span>
                                                    </button>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-5">
                    <x-ui.pagination page="page" totalPages="totalPages" change="page = $event" />
                </div>
            </div>
        </template>

        <x-pr.receive-dialog open="receiveId !== null" close="receiveId = null" order="receivingOrder" confirm="confirmReceive" />

        <x-ui.modal open="rateId !== null" close="rateId = null" title="$t('orders.rateTitle')" subtitle="rateTarget?.code">
            <div class="space-y-4">
                <p class="text-sm text-muted" x-text="$t('orders.rateHint')"></p>
                <div class="flex items-center justify-center gap-3 py-2">
                    <x-pr.rating-stars value="rating" :size="30" pick="setRating" />
                </div>
                <p class="text-center text-xs text-muted" x-text="$t('orders.ratingLabel.' + rating)"></p>
            </div>
            <x-slot:footer>
                <button type="button" @click="rateId = null" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                <button type="button" @click="confirmRate()" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function ordersPage() {
                return {
                    search: '',
                    status: 'all',
                    supplier: 'all',
                    page: 1,
                    receiveId: null,
                    rateId: null,
                    rating: 5,
                    init() {
                        this.$watch('search', () => (this.page = 1));
                        this.$watch('status', () => (this.page = 1));
                        this.$watch('supplier', () => (this.page = 1));
                    },
                    get now() { return new Date(); },
                    get rows() {
                        const term = this.search.trim().toLowerCase();
                        return $store.pr.orders
                            .map((o) => ({
                                order: o,
                                status: $q.effectiveOrderStatus(o, this.now),
                                progress: $q.orderProgress(o, this.now),
                                supplier: $q.supplierById($store.pr.suppliers, o.supplierId),
                            }))
                            .filter((r) => this.status === 'all' || r.status === this.status)
                            .filter((r) => this.supplier === 'all' || r.order.supplierId === Number(this.supplier))
                            .filter((r) => !term || r.order.code.toLowerCase().includes(term) || (r.supplier?.name.toLowerCase().includes(term) ?? false))
                            .sort((a, b) => new Date(b.order.issuedAt).getTime() - new Date(a.order.issuedAt).getTime());
                    },
                    get filtered() { return this.search !== '' || this.status !== 'all' || this.supplier !== 'all'; },
                    get totalPages() { return Math.max(1, Math.ceil(this.rows.length / 8)); },
                    get current() { return this.rows.slice((this.page - 1) * 8, this.page * 8); },
                    get usedSuppliers() {
                        const ids = [...new Set($store.pr.orders.map((o) => o.supplierId))];
                        return ids.map((sid) => $q.supplierById($store.pr.suppliers, sid)).filter(Boolean).sort((a, b) => a.name.localeCompare(b.name));
                    },
                    get receivingOrder() { return this.receiveId !== null ? ($store.pr.orders.find((o) => o.id === this.receiveId) ?? null) : null; },
                    get rateTarget() { return this.rateId !== null ? ($store.pr.orders.find((o) => o.id === this.rateId) ?? null) : null; },
                    clearFilters() { this.search = ''; this.status = 'all'; this.supplier = 'all'; },
                    dueLine(row) {
                        if (row.status === 'recebido') {
                            const last = row.order.receipts.length
                                ? row.order.receipts.reduce((a, b) => (new Date(b.at) > new Date(a.at) ? b : a)).at
                                : null;
                            return last ? $t('orders.receivedOn', { date: $date(last) }) : $t('orderStatus.recebido');
                        }
                        if (row.status === 'cancelado') return $t('orders.cancelledLine');
                        return row.progress.daysLeft < 0 ? $t('orders.lateBy', { count: Math.abs(row.progress.daysLeft) }) : $t('orders.dueIn', { count: row.progress.daysLeft });
                    },
                    confirmReceive(entries) {
                        if (!this.receivingOrder) return;
                        const res = $store.pr.receiveOrder(this.receivingOrder.id, entries);
                        if (res.ok) { $store.ui.notifySuccess($t('receive.success')); this.receiveId = null; return; }
                        if (res.reason === 'quantidade') {
                            const item = $q.itemById($store.pr.items, res.itemId);
                            $store.ui.notifyError($t('receive.overPending', { item: item?.name ?? '—', pending: res.pending, given: res.given }));
                            return;
                        }
                        $store.ui.notifyError($t('common.error'));
                    },
                    setRating(v) { this.rating = v; },
                    confirmRate() {
                        if (!this.rateTarget) return;
                        const res = $store.pr.rateOrder(this.rateTarget.id, this.rating);
                        if (res.ok) { $store.ui.notifySuccess($t('orders.rated')); this.rateId = null; return; }
                        $store.ui.notifyError($t('orders.rateOnlyReceived'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>

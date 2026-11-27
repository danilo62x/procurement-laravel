{{-- Porte de src/pages/app/QuoteMapPage.tsx. --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="quoteMapPage('{{ $id }}')" x-init="init()">
        <template x-if="!quote">
            <x-ui.empty-state icon="scale" title="$t('quotes.notFound')" description="$t('quotes.notFoundDesc')">
                <a href="{{ url('/app/cotacoes') }}" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('quotes.backToList')"></a>
            </x-ui.empty-state>
        </template>

        <template x-if="quote">
            <div>
                <x-app.page-header title="quote?.title" subtitle="subtitleText"
                    :crumbs="[
                        ['label' => 'Visão geral', 'expr' => '$t(\'appNav.dashboard\')', 'href' => url('/app')],
                        ['label' => 'Cotações', 'expr' => '$t(\'appNav.quotes\')', 'href' => url('/app/cotacoes')],
                        ['expr' => 'quote?.code'],
                    ]">
                    <x-slot:action>
                        <div class="flex flex-wrap gap-2">
                            <template x-if="quote.publicCall">
                                <a :href="'{{ url('/oportunidade') }}/' + quote.slug"
                                    class="flex h-11 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="external-link" :size="16" />
                                    <span x-text="$t('quotes.viewPublic')"></span>
                                </a>
                            </template>
                            <template x-if="quote.status === 'encerrada' && quote.winnerId !== null">
                                <button type="button" @click="issue()"
                                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="truck" :size="16" />
                                    <span x-text="$t('quotes.issueOrder')"></span>
                                </button>
                            </template>
                            <template x-if="editable">
                                <button type="button" @click="cancel()"
                                    class="flex h-11 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                                    <x-icon name="x-circle" :size="16" />
                                    <span x-text="$t('quotes.cancel')"></span>
                                </button>
                            </template>
                        </div>
                    </x-slot:action>
                </x-app.page-header>

                <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="surface-card rounded-2xl border p-4">
                        <p class="text-xs text-muted" x-text="$t('common.status')"></p>
                        <div class="mt-2"><x-pr.status-pill type="quote" value="quote.status" /></div>
                        <template x-if="quote.status === 'aberta'">
                            <p class="mt-2 text-xs text-muted"
                                x-text="left < 0 ? $t('quotes.expired') : $t('quotes.closesIn', { count: Math.max(0, left), date: $date(quote.closesAt) })"></p>
                        </template>
                    </div>
                    <div class="surface-card rounded-2xl border p-4">
                        <p class="text-xs text-muted" x-text="$t('quotes.category')"></p>
                        <p class="mt-2 flex items-center gap-2 text-sm font-semibold text-heading">
                            <x-ui.icon-dyn expr="cat?.icon" :names="['cpu', 'clipboard', 'shield-check', 'wrench', 'droplet', 'armchair', 'briefcase', 'box']" :size="16" />
                            <span x-text="cat?.name ?? '—'"></span>
                        </p>
                        <p class="mt-2 text-xs text-muted" x-text="$t('quotes.itemsLine', { count: quote.lines.length })"></p>
                    </div>
                    <div class="surface-card rounded-2xl border p-4">
                        <p class="text-xs text-muted" x-text="$t('quotes.responded2')"></p>
                        <p class="mt-2 text-xl font-bold text-heading">
                            <span x-text="$q.respondedCount(quote)"></span>
                            <span class="text-sm font-normal text-muted" x-text="' / ' + quote.supplierIds.length"></span>
                        </p>
                        <p class="mt-1 text-xs text-muted" x-text="$t('quotes.respondedHint')"></p>
                    </div>
                    <div class="surface-card rounded-2xl border p-4">
                        <p class="text-xs text-muted" x-text="quote.winnerId !== null ? $t('quotes.savings') : $t('quotes.potential')"></p>
                        <p class="mt-2 text-xl font-bold text-success-600 dark:text-success-500" x-text="$currency(map.savings)"></p>
                        <p class="mt-1 text-xs text-muted" x-text="$t('quotes.savingsHint')"></p>
                    </div>
                </div>

                <template x-if="winner">
                    <div class="mb-6 rounded-2xl border border-brand-200 bg-brand-50 p-5 dark:border-brand-500/30 dark:bg-brand-500/10">
                        <div class="flex flex-wrap items-start gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white">
                                <x-icon name="trophy" :size="20" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-heading" x-text="$t('quotes.winnerIs', { name: winner?.name })"></p>
                                <p class="mt-1 text-xs text-muted"
                                    x-text="(map.chosenTotal !== null ? $t('quotes.winnerTotal', { value: $currency(map.chosenTotal) }) : $t('map.incompleteTotal')) + (map.cheapestSupplierId !== null && map.cheapestSupplierId !== winner.id ? (' · ' + $t('quotes.notCheapest')) : '')"></p>
                                <template x-if="quote.winnerNote">
                                    <p class="mt-3 rounded-lg border border-themed bg-white/70 px-3 py-2 text-sm text-body dark:bg-gray-900/40">
                                        <span class="block text-xs font-medium text-muted" x-text="$t('quotes.winnerNoteLabel')"></span>
                                        <span x-text="quote.winnerNote"></span>
                                    </p>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <div class="surface-card rounded-2xl border p-5">
                    <x-ui.tabs :tabs="[
                        ['label' => '$t(\'quotes.tabMap\')', 'icon' => 'table'],
                        ['label' => '$t(\'quotes.tabSuppliers\', { count: quote.supplierIds.length })', 'icon' => 'handshake'],
                        ['label' => '$t(\'quotes.tabOrigin\')', 'icon' => 'clipboard'],
                    ]" model="tab" />

                    <div class="mt-5" x-show="tab === 0">
                        <x-pr.comparison-matrix quote="quote" choose="chooseCandidate" />
                    </div>

                    <div class="mt-5" x-show="tab === 1">
                        <x-pr.invite-panel quote="quote" disabled="!editable" invite="doInvite" remove="doRemove" />
                    </div>

                    <div class="mt-5" x-show="tab === 2">
                        <ul class="space-y-3">
                            <template x-for="rid in quote.requestIds" :key="rid">
                                <template x-if="$q.requestById($store.pr.requests, rid)">
                                    <li>
                                        <a :href="'{{ url('/app/requisicoes') }}/' + rid"
                                            class="flex items-center justify-between gap-3 rounded-lg border border-themed px-4 py-3 transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                            <span class="min-w-0">
                                                <span class="block text-sm font-medium text-heading" x-text="$q.requestById($store.pr.requests, rid).code"></span>
                                                <span class="block truncate text-xs text-muted" x-text="$q.requestById($store.pr.requests, rid).justification"></span>
                                            </span>
                                            <x-icon name="chevron-right" :size="16" class="shrink-0 text-muted" />
                                        </a>
                                    </li>
                                </template>
                            </template>
                            <template x-if="relatedOrders.length > 0">
                                <li class="pt-3">
                                    <p class="mb-2 text-sm font-semibold text-heading" x-text="$t('quotes.ordersTitle')"></p>
                                    <ul class="space-y-2">
                                        <template x-for="o in relatedOrders" :key="o.id">
                                            <li>
                                                <a href="{{ url('/app/pedidos') }}" class="flex items-center justify-between gap-3 rounded-lg border border-themed px-4 py-2.5 text-sm transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                                    <span class="font-medium text-heading" x-text="o.code"></span>
                                                    <span class="text-xs text-muted" x-text="$date(o.issuedAt)"></span>
                                                </a>
                                            </li>
                                        </template>
                                    </ul>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                <x-pr.winner-dialog open="candidate !== null" close="candidate = null" quote="quote" candidate="candidate" confirm="handleChoose" />
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function quoteMapPage(id) {
                return {
                    id,
                    tab: 0,
                    candidate: null,
                    get quote() { return $q.quoteBySlug($store.pr.quotes, this.id); },
                    get now() { return new Date(); },
                    get map() { return $q.comparisonMap(this.quote); },
                    get cat() { return this.quote ? $q.categoryById($store.pr.categories, this.quote.categoryId) : null; },
                    get winner() { return this.quote ? $q.supplierById($store.pr.suppliers, this.quote.winnerId) : undefined; },
                    get left() { return this.quote ? $q.daysUntil(this.quote.closesAt, this.now) : 0; },
                    get editable() { return this.quote?.status === 'aberta'; },
                    get relatedOrders() { return this.quote ? $store.pr.orders.filter((o) => o.quoteId === this.quote.id) : []; },
                    get subtitleText() { return this.quote ? (this.quote.code + ' · ' + $t('quotes.openedOn', { date: $date(this.quote.openedAt) })) : ''; },
                    init() {
                        document.title = (this.quote ? this.quote.code : $t('quotes.notFound')) + ' · Suprir — Compras & Suprimentos';
                    },
                    chooseCandidate(sid) { this.candidate = sid; },
                    handleChoose(supplierId, note) {
                        const res = $store.pr.chooseWinner(this.quote.id, supplierId, note);
                        if (res.ok) { $store.ui.notifySuccess($t('winner.success')); this.candidate = null; return; }
                        if (res.reason === 'justificativa') {
                            const cheapest = $q.supplierById($store.pr.suppliers, res.cheapestId);
                            $store.ui.notifyWarning($t('winner.noteRequiredToast', { name: cheapest?.name ?? '—' }));
                            return;
                        }
                        if (res.reason === 'semProposta') { $store.ui.notifyError($t('winner.noBidToast')); return; }
                        $store.ui.notifyError($t('common.error'));
                    },
                    doInvite(sid) {
                        const res = $store.pr.inviteSupplier(this.quote.id, sid);
                        if (res.ok) { $store.ui.notifySuccess($t('invite.added')); return; }
                        const supplier = $q.supplierById($store.pr.suppliers, sid);
                        if (['suspenso', 'ja-convidado', 'categoria'].includes(res.reason)) {
                            $store.ui.notifyWarning($t('invite.block.' + res.reason, { name: supplier?.name ?? '—' }));
                            return;
                        }
                        $store.ui.notifyError($t('common.error'));
                    },
                    doRemove(sid) {
                        $store.pr.uninviteSupplier(this.quote.id, sid);
                        $store.ui.notifySuccess($t('invite.removed'));
                    },
                    issue() {
                        const res = $store.pr.issueOrder(this.quote.id);
                        if (res.ok) { $store.ui.notifySuccess($t('quotes.orderIssued')); window.location.href = '{{ url('/app/pedidos') }}'; return; }
                        $store.ui.notifyError($t('common.error'));
                    },
                    cancel() {
                        $store.pr.cancelQuote(this.quote.id);
                        $store.ui.notifyWarning($t('quotes.cancelled'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>

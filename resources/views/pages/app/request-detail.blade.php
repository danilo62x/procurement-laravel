{{-- Porte de src/pages/app/RequestDetailPage.tsx. --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="requestDetailPage({{ (int) $id }})" x-init="init()">
        <template x-if="!request">
            <x-ui.empty-state icon="clipboard" title="$t('requests.notFound')" description="$t('requests.notFoundDesc')">
                <a href="{{ url('/app/requisicoes') }}" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('requests.backToList')"></a>
            </x-ui.empty-state>
        </template>

        <template x-if="request">
            <div>
                <x-app.page-header title="request?.code" subtitle="request?.justification"
                    :crumbs="[
                        ['label' => 'Visão geral', 'expr' => '$t(\'appNav.dashboard\')', 'href' => url('/app')],
                        ['label' => 'Requisições', 'expr' => '$t(\'appNav.requests\')', 'href' => url('/app/requisicoes')],
                        ['expr' => 'request?.code'],
                    ]">
                    <x-slot:action>
                        <div class="flex flex-wrap gap-2">
                            <template x-if="request.status === 'rascunho'">
                                <button type="button" @click="doSubmit()"
                                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="send" :size="16" />
                                    <span x-text="$t('requests.sendForApproval')"></span>
                                </button>
                            </template>
                            <template x-if="request.status === 'aprovada'">
                                <button type="button" @click="openQuoteModal()"
                                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="scale" :size="16" />
                                    <span x-text="$t('requests.openQuote')"></span>
                                </button>
                            </template>
                            <template x-if="linkedQuote">
                                <a :href="'{{ url('/app/cotacoes') }}/' + linkedQuote.id"
                                    class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="table" :size="16" />
                                    <span x-text="$t('requests.seeQuote')"></span>
                                </a>
                            </template>
                        </div>
                    </x-slot:action>
                </x-app.page-header>

                <div class="grid gap-6 xl:grid-cols-3">
                    <div class="space-y-6 xl:col-span-2">
                        <div class="surface-card rounded-2xl border p-5">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <x-pr.status-pill type="req" value="request.status" />
                                <p class="text-sm text-muted"
                                    x-text="$t('requests.createdOn', { date: $date(request.createdAt) }) + ' · ' + $t('requests.neededBy', { date: $date(request.neededBy) })"></p>
                            </div>

                            <dl class="mt-5 grid gap-4 sm:grid-cols-3">
                                <div>
                                    <dt class="text-xs text-muted" x-text="$t('requests.requester')"></dt>
                                    <dd class="mt-1.5 flex items-center gap-2">
                                        <x-ui.avatar src="requester?.avatar" name="requester?.name" size="sm" />
                                        <span class="text-sm font-medium text-heading" x-text="requester?.name ?? '—'"></span>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-muted" x-text="$t('requests.costCenter')"></dt>
                                    <dd class="mt-1.5 text-sm font-medium text-heading" x-text="costCenter ? (costCenter.code + ' · ' + costCenter.name) : '—'"></dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-muted" x-text="$t('requests.value')"></dt>
                                    <dd class="mt-1.5 text-sm font-bold text-heading" x-text="$currency(state.value)"></dd>
                                </div>
                            </dl>

                            <div class="mt-5 rounded-xl border border-themed p-4">
                                <p class="text-xs text-muted" x-text="$t('requests.justification')"></p>
                                <p class="mt-1.5 text-sm text-body" x-text="request.justification"></p>
                            </div>
                        </div>

                        <div class="surface-card overflow-hidden rounded-2xl border">
                            <div class="px-5 pt-5">
                                <x-ui.tabs :tabs="[
                                    ['label' => '$t(\'requests.tabItems\')', 'icon' => 'package'],
                                    ['label' => '$t(\'requests.tabBudget\')', 'icon' => 'chart'],
                                ]" model="tab" />
                            </div>

                            <div class="p-5" x-show="tab === 0">
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-max text-sm">
                                        <thead>
                                            <tr class="border-b border-themed text-xs tracking-wide text-muted uppercase">
                                                <th class="px-4 py-2.5 text-left" x-text="$t('requests.item')"></th>
                                                <th class="px-4 py-2.5 text-left" x-text="$t('opportunities.sku')"></th>
                                                <th class="px-4 py-2.5 text-right" x-text="$t('requests.qty')"></th>
                                                <th class="px-4 py-2.5 text-right" x-text="$t('requests.refPrice')"></th>
                                                <th class="px-4 py-2.5 text-right" x-text="$t('requests.lineTotal')"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-for="l in resolvedLines" :key="l.itemId">
                                                <tr class="border-b border-themed last:border-0">
                                                    <td class="px-4 py-3">
                                                        <span class="block font-medium text-heading" x-text="l.item?.name ?? '—'"></span>
                                                        <template x-if="l.item">
                                                            <span class="block text-xs text-muted" x-text="$q.categoryById($store.pr.categories, l.item.categoryId)?.name ?? ''"></span>
                                                        </template>
                                                    </td>
                                                    <td class="px-4 py-3 text-muted" x-text="l.item?.sku ?? '—'"></td>
                                                    <td class="px-4 py-3 text-right text-body">
                                                        <span x-text="$number(l.qty)"></span>
                                                        <span class="text-xs text-muted" x-text="l.item ? $t('units.' + l.item.unit, { count: l.qty }) : ''"></span>
                                                    </td>
                                                    <td class="px-4 py-3 text-right text-body" x-text="$currency(l.refPrice)"></td>
                                                    <td class="px-4 py-3 text-right font-semibold text-heading" x-text="$currency(l.total)"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr class="border-t border-themed bg-gray-50 dark:bg-gray-900/40">
                                                <td colspan="4" class="px-4 py-3 text-right text-sm font-semibold text-heading" x-text="$t('requests.estimated')"></td>
                                                <td class="px-4 py-3 text-right text-base font-bold text-heading" x-text="$currency(state.value)"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="p-5" x-show="tab === 1">
                                <template x-if="costCenter && budget">
                                    <div class="space-y-4">
                                        <x-pr.budget-bar costCenter="costCenter" state="budget" />
                                        <p class="text-xs text-muted" x-text="$t('requests.budgetExplain')"></p>
                                    </div>
                                </template>
                                <template x-if="!costCenter || !budget">
                                    <p class="text-sm text-muted" x-text="$t('requests.noBudget')"></p>
                                </template>
                            </div>
                        </div>
                    </div>

                    <aside class="space-y-6">
                        <div class="surface-card rounded-2xl border p-5">
                            <x-pr.approval-trail request="request" state="state" />

                            <template x-if="request.status === 'aguardando-aprovacao'">
                                <div class="mt-5 border-t border-themed pt-5">
                                    <template x-if="canAct">
                                        <div class="flex flex-col gap-2 sm:flex-row">
                                            <button type="button" @click="decision = 'approve'; note = ''"
                                                class="flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-success-500 text-sm font-medium text-white transition hover:bg-success-600">
                                                <x-icon name="check" :size="16" />
                                                <span x-text="$t('requests.approve')"></span>
                                            </button>
                                            <button type="button" @click="decision = 'reject'; note = ''"
                                                class="flex h-11 flex-1 items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                                                <x-icon name="x" :size="16" />
                                                <span x-text="$t('requests.reject')"></span>
                                            </button>
                                        </div>
                                    </template>
                                    <template x-if="!canAct">
                                        <p class="flex items-start gap-2 rounded-lg bg-warning-50 px-4 py-3 text-xs font-medium text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">
                                            <x-icon name="info" :size="14" class="mt-px" />
                                            <span x-text="$t('requests.cannotApprove', { acting: acting?.name ?? '—', role: state.nextRole ? $t('roles.' + state.nextRole) : '—' })"></span>
                                        </p>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </aside>
                </div>

                {{-- Aprovar / recusar --}}
                <x-ui.modal open="decision !== null" close="decision = null"
                    title="decision === 'reject' ? $t('requests.rejectTitle') : $t('requests.approveTitle')" subtitle="request?.code">
                    <div class="space-y-4">
                        <p class="text-sm text-muted" x-text="$t('requests.decisionAs', { name: acting?.name ?? '—', role: acting ? $t('roles.' + acting.role) : '—' })"></p>
                        <div class="space-y-1.5">
                            <label for="dec-note" class="block text-sm font-medium text-heading" x-text="$t('requests.decisionNote')"></label>
                            <textarea id="dec-note" rows="3" x-model="note" :placeholder="$t('requests.decisionNotePlaceholder')"
                                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"></textarea>
                        </div>
                    </div>
                    <x-slot:footer>
                        <button type="button" @click="decision = null" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="button" @click="confirmDecision()" class="rounded-lg px-4 py-2 text-sm font-medium text-white transition"
                            :class="decision === 'reject' ? 'bg-error-500 hover:bg-error-600' : 'bg-success-500 hover:bg-success-600'"
                            x-text="decision === 'reject' ? $t('requests.reject') : $t('requests.approve')"></button>
                    </x-slot:footer>
                </x-ui.modal>

                {{-- Gerar cotação --}}
                <x-ui.modal open="quoteOpen" close="quoteOpen = false" title="$t('quotes.openTitle')" subtitle="request?.code" size="lg">
                    <div class="space-y-5">
                        <div class="space-y-1.5">
                            <label for="q-title" class="block text-sm font-medium text-heading" x-text="$t('quotes.objectLabel')"></label>
                            <input id="q-title" x-model="quoteTitle" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label for="q-days" class="block text-sm font-medium text-heading" x-text="$t('quotes.daysLabel')"></label>
                            <input id="q-days" type="number" min="1" max="60" x-model.number="quoteDays" class="focus-ring h-11 w-32 rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        </div>
                        <div>
                            <p class="mb-2 text-sm font-medium text-heading" x-text="$t('quotes.pickSuppliers')"></p>
                            <p class="mb-3 text-xs text-muted" x-text="$t('quotes.pickSuppliersHint')"></p>
                            <template x-if="suggested.length === 0">
                                <p class="rounded-lg border border-dashed border-themed px-4 py-5 text-center text-xs text-muted" x-text="$t('quotes.noSuppliers')"></p>
                            </template>
                            <template x-if="suggested.length > 0">
                                <ul class="max-h-64 space-y-2 overflow-y-auto pr-1">
                                    <template x-for="s in suggested" :key="s.id">
                                        <li>
                                            <button type="button" @click="togglePicked(s.id)"
                                                class="flex w-full items-center gap-3 rounded-lg border px-3 py-2.5 text-left transition"
                                                :class="picked.includes(s.id) ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'border-themed hover:bg-gray-50 dark:hover:bg-gray-800'">
                                                <span class="min-w-0 flex-1">
                                                    <span class="block truncate text-sm font-medium text-heading" x-text="s.name"></span>
                                                    <span class="block text-xs text-muted" x-text="$t('supplierStatus.' + s.status) + ' · ' + s.contact.city + '/' + s.contact.state"></span>
                                                </span>
                                                <template x-if="picked.includes(s.id)"><x-icon name="check-circle" :size="17" class="text-brand-500" /></template>
                                            </button>
                                        </li>
                                    </template>
                                </ul>
                            </template>
                        </div>
                    </div>
                    <x-slot:footer>
                        <button type="button" @click="quoteOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="button" @click="confirmQuote()" :disabled="picked.length === 0"
                            class="flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
                            <x-icon name="scale" :size="16" />
                            <span x-text="$t('quotes.openConfirm')"></span>
                        </button>
                    </x-slot:footer>
                </x-ui.modal>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function requestDetailPage(id) {
                return {
                    id,
                    tab: 0,
                    decision: null,
                    note: '',
                    quoteOpen: false,
                    quoteTitle: '',
                    quoteDays: 7,
                    picked: [],
                    get request() { return $q.requestById($store.pr.requests, this.id); },
                    get acting() { return $q.memberById($store.pr.members, $store.pr.actingMemberId); },
                    get state() { return this.request ? $q.approvalState(this.request, $store.pr.members, $store.pr.items) : null; },
                    get requester() { return this.request ? $q.memberById($store.pr.members, this.request.requesterId) : null; },
                    get costCenter() { return this.request ? $q.costCenterById($store.pr.costCenters, this.request.costCenterId) : null; },
                    get resolvedLines() { return this.request ? $q.resolveLines(this.request.lines, $store.pr.items) : []; },
                    get budget() { return this.costCenter ? $q.budgetState(this.costCenter, $store.pr.requests, $store.pr.orders, $store.pr.quotes, $store.pr.items) : null; },
                    get canAct() { return this.request?.status === 'aguardando-aprovacao' && this.acting !== undefined && $q.canApprove(this.acting, this.state); },
                    get linkedQuote() { return this.request ? $store.pr.quotes.find((q) => q.requestIds.includes(this.request.id)) : undefined; },
                    get mainCategoryId() {
                        if (!this.request) return $store.pr.categories[0]?.id ?? 1;
                        const tally = new Map();
                        this.request.lines.forEach((l) => {
                            const cat = $q.itemById($store.pr.items, l.itemId)?.categoryId;
                            if (cat) tally.set(cat, (tally.get(cat) ?? 0) + 1);
                        });
                        return [...tally.entries()].sort((a, b) => b[1] - a[1])[0]?.[0] ?? $store.pr.categories[0]?.id ?? 1;
                    },
                    get suggested() {
                        return $store.pr.suppliers.filter((s) => s.categories.includes(this.mainCategoryId) && s.status !== 'suspenso');
                    },
                    init() {
                        document.title = (this.request ? this.request.code : $t('requests.notFound')) + ' · Suprir — Compras & Suprimentos';
                    },
                    doSubmit() {
                        const res = $store.pr.submitRequest(this.request.id);
                        if (res.ok) $store.ui.notifySuccess($t('requests.sent'));
                        else $store.ui.notifyError($t('common.error'));
                    },
                    confirmDecision() {
                        if (!this.acting || !this.decision) return;
                        const res = this.decision === 'approve'
                            ? $store.pr.approveRequest(this.request.id, this.acting.id, this.note.trim())
                            : $store.pr.rejectRequest(this.request.id, this.acting.id, this.note.trim());
                        if (res.ok) { $store.ui.notifySuccess(this.decision === 'approve' ? $t('requests.approved') : $t('requests.rejected')); this.decision = null; this.note = ''; return; }
                        if (res.reason === 'alcada') { $store.ui.notifyWarning($t('requests.notYourLevel', { role: res.role ? $t('roles.' + res.role) : '—' })); return; }
                        $store.ui.notifyError($t('common.error'));
                    },
                    openQuoteModal() {
                        this.quoteTitle = this.request.justification;
                        this.picked = this.suggested.slice(0, 3).map((s) => s.id);
                        this.quoteOpen = true;
                    },
                    togglePicked(id) {
                        this.picked = this.picked.includes(id) ? this.picked.filter((x) => x !== id) : [...this.picked, id];
                    },
                    confirmQuote() {
                        const res = $store.pr.openQuote({
                            title: this.quoteTitle.trim() || this.request.justification,
                            categoryId: this.mainCategoryId,
                            requestIds: [this.request.id],
                            supplierIds: this.picked,
                            days: this.quoteDays,
                        });
                        if (res.ok) {
                            $store.ui.notifySuccess($t('quotes.opened'));
                            this.quoteOpen = false;
                            window.location.href = '{{ url('/app/cotacoes') }}/' + res.id;
                            return;
                        }
                        if (res.reason === 'suspenso') { $store.ui.notifyError($t('invite.block.suspenso', { name: res.supplier })); return; }
                        $store.ui.notifyError($t('common.error'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>

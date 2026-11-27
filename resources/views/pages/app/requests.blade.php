{{-- Porte de src/pages/app/RequestsPage.tsx.
     `?nova=1` abre o modal de nova requisição direto (link do topo e do menu). --}}
@php
    $statuses = ['rascunho', 'aguardando-aprovacao', 'aprovada', 'recusada', 'em-cotacao', 'atendida'];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="requestsPage()">
        <x-app.page-header title="$t('requests.title')" subtitle="$t('requests.subtitle')">
            <x-slot:action>
                <button type="button" @click="dialogOpen = true"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="17" />
                    <span x-text="$t('requests.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card mb-5 flex flex-col gap-3 rounded-xl border p-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-2 text-sm text-muted">
                <x-icon name="shield-check" :size="16" />
                <span x-text="$t('requests.actingLabel')"></span>
            </div>
            <select :value="$store.pr.actingMemberId" @change="$store.pr.setActingMember(Number($event.target.value))"
                class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                <template x-for="m in $store.pr.members" :key="m.id">
                    <option :value="m.id" x-text="m.name + ' — ' + $t('roles.' + m.role) + (m.limit > 0 ? ' (' + $currency(m.limit) + ')' : '')"></option>
                </template>
            </select>
            <p class="text-xs text-muted sm:ml-auto" x-text="$t('requests.actingHint')"></p>
        </div>

        <x-ui.filter-bar search="search" searchPlaceholder="$t('requests.searchPlaceholder')">
            <x-ui.filter-select model="status" label="$t('common.status')">
                <option value="all" x-text="$t('common.all')"></option>
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" x-text="$t('reqStatus.{{ $s }}')"></option>
                @endforeach
            </x-ui.filter-select>
            <x-ui.filter-select model="costCenter" label="$t('requests.costCenter')">
                <option value="all" x-text="$t('common.all')"></option>
                <template x-for="c in $store.pr.costCenters" :key="c.id">
                    <option :value="c.id" x-text="c.code"></option>
                </template>
            </x-ui.filter-select>
            <x-ui.filter-select model="requester" label="$t('requests.requester')">
                <option value="all" x-text="$t('common.all')"></option>
                <template x-for="m in $store.pr.members" :key="m.id">
                    <option :value="m.id" x-text="m.name"></option>
                </template>
            </x-ui.filter-select>
            <x-slot:action>
                <span class="text-sm text-muted" x-text="$t('requests.showing', { count: rows.length })"></span>
            </x-slot:action>
        </x-ui.filter-bar>

        <template x-if="rows.length === 0">
            <x-ui.empty-state icon="clipboard" title="$t('requests.emptyTitle')"
                description="filtered ? $t('requests.emptyFiltered') : $t('requests.emptyDesc')">
                <template x-if="filtered">
                    <button type="button" @click="clearFilters()"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('common.clearFilters')"></button>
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
                                    <th class="px-4 py-3 text-left" x-text="$t('requests.code')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('requests.requester')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('requests.costCenter')"></th>
                                    <th class="px-4 py-3 text-right" x-text="$t('requests.value')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('common.status')"></th>
                                    <th class="px-4 py-3 text-left" x-text="$t('requests.waitingOn')"></th>
                                    <th class="px-4 py-3 text-right" x-text="$t('common.actions')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="row in current" :key="row.request.id">
                                    <tr class="border-b border-themed last:border-0">
                                        <td class="px-4 py-3">
                                            <a :href="'{{ url('/app/requisicoes') }}/' + row.request.id" class="font-medium text-brand-600 hover:underline dark:text-brand-400" x-text="row.request.code"></a>
                                            <p class="mt-0.5 max-w-[240px] truncate text-xs text-muted" x-text="row.request.justification"></p>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="flex items-center gap-2">
                                                <x-ui.avatar src="$q.memberById($store.pr.members, row.request.requesterId)?.avatar" name="$q.memberById($store.pr.members, row.request.requesterId)?.name" size="xs" />
                                                <span class="text-body" x-text="$q.memberById($store.pr.members, row.request.requesterId)?.name ?? '—'"></span>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-body">
                                            <span x-text="$q.costCenterById($store.pr.costCenters, row.request.costCenterId)?.code ?? '—'"></span>
                                            <span class="block text-xs text-muted" x-text="$q.costCenterById($store.pr.costCenters, row.request.costCenterId)?.name"></span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-heading" x-text="$currency(row.state.value)"></td>
                                        <td class="px-4 py-3"><x-pr.status-pill type="req" value="row.request.status" /></td>
                                        <td class="px-4 py-3">
                                            <template x-if="row.request.status === 'aguardando-aprovacao'">
                                                <span class="text-xs text-warning-600 dark:text-warning-500"
                                                    x-text="$t('requests.waitingRole', { role: row.state.nextRole ? $t('roles.' + row.state.nextRole) : '—' })"></span>
                                            </template>
                                            <template x-if="row.request.status !== 'aguardando-aprovacao'">
                                                <span class="text-xs text-muted" x-text="$t('requests.neededBy', { date: $date(row.request.neededBy) })"></span>
                                            </template>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-end gap-2">
                                                <template x-if="row.request.status === 'aguardando-aprovacao'">
                                                    <span class="flex items-center gap-2">
                                                        <button type="button" @click="decide(row.request.id, true)" :disabled="!actionable(row)"
                                                            :title="actionable(row) ? null : $t('requests.notYourLevelShort')"
                                                            class="flex h-8 items-center gap-1.5 rounded-lg bg-success-500 px-3 text-xs font-medium text-white transition hover:bg-success-600 disabled:cursor-not-allowed disabled:opacity-40">
                                                            <x-icon name="check" :size="13" />
                                                            <span x-text="$t('requests.approve')"></span>
                                                        </button>
                                                        <button type="button" @click="decide(row.request.id, false)" :disabled="!actionable(row)"
                                                            :title="actionable(row) ? null : $t('requests.notYourLevelShort')"
                                                            class="flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-error-600 transition hover:bg-error-50 disabled:cursor-not-allowed disabled:opacity-40 dark:hover:bg-error-500/10">
                                                            <x-icon name="x" :size="13" />
                                                            <span x-text="$t('requests.reject')"></span>
                                                        </button>
                                                    </span>
                                                </template>
                                                <a :href="'{{ url('/app/requisicoes') }}/' + row.request.id" :aria-label="$t('common.open')"
                                                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                    <x-icon name="chevron-right" :size="15" />
                                                </a>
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

        <x-pr.request-dialog open="dialogOpen" close="dialogOpen = false" submit="createRequest" />
    </div>

    @push('scripts')
        <script>
            function requestsPage() {
                return {
                    search: '',
                    status: 'all',
                    costCenter: 'all',
                    requester: 'all',
                    page: 1,
                    dialogOpen: new URLSearchParams(window.location.search).get('nova') === '1',
                    init() {
                        if (new URLSearchParams(window.location.search).get('nova') === '1') {
                            const url = new URL(window.location.href);
                            url.searchParams.delete('nova');
                            window.history.replaceState({}, '', url);
                        }
                        this.$watch('search', () => (this.page = 1));
                        this.$watch('status', () => (this.page = 1));
                        this.$watch('costCenter', () => (this.page = 1));
                        this.$watch('requester', () => (this.page = 1));
                    },
                    get acting() { return $q.memberById($store.pr.members, $store.pr.actingMemberId); },
                    get rows() {
                        const term = this.search.trim().toLowerCase();
                        return $store.pr.requests
                            .filter((r) => this.status === 'all' || r.status === this.status)
                            .filter((r) => this.costCenter === 'all' || r.costCenterId === Number(this.costCenter))
                            .filter((r) => this.requester === 'all' || r.requesterId === Number(this.requester))
                            .filter((r) => !term || r.code.toLowerCase().includes(term) || r.justification.toLowerCase().includes(term))
                            .map((r) => ({ request: r, state: $q.approvalState(r, $store.pr.members, $store.pr.items) }))
                            .sort((a, b) => new Date(b.request.createdAt).getTime() - new Date(a.request.createdAt).getTime());
                    },
                    get filtered() { return this.status !== 'all' || this.costCenter !== 'all' || this.requester !== 'all' || this.search !== ''; },
                    get totalPages() { return Math.max(1, Math.ceil(this.rows.length / 8)); },
                    get current() { return this.rows.slice((this.page - 1) * 8, this.page * 8); },
                    clearFilters() {
                        this.search = '';
                        this.status = 'all';
                        this.costCenter = 'all';
                        this.requester = 'all';
                    },
                    actionable(row) {
                        return row.request.status === 'aguardando-aprovacao' && this.acting !== undefined && $q.canApprove(this.acting, row.state);
                    },
                    decide(id, ok) {
                        if (!this.acting) return;
                        const note = ok ? $t('requests.defaultApproveNote') : $t('requests.defaultRejectNote');
                        const res = ok ? $store.pr.approveRequest(id, this.acting.id, note) : $store.pr.rejectRequest(id, this.acting.id, note);
                        if (res.ok) { $store.ui.notifySuccess(ok ? $t('requests.approved') : $t('requests.rejected')); return; }
                        if (res.reason === 'alcada') { $store.ui.notifyWarning($t('requests.notYourLevel', { role: res.role ? $t('roles.' + res.role) : '—' })); return; }
                        $store.ui.notifyError($t('common.error'));
                    },
                    createRequest(submit) {
                        const cart = $store.cart;
                        if (!cart.lines.length || !cart.justification.trim()) { $store.ui.notifyError($t('requests.dialogInvalid')); return; }
                        const created = $store.pr.addRequest({
                            requesterId: $store.pr.actingMemberId,
                            costCenterId: cart.costCenterId,
                            neededBy: new Date(`${cart.neededBy.slice(0, 10)}T09:00:00`).toISOString(),
                            justification: cart.justification.trim(),
                            lines: cart.lines.map((l) => ({ ...l })),
                            submit,
                        });
                        cart.clear();
                        this.dialogOpen = false;
                        $store.ui.notifySuccess(submit ? $t('requests.createdSent', { code: created.code }) : $t('requests.createdDraft', { code: created.code }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>

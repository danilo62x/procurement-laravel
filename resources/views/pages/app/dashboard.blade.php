{{-- Porte de src/pages/app/DashboardPage.tsx. --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="dashboardPage()">
        <x-app.page-header title="$t('dashboard.title')" subtitle="$t('dashboard.subtitle')">
            <x-slot:action>
                <a href="{{ url('/app/cotacoes') }}"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="scale" :size="17" />
                    <span x-text="$t('dashboard.goQuotes')"></span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-pr.kpi-card title="$t('dashboard.kpi.openRequests')" value="data.open" icon="clipboard" accent="'brand'"
                hint="$t('dashboard.kpi.openRequestsHint', { count: data.pending.length })" />
            <x-pr.kpi-card title="$t('dashboard.kpi.runningQuotes')" value="data.running.length" icon="scale" accent="'info'"
                hint="$t('dashboard.kpi.runningQuotesHint', { count: data.running.reduce((s, q) => s + $q.respondedCount(q), 0) })" />
            <x-pr.kpi-card title="$t('dashboard.kpi.savings')" value="$currency(data.savings)" icon="trending-down" accent="'success'"
                hint="$t('dashboard.kpi.savingsHint')" />
            <x-pr.kpi-card title="$t('dashboard.kpi.cycle')" value="$t('dashboard.kpi.cycleValue', { count: data.cycle })" icon="clock" accent="'warning'"
                hint="$t('dashboard.kpi.cycleHint')" />
        </div>

        <template x-if="overBudget.length > 0">
            <div class="mt-6 flex items-start gap-3 rounded-xl border border-error-200 bg-error-50 px-4 py-3 dark:border-error-500/30 dark:bg-error-500/10">
                <x-icon name="alert-triangle" :size="18" class="mt-0.5 shrink-0 text-error-500" />
                <div>
                    <p class="text-sm font-semibold text-error-600 dark:text-error-500" x-text="$t('dashboard.budgetAlertTitle', { count: overBudget.length })"></p>
                    <p class="mt-0.5 text-xs text-error-600/90 dark:text-error-500/90" x-text="overBudgetCodes"></p>
                </div>
            </div>
        </template>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.spendTitle')"></h2>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('dashboard.spendSubtitle')"></p>
                    </div>
                </div>
                <div class="mt-4">
                    <x-pr.spend-chart data="data.spend" />
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.budgetTitle')"></h2>
                    <a href="{{ url('/app/configuracoes') }}" class="text-xs font-medium text-brand-600 dark:text-brand-400" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-4 space-y-5">
                    <template x-for="b in data.budgets" :key="b.costCenterId">
                        <template x-if="$q.costCenterById($store.pr.costCenters, b.costCenterId)">
                            <x-pr.budget-bar costCenter="$q.costCenterById($store.pr.costCenters, b.costCenterId)" state="b" :compact="true" />
                        </template>
                    </template>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="flex items-center justify-between gap-2 border-b border-themed px-5 py-4">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.awaitingTitle')"></h2>
                    <a href="{{ url('/app/requisicoes') }}" class="text-xs font-medium text-brand-600 dark:text-brand-400" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="data.pending.length === 0">
                    <x-ui.empty-state icon="check-circle" title="$t('dashboard.awaitingEmpty')" description="$t('dashboard.awaitingEmptyDesc')" />
                </template>
                <template x-if="data.pending.length > 0">
                    <ul class="divide-y divide-themed">
                        <template x-for="r in data.pending.slice(0, 6)" :key="r.id">
                            <li>
                                <a :href="'{{ url('/app/requisicoes') }}/' + r.id" class="flex items-center justify-between gap-4 px-5 py-3.5 hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-heading" x-text="r.code"></p>
                                        <p class="mt-0.5 truncate text-xs text-muted" x-text="r.justification"></p>
                                        <p class="mt-1 text-xs text-warning-600 dark:text-warning-500"
                                            x-text="$t('dashboard.awaitingRole', { role: $t('roles.' + $q.approvalState(r, $store.pr.members, $store.pr.items).nextRole) })"></p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <p class="text-sm font-semibold text-heading" x-text="$currency($q.approvalState(r, $store.pr.members, $store.pr.items).value)"></p>
                                        <p class="mt-1 text-xs text-muted" x-text="$t('dashboard.neededBy', { date: $date(r.neededBy) })"></p>
                                    </div>
                                </a>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>

            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="flex items-center justify-between gap-2 border-b border-themed px-5 py-4">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.lateTitle')"></h2>
                    <a href="{{ url('/app/pedidos') }}" class="text-xs font-medium text-brand-600 dark:text-brand-400" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="data.late.length === 0">
                    <x-ui.empty-state icon="truck" title="$t('dashboard.lateEmpty')" description="$t('dashboard.lateEmptyDesc')" />
                </template>
                <template x-if="data.late.length > 0">
                    <ul class="divide-y divide-themed">
                        <template x-for="o in data.late.slice(0, 6)" :key="o.id">
                            <li class="px-5 py-3.5">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-heading" x-text="o.code"></p>
                                        <p class="mt-0.5 truncate text-xs text-muted" x-text="$q.supplierById($store.pr.suppliers, o.supplierId)?.name ?? '—'"></p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-error-50 px-2.5 py-1 text-[11px] font-semibold text-error-600 dark:bg-error-500/15 dark:text-error-500"
                                        x-text="$t('dashboard.lateBy', { count: Math.abs($q.orderProgress(o, data.now).daysLeft) })"></span>
                                </div>
                                <div class="mt-2">
                                    <x-pr.order-progress-bar progress="$q.orderProgress(o, data.now)" :show-numbers="false" />
                                </div>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>
        </div>

        <div class="surface-card mt-6 overflow-hidden rounded-2xl border">
            <div class="flex items-center justify-between gap-2 border-b border-themed px-5 py-4">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.runningTitle')"></h2>
                <a href="{{ url('/app/cotacoes') }}" class="text-xs font-medium text-brand-600 dark:text-brand-400" x-text="$t('common.viewAll')"></a>
            </div>
            <template x-if="data.running.length === 0">
                <x-ui.empty-state icon="scale" title="$t('dashboard.runningEmpty')" description="$t('dashboard.runningEmptyDesc')" />
            </template>
            <template x-if="data.running.length > 0">
                <ul class="divide-y divide-themed">
                    <template x-for="q in data.running.slice(0, 5)" :key="q.id">
                        <li>
                            <a :href="'{{ url('/app/cotacoes') }}/' + q.id" class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 hover:bg-gray-50 dark:hover:bg-gray-800">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-heading" x-text="q.title"></p>
                                    <p class="mt-0.5 text-xs text-muted" x-text="q.code + ' · ' + $t('quotes.respondedOf', { responded: $q.respondedCount(q), invited: q.supplierIds.length })"></p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                    :class="$q.daysUntil(q.closesAt, data.now) <= 3 ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' : 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'"
                                    x-text="$t('opportunities.daysLeft', { count: Math.max(0, $q.daysUntil(q.closesAt, data.now)) })"></span>
                            </a>
                        </li>
                    </template>
                </ul>
            </template>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    get data() {
                        const now = new Date();
                        return {
                            open: $q.openRequests($store.pr.requests).length,
                            pending: $q.awaitingApproval($store.pr.requests),
                            running: $q.openQuotes($store.pr.quotes),
                            savings: $q.savingsInWindow($store.pr.quotes, 30, now),
                            cycle: $q.avgPurchaseDays($store.pr.orders, $store.pr.quotes, $store.pr.requests),
                            late: $q.lateOrders($store.pr.orders, now),
                            spend: $q.spendByCategory($store.pr.orders, $store.pr.items, $store.pr.categories),
                            budgets: $q.budgetStates($store.pr.costCenters, $store.pr.requests, $store.pr.orders, $store.pr.quotes, $store.pr.items),
                            now,
                        };
                    },
                    get overBudget() { return this.data.budgets.filter((b) => b.over); },
                    get overBudgetCodes() {
                        return this.overBudget
                            .map((b) => $q.costCenterById($store.pr.costCenters, b.costCenterId)?.code ?? '')
                            .filter(Boolean)
                            .join(', ');
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>

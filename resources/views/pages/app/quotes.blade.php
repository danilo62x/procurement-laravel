{{-- Porte de src/pages/app/QuotesPage.tsx. --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="quotesPage()">
        <x-app.page-header title="$t('quotes.title')" subtitle="$t('quotes.subtitle')">
            <x-slot:action>
                <a href="{{ url('/app/requisicoes') }}?status=aprovada"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="17" />
                    <span x-text="$t('quotes.newFromRequest')"></span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        <x-ui.filter-bar search="search" searchPlaceholder="$t('quotes.searchPlaceholder')">
            <x-ui.filter-select model="status" label="$t('common.status')">
                <option value="all" x-text="$t('common.all')"></option>
                <option value="aberta" x-text="$t('quoteStatus.aberta')"></option>
                <option value="encerrada" x-text="$t('quoteStatus.encerrada')"></option>
                <option value="cancelada" x-text="$t('quoteStatus.cancelada')"></option>
            </x-ui.filter-select>
            <x-ui.filter-select model="categoryId" label="$t('common.category')">
                <option value="all" x-text="$t('common.all')"></option>
                <template x-for="c in $store.pr.categories" :key="c.id">
                    <option :value="c.id" x-text="c.name"></option>
                </template>
            </x-ui.filter-select>
            <x-slot:action>
                <span class="text-sm text-muted" x-text="$t('quotes.showing', { count: rows.length })"></span>
            </x-slot:action>
        </x-ui.filter-bar>

        <template x-if="rows.length === 0">
            <x-ui.empty-state icon="scale" title="$t('quotes.emptyTitle')" description="filtered ? $t('quotes.emptyFiltered') : $t('quotes.emptyDesc')">
                <template x-if="filtered">
                    <button type="button" @click="search = ''; status = 'aberta'; categoryId = 'all'"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.clearFilters')"></button>
                </template>
            </x-ui.empty-state>
        </template>

        <template x-if="rows.length > 0">
            <div class="grid gap-5 lg:grid-cols-2">
                <template x-for="row in rows" :key="row.quote.id">
                    <article class="surface-card flex flex-col rounded-2xl border p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-pr.status-pill type="quote" value="row.quote.status" />
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        <x-ui.icon-dyn expr="$q.categoryById($store.pr.categories, row.quote.categoryId)?.icon" :names="['cpu', 'clipboard', 'shield-check', 'wrench', 'droplet', 'armchair', 'briefcase', 'box']" :size="11" />
                                        <span x-text="$q.categoryById($store.pr.categories, row.quote.categoryId)?.name ?? '—'"></span>
                                    </span>
                                    <template x-if="row.quote.publicCall">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-blue-light-50 px-2.5 py-1 text-[11px] font-medium text-blue-light-700 dark:bg-blue-light-500/15 dark:text-blue-light-500">
                                            <x-icon name="globe" :size="11" />
                                            <span x-text="$t('quotes.publicCall')"></span>
                                        </span>
                                    </template>
                                </div>
                                <h2 class="mt-3 text-base font-semibold text-heading" x-text="row.quote.title"></h2>
                                <p class="mt-0.5 text-xs text-muted" x-text="row.quote.code + ' · ' + $t('quotes.openedOn', { date: $date(row.quote.openedAt) })"></p>
                            </div>

                            <template x-if="row.quote.status === 'aberta'">
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                    :class="$q.daysUntil(row.quote.closesAt, now) <= 3 ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' : 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'"
                                    x-text="$q.daysUntil(row.quote.closesAt, now) < 0 ? $t('quotes.expired') : $t('opportunities.daysLeft', { count: Math.max(0, $q.daysUntil(row.quote.closesAt, now)) })"></span>
                            </template>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div>
                                <p class="text-xs text-muted" x-text="$t('quotes.invited')"></p>
                                <p class="mt-0.5 text-sm font-semibold text-heading" x-text="row.quote.supplierIds.length"></p>
                            </div>
                            <div>
                                <p class="text-xs text-muted" x-text="$t('quotes.responded2')"></p>
                                <p class="mt-0.5 text-sm font-semibold" :class="$q.respondedCount(row.quote) === 0 ? 'text-warning-600 dark:text-warning-500' : 'text-heading'" x-text="$q.respondedCount(row.quote)"></p>
                            </div>
                            <div>
                                <p class="text-xs text-muted" x-text="$t('quotes.itemsCount')"></p>
                                <p class="mt-0.5 text-sm font-semibold text-heading" x-text="row.quote.lines.length"></p>
                            </div>
                            <div>
                                <p class="text-xs text-muted" x-text="row.quote.winnerId !== null ? $t('quotes.savings') : $t('quotes.potential')"></p>
                                <p class="mt-0.5 text-sm font-semibold text-success-600 dark:text-success-500" x-text="$currency(row.map.savings)"></p>
                            </div>
                        </div>

                        <template x-if="$q.supplierById($store.pr.suppliers, row.quote.winnerId)">
                            <p class="mt-4 flex items-center gap-2 rounded-lg bg-brand-50 px-3 py-2 text-xs font-medium text-brand-700 dark:bg-brand-500/10 dark:text-brand-400">
                                <x-icon name="trophy" :size="14" />
                                <span x-text="$t('quotes.winnerIs', { name: $q.supplierById($store.pr.suppliers, row.quote.winnerId)?.name })"></span>
                                <template x-if="row.quote.winnerNote">
                                    <span class="text-muted" x-text="'· ' + $t('quotes.hasNote')"></span>
                                </template>
                            </p>
                        </template>

                        <a :href="'{{ url('/app/cotacoes') }}/' + row.quote.id"
                            class="mt-5 flex h-10 items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="table" :size="16" />
                            <span x-text="$t('quotes.openMap')"></span>
                        </a>
                    </article>
                </template>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function quotesPage() {
                return {
                    search: '',
                    status: 'aberta',
                    categoryId: 'all',
                    get now() { return new Date(); },
                    get rows() {
                        const term = this.search.trim().toLowerCase();
                        return $store.pr.quotes
                            .filter((q) => this.status === 'all' || q.status === this.status)
                            .filter((q) => this.categoryId === 'all' || q.categoryId === Number(this.categoryId))
                            .filter((q) => !term || q.title.toLowerCase().includes(term) || q.code.toLowerCase().includes(term))
                            .map((q) => ({ quote: q, map: $q.comparisonMap(q) }))
                            .sort((a, b) => new Date(b.quote.openedAt).getTime() - new Date(a.quote.openedAt).getTime());
                    },
                    get filtered() { return this.search !== '' || this.status !== 'aberta' || this.categoryId !== 'all'; },
                };
            }
        </script>
    @endpush
</x-layout.app>

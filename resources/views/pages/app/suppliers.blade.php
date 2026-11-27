{{-- Porte de src/pages/app/SuppliersPage.tsx. --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="suppliersPage()">
        <x-app.page-header title="$t('suppliers.title')" subtitle="$t('suppliers.subtitle')" />

        <x-ui.filter-bar search="search" searchPlaceholder="$t('suppliers.searchPlaceholder')">
            <x-ui.filter-select model="status" label="$t('common.status')">
                <option value="all" x-text="$t('common.all')"></option>
                <option value="homologado" x-text="$t('supplierStatus.homologado')"></option>
                <option value="pendente" x-text="$t('supplierStatus.pendente')"></option>
                <option value="suspenso" x-text="$t('supplierStatus.suspenso')"></option>
            </x-ui.filter-select>
            <x-ui.filter-select model="categoryId" label="$t('common.category')">
                <option value="all" x-text="$t('common.all')"></option>
                <template x-for="c in $store.pr.categories" :key="c.id">
                    <option :value="c.id" x-text="c.name"></option>
                </template>
            </x-ui.filter-select>
            <x-slot:action>
                <span class="text-sm text-muted" x-text="$t('suppliers.showing', { count: rows.length })"></span>
            </x-slot:action>
        </x-ui.filter-bar>

        <template x-if="rows.length === 0">
            <x-ui.empty-state icon="handshake" title="$t('suppliers.emptyTitle')" description="filtered ? $t('suppliers.emptyFiltered') : $t('suppliers.emptyDesc')">
                <template x-if="filtered">
                    <button type="button" @click="clearFilters()" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.clearFilters')"></button>
                </template>
            </x-ui.empty-state>
        </template>

        <template x-if="rows.length > 0">
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="s in rows" :key="s.id">
                    <x-pr.supplier-card supplier="s" open="openDetail" />
                </template>
            </div>
        </template>

        <x-ui.drawer open="detail !== undefined" close="openId = null" title="detail?.name" subtitle="detail ? ('CNPJ ' + detail.cnpj) : ''" width="max-w-lg">
            <template x-if="detail">
                <div class="space-y-6">
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="seed in detail.seeds" :key="seed">
                            <img :src="prImage(seed, 320, 220)" alt="" loading="lazy" class="h-20 w-full rounded-lg object-cover" />
                        </template>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <x-pr.status-pill type="supplier" value="detail.status" />
                        <x-pr.rating-stars value="$q.supplierRating(detail.id, $store.pr.orders, now)" count="$q.supplierRatedCount(detail.id, $store.pr.orders, now)" />
                    </div>

                    <template x-if="detail.status === 'suspenso'">
                        <p class="flex items-start gap-2 rounded-lg bg-error-50 px-4 py-3 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
                            <x-icon name="alert-triangle" :size="14" class="mt-px" />
                            <span x-text="$t('suppliers.suspendedNote')"></span>
                        </p>
                    </template>

                    <div>
                        <p class="text-sm font-semibold text-heading" x-text="$t('suppliers.contact')"></p>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div class="flex items-center gap-2"><x-icon name="user" :size="15" class="text-muted" /><dd class="text-body" x-text="detail.contact.name"></dd></div>
                            <div class="flex items-center gap-2"><x-icon name="mail" :size="15" class="text-muted" /><dd class="break-all text-body" x-text="detail.contact.email"></dd></div>
                            <div class="flex items-center gap-2"><x-icon name="phone" :size="15" class="text-muted" /><dd class="text-body" x-text="detail.contact.phone"></dd></div>
                            <div class="flex items-center gap-2"><x-icon name="map-pin" :size="15" class="text-muted" /><dd class="text-body" x-text="detail.contact.city + '/' + detail.contact.state"></dd></div>
                        </dl>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-heading" x-text="$t('suppliers.categoriesTitle')"></p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <template x-for="cid in detail.categories" :key="cid">
                                <template x-if="$q.categoryById($store.pr.categories, cid)">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        <x-ui.icon-dyn expr="$q.categoryById($store.pr.categories, cid).icon" :names="['cpu', 'clipboard', 'shield-check', 'wrench', 'droplet', 'armchair', 'briefcase', 'box']" :size="12" />
                                        <span x-text="$q.categoryById($store.pr.categories, cid).name"></span>
                                    </span>
                                </template>
                            </template>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-heading" x-text="$t('suppliers.docsTitle')"></p>
                        <template x-if="detail.docs.length === 0">
                            <p class="mt-3 rounded-lg border border-dashed border-themed px-4 py-4 text-center text-xs text-muted" x-text="$t('suppliers.noDocs')"></p>
                        </template>
                        <template x-if="detail.docs.length > 0">
                            <ul class="mt-3 space-y-2">
                                <template x-for="d in detail.docs" :key="d.key">
                                    <li class="flex items-center justify-between gap-3 rounded-lg border border-themed px-3 py-2.5">
                                        <span class="flex items-center gap-2 text-sm text-body">
                                            <x-ui.icon-dyn expr="$q.daysUntil(d.until, now) < 0 ? 'alert-triangle' : 'file-check'" :names="['alert-triangle', 'file-check']" :size="16" />
                                            <span x-text="$t('docs.' + d.key)"></span>
                                        </span>
                                        <span class="text-xs" :class="$q.daysUntil(d.until, now) < 0 ? 'font-semibold text-error-600 dark:text-error-500' : 'text-muted'"
                                            x-text="$q.daysUntil(d.until, now) < 0 ? $t('suppliers.docExpired', { count: Math.abs($q.daysUntil(d.until, now)) }) : $t('suppliers.docValid', { date: $date(d.until) })"></span>
                                    </li>
                                </template>
                            </ul>
                        </template>
                        <template x-if="$q.expiredDocs(detail, now).length > 0">
                            <p class="mt-3 text-xs text-error-600 dark:text-error-500" x-text="$t('suppliers.docsWarning')"></p>
                        </template>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-heading" x-text="$t('suppliers.ordersTitle', { count: detailOrders.length })"></p>
                        <p class="mt-1 text-xs text-muted" x-text="$t('suppliers.volumeLine', { value: $currency($q.supplierVolume(detail.id, $store.pr.orders)) })"></p>
                        <template x-if="detailOrders.length === 0">
                            <p class="mt-3 rounded-lg border border-dashed border-themed px-4 py-4 text-center text-xs text-muted" x-text="$t('suppliers.noOrders')"></p>
                        </template>
                        <template x-if="detailOrders.length > 0">
                            <ul class="mt-3 space-y-2">
                                <template x-for="o in detailOrders" :key="o.id">
                                    <li class="flex items-center justify-between gap-3 rounded-lg border border-themed px-3 py-2.5">
                                        <span class="min-w-0">
                                            <span class="block text-sm font-medium text-heading" x-text="o.code"></span>
                                            <span class="block text-xs text-muted" x-text="$date(o.issuedAt) + ' · ' + $currency($q.orderTotal(o))"></span>
                                        </span>
                                        <span class="shrink-0 text-right">
                                            <x-pr.status-pill type="order" value="$q.effectiveOrderStatus(o, now)" />
                                            <template x-if="o.rating !== null">
                                                <span class="mt-1 block"><x-pr.rating-stars value="o.rating" :size="11" /></span>
                                            </template>
                                        </span>
                                    </li>
                                </template>
                            </ul>
                        </template>
                        <p class="mt-3 text-xs text-muted" x-text="$t('suppliers.ratingExplain')"></p>
                    </div>
                </div>
            </template>

            <x-slot:footer>
                <template x-if="detail">
                    <div class="flex flex-wrap gap-2">
                        <template x-if="detail.status !== 'homologado'">
                            <button type="button" @click="approve()"
                                class="flex h-10 flex-1 items-center justify-center gap-2 rounded-lg bg-success-500 text-sm font-medium text-white transition hover:bg-success-600">
                                <x-icon name="shield-check" :size="16" />
                                <span x-text="$t('suppliers.approve')"></span>
                            </button>
                        </template>
                        <template x-if="detail.status !== 'suspenso'">
                            <button type="button" @click="suspend()"
                                class="flex h-10 flex-1 items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                                <x-icon name="alert-triangle" :size="16" />
                                <span x-text="$t('suppliers.suspend')"></span>
                            </button>
                        </template>
                        <template x-if="detail.status === 'suspenso'">
                            <button type="button" @click="reinstate()"
                                class="flex h-10 flex-1 items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="refresh-cw" :size="16" />
                                <span x-text="$t('suppliers.reinstate')"></span>
                            </button>
                        </template>
                    </div>
                </template>
            </x-slot:footer>
        </x-ui.drawer>
    </div>

    @push('scripts')
        <script>
            function suppliersPage() {
                return {
                    search: '',
                    status: 'all',
                    categoryId: 'all',
                    openId: null,
                    get now() { return new Date(); },
                    get rows() {
                        const term = this.search.trim().toLowerCase();
                        return $store.pr.suppliers
                            .filter((s) => this.status === 'all' || s.status === this.status)
                            .filter((s) => this.categoryId === 'all' || s.categories.includes(Number(this.categoryId)))
                            .filter((s) => !term || s.name.toLowerCase().includes(term) || s.cnpj.includes(term))
                            .sort((a, b) => a.name.localeCompare(b.name));
                    },
                    get filtered() { return this.search !== '' || this.status !== 'all' || this.categoryId !== 'all'; },
                    get detail() { return this.openId !== null ? $store.pr.suppliers.find((s) => s.id === this.openId) : undefined; },
                    get detailOrders() { return this.detail ? $store.pr.orders.filter((o) => o.supplierId === this.detail.id) : []; },
                    clearFilters() { this.search = ''; this.status = 'all'; this.categoryId = 'all'; },
                    openDetail(id) { this.openId = id; },
                    approve() { $store.pr.setSupplierStatus(this.detail.id, 'homologado'); $store.ui.notifySuccess($t('suppliers.approved', { name: this.detail.name })); },
                    suspend() { const name = this.detail.name; $store.pr.setSupplierStatus(this.detail.id, 'suspenso'); $store.ui.notifyWarning($t('suppliers.suspended', { name })); },
                    reinstate() { $store.pr.setSupplierStatus(this.detail.id, 'pendente'); $store.ui.notifySuccess($t('suppliers.reinstated', { name: this.detail.name })); },
                };
            }
        </script>
    @endpush
</x-layout.app>

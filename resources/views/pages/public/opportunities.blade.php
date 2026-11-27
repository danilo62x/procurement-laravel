{{-- Porte de src/pages/public/OpportunitiesPage.tsx. --}}
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="opportunitiesPage()">
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-600 to-brand-700">
            <div class="absolute inset-0 opacity-25">
                <div class="absolute -top-20 -right-16 h-80 w-80 rounded-full bg-white/25 blur-3xl"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <h1 class="text-title-sm font-bold text-white sm:text-title-md" x-text="$t('opportunities.title')"></h1>
                <p class="mt-3 max-w-2xl text-base text-white/85" x-text="$t('opportunities.subtitle')"></p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-ui.filter-bar search="search" searchPlaceholder="$t('opportunities.searchPlaceholder')">
                <x-ui.filter-select model="categoryId" label="$t('common.category')">
                    <option value="0" x-text="$t('common.all')"></option>
                    <template x-for="c in $store.pr.categories" :key="c.id">
                        <option :value="c.id" x-text="c.name"></option>
                    </template>
                </x-ui.filter-select>
                <x-slot:action>
                    <span class="text-sm text-muted" x-text="$t('opportunities.showing', { count: list.length })"></span>
                </x-slot:action>
            </x-ui.filter-bar>

            <template x-if="list.length === 0">
                <x-ui.empty-state icon="scale" title="$t('opportunities.emptyTitle')"
                    description="cleared ? $t('opportunities.emptyDesc') : $t('opportunities.emptyFiltered')">
                    <template x-if="!cleared">
                        <button type="button" @click="search = ''; categoryId = 0"
                            class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                            x-text="$t('common.clearFilters')"></button>
                    </template>
                </x-ui.empty-state>
            </template>

            <template x-if="list.length > 0">
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    <template x-for="q in list" :key="q.id">
                        <article class="surface-card flex flex-col rounded-2xl border p-5 transition hover:shadow-theme-md">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                    <x-ui.icon-dyn expr="$q.categoryById($store.pr.categories, q.categoryId)?.icon" :names="['cpu', 'clipboard', 'shield-check', 'wrench', 'droplet', 'armchair', 'briefcase', 'box']" :size="12" />
                                    <span x-text="$q.categoryById($store.pr.categories, q.categoryId)?.name ?? '—'"></span>
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                    :class="$q.daysUntil(q.closesAt, now) <= 3 ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' : 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'">
                                    <x-icon name="clock" :size="11" />
                                    <span x-text="$t('opportunities.daysLeft', { count: Math.max(0, $q.daysUntil(q.closesAt, now)) })"></span>
                                </span>
                            </div>

                            <h2 class="mt-4 text-base font-semibold text-heading" x-text="q.title"></h2>
                            <p class="mt-1 text-xs text-muted" x-text="q.code"></p>

                            <ul class="mt-4 space-y-1.5 text-xs text-muted">
                                <template x-for="l in q.lines.slice(0, 3)" :key="l.itemId">
                                    <li class="flex items-start gap-2">
                                        <x-icon name="package" :size="13" class="mt-0.5 shrink-0" />
                                        <span class="min-w-0"
                                            x-text="($q.itemById($store.pr.items, l.itemId)?.name ?? '—') + ' — ' + $number(l.qty) + ' ' + ($q.itemById($store.pr.items, l.itemId) ? $t('units.' + $q.itemById($store.pr.items, l.itemId).unit, { count: l.qty }) : '')"></span>
                                    </li>
                                </template>
                                <template x-if="q.lines.length > 3">
                                    <li class="pl-5 text-brand-600 dark:text-brand-400" x-text="$t('opportunities.moreItems', { count: q.lines.length - 3 })"></li>
                                </template>
                            </ul>

                            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-themed pt-4 text-xs text-muted">
                                <span x-text="$t('opportunities.closesOn', { date: $date(q.closesAt) })"></span>
                                <span x-text="$t('opportunities.responded', { count: $q.respondedCount(q) })"></span>
                            </div>

                            <a :href="'{{ url('/oportunidade') }}/' + q.slug"
                                class="mt-4 flex h-10 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                                <span x-text="$t('opportunities.open')"></span>
                                <x-icon name="arrow-right" :size="16" />
                            </a>
                        </article>
                    </template>
                </div>
            </template>
        </section>
    </div>

    @push('scripts')
        <script>
            function opportunitiesPage() {
                return {
                    search: '',
                    categoryId: 0,
                    get now() { return new Date(); },
                    get list() {
                        const term = this.search.trim().toLowerCase();
                        return $q.publicOpportunities($store.pr.quotes, this.now)
                            .filter((q) => this.categoryId === 0 || q.categoryId === Number(this.categoryId))
                            .filter((q) => !term || q.title.toLowerCase().includes(term) || q.code.toLowerCase().includes(term));
                    },
                    get cleared() { return this.search === '' && this.categoryId === 0; },
                };
            }
        </script>
    @endpush
</x-layout.public>

{{-- Porte de src/pages/public/OpportunityDetailPage.tsx. --}}
@php
    $company = \App\Support\PrData::COMPANY;
    $conditions = ['freight', 'invoice', 'warranty', 'sample'];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="opportunityDetailPage('{{ $slug }}')" x-init="init()">
        <template x-if="!quote || !quote.publicCall">
            <div class="mx-auto max-w-3xl px-4 py-24 sm:px-6 lg:px-8">
                <x-ui.empty-state icon="scale" title="$t('opportunities.notFound')" description="$t('opportunities.notFoundDesc')">
                    <a href="{{ url('/oportunidades') }}"
                        class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('opportunities.backToList')"></a>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="quote && quote.publicCall">
            <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
                <x-ui.breadcrumb :items="[
                    ['label' => 'Início', 'expr' => '$t(\'nav.home\')', 'href' => url('/')],
                    ['label' => 'Oportunidades', 'expr' => '$t(\'nav.opportunities\')', 'href' => url('/oportunidades')],
                    ['expr' => 'quote?.code'],
                ]" />

                <header class="mt-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <x-ui.icon-dyn expr="cat?.icon" :names="['cpu', 'clipboard', 'shield-check', 'wrench', 'droplet', 'armchair', 'briefcase', 'box']" :size="12" />
                            <span x-text="cat?.name ?? '—'"></span>
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold"
                            :class="closed ? 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' : (left <= 3 ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' : 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400')">
                            <x-icon name="clock" :size="11" />
                            <span x-text="closed ? $t('opportunities.closed') : $t('opportunities.daysLeft', { count: Math.max(0, left) })"></span>
                        </span>
                    </div>
                    <h1 class="mt-3 text-title-sm font-bold text-heading" x-text="quote.title"></h1>
                    <p class="mt-2 text-sm text-muted"
                        x-text="quote.code + ' · ' + $t('opportunities.openedOn', { date: $date(quote.openedAt) }) + ' · ' + $t('opportunities.closesOn', { date: $date(quote.closesAt) })"></p>
                </header>

                <div class="mt-8 grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="surface-card overflow-hidden rounded-2xl border">
                            <h2 class="border-b border-themed px-5 py-4 text-sm font-semibold text-heading"
                                x-text="$t('opportunities.itemsTitle', { count: quote.lines.length })"></h2>
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-max text-sm">
                                    <thead>
                                        <tr class="border-b border-themed text-xs tracking-wide text-muted uppercase">
                                            <th class="px-5 py-2.5 text-left" x-text="$t('opportunities.item')"></th>
                                            <th class="px-5 py-2.5 text-left" x-text="$t('opportunities.sku')"></th>
                                            <th class="px-5 py-2.5 text-right" x-text="$t('opportunities.qty')"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="l in quote.lines" :key="l.itemId">
                                            <tr class="border-b border-themed last:border-0">
                                                <td class="px-5 py-3 font-medium text-heading" x-text="$q.itemById($store.pr.items, l.itemId)?.name ?? '—'"></td>
                                                <td class="px-5 py-3 text-muted" x-text="$q.itemById($store.pr.items, l.itemId)?.sku ?? '—'"></td>
                                                <td class="px-5 py-3 text-right text-body">
                                                    <span x-text="$number(l.qty)"></span>
                                                    <span class="text-xs text-muted" x-text="$q.itemById($store.pr.items, l.itemId) ? $t('units.' + $q.itemById($store.pr.items, l.itemId).unit, { count: l.qty }) : ''"></span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="surface-card mt-6 rounded-2xl border p-5">
                            <h2 class="text-sm font-semibold text-heading" x-text="$t('opportunities.conditionsTitle')"></h2>
                            <ul class="mt-4 space-y-3">
                                @foreach ($conditions as $c)
                                    <li class="flex gap-3">
                                        <x-icon name="check-circle" :size="16" class="mt-0.5 shrink-0 text-success-500" />
                                        <div>
                                            <p class="text-sm font-medium text-heading" x-text="$t('opportunities.conditions.{{ $c }}.title')"></p>
                                            <p class="text-xs text-muted" x-text="$t('opportunities.conditions.{{ $c }}.desc')"></p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="surface-card mt-6 rounded-2xl border p-5">
                            <h2 class="text-sm font-semibold text-heading" x-text="$t('bid.formTitle')"></h2>
                            <p class="mt-1 mb-5 text-xs text-muted" x-text="$t('bid.formSubtitle')"></p>

                            <template x-if="closed">
                                <p class="rounded-lg bg-gray-100 px-4 py-3 text-sm text-muted dark:bg-gray-800" x-text="$t('bid.closed')"></p>
                            </template>
                            <template x-if="!closed">
                                <x-pr.bid-form quote="quote" suppliers="eligible" submit="submitBid" />
                            </template>
                        </div>
                    </div>

                    <aside class="space-y-6">
                        <div class="surface-card rounded-2xl border p-5">
                            <h2 class="text-sm font-semibold text-heading" x-text="$t('opportunities.summary')"></h2>
                            <dl class="mt-4 space-y-3 text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-muted" x-text="$t('opportunities.responded', { count: $q.respondedCount(quote) })"></dt>
                                    <dd class="font-semibold text-heading" x-text="$q.respondedCount(quote)"></dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-muted" x-text="$t('opportunities.itemsCount')"></dt>
                                    <dd class="font-semibold text-heading" x-text="quote.lines.length"></dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-muted" x-text="$t('opportunities.deadline')"></dt>
                                    <dd class="font-semibold text-heading" x-text="$date(quote.closesAt)"></dd>
                                </div>
                            </dl>
                        </div>

                        <div class="surface-card rounded-2xl border p-5">
                            <h2 class="text-sm font-semibold text-heading" x-text="$t('opportunities.buyerTitle')"></h2>
                            <p class="mt-3 text-sm font-medium text-heading">{{ $company['legalName'] }}</p>
                            <p class="mt-1 text-xs text-muted">CNPJ {{ $company['cnpj'] }}</p>
                            <p class="mt-3 text-xs text-muted">{{ $company['address'] }}</p>
                            <p class="mt-3 text-xs text-muted">{{ $company['email'] }}</p>
                            <p class="text-xs text-muted">{{ $company['phone'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-themed bg-brand-50 p-5 dark:bg-brand-500/10">
                            <x-icon name="shield-check" :size="20" class="text-brand-500" />
                            <p class="mt-3 text-sm font-semibold text-heading" x-text="$t('opportunities.integrityTitle')"></p>
                            <p class="mt-1 text-xs text-muted" x-text="$t('opportunities.integrityDesc')"></p>
                            <a href="{{ url('/politica') }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">
                                <span x-text="$t('nav.policy')"></span>
                                <x-icon name="arrow-right" :size="13" />
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function opportunityDetailPage(slug) {
                return {
                    slug,
                    get quote() { return $q.quoteBySlug($store.pr.quotes, this.slug); },
                    get now() { return new Date(); },
                    get cat() { return this.quote ? $q.categoryById($store.pr.categories, this.quote.categoryId) : null; },
                    get left() { return this.quote ? $q.daysUntil(this.quote.closesAt, this.now) : 0; },
                    get closed() { return !this.quote || this.quote.status !== 'aberta' || this.left < 0; },
                    get eligible() {
                        if (!this.quote) return [];
                        return $store.pr.suppliers.filter((s) => s.categories.includes(this.quote.categoryId) && s.status !== 'suspenso');
                    },
                    init() {
                        document.title = (this.quote ? this.quote.title : $t('opportunities.notFound')) + ' · Suprir — Compras & Suprimentos';
                    },
                    submitBid(data) {
                        const res = $store.pr.submitBid(this.quote.id, data);
                        if (res.ok) { $store.ui.notifySuccess($t('bid.success')); return; }
                        if (res.reason === 'suspenso') { $store.ui.notifyError($t('invite.block.suspenso', { name: res.supplier })); return; }
                        $store.ui.notifyError($t('bid.error'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>

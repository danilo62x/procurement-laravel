@props([
    'supplier' => 's',
    'categories' => '$store.pr.categories',
    'now' => 'new Date()',
    'open' => null,
])
{{-- Cartão de fornecedor — porte de components/pr/SupplierCard.tsx.
     $open (quando presente) é o nome do método do escopo pai chamado sem
     argumentos ao clicar em "ver ficha". --}}
<article x-data="{
        get s() { return {{ $supplier }} },
        get categories() { return {{ $categories }} },
        get now() { return {{ $now }} },
        get rating() { return $q.supplierRating(this.s.id, $store.pr.orders, this.now) },
        get ratedCount() { return $q.supplierRatedCount(this.s.id, $store.pr.orders, this.now) },
        get volume() { return $q.supplierVolume(this.s.id, $store.pr.orders) },
        get expired() { return $q.expiredDocs(this.s, this.now) },
    }"
    class="surface-card flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md">
    <div class="relative h-28 w-full">
        <img :src="prImage(s.seeds[0], 640, 240)" alt="" loading="lazy" class="h-full w-full object-cover" />
        <span class="absolute top-3 right-3">
            <x-pr.status-pill type="supplier" value="s.status" />
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-base font-semibold text-heading" x-text="s.name"></h3>
        <p class="mt-0.5 text-xs text-muted" x-text="'CNPJ ' + s.cnpj + ' · ' + s.contact.city + '/' + s.contact.state"></p>

        <div class="mt-3 flex flex-wrap gap-1.5">
            <template x-for="cid in s.categories" :key="cid">
                <template x-if="$q.categoryById(categories, cid)">
                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        <x-ui.icon-dyn expr="$q.categoryById(categories, cid).icon" :names="['cpu', 'clipboard', 'shield-check', 'wrench', 'droplet', 'armchair', 'briefcase', 'box']" :size="11" />
                        <span x-text="$q.categoryById(categories, cid).name"></span>
                    </span>
                </template>
            </template>
        </div>

        <div class="mt-4 space-y-2 text-xs text-muted">
            <p class="flex items-center justify-between gap-2">
                <span x-text="$t('suppliers.rating')"></span>
                <x-pr.rating-stars value="rating" count="ratedCount" :size="14" />
            </p>
            <p class="flex items-center justify-between gap-2">
                <span x-text="$t('suppliers.volume')"></span>
                <span class="font-semibold text-heading" x-text="$currency(volume)"></span>
            </p>
            <p class="flex items-center justify-between gap-2">
                <span x-text="$t('suppliers.since')"></span>
                <span class="text-body" x-text="$date(s.since)"></span>
            </p>
        </div>

        <template x-if="expired.length > 0">
            <p class="mt-3 flex items-start gap-1.5 rounded-lg bg-error-50 px-3 py-2 text-[11px] font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
                <x-icon name="alert-triangle" :size="13" class="mt-px" />
                <span x-text="$t('suppliers.expiredDocs', { count: expired.length, list: expired.map((k) => $t('docs.' + k)).join(', ') })"></span>
            </p>
        </template>

        @if ($open)
            <button type="button" @click="{{ $open }}(s.id)"
                class="mt-4 flex h-10 w-full items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="eye" :size="16" />
                <span x-text="$t('suppliers.open')"></span>
            </button>
        @endif
    </div>
</article>

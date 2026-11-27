@props([
    'quote' => 'quote',
    'suppliers' => '$store.pr.suppliers',
    'orders' => '$store.pr.orders',
    'disabled' => 'false',
    'invite' => 'inviteSupplier',
    'remove' => 'removeSupplier',
])
{{-- Convite de fornecedores para a rodada — porte de components/pr/InvitePanel.tsx.
     Fornecedor suspenso aparece na lista com o botão travado e o motivo
     escrito, em vez de sumir sem explicação. $invite e $remove são os nomes
     dos métodos do escopo pai que recebem o `supplierId`. --}}
<div x-data="{
        search: '',
        get quote() { return {{ $quote }} },
        get suppliers() { return {{ $suppliers }} },
        get orders() { return {{ $orders }} },
        get disabled() { return {{ $disabled }} },
        get now() { return new Date() },
        get invited() {
            return this.quote.supplierIds.map((id) => this.suppliers.find((s) => s.id === id)).filter(Boolean);
        },
        get candidates() {
            const term = this.search.trim().toLowerCase();
            return this.suppliers
                .filter((s) => !this.quote.supplierIds.includes(s.id))
                .filter((s) => s.categories.includes(this.quote.categoryId) || s.status === 'suspenso')
                .filter((s) => !term || s.name.toLowerCase().includes(term) || s.cnpj.includes(term))
                .sort((a, b) => {
                    if (a.status === 'suspenso' && b.status !== 'suspenso') return 1;
                    if (b.status === 'suspenso' && a.status !== 'suspenso') return -1;
                    return a.name.localeCompare(b.name);
                });
        },
        responded(sid) { return this.quote.bids.some((b) => b.supplierId === sid); },
    }"
    class="space-y-6">
    <div>
        <p class="mb-3 text-sm font-semibold text-heading" x-text="$t('invite.invitedTitle', { count: invited.length })"></p>
        <template x-if="invited.length === 0">
            <p class="rounded-lg border border-dashed border-themed px-4 py-5 text-center text-xs text-muted" x-text="$t('invite.invitedEmpty')"></p>
        </template>
        <template x-if="invited.length > 0">
            <ul class="space-y-2">
                <template x-for="s in invited" :key="s.id">
                    <li class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-themed px-3 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-heading" x-text="s.name"></p>
                            <p class="mt-0.5 flex flex-wrap items-center gap-2 text-xs text-muted">
                                <x-pr.status-pill type="supplier" value="s.status" />
                                <span :class="responded(s.id) ? 'text-success-600 dark:text-success-500' : 'text-warning-600 dark:text-warning-500'"
                                    x-text="responded(s.id) ? $t('invite.responded') : $t('invite.waiting')"></span>
                            </p>
                        </div>
                        <template x-if="!disabled">
                            <button type="button" @click="{{ $remove }}(s.id)"
                                class="flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                                <x-icon name="x" :size="13" />
                                <span x-text="$t('invite.remove')"></span>
                            </button>
                        </template>
                    </li>
                </template>
            </ul>
        </template>
    </div>

    <template x-if="!disabled">
        <div>
            <p class="mb-3 text-sm font-semibold text-heading" x-text="$t('invite.addTitle')"></p>
            <div class="relative mb-3">
                <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="16" />
                </span>
                <input x-model="search" :placeholder="$t('invite.searchPlaceholder')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
            </div>

            <template x-if="candidates.length === 0">
                <x-ui.empty-state icon="handshake" title="$t('invite.emptyTitle')" description="$t('invite.emptyDesc')" />
            </template>
            <template x-if="candidates.length > 0">
                <ul class="max-h-80 space-y-2 overflow-y-auto pr-1">
                    <template x-for="s in candidates" :key="s.id">
                        <li class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-themed px-3 py-2.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-heading" x-text="s.name"></p>
                                <p class="mt-0.5 flex flex-wrap items-center gap-2">
                                    <x-pr.status-pill type="supplier" value="s.status" />
                                    <x-pr.rating-stars value="$q.supplierRating(s.id, orders, now)" count="$q.supplierRatedCount(s.id, orders, now)" :size="13" />
                                </p>
                                <template x-if="$q.inviteBlock(s, quote)">
                                    <p class="mt-1 text-xs font-medium text-error-600 dark:text-error-500"
                                        x-text="$t('invite.block.' + $q.inviteBlock(s, quote), { name: s.name })"></p>
                                </template>
                            </div>
                            <button type="button" :disabled="Boolean($q.inviteBlock(s, quote))" @click="{{ $invite }}(s.id)"
                                class="flex h-8 items-center gap-1.5 rounded-lg bg-brand-500 px-3 text-xs font-medium text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-40">
                                <x-icon name="plus" :size="13" />
                                <span x-text="$t('invite.add')"></span>
                            </button>
                        </li>
                    </template>
                </ul>
            </template>
        </div>
    </template>
</div>

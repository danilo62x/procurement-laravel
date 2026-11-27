{{-- Porte de src/pages/app/SettingsPage.tsx. --}}
@php
    $control = 'focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body placeholder:text-muted';
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-app.page-header title="$t('settings.title')" subtitle="$t('settings.subtitle')" />

        <div class="surface-card rounded-2xl border p-5">
            <x-ui.tabs :tabs="[
                ['label' => '$t(\'settings.tabProfile\')', 'icon' => 'user'],
                ['label' => '$t(\'settings.tabCompany\')', 'icon' => 'building'],
                ['label' => '$t(\'settings.tabLimits\')', 'icon' => 'shield-check'],
                ['label' => '$t(\'settings.tabCenters\')', 'icon' => 'chart'],
                ['label' => '$t(\'settings.tabAppearance\')', 'icon' => 'sliders'],
            ]" model="tab" />

            {{-- Perfil --}}
            <form class="mt-6 max-w-xl space-y-4" x-show="tab === 0" @submit.prevent="saveProfile()">
                <div class="flex items-center gap-4">
                    <x-ui.avatar name="$store.auth.user?.name" size="lg" />
                    <div>
                        <p class="text-sm font-medium text-heading" x-text="$store.auth.user?.name || '—'"></p>
                        <p class="text-xs text-muted" x-text="$store.auth.user?.organization || $store.pr.company.name"></p>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="p-name" class="block text-sm font-medium text-heading" x-text="$t('settings.name')"></label>
                    <input id="p-name" x-model="profile.name" class="{{ $control }}" />
                </div>
                <div class="space-y-1.5">
                    <label for="p-email" class="block text-sm font-medium text-heading" x-text="$t('settings.email')"></label>
                    <input id="p-email" type="email" x-model="profile.email" class="{{ $control }}" />
                </div>
                <div class="space-y-1.5">
                    <label for="p-role" class="block text-sm font-medium text-heading" x-text="$t('settings.role')"></label>
                    <input id="p-role" x-model="profile.role" class="{{ $control }}" />
                </div>
                <button type="submit" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="check" :size="16" />
                    <span x-text="$t('common.save')"></span>
                </button>
            </form>

            {{-- Empresa --}}
            <div class="mt-6 max-w-xl space-y-4" x-show="tab === 1">
                <div class="space-y-1.5">
                    <label for="c-name" class="block text-sm font-medium text-heading" x-text="$t('settings.legalName')"></label>
                    <input id="c-name" :value="$store.pr.company.legalName" @input="$store.pr.updateCompany({ legalName: $event.target.value })" class="{{ $control }}" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="c-cnpj" class="block text-sm font-medium text-heading" x-text="$t('settings.cnpj')"></label>
                        <input id="c-cnpj" :value="$store.pr.company.cnpj" @input="$store.pr.updateCompany({ cnpj: $event.target.value })" class="{{ $control }}" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="c-phone" class="block text-sm font-medium text-heading" x-text="$t('settings.phone')"></label>
                        <input id="c-phone" :value="$store.pr.company.phone" @input="$store.pr.updateCompany({ phone: $event.target.value })" class="{{ $control }}" />
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="c-address" class="block text-sm font-medium text-heading" x-text="$t('settings.address')"></label>
                    <input id="c-address" :value="$store.pr.company.address" @input="$store.pr.updateCompany({ address: $event.target.value })" class="{{ $control }}" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="c-days" class="block text-sm font-medium text-heading" x-text="$t('settings.quoteDays')"></label>
                        <input id="c-days" type="number" min="1" max="60" :value="$store.pr.company.quoteDays"
                            @input="$store.pr.updateCompany({ quoteDays: Math.max(1, Number($event.target.value) || 1) })" class="{{ $control }}" />
                        <p class="text-xs text-muted" x-text="$t('settings.quoteDaysHint')"></p>
                    </div>
                    <div class="space-y-1.5">
                        <label for="c-min" class="block text-sm font-medium text-heading" x-text="$t('settings.minBids')"></label>
                        <input id="c-min" type="number" min="1" max="10" :value="$store.pr.company.minBids"
                            @input="$store.pr.updateCompany({ minBids: Math.max(1, Number($event.target.value) || 1) })" class="{{ $control }}" />
                        <p class="text-xs text-muted" x-text="$t('settings.minBidsHint')"></p>
                    </div>
                </div>
            </div>

            {{-- Alçadas --}}
            <div class="mt-6 space-y-5" x-show="tab === 2">
                <p class="text-sm text-muted" x-text="$t('settings.limitsHint')"></p>

                <div class="rounded-xl border border-themed p-4">
                    <label for="acting" class="block text-sm font-medium text-heading" x-text="$t('settings.actingMember')"></label>
                    <select id="acting" :value="$store.pr.actingMemberId" @change="$store.pr.setActingMember(Number($event.target.value))"
                        class="focus-ring mt-2 w-full max-w-md rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                        <template x-for="m in $store.pr.members" :key="m.id">
                            <option :value="m.id" x-text="m.name + ' — ' + $t('roles.' + m.role)"></option>
                        </template>
                    </select>
                    <p class="mt-2 text-xs text-muted" x-text="$t('settings.actingHint')"></p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-max text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs tracking-wide text-muted uppercase">
                                <th class="px-3 py-2.5 text-left" x-text="$t('settings.member')"></th>
                                <th class="px-3 py-2.5 text-left" x-text="$t('settings.roleColumn')"></th>
                                <th class="px-3 py-2.5 text-right" x-text="$t('settings.limit')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="m in $store.pr.members" :key="m.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="px-3 py-2.5">
                                        <span class="flex items-center gap-2">
                                            <x-ui.avatar src="m.avatar" name="m.name" size="xs" />
                                            <span class="min-w-0">
                                                <span class="block font-medium text-heading" x-text="m.name"></span>
                                                <span class="block text-xs text-muted" x-text="m.email"></span>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 text-body" x-text="$t('roles.' + m.role)"></td>
                                    <td class="px-3 py-2.5 text-right">
                                        <template x-if="m.role === 'solicitante'">
                                            <span class="text-xs text-muted" x-text="$t('settings.noLimit')"></span>
                                        </template>
                                        <template x-if="m.role !== 'solicitante'">
                                            <input type="number" min="0" step="1000" :value="m.limit"
                                                @input="$store.pr.setMemberLimit(m.id, Number($event.target.value) || 0)"
                                                class="focus-ring w-36 rounded-lg border border-themed bg-transparent px-2 py-1.5 text-right text-sm text-body" />
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Centros de custo --}}
            <div class="mt-6 space-y-5" x-show="tab === 3">
                <p class="text-sm text-muted" x-text="$t('settings.centersHint')"></p>
                <template x-for="b in budgets" :key="b.costCenterId">
                    <template x-if="$q.costCenterById($store.pr.costCenters, b.costCenterId)">
                        <div class="rounded-xl border border-themed p-4">
                            <x-pr.budget-bar costCenter="$q.costCenterById($store.pr.costCenters, b.costCenterId)" state="b" :compact="true" />
                            <div class="mt-4 flex flex-wrap items-end gap-3">
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-medium text-heading" x-text="$t('settings.budget')"></label>
                                    <input type="number" min="0" step="10000" :value="$q.costCenterById($store.pr.costCenters, b.costCenterId).budget"
                                        @input="$store.pr.updateCostCenter(b.costCenterId, { budget: Number($event.target.value) || 0 })"
                                        class="focus-ring w-44 rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body" />
                                </div>
                                <p class="text-xs text-muted" x-text="$t('settings.committedNow', { value: $currency(b.committed) })"></p>
                            </div>
                        </div>
                    </template>
                </template>
            </div>

            {{-- Aparência --}}
            <div class="mt-6 max-w-xl space-y-6" x-show="tab === 4">
                <div class="flex items-center justify-between gap-4 rounded-xl border border-themed p-4">
                    <div>
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.darkMode')"></p>
                        <p class="text-xs text-muted" x-text="$t('settings.darkModeHint')"></p>
                    </div>
                    <x-ui.switch-toggle checked="$store.ui.darkMode" change="$store.ui.setDarkMode(!$store.ui.darkMode)" />
                </div>

                <div class="rounded-xl border border-themed p-4">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.language')"></p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <template x-for="lang in $store.ui.languages" :key="lang.code">
                            <button type="button" @click="$store.ui.setLang(lang.code)"
                                class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm transition"
                                :class="$store.ui.lang === lang.code ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                                <span aria-hidden="true" x-text="lang.flag"></span>
                                <span x-text="lang.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="rounded-xl border border-themed p-4">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.privacy')"></p>
                    <p class="mt-1 text-xs text-muted" x-text="$t('settings.privacyHint')"></p>
                    <button type="button" @click="$store.ui.openCookieBanner()"
                        class="mt-3 flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="cookie" :size="16" />
                        <span x-text="$t('settings.reviewCookies')"></span>
                    </button>
                </div>

                <div class="rounded-xl border border-error-200 p-4 dark:border-error-500/30">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.resetTitle')"></p>
                    <p class="mt-1 text-xs text-muted" x-text="$t('settings.resetHint')"></p>
                    <button type="button" @click="$store.pr.reset(); $store.ui.notifySuccess($t('settings.resetDone'))"
                        class="mt-3 flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                        <x-icon name="refresh-cw" :size="16" />
                        <span x-text="$t('settings.reset')"></span>
                    </button>
                </div>
            </div>
        </div>

        <x-ui.cookie-banner />
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    profile: {
                        name: $store.auth.user?.name ?? '',
                        email: $store.auth.user?.email ?? '',
                        role: $store.auth.user?.role ?? '',
                    },
                    get budgets() {
                        return $q.budgetStates($store.pr.costCenters, $store.pr.requests, $store.pr.orders, $store.pr.quotes, $store.pr.items);
                    },
                    saveProfile() {
                        $store.auth.updateProfile({ ...this.profile });
                        $store.ui.notifySuccess($t('settings.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>

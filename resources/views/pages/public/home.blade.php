{{-- Porte de src/pages/public/HomePage.tsx. --}}
@php
    $categories = \App\Support\PrData::categories();
    $stepIcons = ['cadastro' => 'file-text', 'homologacao' => 'shield-check', 'convite' => 'mail', 'proposta' => 'send'];
    $topicIcons = ['isonomia' => 'scale', 'sigilo' => 'lock', 'conflito' => 'users', 'canal' => 'phone'];
    $howSteps = \App\Support\PrData::HOW_STEPS;
    $integrityTopics = \App\Support\PrData::INTEGRITY_TOPICS;
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="{
            get now() { return new Date() },
            get open() { return $q.publicOpportunities($store.pr.quotes, this.now) },
            get homologated() { return $store.pr.suppliers.filter((s) => s.status === 'homologado').length },
            get savings() { return $q.savingsInWindow($store.pr.quotes, 180, this.now) },
            get cycle() { return $q.avgPurchaseDays($store.pr.orders, $store.pr.quotes, $store.pr.requests) },
            get itemCount() { return $store.pr.items.length },
            countIn(catId) { return $store.pr.suppliers.filter((s) => s.categories.includes(catId) && s.status === 'homologado').length; },
        }">
        {{-- Hero --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-brand-700">
            <div class="absolute inset-0 opacity-30">
                <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-white/20 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-brand-900/40 blur-3xl"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 md:py-28 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="min-w-0">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white">
                            <x-icon name="handshake" :size="14" />
                            <span x-text="$t('home.hero.badge')"></span>
                        </span>
                        <h1 class="mt-5 text-3xl leading-tight font-bold text-white sm:text-title-md lg:text-title-lg" x-text="$t('home.hero.title')"></h1>
                        <p class="mt-5 max-w-xl text-base text-white/85 sm:text-lg" x-text="$t('home.hero.subtitle')"></p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ url('/cadastro-fornecedor') }}"
                                class="inline-flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                                <x-icon name="file-text" :size="18" />
                                <span x-text="$t('home.hero.register')"></span>
                            </a>
                            <a href="{{ url('/oportunidades') }}"
                                class="inline-flex h-12 items-center gap-2 rounded-lg border border-white/40 px-6 text-sm font-semibold text-white transition hover:bg-white/10">
                                <span x-text="$t('home.hero.opportunities')"></span>
                                <x-icon name="arrow-right" :size="18" />
                            </a>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm text-white/85">
                            <span class="inline-flex items-center gap-2">
                                <x-icon name="check-circle" :size="16" />
                                <span x-text="$t('home.hero.free')"></span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <x-icon name="shield-check" :size="16" />
                                <span x-text="$t('home.hero.integrity')"></span>
                            </span>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="overflow-hidden rounded-3xl border border-white/20 shadow-theme-xl">
                            <img :src="prImage('hero-sede', 960, 640)" alt="" class="h-72 w-full object-cover sm:h-96" loading="eager" />
                        </div>
                        <div class="surface-card absolute -bottom-6 left-4 right-4 rounded-2xl border p-4 shadow-theme-lg sm:left-8 sm:right-8">
                            <p class="text-xs text-muted" x-text="$t('home.hero.openNow')"></p>
                            <p class="mt-1 text-2xl font-bold text-heading" x-text="$t('home.hero.openCount', { count: open.length })"></p>
                            <template x-if="open[0]">
                                <p class="mt-1 truncate text-xs text-muted"
                                    x-text="$t('home.hero.nextClosing', { title: open[0]?.title, count: Math.max(0, $q.daysUntil(open[0]?.closesAt, now)) })"></p>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Números --}}
        <section class="mx-auto max-w-7xl px-4 pt-20 pb-6 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="surface-card rounded-2xl border p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="handshake" :size="20" />
                    </span>
                    <p class="mt-4 text-2xl font-bold break-words text-heading" x-text="$number(homologated)"></p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.suppliers')"></p>
                </div>
                <div class="surface-card rounded-2xl border p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="package" :size="20" />
                    </span>
                    <p class="mt-4 text-2xl font-bold break-words text-heading" x-text="$number(itemCount)"></p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.items')"></p>
                </div>
                <div class="surface-card rounded-2xl border p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="trending-down" :size="20" />
                    </span>
                    <p class="mt-4 text-2xl font-bold break-words text-heading" x-text="$currency(savings)"></p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.savings')"></p>
                </div>
                <div class="surface-card rounded-2xl border p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="clock" :size="20" />
                    </span>
                    <p class="mt-4 text-2xl font-bold break-words text-heading" x-text="$t('home.numbers.days', { count: cycle })"></p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.cycle')"></p>
                </div>
            </div>
        </section>

        {{-- Como fornecer --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.how.title')"></h2>
                <p class="mt-3 text-base text-muted" x-text="$t('home.how.subtitle')"></p>
            </div>

            <ol class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($howSteps as $i => $step)
                    <li class="surface-card relative rounded-2xl border p-6">
                        <span class="absolute top-6 right-6 text-3xl font-bold text-gray-100 dark:text-gray-800">{{ $i + 1 }}</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon :name="$stepIcons[$step]" :size="22" />
                        </span>
                        <h3 class="mt-5 text-base font-semibold text-heading" x-text="$t('home.how.{{ $step }}.title')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('home.how.{{ $step }}.desc')"></p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Categorias --}}
        <section class="border-y border-themed surface-card">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.categories.title')"></h2>
                        <p class="mt-3 text-base text-muted" x-text="$t('home.categories.subtitle')"></p>
                    </div>
                    <a href="{{ url('/oportunidades') }}"
                        class="inline-flex h-11 shrink-0 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <span x-text="$t('home.categories.cta')"></span>
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($categories as $c)
                        <div class="rounded-2xl border border-themed p-5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl text-white" style="background-color: {{ $c['color'] }}">
                                <x-icon :name="$c['icon']" :size="20" />
                            </span>
                            <h3 class="mt-4 text-sm font-semibold text-heading">{{ $c['name'] }}</h3>
                            <p class="mt-1 text-xs text-muted" x-text="$t('home.categories.count', { count: countIn({{ $c['id'] }}) })"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Integridade --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                <div>
                    <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.integrity.title')"></h2>
                    <p class="mt-3 text-base text-muted" x-text="$t('home.integrity.subtitle')"></p>

                    <ul class="mt-8 space-y-5">
                        @foreach ($integrityTopics as $topic)
                            <li class="flex gap-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15">
                                    <x-icon :name="$topicIcons[$topic]" :size="18" />
                                </span>
                                <div>
                                    <h3 class="text-sm font-semibold text-heading" x-text="$t('home.integrity.{{ $topic }}.title')"></h3>
                                    <p class="mt-1 text-sm text-muted" x-text="$t('home.integrity.{{ $topic }}.desc')"></p>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ url('/politica') }}"
                        class="mt-8 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                        <span x-text="$t('home.integrity.cta')"></span>
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>

                <div class="overflow-hidden rounded-3xl border border-themed">
                    <img :src="prImage('integridade-cidade', 960, 720)" alt="" loading="lazy" class="h-80 w-full object-cover" />
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 to-brand-800 px-6 py-14 text-center sm:px-12">
                <div class="absolute inset-0 opacity-25">
                    <div class="absolute -top-20 left-1/3 h-72 w-72 rounded-full bg-white/30 blur-3xl"></div>
                </div>
                <div class="relative">
                    <h2 class="text-title-sm font-bold text-white" x-text="$t('home.cta.title')"></h2>
                    <p class="mx-auto mt-3 max-w-2xl text-base text-white/85" x-text="$t('home.cta.subtitle')"></p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ url('/cadastro-fornecedor') }}"
                            class="inline-flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50"
                            x-text="$t('home.cta.register')"></a>
                        <a href="{{ url('/oportunidades') }}"
                            class="inline-flex h-12 items-center gap-2 rounded-lg border border-white/40 px-6 text-sm font-semibold text-white transition hover:bg-white/10"
                            x-text="$t('home.cta.browse')"></a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layout.public>

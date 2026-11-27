{{-- Porte de src/pages/public/SupplierSignupPage.tsx — cadastro em 3 etapas. --}}
@php
    $steps = ['data', 'categories', 'docs'];
    $signupDocs = \App\Support\PrData::SIGNUP_DOCS;
    $input = "h-11 w-full rounded-lg border bg-transparent px-3.5 text-sm text-body placeholder:text-muted focus-ring";
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="supplierSignupPage()">
        <template x-if="done">
            <div class="mx-auto max-w-2xl px-4 py-24 text-center sm:px-6 lg:px-8">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-success-50 text-success-600 dark:bg-success-500/15">
                    <x-icon name="check-circle" :size="30" />
                </span>
                <h1 class="mt-6 text-title-sm font-bold text-heading" x-text="$t('signup.doneTitle')"></h1>
                <p class="mt-3 text-base text-muted" x-text="$t('signup.doneDesc', { name: done })"></p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ url('/oportunidades') }}"
                        class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('signup.seeOpportunities')"></a>
                    <button type="button" @click="reset()"
                        class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('signup.another')"></button>
                </div>
            </div>
        </template>

        <template x-if="!done">
            <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
                <header class="text-center">
                    <h1 class="text-title-sm font-bold text-heading" x-text="$t('signup.title')"></h1>
                    <p class="mt-3 text-base text-muted" x-text="$t('signup.subtitle')"></p>
                </header>

                <ol class="mt-10 flex items-center gap-2">
                    @foreach ($steps as $i => $s)
                        <li class="flex flex-1 items-center gap-2">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-semibold"
                                :class="{{ $i }} < step ? 'bg-success-500 text-white' : ({{ $i }} === step ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400')">
                                <template x-if="{{ $i }} < step"><x-icon name="check" :size="15" /></template>
                                <template x-if="!({{ $i }} < step)"><span>{{ $i + 1 }}</span></template>
                            </span>
                            <span class="hidden text-xs font-medium sm:block" :class="{{ $i }} === step ? 'text-heading' : 'text-muted'"
                                x-text="$t('signup.steps.{{ $s }}')"></span>
                            @if (!$loop->last)
                                <span class="h-px flex-1 bg-gray-200 dark:bg-gray-700"></span>
                            @endif
                        </li>
                    @endforeach
                </ol>

                <div class="surface-card mt-8 rounded-2xl border p-6 md:p-8">
                    {{-- Etapa 1: dados --}}
                    <div x-show="step === 0" class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="s-name" class="block text-sm font-medium text-heading" x-text="$t('signup.fields.name')"></label>
                            <input id="s-name" x-model="form.name" :class="fieldClass(errors.name)" :placeholder="$t('signup.fields.namePlaceholder')" />
                            <template x-if="touched && errors.name"><p class="text-xs text-error-500" x-text="errors.name"></p></template>
                        </div>
                        <div class="space-y-1.5">
                            <label for="s-cnpj" class="block text-sm font-medium text-heading" x-text="$t('signup.fields.cnpj')"></label>
                            <input id="s-cnpj" x-model="form.cnpj" :class="fieldClass(errors.cnpj)" placeholder="00.000.000/0000-00" />
                            <template x-if="touched && errors.cnpj"><p class="text-xs text-error-500" x-text="errors.cnpj"></p></template>
                        </div>
                        <div class="space-y-1.5">
                            <label for="s-contact" class="block text-sm font-medium text-heading" x-text="$t('signup.fields.contactName')"></label>
                            <input id="s-contact" x-model="form.contactName" :class="fieldClass(errors.contactName)" />
                            <template x-if="touched && errors.contactName"><p class="text-xs text-error-500" x-text="errors.contactName"></p></template>
                        </div>
                        <div class="space-y-1.5">
                            <label for="s-email" class="block text-sm font-medium text-heading" x-text="$t('signup.fields.email')"></label>
                            <input id="s-email" type="email" x-model="form.email" :class="fieldClass(errors.email)" placeholder="comercial@fornecedor.com.br" />
                            <template x-if="touched && errors.email"><p class="text-xs text-error-500" x-text="errors.email"></p></template>
                        </div>
                        <div class="space-y-1.5">
                            <label for="s-phone" class="block text-sm font-medium text-heading" x-text="$t('signup.fields.phone')"></label>
                            <input id="s-phone" x-model="form.phone" :class="fieldClass(errors.phone)" placeholder="(11) 0000-0000" />
                            <template x-if="touched && errors.phone"><p class="text-xs text-error-500" x-text="errors.phone"></p></template>
                        </div>
                        <div class="space-y-1.5">
                            <label for="s-city" class="block text-sm font-medium text-heading" x-text="$t('signup.fields.city')"></label>
                            <input id="s-city" x-model="form.city" :class="fieldClass(errors.city)" />
                            <template x-if="touched && errors.city"><p class="text-xs text-error-500" x-text="errors.city"></p></template>
                        </div>
                        <div class="space-y-1.5">
                            <label for="s-state" class="block text-sm font-medium text-heading" x-text="$t('signup.fields.state')"></label>
                            <input id="s-state" maxlength="2" x-model="form.state" @input="form.state = form.state.toUpperCase()" :class="fieldClass(errors.state)" placeholder="SP" />
                            <template x-if="touched && errors.state"><p class="text-xs text-error-500" x-text="errors.state"></p></template>
                        </div>
                    </div>

                    {{-- Etapa 2: categorias --}}
                    <div x-show="step === 1">
                        <p class="text-sm text-muted" x-text="$t('signup.categoriesHint')"></p>
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            <template x-for="c in $store.pr.categories" :key="c.id">
                                <button type="button" @click="toggleCategory(c.id)"
                                    class="flex items-center gap-3 rounded-xl border p-4 text-left transition"
                                    :class="form.categories.includes(c.id) ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'border-themed hover:bg-gray-50 dark:hover:bg-gray-800'">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-white" :style="`background-color: ${c.color}`">
                                        <x-ui.icon-dyn expr="c.icon" :names="['cpu', 'clipboard', 'shield-check', 'wrench', 'droplet', 'armchair', 'briefcase', 'box']" :size="18" />
                                    </span>
                                    <span class="min-w-0 flex-1 text-sm font-medium text-heading" x-text="c.name"></span>
                                    <template x-if="form.categories.includes(c.id)"><x-icon name="check-circle" :size="18" class="text-brand-500" /></template>
                                </button>
                            </template>
                        </div>
                        <template x-if="touched && errors.categories"><p class="mt-3 text-xs text-error-500" x-text="errors.categories"></p></template>
                    </div>

                    {{-- Etapa 3: documentos --}}
                    <div x-show="step === 2">
                        <p class="text-sm text-muted" x-text="$t('signup.docsHint')"></p>
                        <ul class="mt-5 space-y-3">
                            @foreach ($signupDocs as $doc)
                                <li>
                                    <button type="button" @click="toggleDoc('{{ $doc }}')"
                                        class="flex w-full items-center gap-3 rounded-xl border p-4 text-left transition"
                                        :class="form.docs.includes('{{ $doc }}') ? 'border-success-500 bg-success-50 dark:bg-success-500/10' : 'border-dashed border-themed hover:bg-gray-50 dark:hover:bg-gray-800'">
                                        <span :class="form.docs.includes('{{ $doc }}') ? 'text-success-600' : 'text-muted'">
                                            <x-ui.icon-dyn expr="form.docs.includes('{{ $doc }}') ? 'file-check' : 'upload'" :names="['file-check', 'upload']" :size="20" />
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-medium text-heading" x-text="$t('docs.{{ $doc }}')"></span>
                                            <span class="block text-xs text-muted" x-text="form.docs.includes('{{ $doc }}') ? $t('signup.docAttached') : $t('signup.docAttach')"></span>
                                        </span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        <template x-if="touched && errors.docs"><p class="mt-3 text-xs text-error-500" x-text="errors.docs"></p></template>

                        <label class="mt-6 flex items-start gap-3 text-sm text-body">
                            <input type="checkbox" x-model="form.accepted" class="mt-0.5 h-4 w-4 rounded border-themed accent-brand-500" />
                            <span>
                                <span x-text="$t('signup.acceptPrefix')"></span>
                                <a href="{{ url('/politica') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('nav.policy')"></a>
                            </span>
                        </label>
                        <template x-if="touched && errors.accepted"><p class="mt-2 text-xs text-error-500" x-text="errors.accepted"></p></template>
                    </div>

                    <div class="mt-8 flex items-center justify-between gap-3 border-t border-themed pt-6">
                        <button type="button" :disabled="step === 0" @click="back()"
                            class="rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800"
                            x-text="$t('signup.back')"></button>

                        <button type="button" x-show="step < {{ count($steps) - 1 }}" @click="next()"
                            class="flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600">
                            <span x-text="$t('signup.next')"></span>
                            <x-icon name="arrow-right" :size="16" />
                        </button>
                        <button type="button" x-show="step >= {{ count($steps) - 1 }}" @click="submit()"
                            class="flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="send" :size="16" />
                            <span x-text="$t('signup.submit')"></span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function supplierSignupPage() {
                const empty = () => ({
                    name: '', cnpj: '', contactName: '', email: '', phone: '', city: '', state: '',
                    categories: [], docs: [], accepted: false,
                });
                return {
                    step: 0,
                    form: empty(),
                    touched: false,
                    done: null,
                    fieldClass(bad) {
                        return `h-11 w-full rounded-lg border bg-transparent px-3.5 text-sm text-body placeholder:text-muted focus-ring ${this.touched && bad ? 'border-error-500' : 'border-themed'}`;
                    },
                    get errors() {
                        const e = {};
                        if (this.step === 0) {
                            if (!this.form.name.trim()) e.name = $t('signup.errors.required');
                            if (this.form.cnpj.replace(/\D/g, '').length !== 14) e.cnpj = $t('signup.errors.cnpj');
                            if (!this.form.contactName.trim()) e.contactName = $t('signup.errors.required');
                            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) e.email = $t('signup.errors.email');
                            if (!this.form.phone.trim()) e.phone = $t('signup.errors.required');
                            if (!this.form.city.trim()) e.city = $t('signup.errors.required');
                            if (this.form.state.trim().length !== 2) e.state = $t('signup.errors.state');
                        }
                        if (this.step === 1 && this.form.categories.length === 0) e.categories = $t('signup.errors.categories');
                        if (this.step === 2) {
                            if (this.form.docs.length < {{ count($signupDocs) }}) e.docs = $t('signup.errors.docs');
                            if (!this.form.accepted) e.accepted = $t('signup.errors.accept');
                        }
                        return e;
                    },
                    get invalid() { return Object.keys(this.errors).length > 0; },
                    toggleCategory(id) {
                        this.form.categories = this.form.categories.includes(id)
                            ? this.form.categories.filter((c) => c !== id)
                            : [...this.form.categories, id];
                    },
                    toggleDoc(doc) {
                        this.form.docs = this.form.docs.includes(doc)
                            ? this.form.docs.filter((d) => d !== doc)
                            : [...this.form.docs, doc];
                    },
                    next() {
                        this.touched = true;
                        if (this.invalid) return;
                        this.touched = false;
                        this.step = Math.min({{ count($steps) - 1 }}, this.step + 1);
                    },
                    back() {
                        this.touched = false;
                        this.step = Math.max(0, this.step - 1);
                    },
                    submit() {
                        this.touched = true;
                        if (this.invalid) return;
                        const supplier = $store.pr.addSupplier({
                            name: this.form.name.trim(),
                            cnpj: this.form.cnpj.trim(),
                            categories: this.form.categories,
                            contactName: this.form.contactName.trim(),
                            email: this.form.email.trim(),
                            phone: this.form.phone.trim(),
                            city: this.form.city.trim(),
                            state: this.form.state.trim().toUpperCase(),
                        });
                        $store.ui.notifySuccess($t('signup.success'));
                        this.done = supplier.name;
                    },
                    reset() {
                        this.form = empty();
                        this.step = 0;
                        this.done = null;
                        this.touched = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>

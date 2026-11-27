{{-- Rodapé do site público — porte de components/layout/PublicFooter.tsx. --}}
@php
    $links = [
        ['href' => url('/'), 'key' => 'nav.home'],
        ['href' => url('/oportunidades'), 'key' => 'nav.opportunities'],
        ['href' => url('/cadastro-fornecedor'), 'key' => 'nav.signup'],
        ['href' => url('/politica'), 'key' => 'nav.policy'],
        ['href' => route('login'), 'key' => 'nav.login'],
    ];
    $company = \App\Support\PrData::COMPANY;
    $channel = \App\Support\PrData::CHANNEL;
@endphp
<footer class="surface-card border-t border-themed">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 lg:flex-row">
            <div class="max-w-sm min-w-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="package" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('landing.footer.tagline')"></p>
                <p class="mt-4 text-xs text-muted">{{ $company['legalName'] }} · CNPJ {{ $company['cnpj'] }}</p>
            </div>
            <div class="flex min-w-0 flex-wrap gap-x-10 gap-y-2 text-sm">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}" class="text-muted transition hover:text-brand-600"
                        x-text="$t('{{ $link['key'] }}')"></a>
                @endforeach
            </div>
            <div class="text-sm">
                <p class="font-semibold text-heading" x-text="$t('landing.footer.channel')"></p>
                <p class="mt-2 text-muted">{{ $channel['email'] }}</p>
                <p class="text-muted">{{ $channel['phone'] }}</p>
            </div>
        </div>
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted" x-text="'© {{ date('Y') }} ' + $t('brand') + '. ' + $t('landing.footer.rights')"></p>
            <div class="flex items-center gap-3">
                @foreach (['globe', 'mail', 'phone'] as $icon)
                    <span aria-hidden="true"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted">
                        <x-icon :name="$icon" :size="16" />
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</footer>

@props([
    'value' => 'null',
    'count' => null,
    'size' => 16,
    'pick' => null,
])
{{-- Nota do fornecedor — porte de components/pr/RatingStars.tsx. $value e
     $count são expressões Alpine; $pick (quando existe) é o nome do método do
     x-data da página que recebe a nota escolhida (1 a 5). A nota nunca é
     digitada: ou vem da média dos pedidos recebidos, ou o modo é clicável para
     avaliar um pedido específico. --}}
<span x-data="{
        get val() { return {{ $value }} },
        get cnt() { return {{ $count ?? 'undefined' }} },
        get rounded() { return Math.round(this.val ?? 0) },
    }">
    <template x-if="val === null && !{{ $pick ? 'true' : 'false' }}">
        <span class="text-xs text-muted" x-text="$t('rating.none')"></span>
    </template>
    <template x-if="val !== null || {{ $pick ? 'true' : 'false' }}">
        <span class="inline-flex items-center gap-1.5">
            <span class="inline-flex items-center gap-0.5">
                <template x-for="n in [1, 2, 3, 4, 5]" :key="n">
                    @if ($pick)
                        <button type="button" @click="{{ $pick }}(n)" :aria-label="String(n)"
                            :class="n <= rounded ? 'text-warning-500' : 'text-gray-300 dark:text-gray-600'">
                            <x-icon name="star" :size="$size" />
                        </button>
                    @else
                        <span :class="n <= rounded ? 'text-warning-500' : 'text-gray-300 dark:text-gray-600'">
                            <x-icon name="star" :size="$size" />
                        </span>
                    @endif
                </template>
            </span>
            <template x-if="val !== null">
                <span class="text-xs font-semibold text-heading" x-text="val.toFixed(1)"></span>
            </template>
            <template x-if="cnt !== undefined && cnt > 0">
                <span class="text-xs text-muted" x-text="$t('rating.from', { count: cnt })"></span>
            </template>
        </span>
    </template>
</span>

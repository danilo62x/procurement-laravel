@props([
    'open' => 'false',
    'close' => '',
    'title' => "''",
    'subtitle' => null,
    'width' => 'max-w-md',
])
{{-- Painel lateral deslizante — porte de components/ui/Drawer.tsx.
     $open é uma expressão Alpine; $close é o corpo do @click de fechar. --}}
<div class="fixed inset-0 z-[70]" x-show="{{ $open }}" x-cloak :class="({{ $open }}) ? '' : 'pointer-events-none'">
    <div class="absolute inset-0 bg-gray-900/50 transition-opacity" @click="{{ $close }}"></div>
    <aside
        class="surface-card absolute right-0 top-0 flex h-full w-full {{ $width }} flex-col border-l shadow-theme-xl transition-transform duration-300"
        :class="({{ $open }}) ? 'translate-x-0' : 'translate-x-full'"
        role="dialog">
        <div class="flex items-start justify-between gap-3 border-b border-themed px-5 py-4">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="text-lg font-semibold text-heading" x-text="{{ $title }}"></h2>
                @endif
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-muted" x-text="{{ $subtitle }}"></p>
                @endif
            </div>
            <button type="button" @click="{{ $close }}"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted hover:text-heading"
                aria-label="Fechar">
                <x-icon name="x" :size="20" />
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-4">{{ $slot }}</div>
        @isset($footer)
            <div class="border-t border-themed px-5 py-4">{{ $footer }}</div>
        @endisset
    </aside>
</div>

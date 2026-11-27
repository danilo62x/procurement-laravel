@props([
    'type' => 'req',
    'value' => "''",
])
{{-- Selos de situação — porte de components/pr/StatusPill.tsx. $value é sempre
     uma expressão Alpine. `type` escolhe o mapa:
       req      → requisição   (rascunho | aguardando-aprovacao | aprovada | recusada | em-cotacao | atendida)
       quote    → cotação      (aberta | encerrada | cancelada)
       order    → pedido       (emitido | parcial | recebido | atrasado | cancelado)
       supplier → fornecedor   (pendente | homologado | suspenso) --}}
@switch($type)
    @case('req')
        <x-ui.badge
            :color="'({ rascunho: \'gray\', \'aguardando-aprovacao\': \'warning\', aprovada: \'success\', recusada: \'error\', \'em-cotacao\': \'brand\', atendida: \'success\' })[' . $value . ']'"
            :iconExpr="'({ rascunho: \'edit\', \'aguardando-aprovacao\': \'clock\', aprovada: \'check-circle\', recusada: \'x-circle\', \'em-cotacao\': \'scale\', atendida: \'package\' })[' . $value . ']'"
            :iconNames="['edit', 'clock', 'check-circle', 'x-circle', 'scale', 'package']">
            <span x-text="$t('reqStatus.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break

    @case('quote')
        <x-ui.badge
            :color="'({ aberta: \'brand\', encerrada: \'success\', cancelada: \'gray\' })[' . $value . ']'"
            :iconExpr="'({ aberta: \'clock\', encerrada: \'trophy\', cancelada: \'x-circle\' })[' . $value . ']'"
            :iconNames="['clock', 'trophy', 'x-circle']">
            <span x-text="$t('quoteStatus.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break

    @case('order')
        <x-ui.badge
            :color="'({ emitido: \'brand\', parcial: \'warning\', recebido: \'success\', atrasado: \'error\', cancelado: \'gray\' })[' . $value . ']'"
            :iconExpr="'({ emitido: \'file-text\', parcial: \'inbox\', recebido: \'check-circle\', atrasado: \'alert-triangle\', cancelado: \'x-circle\' })[' . $value . ']'"
            :iconNames="['file-text', 'inbox', 'check-circle', 'alert-triangle', 'x-circle']">
            <span x-text="$t('orderStatus.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break

    @case('supplier')
        <x-ui.badge
            :color="'({ pendente: \'warning\', homologado: \'success\', suspenso: \'error\' })[' . $value . ']'"
            :iconExpr="'({ pendente: \'clock\', homologado: \'shield-check\', suspenso: \'alert-triangle\' })[' . $value . ']'"
            :iconNames="['clock', 'shield-check', 'alert-triangle']">
            <span x-text="$t('supplierStatus.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break
@endswitch

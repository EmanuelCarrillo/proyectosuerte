<div class="p-4 space-y-4">
    <h1 class="text-xl font-semibold">Reportes: Logs de ventas y pagos</h1>

    {{-- Filtros --}}
    <div class="border rounded-lg bg-white dark:bg-zinc-900 dark:border-zinc-700 p-4 text-sm space-y-3">
        <div class="grid gap-3 md:grid-cols-3">
            {{-- Fecha desde --}}
            <div>
                <label class="block text-sm font-medium mb-1">Fecha desde</label>
                <input type="date" wire:model="fecha_desde" class="w-full border rounded px-2 py-1">
            </div>

            {{-- Fecha hasta --}}
            <div>
                <label class="block text-sm font-medium mb-1">Fecha hasta</label>
                <input type="date" wire:model="fecha_hasta" class="w-full border rounded px-2 py-1">
            </div>

            {{-- Juego --}}
            <div>
                <label class="block text-sm font-medium mb-1">Juego</label>
                <select wire:model="juego_id" class="w-full border rounded px-2 py-1">
                    <option value="">Todos los juegos</option>
                    @foreach($juegos as $juego)
                        <option value="{{ $juego->id }}">{{ $juego->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <p class="text-xs text-gray-600 mt-1">
            Los filtros aplican tanto a la lista de <strong>ventas</strong> como a la de <strong>pagos</strong>.
        </p>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        {{-- Logs de ventas --}}
        <div class="border rounded-lg bg-white dark:bg-zinc-900 dark:border-zinc-700 p-3 text-sm">
            <h2 class="text-sm font-semibold mb-2">📗 Logs de ventas</h2>

            @if($logsVentas->isEmpty())
                <p class="text-xs text-gray-500">No hay ventas en el rango seleccionado.</p>
            @else
                <ul class="space-y-2 max-h-96 overflow-y-auto text-xs">
                    @foreach($logsVentas as $apuesta)
                        <li class="border-b pb-1 last:border-b-0">
                            <div class="font-mono text-[11px] text-gray-500">
                                {{ $apuesta->created_at }}
                            </div>
                            <div class="text-gray-800 dark:text-gray-100">
                                Venta #{{ $apuesta->id }}:
                                <strong>{{ $apuesta->clienteModel->nombre ?? $apuesta->cliente ?? 'Cliente no identificado' }}</strong>
                                jugó
                                <strong>Q{{ number_format($apuesta->monto, 2) }}</strong>
                                al número
                                <strong>{{ str_pad($apuesta->numero, 2, '0', STR_PAD_LEFT) }}</strong>
                                en el juego
                                <strong>{{ $apuesta->juego->nombre ?? '-' }}</strong>
                                @if($apuesta->evento)
                                    para el evento del {{ $apuesta->evento->fecha }}
                                    (índice {{ $apuesta->evento->indice_en_dia }}).
                                @endif
                            </div>
                          <div class="text-[11px] text-gray-600">
    @if($apuesta->pagada)
    <div class="text-[11px] text-gray-600">
        Estado cobro:
        <span class="text-green-700 font-semibold">Pagada</span>
    </div>
@endif

</div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Logs de pagos --}}
        <div class="border rounded-lg bg-white dark:bg-zinc-900 dark:border-zinc-700 p-3 text-sm">
            <h2 class="text-sm font-semibold mb-2">💸 Logs de pagos</h2>

            @if($logsPagos->isEmpty())
                <p class="text-xs text-gray-500">No hay pagos registrados en el rango seleccionado.</p>
            @else
                <ul class="space-y-2 max-h-96 overflow-y-auto text-xs">
                    @foreach($logsPagos as $apuesta)
                        <li class="border-b pb-1 last:border-b-0">
                            <div class="font-mono text-[11px] text-gray-500">
                                {{ $apuesta->fecha_cobro ?? $apuesta->updated_at }}
                            </div>
                            <div class="text-gray-800 dark:text-gray-100">
                                Pago de apuesta #{{ $apuesta->id }}:
                                <strong>{{ $apuesta->clienteModel->nombre ?? $apuesta->cliente ?? 'Cliente no identificado' }}</strong>
                                cobró
                                <strong>
                                    Q{{ number_format($apuesta->monto_pagado ?? 0, 2) }}
                                </strong>
                                por el número
                                <strong>{{ str_pad($apuesta->numero, 2, '0', STR_PAD_LEFT) }}</strong>
                                en el juego
                                <strong>{{ $apuesta->juego->nombre ?? '-' }}</strong>
                                @if($apuesta->evento)
                                    (evento {{ $apuesta->evento->fecha }},
                                    ganador {{ str_pad($apuesta->evento->numero_ganador, 2, '0', STR_PAD_LEFT) }}).
                                @endif
                            </div>
                            <div class="text-[11px] text-gray-600">
                                Monto apostado: Q{{ number_format($apuesta->monto, 2) }}
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

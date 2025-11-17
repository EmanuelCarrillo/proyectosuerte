<div class="p-4 space-y-4">

    {{-- Mensaje de estado --}}
    @if(!empty($mensaje ?? null))
        <div class="rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-100">
            {{ $mensaje }}
        </div>
    @endif

    {{-- Filtros --}}
    <div class="border rounded-lg p-4 bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700 text-sm space-y-3">
        <h1 class="text-base font-semibold">
            Gestión de cobros
        </h1>

        <div class="grid gap-3 md:grid-cols-3">
            {{-- Fecha del evento --}}
            <div>
                <label class="block text-xs font-medium mb-1">Fecha del evento (opcional)</label>
                <input type="date"
                       wire:model="fecha"
                       class="w-full rounded-md border border-zinc-300 px-2 py-1 text-sm
                              bg-white text-zinc-900
                              dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
            </div>

            {{-- Juego --}}
            <div>
                <label class="block text-xs font-medium mb-1">Juego</label>
                <select wire:model="juego_id"
                        class="w-full rounded-md border border-zinc-300 px-2 py-1 text-sm
                               bg-white text-zinc-900
                               dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
                    <option value="">Todos los juegos</option>
                    @foreach($juegos as $juego)
                        <option value="{{ $juego->id }}">{{ $juego->nombre }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Solo pendientes --}}
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox"
                           wire:model="soloPendientes"
                           class="rounded border-zinc-300 text-emerald-600 shadow-sm
                                  focus:ring-emerald-500
                                  dark:bg-zinc-800 dark:border-zinc-600">
                    <span>Mostrar solo apuestas pendientes de pago</span>
                </label>
            </div>
        </div>

        <p class="text-xs text-zinc-500 dark:text-zinc-400">
            Solo se muestran apuestas de eventos <strong>cerrados</strong> cuyo número coincide con el número ganador.
        </p>
    </div>

    {{-- Tabla de apuestas ganadoras --}}
    <div class="border rounded-lg p-4 bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700 text-sm">
        <h2 class="text-sm font-semibold mb-2">
            Apuestas ganadoras
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-xs">
                <thead class="bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100">
                    <tr>
                        <th class="px-2 py-1 text-left">ID</th>
                        <th class="px-2 py-1 text-left">Fecha evento</th>
                        <th class="px-2 py-1 text-left">Juego</th>
                        <th class="px-2 py-1 text-left">Evento</th>
                        <th class="px-2 py-1 text-left">Cliente</th>
                        <th class="px-2 py-1 text-right">Número</th>
                        <th class="px-2 py-1 text-right">Monto apostado</th>
                        <th class="px-2 py-1 text-right">Monto pagado</th>
                        <th class="px-2 py-1 text-left">Estado</th>
                        <th class="px-2 py-1 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 text-zinc-900 dark:text-zinc-100">
                    @forelse($ganadoras as $apuesta)
                        <tr class="bg-white dark:bg-zinc-900">
                            <td class="px-2 py-1">
                                #{{ $apuesta->id }}
                            </td>
                            <td class="px-2 py-1">
                                {{ $apuesta->evento->fecha ?? '-' }}
                            </td>
                            <td class="px-2 py-1">
                                {{ $apuesta->juego->nombre ?? '-' }}
                            </td>
                            <td class="px-2 py-1">
                                @if($apuesta->evento)
                                    {{ $apuesta->evento->fecha }}
                                    ({{ $apuesta->evento->indice_en_dia }})
                                    <br>
                                    <span class="text-[11px] text-zinc-500 dark:text-zinc-400">
                                        Nº ganador: 
                                        @if(!is_null($apuesta->evento->numero_ganador))
                                            {{ str_pad($apuesta->evento->numero_ganador, 2, '0', STR_PAD_LEFT) }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-2 py-1">
                                {{ $apuesta->clienteModel->nombre ?? $apuesta->cliente ?? 'Cliente no identificado' }}
                            </td>
                            <td class="px-2 py-1 text-right">
                                {{ str_pad($apuesta->numero, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-2 py-1 text-right">
                                Q{{ number_format($apuesta->monto, 2) }}
                            </td>
                            <td class="px-2 py-1 text-right">
                                @if($apuesta->pagada && !is_null($apuesta->monto_pagado))
                                    Q{{ number_format($apuesta->monto_pagado, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-2 py-1">
                                @if($apuesta->pagada)
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-medium text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-100">
                                        Pagada
                                    </span>
                                    @if($apuesta->fecha_cobro)
                                        <div class="text-[11px] text-zinc-500 dark:text-zinc-400">
                                            {{ $apuesta->fecha_cobro }}
                                        </div>
                                    @endif
                                @else
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-medium text-amber-800 dark:bg-amber-900/60 dark:text-amber-100">
                                        Pendiente
                                    </span>
                                @endif
                            </td>
                            <td class="px-2 py-1 text-right">
                                @if(!$apuesta->pagada)
                                    <button
                                        wire:click="cobrar({{ $apuesta->id }})"
                                        class="inline-flex items-center rounded-md px-3 py-1 text-[11px] font-semibold
                                               bg-emerald-600 text-white hover:bg-emerald-700
                                               focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1
                                               dark:focus:ring-offset-zinc-900">
                                        Cobrar
                                    </button>
                                @else
                                    <span class="text-[11px] text-zinc-500 dark:text-zinc-400">
                                        —
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white dark:bg-zinc-900">
                            <td colspan="10" class="px-2 py-3 text-center text-xs text-zinc-500 dark:text-zinc-400">
                                No hay apuestas ganadoras que coincidan con los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

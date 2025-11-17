<div class="p-4 space-y-4">
    <h1 class="text-xl font-semibold">Gestión de cobros</h1>

    {{-- Mensaje del componente --}}
    @if($mensaje)
        <div class="rounded border border-green-300 bg-green-100 px-3 py-2 text-sm text-green-800">
            {{ $mensaje }}
        </div>
    @endif

    {{-- Filtros --}}
    <div class="border rounded-lg p-4 bg-white dark:bg-zinc-900 dark:border-zinc-700 text-sm space-y-3">
        <div class="grid gap-3 md:grid-cols-3">
            {{-- Fecha --}}
            <div>
                <label class="block text-sm font-medium mb-1">Fecha del evento</label>
                <input type="date" wire:model="fecha" class="w-full border rounded px-2 py-1">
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

            {{-- Solo pendientes --}}
            <div class="flex items-center gap-2">
                <input
                    id="soloPendientes"
                    type="checkbox"
                    wire:model="soloPendientes"
                    class="border rounded">
                <label for="soloPendientes" class="text-sm">
                    Mostrar solo pendientes de pago
                </label>
            </div>
        </div>

        <p class="text-xs text-gray-600">
            Se muestran únicamente las apuestas cuyo número coincide con el número ganador
            del evento (eventos cerrados).
        </p>
    </div>

    {{-- Tabla de ganadoras --}}
    <div class="border rounded-lg p-4 bg-white dark:bg-zinc-900 dark:border-zinc-700 text-sm">
        <h2 class="text-sm font-semibold mb-3">Apuestas ganadoras</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-1 text-left">ID</th>
                        <th class="border px-2 py-1 text-left">Fecha evento</th>
                        <th class="border px-2 py-1 text-left">Juego</th>
                        <th class="border px-2 py-1 text-left">Evento</th>
                        <th class="border px-2 py-1 text-right">Número</th>
                        <th class="border px-2 py-1 text-right">Monto jugado</th>
                        <th class="border px-2 py-1 text-right">Premio base</th>
                        <th class="border px-2 py-1 text-right">Monto pagado</th>
                        <th class="border px-2 py-1 text-left">Cliente</th>
                        <th class="border px-2 py-1 text-left">Estado</th>
                        <th class="border px-2 py-1 text-left">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ganadoras as $apuesta)
                        @php
                            $multiplicador = $apuesta->juego->multiplicador ?? 0;
                            $premioBase    = $apuesta->monto * $multiplicador;
                        @endphp
                        <tr>
                            <td class="border px-2 py-1">
                                #{{ $apuesta->id }}
                            </td>
                            <td class="border px-2 py-1">
                                {{ $apuesta->evento->fecha ?? '-' }}
                            </td>
                            <td class="border px-2 py-1">
                                {{ $apuesta->juego->nombre ?? '-' }}
                            </td>
                            <td class="border px-2 py-1">
                                @if($apuesta->evento)
                                    Evento {{ $apuesta->evento->indice_en_dia }}
                                    <span class="text-xs text-gray-500">
                                        (Ganador: {{ str_pad($apuesta->evento->numero_ganador, 2, '0', STR_PAD_LEFT) }})
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="border px-2 py-1 text-right">
                                {{ str_pad($apuesta->numero, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="border px-2 py-1 text-right">
                                Q{{ number_format($apuesta->monto, 2) }}
                            </td>
                            <td class="border px-2 py-1 text-right">
                                Q{{ number_format($premioBase, 2) }}
                            </td>
                            <td class="border px-2 py-1 text-right">
                                @if($apuesta->pagada)
                                    Q{{ number_format($apuesta->monto_pagado, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="border px-2 py-1">
                                {{ $apuesta->clienteModel->nombre ?? $apuesta->cliente ?? '-' }}
                            </td>
                            <td class="border px-2 py-1">
                                @if($apuesta->pagada)
                                    <span class="text-green-700 font-semibold">Pagada</span>
                                @else
                                    <span class="text-red-700 font-semibold">Pendiente</span>
                                @endif
                            </td>
                            <td class="border px-2 py-1">
                                @if(!$apuesta->pagada)
                                    <button
                                        wire:click="cobrar({{ $apuesta->id }})"
                                        class="px-3 py-1 rounded bg-green-600 text-white text-xs">
                                        Cobrar
                                    </button>
                                @else
                                    <span class="text-xs text-gray-500">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="border px-2 py-3 text-center text-gray-500">
                                No hay apuestas ganadoras para los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

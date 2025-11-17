<div class="p-4 space-y-4">

    {{-- Mensaje de estado --}}
    @if(!empty($mensaje))
        <div class="rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-100">
            {{ $mensaje }}
        </div>
    @endif

    {{-- Formulario: creación de evento --}}
    <div class="border rounded-lg p-4 bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700 text-sm space-y-3">
        <h1 class="text-base font-semibold">Gestión de eventos</h1>

        <div class="grid gap-3 md:grid-cols-3">
            {{-- Fecha --}}
            <div>
                <label class="block text-xs font-medium mb-1">Fecha del evento</label>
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
                    @foreach($juegos as $juego)
                        <option value="{{ $juego->id }}">{{ $juego->nombre }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Botón crear --}}
            <div class="flex items-end">
                <button
                    wire:click="crearEvento"
                    class="inline-flex items-center justify-center rounded-md px-3 py-2 text-sm font-semibold
                           bg-emerald-600 text-white hover:bg-emerald-700
                           focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2
                           dark:focus:ring-offset-zinc-900">
                    Crear evento
                </button>
            </div>
        </div>

        <p class="text-xs text-zinc-500 dark:text-zinc-400">
            Cada evento corresponde a un sorteo específico para un juego y una fecha determinada.
        </p>
    </div>

    {{-- Tabla de eventos --}}
    <div class="border rounded-lg p-4 bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700 text-sm">
        <h2 class="text-sm font-semibold mb-3">Eventos registrados</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-xs">
                <thead class="bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100">
                    <tr>
                        <th class="px-2 py-1 text-left">Juego</th>
                        <th class="px-2 py-1 text-left">Fecha</th>
                        <th class="px-2 py-1 text-right">Índice</th>
                        <th class="px-2 py-1 text-left">Estado</th>
                        <th class="px-2 py-1 text-right">Número ganador</th>
                        <th class="px-2 py-1 text-left">Cierre</th>
                        <th class="px-2 py-1 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 text-zinc-900 dark:text-zinc-100">
                    @forelse($eventos as $evento)
                        <tr class="bg-white dark:bg-zinc-900">
                            <td class="px-2 py-1">
                                {{ $evento->juego->nombre ?? '-' }}
                            </td>
                            <td class="px-2 py-1">
                                {{ $evento->fecha }}
                            </td>
                            <td class="px-2 py-1 text-right">
                                {{ $evento->indice_en_dia }}
                            </td>
                            <td class="px-2 py-1">
                                @switch($evento->estado)
                                    @case('programado')
                                        <span class="inline-flex items-center rounded-full bg-zinc-100 px-2 py-0.5 text-[11px] font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                            Programado
                                        </span>
                                        @break
                                    @case('abierto')
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-medium text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-100">
                                            Abierto
                                        </span>
                                        @break
                                    @case('cerrado')
                                        <span class="inline-flex items-center rounded-full bg-indigo-100 px-2 py-0.5 text-[11px] font-medium text-indigo-800 dark:bg-indigo-900/60 dark:text-indigo-100">
                                            Cerrado
                                        </span>
                                        @break
                                    @default
                                        {{ $evento->estado }}
                                @endswitch
                            </td>
                            <td class="px-2 py-1 text-right">
                                @if(!is_null($evento->numero_ganador))
                                    {{ str_pad($evento->numero_ganador, 2, '0', STR_PAD_LEFT) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-2 py-1">
                                {{ $evento->cierre_ts ?? '-' }}
                            </td>
                            <td class="px-2 py-1 text-right space-x-1 whitespace-nowrap">

                                {{-- Botón abrir (solo programado) --}}
                                @if($evento->estado === 'programado')
                                    <button
                                        wire:click="abrirEvento({{ $evento->id }})"
                                        class="inline-flex items-center rounded-md px-3 py-1 text-[11px] font-semibold
                                               bg-emerald-600 text-white hover:bg-emerald-700
                                               focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1
                                               dark:focus:ring-offset-zinc-900">
                                        Abrir
                                    </button>
                                @endif

                                {{-- Botón sortear y cerrar (solo abierto) --}}
                                @if($evento->estado === 'abierto')
                                    <button
                                        wire:click="sortearYCerrar({{ $evento->id }})"
                                        class="inline-flex items-center rounded-md px-3 py-1 text-[11px] font-semibold
                                               bg-indigo-600 text-white hover:bg-indigo-700
                                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1
                                               dark:focus:ring-offset-zinc-900">
                                        Sortear y cerrar
                                    </button>
                                @endif

                                {{-- Botón eliminar (siempre visible, backend decide si se puede) --}}
                                <button
                                    wire:click="eliminarEvento({{ $evento->id }})"
                                    class="inline-flex items-center rounded-md px-3 py-1 text-[11px] font-semibold
                                           bg-red-600 text-white hover:bg-red-700
                                           focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1
                                           dark:focus:ring-offset-zinc-900">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white dark:bg-zinc-900">
                            <td colspan="7" class="px-2 py-3 text-center text-xs text-zinc-500 dark:text-zinc-400">
                                No hay eventos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="p-4 space-y-4">
    <h1 class="text-xl font-semibold">Gestión de eventos</h1>

    {{-- Mensaje del componente --}}
    @if($mensaje)
        <div class="rounded border border-blue-300 bg-blue-100 px-3 py-2 text-sm text-blue-800">
            {{ $mensaje }}
        </div>
    @endif

    {{-- Formulario: FECHA + JUEGO + CREAR --}}
    <div class="border rounded-lg p-4 bg-white dark:bg-zinc-900 dark:border-zinc-700">
        <h2 class="text-sm font-semibold mb-3">Crear nuevo evento</h2>

        <div class="grid gap-3 sm:grid-cols-3 text-sm">
            {{-- Fecha --}}
            <div>
                <label class="block text-sm font-medium mb-1">Fecha</label>
                <input type="date" wire:model="fecha" class="w-full border rounded px-2 py-1">
                @error('fecha') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            {{-- Juego --}}
            <div>
                <label class="block text-sm font-medium mb-1">Juego</label>
                <select wire:model="juego_id" class="w-full border rounded px-2 py-1">
                    @foreach($juegos as $juego)
                        <option value="{{ $juego->id }}">{{ $juego->nombre }}</option>
                    @endforeach
                </select>
                @error('juego_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            {{-- Botón crear evento --}}
            <div class="flex items-end">
                <button
                    type="button"
                    wire:click="crearEvento"
                    class="px-4 py-1.5 rounded bg-blue-600 text-white text-xs">
                    Crear evento
                </button>
            </div>
        </div>

        <p class="mt-2 text-xs text-gray-600">
            Los eventos creados aquí se muestran abajo junto con todos los eventos existentes.
        </p>
    </div>

    {{-- Tabla de TODOS los eventos --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 py-1 text-left">Juego</th>
                    <th class="border px-2 py-1 text-left">Fecha</th>
                    <th class="border px-2 py-1 text-left">Índice</th>
                    <th class="border px-2 py-1 text-left">Estado</th>
                    <th class="border px-2 py-1 text-left">Número ganador</th>
                    <th class="border px-2 py-1 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($eventos as $evento)
                    <tr>
                        <td class="border px-2 py-1">
                            {{ $evento->juego->nombre ?? '-' }}
                        </td>
                        <td class="border px-2 py-1">
                            {{ $evento->fecha }}
                        </td>
                        <td class="border px-2 py-1">
                            {{ $evento->indice_en_dia }}
                        </td>
                        <td class="border px-2 py-1">
                            {{ ucfirst($evento->estado) }}
                        </td>
                        <td class="border px-2 py-1">
                            @if(!is_null($evento->numero_ganador))
                                {{ str_pad($evento->numero_ganador, 2, '0', STR_PAD_LEFT) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="border px-2 py-1">
                            <div class="flex flex-wrap gap-2">
                                {{-- Abrir (para poder vender) --}}
                                @if($evento->estado === 'programado')
                                    <button
                                        wire:click="abrirEvento({{ $evento->id }})"
                                        class="px-3 py-1 rounded bg-blue-600 text-white text-xs">
                                        Abrir
                                    </button>
                                @endif

                                {{-- Sortear y cerrar (random) --}}
                                @if($evento->estado === 'abierto')
                                    <button
                                        wire:click="sortearYCerrar({{ $evento->id }})"
                                        class="px-3 py-1 rounded bg-green-600 text-white text-xs">
                                        Sortear y cerrar
                                    </button>
                                @endif

                                {{-- Eliminar (si no tiene apuestas) --}}
                                <button
                                    wire:click="eliminarEvento({{ $evento->id }})"
                                    onclick="return confirm('¿Seguro que deseas eliminar este evento?')"
                                    class="px-3 py-1 rounded bg-red-700 text-white text-xs">
                                    Eliminar
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border px-2 py-3 text-center text-gray-500">
                            No hay eventos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


<div class="p-4 space-y-4">

    {{-- Mensaje de estado --}}
    @if(!empty($mensaje ?? null))
        <div class="rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-100">
            {{ $mensaje }}
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        {{-- Panel izquierdo: formulario de venta --}}
        <div class="border rounded-lg p-4 bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700 text-sm space-y-3">
            <h1 class="text-base font-semibold mb-1">
                Venta de tickets
            </h1>

            {{-- Selección de juego y evento --}}
            <div class="grid gap-3 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-medium mb-1">Juego</label>
                    <select wire:model="juego_id"
                            class="w-full rounded-md border border-zinc-300 px-2 py-1 text-sm
                                   bg-white text-zinc-900
                                   dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
                        <option value="">-- Selecciona juego --</option>
                        @foreach($juegos as $juego)
                            <option value="{{ $juego->id }}">{{ $juego->nombre }}</option>
                        @endforeach
                    </select>
                    @error('juego_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium mb-1">Evento</label>
                    <select wire:model="evento_id"
                            class="w-full rounded-md border border-zinc-300 px-2 py-1 text-sm
                                   bg-white text-zinc-900
                                   dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
                        <option value="">-- Selecciona evento --</option>
                        @foreach($eventos as $evento)
                            <option value="{{ $evento->id }}">
                                {{ $evento->fecha }} - {{ $evento->juego->nombre ?? '' }} ({{ $evento->indice_en_dia }})
                            </option>
                        @endforeach
                    </select>
                    @error('evento_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Cliente --}}
            <div class="space-y-1">
                <label class="block text-xs font-medium">Cliente</label>
                <select wire:model="cliente_id"
                        class="w-full rounded-md border border-zinc-300 px-2 py-1 text-sm
                               bg-white text-zinc-900
                               dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
                    <option value="">-- Sin cliente --</option>
                    @foreach($clientes as $c)
                        <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                    @endforeach
                </select>
                @error('cliente_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror

                {{-- Alta rápida de cliente --}}
                <div class="mt-2 space-y-1">
                    <span class="text-[11px] text-zinc-500 dark:text-zinc-400">
                        Nuevo cliente rápido
                    </span>
                    <div class="flex gap-2">
                        <input type="text"
                               wire:model="nuevo_cliente_nombre"
                               placeholder="Nombre del nuevo cliente"
                               class="flex-1 rounded-md border border-zinc-300 px-2 py-1 text-sm
                                      bg-white text-zinc-900
                                      dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
                        <button
                            type="button"
                            wire:click="crearClienteRapido"
                            class="inline-flex items-center rounded-md px-3 py-1.5 text-xs font-semibold
                                   bg-sky-600 text-white hover:bg-sky-700
                                   focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-1
                                   dark:focus:ring-offset-zinc-900">
                            Guardar
                        </button>
                    </div>
                    @error('nuevo_cliente_nombre') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Número y monto --}}
            <div class="grid gap-3 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-medium mb-1">Número</label>
                    <input type="text"
                           wire:model="numero"
                           maxlength="2"
                           class="w-full rounded-md border border-zinc-300 px-2 py-1 text-sm
                                  bg-white text-zinc-900
                                  dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
                    @error('numero') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium mb-1">Monto (Q)</label>
                    <input type="number"
                           wire:model="monto"
                           step="0.01"
                           min="0"
                           class="w-full rounded-md border border-zinc-300 px-2 py-1 text-sm
                                  bg-white text-zinc-900
                                  dark:bg-zinc-800 dark:border-zinc-600 dark:text-zinc-100">
                    @error('monto') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    type="button"
                    wire:click="registrarApuesta"
                    class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-semibold
                           bg-emerald-600 text-white hover:bg-emerald-700
                           focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2
                           dark:focus:ring-offset-zinc-900">
                    Registrar apuesta
                </button>
            </div>
        </div>

        {{-- Panel derecho: voucher (si existe) --}}
        <div class="border rounded-lg p-4 bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700 text-sm">
            <h2 class="text-sm font-semibold mb-2">
                Voucher de última apuesta
            </h2>

            @if(!empty($voucher ?? null))
                {{-- Aquí asumo que $voucher es un array/objeto con datos; ajusta según tu implementación --}}
                <div class="rounded-lg border border-dashed border-zinc-300 p-3 dark:border-zinc-600">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">
                        Ticket generado
                    </p>
                    <p class="text-sm font-semibold">
                        {{ $voucher['juego'] ?? '' }} - {{ $voucher['evento'] ?? '' }}
                    </p>
                    <p class="text-sm">
                        Cliente: {{ $voucher['cliente'] ?? 'N/A' }}
                    </p>
                    <p class="text-sm">
                        Número: <strong>{{ $voucher['numero'] ?? '' }}</strong>
                        &nbsp;|&nbsp;
                        Monto: Q{{ number_format($voucher['monto'] ?? 0, 2) }}
                    </p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                        Fecha: {{ $voucher['fecha'] ?? '' }}<br>
                        Atendido por: {{ $voucher['usuario'] ?? '' }}
                    </p>
                </div>
            @else
                <p class="text-xs text-zinc-500 dark:text-zinc-400">
                    Aún no se ha generado ningún voucher en esta sesión.
                    Registra una apuesta para ver el detalle aquí.
                </p>
            @endif
        </div>
    </div>

    {{-- Historial de últimas apuestas --}}
    <div class="border rounded-lg p-4 bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700 text-sm">
        <h2 class="text-sm font-semibold mb-2">
            Últimas apuestas
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-xs">
                <thead class="bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100">
                    <tr>
                        <th class="px-2 py-1 text-left">#</th>
                        <th class="px-2 py-1 text-left">Fecha/Hora</th>
                        <th class="px-2 py-1 text-left">Juego</th>
                        <th class="px-2 py-1 text-left">Evento</th>
                        <th class="px-2 py-1 text-left">Cliente</th>
                        <th class="px-2 py-1 text-right">Número</th>
                        <th class="px-2 py-1 text-right">Monto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 text-zinc-900 dark:text-zinc-100">
                    @forelse($apuestas as $apuesta)
                        <tr class="bg-white dark:bg-zinc-900">
                            <td class="px-2 py-1">
                                #{{ $apuesta->id }}
                            </td>
                            <td class="px-2 py-1">
                                {{ $apuesta->created_at }}
                            </td>
                            <td class="px-2 py-1">
                                {{ $apuesta->juego->nombre ?? '-' }}
                            </td>
                            <td class="px-2 py-1">
                                @if($apuesta->evento)
                                    {{ $apuesta->evento->fecha }}
                                    ({{ $apuesta->evento->indice_en_dia }})
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-2 py-1">
                                {{ $apuesta->clienteModel->nombre ?? $apuesta->cliente ?? '-' }}
                            </td>
                            <td class="px-2 py-1 text-right">
                                {{ str_pad($apuesta->numero, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-2 py-1 text-right">
                                Q{{ number_format($apuesta->monto, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white dark:bg-zinc-900">
                            <td colspan="7" class="px-2 py-3 text-center text-xs text-zinc-500 dark:text-zinc-400">
                                Aún no hay apuestas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

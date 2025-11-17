
<div class="p-4 space-y-6">
    <h1 class="text-xl font-semibold">Venta de tickets</h1>

    @if($mensaje)
        <div class="rounded border border-green-300 bg-green-100 px-3 py-2 text-sm text-green-800">
            {{ $mensaje }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Formulario --}}
        <form wire:submit.prevent="save" class="space-y-4 max-w-md">
            <div>
                <label class="block text-sm font-medium mb-1">Juego</label>
                <select wire:model="juego_id" class="w-full border rounded px-2 py-1">
                    @foreach($juegos as $juego)
                        <option value="{{ $juego->id }}">
                            {{ $juego->nombre }} (x{{ $juego->multiplicador }})
                        </option>
                    @endforeach
                </select>
                @error('juego_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
             <label class="block text-sm font-medium mb-1">Evento</label>
<select wire:model="evento_id" class="w-full border rounded px-2 py-1">
    <option value="">-- Selecciona evento --</option>
    @foreach($eventos as $evento)
        <option value="{{ $evento->id }}">
            {{ $evento->fecha }} - {{ $evento->juego->nombre ?? '' }} - Evento {{ $evento->indice_en_dia }}
        </option>
    @endforeach
</select>

</select>

                </select>
                @error('evento_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
               <div class="space-y-2">
    <div>
        <label class="block text-sm font-medium mb-1">Cliente</label>
        <select wire:model="cliente_id" class="w-full border rounded px-2 py-1">
            <option value="">-- Sin cliente --</option>
            @foreach($clientes as $c)
                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
            @endforeach
        </select>
        @error('cliente_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
    </div>

    {{-- Mini formulario para nuevo cliente --}}
    <details class="border rounded px-2 py-2 text-xs">
    <summary class="cursor-pointer select-none text-sm font-medium">
        + Registrar nuevo cliente
    </summary>

    <div class="mt-2 space-y-2">
        <div>
            <label class="block mb-0.5">Nombre</label>
            <input type="text" wire:model="nuevo_cliente_nombre" class="w-full border rounded px-2 py-1">
            @error('nuevo_cliente_nombre') <span class="text-[11px] text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-2">
            <div>
                <label class="block mb-0.5">Teléfono</label>
                <input type="text" wire:model="nuevo_cliente_telefono" class="w-full border rounded px-2 py-1">
                @error('nuevo_cliente_telefono') <span class="text-[11px] text-red-500">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block mb-0.5">Email</label>
                <input type="email" wire:model="nuevo_cliente_email" class="w-full border rounded px-2 py-1">
                @error('nuevo_cliente_email') <span class="text-[11px] text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block mb-0.5">Fecha de nacimiento</label>
            <input type="date" wire:model="nuevo_cliente_fecha_nacimiento" class="w-full border rounded px-2 py-1">
            @error('nuevo_cliente_fecha_nacimiento') <span class="text-[11px] text-red-500">{{ $message }}</span> @enderror
        </div>

        <button type="button"
                wire:click="crearCliente"
                class="mt-1 px-3 py-1 rounded bg-emerald-600 text-white text-xs">
            Guardar cliente y seleccionar
        </button>
    </div>
</details>
</div>

            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Número (00–99)</label>
                <input type="text" wire:model="numero" maxlength="2" class="w-full border rounded px-2 py-1">
                @error('numero') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Monto</label>
                <input type="number" step="0.01" wire:model="monto" class="w-full border rounded px-2 py-1">
                @error('monto') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white text-sm">
                Registrar apuesta
            </button>
        </form>

        {{-- Voucher --}}
        @if($voucher)
            <div class="max-w-md border rounded-lg p-4 bg-white shadow-sm dark:bg-zinc-900 dark:border-zinc-700">
                <h2 class="text-lg font-semibold mb-2">Voucher de Apuesta</h2>

                <div class="text-sm space-y-1">
                    <p><span class="font-semibold">Código:</span> {{ $voucher['id'] }}</p>
                    <p><span class="font-semibold">Fecha/Hora:</span> {{ $voucher['fecha'] }}</p>
                    <p><span class="font-semibold">Juego:</span> {{ $voucher['juego'] }}</p>
                    <p><span class="font-semibold">Evento:</span> {{ $voucher['evento'] }}</p>
                    <p><span class="font-semibold">Número:</span> {{ $voucher['numero'] }}</p>
                    <p><span class="font-semibold">Monto:</span> Q{{ number_format($voucher['monto'], 2) }}</p>
                    <p><span class="font-semibold">Multiplicador:</span> x{{ $voucher['multiplicador'] }}</p>
                    <p><span class="font-semibold">Posible premio:</span> Q{{ number_format($voucher['posible_premio'], 2) }}</p>
                    <p><span class="font-semibold">Cliente:</span> {{ $voucher['cliente'] ?? '-' }}</p>
                </div>
            </div>
        @endif
    </div>

    {{-- Últimas apuestas --}}
    <div>
        <h2 class="text-lg font-semibold mb-2">Últimas apuestas</h2>

        @if($apuestas->isEmpty())
            <p class="text-sm text-gray-500">Todavía no hay apuestas registradas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-2 py-1 text-left">Fecha</th>
                            <th class="border px-2 py-1 text-left">Juego</th>
                            <th class="border px-2 py-1 text-left">Evento</th>
                            <th class="border px-2 py-1 text-right">Número</th>
                            <th class="border px-2 py-1 text-right">Monto</th>
                            <th class="border px-2 py-1 text-left">Cliente</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($apuestas as $apuesta)
                            <tr>
                                <td class="border px-2 py-1">
                                    {{ $apuesta->created_at->format('Y-m-d H:i') }}
                                </td>
                                <td class="border px-2 py-1">
                                    {{ $apuesta->juego->nombre ?? '-' }}
                                </td>
                                <td class="border px-2 py-1">
                                    @if($apuesta->evento)
                                        Evento {{ $apuesta->evento->indice_en_dia }} {{ $apuesta->evento->fecha }} {{ $apuesta->evento->hora_programada }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="border px-2 py-1 text-right">
                                    {{ $apuesta->numero }}
                                </td>
                                <td class="border px-2 py-1 text-right">
                                    Q{{ number_format($apuesta->monto, 2) }}
                                </td>
                                <td class="border px-2 py-1">
                                    {{ $apuesta->cliente->nombre ?? $apuesta->cliente ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

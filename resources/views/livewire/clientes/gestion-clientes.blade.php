<div class="p-4 space-y-4">
    <h1 class="text-xl font-semibold">Gestión de clientes</h1>

    @if(session('mensaje'))
        <div class="rounded border border-green-300 bg-green-100 px-3 py-2 text-sm text-green-800">
            {{ session('mensaje') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Formulario crear/editar --}}
        <div class="lg:col-span-1 border rounded-lg p-4 bg-white dark:bg-zinc-900 dark:border-zinc-700">
            <h2 class="text-lg font-semibold mb-3">
                @if($modo === 'editar')
                    Editar cliente
                @else
                    Nuevo cliente
                @endif
            </h2>

            <form wire:submit.prevent="guardar" class="space-y-3 text-sm">
                <div>
                    <label class="block mb-0.5">Nombre</label>
                    <input type="text" wire:model="nombre" class="w-full border rounded px-2 py-1">
                    @error('nombre') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-0.5">Teléfono</label>
                    <input type="text" wire:model="telefono" class="w-full border rounded px-2 py-1">
                    @error('telefono') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-0.5">Email</label>
                    <input type="email" wire:model="email" class="w-full border rounded px-2 py-1">
                    @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-0.5">Fecha de nacimiento</label>
                    <input type="date" wire:model="fecha_nacimiento" class="w-full border rounded px-2 py-1">
                    @error('fecha_nacimiento') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="px-3 py-1.5 rounded bg-blue-600 text-white text-xs">
                        @if($modo === 'editar')
                            Guardar cambios
                        @else
                            Crear cliente
                        @endif
                    </button>

                    @if($modo === 'editar')
                        <button type="button" wire:click="cancelarEdicion"
                                class="px-3 py-1.5 rounded bg-gray-300 text-gray-800 text-xs">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabla de clientes --}}
        <div class="lg:col-span-2 border rounded-lg p-4 bg-white dark:bg-zinc-900 dark:border-zinc-700">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold">Listado de clientes</h2>
                <input
                    type="text"
                    wire:model="buscar"
                    placeholder="Buscar por nombre, email o teléfono..."
                    class="border rounded px-2 py-1 text-sm w-64"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-2 py-1 text-left">Nombre</th>
                            <th class="border px-2 py-1 text-left">Teléfono</th>
                            <th class="border px-2 py-1 text-left">Email</th>
                            <th class="border px-2 py-1 text-left">Fecha nacimiento</th>
                            <th class="border px-2 py-1 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $cliente)
                            <tr>
                                <td class="border px-2 py-1">
                                    {{ $cliente->nombre }}
                                </td>
                                <td class="border px-2 py-1">
                                    {{ $cliente->telefono ?? '-' }}
                                </td>
                                <td class="border px-2 py-1">
                                    {{ $cliente->email ?? '-' }}
                                </td>
                                <td class="border px-2 py-1">
                                    {{ $cliente->fecha_nacimiento ? $cliente->fecha_nacimiento->format('Y-m-d') : '-' }}
                                </td>
                                <td class="border px-2 py-1">
                                    <div class="flex gap-2">
                                        <button
                                            wire:click="seleccionarCliente({{ $cliente->id }})"
                                            class="px-2 py-1 rounded bg-amber-500 text-white text-xs"
                                        >
                                            Editar
                                        </button>
                                        <button
                                            wire:click="eliminar({{ $cliente->id }})"
                                            onclick="return confirm('¿Seguro que deseas eliminar este cliente?')"
                                            class="px-2 py-1 rounded bg-red-600 text-white text-xs"
                                        >
                                            Borrar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border px-2 py-3 text-center text-gray-500">
                                    No hay clientes registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $clientes->links() }}
            </div>
        </div>
    </div>
</div>

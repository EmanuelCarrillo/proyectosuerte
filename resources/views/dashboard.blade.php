<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        {{-- Resumen del día --}}
        <div class="space-y-2">
            <h1 class="text-xl font-semibold">
                Resumen del día {{ $hoy ?? now()->toDateString() }}
            </h1>

            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                {{-- Total vendido hoy --}}
                <div class="rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-900">
                    <div class="text-xs uppercase tracking-wide text-neutral-500">
                        Total vendido hoy
                    </div>
                    <div class="mt-2 text-2xl font-semibold">
                        Q{{ number_format($ventasDia ?? 0, 2) }}
                    </div>
                    <p class="mt-1 text-xs text-neutral-500">
                        Suma de todos los boletos vendidos en la fecha actual.
                    </p>
                </div>

                {{-- Total pagado hoy --}}
                <div class="rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-900">
                    <div class="text-xs uppercase tracking-wide text-neutral-500">
                        Total pagado hoy
                    </div>
                    <div class="mt-2 text-2xl font-semibold">
                        Q{{ number_format($pagosDia ?? 0, 2) }}
                    </div>
                    <p class="mt-1 text-xs text-neutral-500">
                        Total de premios cobrados y pagados en la fecha actual.
                    </p>
                </div>

                {{-- Cantidad de apuestas de hoy --}}
                <div class="rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-900">
                    <div class="text-xs uppercase tracking-wide text-neutral-500">
                        Apuestas de hoy
                    </div>
                    <div class="mt-2 text-2xl font-semibold">
                        {{ $apuestasDia ?? 0 }}
                    </div>
                    <p class="mt-1 text-xs text-neutral-500">
                        Número de apuestas registradas en la fecha actual.
                    </p>
                </div>
            </div>
        </div>
       
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>
    </div>
</x-layouts.app>

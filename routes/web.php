<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Livewire\Ventas\VentaTickets; 
use App\Livewire\Reportes\LogsVentas;
use App\Livewire\Eventos\GestionEventos;
use App\Livewire\Cobros\GestionCobros;
use App\Livewire\Clientes\GestionClientes;
use App\Models\Apuesta;

Route::middleware(['auth'])->group(function () {
   

    Route::get('/clientes', GestionClientes::class)
       ->name('clientes.index');
});


Route::middleware(['auth'])->group(function () {
    // ...
    Route::get('/cobros', GestionCobros::class)->name('cobros.index');
});

Route::middleware(['auth'])->group(function () {

Route::get('/eventos', GestionEventos::class)->name('eventos.index');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/logs', LogsVentas::class)->name('logs.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/ventas/tickets', VentaTickets::class)
        ->name('ventas.tickets');
});

Route::get('/', function () {
    return view('welcome');
})->name('home');



Route::get('/dashboard', function () {
    $hoy = now()->toDateString();

    // Total vendido hoy (suma de montos de apuestas creadas hoy)
    $ventasDia = Apuesta::whereDate('created_at', $hoy)->sum('monto');

    // Total pagado hoy (suma de pagos hechos hoy)
    $pagosDia = Apuesta::where('pagada', true)
        ->whereDate('fecha_cobro', $hoy)
        ->sum('monto_pagado');

    // Cantidad de apuestas creadas hoy (opcional)
    $apuestasDia = Apuesta::whereDate('created_at', $hoy)->count();

    return view('dashboard', compact('hoy', 'ventasDia', 'pagosDia', 'apuestasDia'));
})->middleware(['auth'])->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

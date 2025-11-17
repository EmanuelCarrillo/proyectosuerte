<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs_transacciones', function (Blueprint $table) {
            $table->id();

            $table->string('tipo'); // venta, pago, etc.
            $table->unsignedBigInteger('apuesta_id')->nullable();
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->decimal('monto', 10, 2)->nullable();
            $table->text('descripcion')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs_transacciones');
    }
};

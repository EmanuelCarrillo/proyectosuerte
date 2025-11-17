<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apuestas', function (Blueprint $table) {
            $table->boolean('pagada')
                ->default(false)
                ->after('cliente');

            $table->timestamp('fecha_cobro')
                ->nullable()
                ->after('pagada');

            $table->decimal('monto_pagado', 10, 2)
                ->nullable()
                ->after('fecha_cobro');
        });
    }

    public function down(): void
    {
        Schema::table('apuestas', function (Blueprint $table) {
            $table->dropColumn(['pagada', 'fecha_cobro', 'monto_pagado']);
        });
    }
};

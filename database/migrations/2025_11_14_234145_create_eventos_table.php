<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('juego_id')->constrained('juegos')->cascadeOnDelete();
            $table->date('fecha');
            $table->unsignedTinyInteger('indice_en_dia'); // 1,2,3...
            $table->time('hora_programada')->nullable();
            $table->string('estado')->default('abierto'); // abierto | cerrado
            $table->unsignedTinyInteger('numero_ganador')->nullable();
            $table->timestamp('cierre_ts')->nullable();
            $table->timestamps();

            $table->unique(['juego_id', 'fecha', 'indice_en_dia']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apuestas', function (Blueprint $table) {
            $table->foreignId('evento_id')
                ->nullable()
                ->after('juego_id')
                ->constrained('eventos')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('apuestas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('evento_id');
        });
    }
};

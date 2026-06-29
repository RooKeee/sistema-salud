<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estadisticas_historicas', function (Blueprint $table) {
            $table->id();
            $table->integer('anio');
            $table->string('periodo');        // mensual, bimestral, cuatrimestral, general
            $table->integer('mes_inicio');    // mes de inicio del periodo (1-12)
            $table->integer('mes_fin');       // mes de fin del periodo (1-12)
            $table->json('datos');            // snapshot de todos los contadores
            $table->string('borrado_por')->nullable(); // nombre del usuario que borró
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadisticas_historicas');
    }
};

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
            $table->string('periodo', 20); // ej: "ENE-ABR-2025"
            
            // totales de atenciones medicas
            $table->integer('total_atenciones')->default(0);
            $table->integer('atenciones_primera_vez')->default(0); // primera vez
            $table->integer('atenciones_subsecuentes')->default(0); // ya vinieron antes
            $table->integer('con_receta')->default(0); // cuantas tuvieron receta
            $table->integer('con_justificante')->default(0); // cuantas tuvieron justificante
            
            // totales de nutricion
            $table->integer('total_consultas_nutricionales')->default(0);
            $table->integer('nutricionales_primera_vez')->default(0);
            $table->integer('nutricionales_subsecuentes')->default(0);
            
            // totales de planificacion familiar
            $table->integer('total_planificacion_familiar')->default(0);
            $table->integer('planificacion_primera_vez')->default(0);
            $table->integer('planificacion_subsecuentes')->default(0);
            
            // datos en formato json para guardar top 5 carreras, top 10 medicamentos, etc
            $table->json('top_carreras_atenciones')->nullable();
            $table->json('top_medicamentos_recetados')->nullable();
            
            // ruta del pdf consolidado con todo el cuatrimestre
            $table->string('pdf_consolidado_ruta', 255)->nullable();
            
            $table->timestamps();
            
            $table->index('periodo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadisticas_historicas');
    }
};

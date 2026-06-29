<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultas_nutricionales', function (Blueprint $table) {
            $table->id();
            $table->morphs('paciente');
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->dateTime('fecha');
            $table->string('motivo', 300)->nullable();
            // datos antropometricos opcionales
            $table->decimal('peso', 5, 2)->nullable();        // kg
            $table->decimal('talla', 5, 2)->nullable();       // cm
            $table->decimal('imc', 5, 2)->nullable();         // calculado automatico
            $table->decimal('grasa_corporal', 5, 2)->nullable(); // %
            $table->decimal('musculo', 5, 2)->nullable();     // %
            $table->decimal('agua_corporal', 5, 2)->nullable(); // %
            $table->decimal('grasa_visceral', 5, 2)->nullable();
            $table->decimal('edad_metabolica', 5, 2)->nullable();
            // plan nutricional
            $table->string('plan_nutricional_pdf')->nullable(); // ruta del PDF subido
            $table->string('plan_nutricional_nombre')->nullable(); // nombre original
            // notas
            $table->text('observaciones')->nullable();
            $table->boolean('es_subsecuente')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultas_nutricionales');
    }
};

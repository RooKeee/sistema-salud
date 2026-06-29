<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            
            // paciente (alumno o empleado)
            $table->string('paciente_type');
            $table->unsignedBigInteger('paciente_id');
            
            // quien agendo la cita
            $table->unsignedBigInteger('usuario_id');
            
            $table->dateTime('fecha_hora'); // cuando es la cita
            $table->enum('tipo_cita', ['medica', 'nutricional', 'planificacion_familiar']); // que tipo de cita
            $table->boolean('es_subsecuente')->default(false); // si ya vino antes
            $table->text('motivo')->nullable(); // para que viene
            
            // control de correos automaticos
            $table->boolean('recordatorio_hoy_enviado')->default(false); // ya se envio el recordatorio?
            $table->dateTime('fecha_envio_recordatorio')->nullable(); // cuando se envio
            
            $table->timestamps();
            
            $table->index(['paciente_type', 'paciente_id']);
            $table->index('usuario_id');
            $table->index('fecha_hora');
            $table->index('tipo_cita');
            
            $table->foreign('usuario_id')->references('id')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planificacion_familiar', function (Blueprint $table) {
            $table->id();
            
            // paciente
            $table->string('paciente_type');
            $table->unsignedBigInteger('paciente_id');
            
            // quien atendio (doctora o enfermera)
            $table->unsignedBigInteger('usuario_id');
            
            $table->dateTime('fecha');
            $table->enum('metodo_anticonceptivo', [
                'Inyección',
                'Píldoras',
                'Condones',
                'DIU',
                'Implante',
                'Parche',
                'Otro'
            ]); // que metodo se le dio
            $table->integer('cantidad')->nullable(); // cuantos se entregaron
            $table->boolean('es_subsecuente')->default(false);
            $table->text('observaciones')->nullable();
            
            $table->timestamps();
            
            $table->index(['paciente_type', 'paciente_id']);
            $table->index('usuario_id');
            $table->index('fecha');
            
            $table->foreign('usuario_id')->references('id')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planificacion_familiar');
    }
};

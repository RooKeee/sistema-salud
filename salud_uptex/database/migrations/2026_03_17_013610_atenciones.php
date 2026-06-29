<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atenciones', function (Blueprint $table) {
            $table->id();
            
            // esto es para relacionar con alumnos o empleados (polimorfico)
            $table->string('paciente_type'); // que tipo de paciente es
            $table->unsignedBigInteger('paciente_id'); // el id del paciente
            
            // quien atendio (doctora o enfermera)
            $table->unsignedBigInteger('usuario_id');
            
            $table->dateTime('fecha'); // cuando fue la atencion
            $table->text('motivo')->nullable(); // por que vino
            $table->text('tratamiento_basico')->nullable(); // que se le dio
            $table->text('observaciones')->nullable(); // notas extra
            
            // los 3 checkboxes principales
            $table->boolean('es_subsecuente')->default(false); // ya vino antes?
            $table->boolean('es_justificante')->default(false); // necesita justificante?
            $table->boolean('genera_receta')->default(false); // se genera receta?
            
            // estos campos solo se llenan si genera_receta es true
            $table->text('diagnostico')->nullable();
            $table->integer('edad')->nullable();
            $table->enum('sexo', ['M', 'F'])->nullable();
            $table->decimal('peso', 5, 2)->nullable();
            $table->decimal('talla', 5, 2)->nullable();
            $table->string('fc', 20)->nullable(); // frecuencia cardiaca
            $table->string('ta', 20)->nullable(); // tension arterial
            $table->decimal('temperatura', 4, 1)->nullable();
            $table->integer('sato2')->nullable(); // saturacion de oxigeno
            $table->text('indicaciones_generales')->nullable(); // como tomar los medicamentos
            
            $table->timestamps();
            
            // indices para buscar mas rapido
            $table->index(['paciente_type', 'paciente_id']);
            $table->index('usuario_id');
            $table->index('fecha');
            $table->index('es_subsecuente');
            $table->index('es_justificante');
            
            // relacion con usuarios
            $table->foreign('usuario_id')->references('id')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atenciones');
    }
};

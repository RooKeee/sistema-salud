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
            
            // paciente
            $table->string('paciente_type');
            $table->unsignedBigInteger('paciente_id');
            
            // nutriologa que atendio
            $table->unsignedBigInteger('nutriologa_id');
            
            $table->dateTime('fecha');
            $table->text('motivo')->nullable(); // por que viene
            $table->boolean('es_subsecuente')->default(false);
            
            // datos del paciente (peso y talla son obligatorios)
            $table->decimal('peso', 5, 2); // en kg
            $table->decimal('talla', 5, 2); // en metros
            $table->text('composicion_corporal')->nullable(); // masa muscular, grasa, etc (opcional)
            
            $table->text('observaciones')->nullable();
            $table->string('pdf_dieta_ruta', 255)->nullable(); // ruta del pdf (solo 1 por paciente)
            
            $table->timestamps();
            
            $table->index(['paciente_type', 'paciente_id']);
            $table->index('nutriologa_id');
            $table->index('fecha');
            
            $table->foreign('nutriologa_id')->references('id')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultas_nutricionales');
    }
};

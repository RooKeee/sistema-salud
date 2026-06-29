<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes_nutricion', function (Blueprint $table) {
            $table->id();
            $table->string('paciente_type')->nullable();
            $table->unsignedBigInteger('paciente_id')->nullable();
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->string('nombre_completo', 150);
            $table->string('matricula_o_num', 50)->nullable();
            $table->string('tipo_paciente')->default('alumno');
            $table->string('objetivo_nutricional')->nullable();
            $table->string('alergias')->nullable();
            $table->string('tipo_dieta')->nullable();
            $table->text('notas')->nullable();
            $table->string('plan_pdf')->nullable();
            $table->string('plan_nombre')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes_nutricion');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('matricula', 20)->unique(); // llave unica del alumno
            $table->string('nombre_completo', 150);
            $table->string('correo_institucional', 100)->unique(); // @uptex.edu.mx
            $table->string('carrera', 100);
            $table->boolean('activo')->default(true); // por si se da de baja
            $table->timestamps();
            
            // para buscar rapido por matricula o correo
            $table->index('matricula');
            $table->index('correo_institucional');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};

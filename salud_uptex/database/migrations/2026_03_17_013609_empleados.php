<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('num_empleado', 20)->unique(); // numero de empleado
            $table->string('nombre_completo', 150);
            $table->string('correo_institucional', 100)->unique();
            $table->enum('tipo_empleado', ['profesor', 'administrativo', 'directivo']); // que tipo de empleado es
            $table->string('area_departamento', 100); // donde trabaja
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            $table->index('num_empleado');
            $table->index('correo_institucional');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};

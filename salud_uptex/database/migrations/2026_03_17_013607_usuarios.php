<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('usuario', 50)->unique(); // para login
            $table->string('password');
            $table->enum('rol', ['administrador', 'doctora', 'enfermera', 'nutriologa']); // los 4 tipos de usuario
            $table->boolean('activo')->default(true); // para dar de baja sin borrar
            $table->unsignedBigInteger('created_by')->nullable(); // quien lo creo
            $table->unsignedBigInteger('updated_by')->nullable(); // quien lo modifico
            $table->timestamps();
            
            // indices para busquedas rapidas
            $table->index('usuario');
            $table->index('rol');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};

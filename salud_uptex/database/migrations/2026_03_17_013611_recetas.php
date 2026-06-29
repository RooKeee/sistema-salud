<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receta_medicamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('atencion_id'); // de que atencion es
            $table->unsignedBigInteger('medicamento_id'); // que medicamento se receto
            $table->integer('orden')->default(1); // orden en la receta (1, 2, 3...)
            $table->string('dosis_prescrita', 100)->nullable(); // ej: "1 tableta"
            $table->string('frecuencia_dosis', 100)->nullable(); // ej: "3 veces al dia"
            $table->string('via_administracion', 50)->nullable(); // oral, inyectable, topica
            $table->timestamps();
            
            // si se borra la atencion, se borran sus medicamentos (cascade)
            $table->foreign('atencion_id')->references('id')->on('atenciones')->onDelete('cascade');
            $table->foreign('medicamento_id')->references('id')->on('medicamentos');
            
            $table->index('atencion_id');
            $table->index('medicamento_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receta_medicamentos');
    }
};

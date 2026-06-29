<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atenciones', function (Blueprint $table) {
            $table->foreignId('medicamento_basico_id')
                  ->nullable()
                  ->after('tratamiento_basico')
                  ->constrained('medicamentos')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('atenciones', function (Blueprint $table) {
            $table->dropForeign(['medicamento_basico_id']);
            $table->dropColumn('medicamento_basico_id');
        });
    }
};
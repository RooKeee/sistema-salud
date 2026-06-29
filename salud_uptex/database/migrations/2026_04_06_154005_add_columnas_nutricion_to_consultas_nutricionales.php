<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultas_nutricionales', function (Blueprint $table) {
            $table->decimal('imc', 5, 2)->nullable()->after('talla');
            $table->decimal('grasa_corporal', 5, 2)->nullable()->after('imc');
            $table->decimal('musculo', 5, 2)->nullable()->after('grasa_corporal');
            $table->string('plan_nutricional_pdf')->nullable()->after('musculo');
            $table->string('plan_nutricional_nombre')->nullable()->after('plan_nutricional_pdf');
            $table->renameColumn('nutriologa_id', 'usuario_id');
        });
    }

    public function down(): void
    {
        Schema::table('consultas_nutricionales', function (Blueprint $table) {
            $table->dropColumn(['imc', 'grasa_corporal', 'musculo', 'plan_nutricional_pdf', 'plan_nutricional_nombre']);
            $table->renameColumn('usuario_id', 'nutriologa_id');
        });
    }
};
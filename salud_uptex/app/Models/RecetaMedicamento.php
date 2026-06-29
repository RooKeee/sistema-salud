<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaMedicamento extends Model
{
    use HasFactory;

    protected $table = 'receta_medicamentos';

    protected $fillable = [
        'atencion_id',
        'medicamento_id',
        'orden',
        'dosis_prescrita',
        'frecuencia_dosis',
        'via_administracion',
    ];

    // de que atencion es
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'atencion_id');
    }

    // que medicamento es
    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class, 'medicamento_id');
    }
}

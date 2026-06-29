<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    protected $table = 'medicamentos';

    protected $fillable = [
        'nombre',
        'generico',
        'presentacion',
        'gramaje',
        'mililitros',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function atenciones()
    {
        return $this->hasMany(RecetaMedicamento::class, 'medicamento_id');
    }
}

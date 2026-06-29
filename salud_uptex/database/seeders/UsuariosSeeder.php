<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        // los 4 usuarios iniciales del sistema
        
        Usuario::create([
            'nombre' => 'Administrador',
            'usuario' => 'admin',
            'password' => Hash::make('admin123'), // cambiar en produccion
            'rol' => 'administrador',
            'activo' => true,
        ]);

        Usuario::create([
            'nombre' => 'Doctora',
            'usuario' => 'doctora',
            'password' => Hash::make('doctora123'), // cambiar en produccion
            'rol' => 'doctora',
            'activo' => true,
        ]);

        Usuario::create([
            'nombre' => 'Enfermera',
            'usuario' => 'enfermera',
            'password' => Hash::make('enfermera123'), // cambiar en produccion
            'rol' => 'enfermera',
            'activo' => true,
        ]);

        Usuario::create([
            'nombre' => 'Nutriologa',
            'usuario' => 'nutriologa',
            'password' => Hash::make('nutriologa123'), // cambiar en produccion
            'rol' => 'nutriologa',
            'activo' => true,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // llamar a los seeders en orden
        $this->call([
            UsuariosSeeder::class,
            MedicamentosSeeder::class,
        ]);
    }
}

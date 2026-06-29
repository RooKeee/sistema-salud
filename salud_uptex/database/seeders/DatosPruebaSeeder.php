<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatosPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $tipo = 'App\\Models\\Alumno';

        $alumnos = [
            ['matricula' => '241740224', 'nombre_completo' => 'Castro Madrid Xóchitl',           'correo_institucional' => '241740224@uptexcoco.edu.mx', 'carrera' => 'ISC', 'activo' => 1],
            ['matricula' => '231610018', 'nombre_completo' => 'Coria García Alexa',              'correo_institucional' => '231610018@uptexcoco.edu.mx', 'carrera' => 'ISC', 'activo' => 1],
            ['matricula' => '241720011', 'nombre_completo' => 'Ramírez Villavicencio María',      'correo_institucional' => '241720011@uptexcoco.edu.mx', 'carrera' => 'IIN', 'activo' => 1],
            ['matricula' => '241210007', 'nombre_completo' => 'Botello Tamayo María Fernanda',    'correo_institucional' => '241210007@uptexcoco.edu.mx', 'carrera' => 'IIA', 'activo' => 1],
            ['matricula' => '231620122', 'nombre_completo' => 'González Paros Aldana',           'correo_institucional' => '231620122@uptexcoco.edu.mx', 'carrera' => 'IIN', 'activo' => 1],
            ['matricula' => '231610149', 'nombre_completo' => 'Palomo Basurto Amhí',             'correo_institucional' => '231610149@uptexcoco.edu.mx', 'carrera' => 'ISC', 'activo' => 1],
            ['matricula' => '241740017', 'nombre_completo' => 'Salinas Esteban Beetzy',          'correo_institucional' => '241740017@uptexcoco.edu.mx', 'carrera' => 'ISC', 'activo' => 1],
            ['matricula' => '252910198', 'nombre_completo' => 'Ramírez Navarrete Omari Fabián',  'correo_institucional' => '252910198@uptexcoco.edu.mx', 'carrera' => 'IIA', 'activo' => 1],
            ['matricula' => '231640219', 'nombre_completo' => 'Vicepérez Esmeralda Guadalupe',   'correo_institucional' => '231640219@uptexcoco.edu.mx', 'carrera' => 'ILA', 'activo' => 1],
            ['matricula' => '231640302', 'nombre_completo' => 'Valencia Rodríguez Ingrid Aleny', 'correo_institucional' => '231640302@uptexcoco.edu.mx', 'carrera' => 'ILA', 'activo' => 1],
            ['matricula' => '231610122', 'nombre_completo' => 'González Pañar Adriana',          'correo_institucional' => '231610122@uptexcoco.edu.mx', 'carrera' => 'ISC', 'activo' => 1],
            ['matricula' => '231610167', 'nombre_completo' => 'Méndez Vázquez Alejandria A.',    'correo_institucional' => '231610167@uptexcoco.edu.mx', 'carrera' => 'ISC', 'activo' => 1],
            ['matricula' => '231610011', 'nombre_completo' => 'Hernández González Brenda J.',    'correo_institucional' => '231610011@uptexcoco.edu.mx', 'carrera' => 'ISC', 'activo' => 1],
            ['matricula' => '231810045', 'nombre_completo' => 'Torres Medina Luis Enrique',      'correo_institucional' => '231810045@uptexcoco.edu.mx', 'carrera' => 'IGE', 'activo' => 1],
            ['matricula' => '241630088', 'nombre_completo' => 'Flores Vega Paola Itzel',         'correo_institucional' => '241630088@uptexcoco.edu.mx', 'carrera' => 'ILA', 'activo' => 1],
            ['matricula' => '231910033', 'nombre_completo' => 'Morales Sánchez Diego Armando',   'correo_institucional' => '231910033@uptexcoco.edu.mx', 'carrera' => 'IGE', 'activo' => 1],
        ];

        $ids = [];
        foreach ($alumnos as $alumno) {
            $alumno['created_at'] = now();
            $alumno['updated_at'] = now();
            $ids[$alumno['matricula']] = DB::table('alumnos')->insertGetId($alumno);
        }

        $h = fn($fecha, $hora, $min) => Carbon::parse($fecha)->setTime($hora, $min);

        // -------------------------------------------------------
        // 2 planificaciones familiares
        // -------------------------------------------------------
        $planificaciones = [
            [$ids['241740224'], 6, $h('2026-05-06',  9, 20), 'Inyección', 1, 0],
            [$ids['231610018'], 6, $h('2026-05-07', 10, 15), 'Parche',    1, 0],
        ];

        foreach ($planificaciones as $p) {
            DB::table('planificacion_familiar')->insert([
                'paciente_type'         => $tipo,
                'paciente_id'           => $p[0],
                'usuario_id'            => $p[1],
                'fecha'                 => $p[2],
                'metodo_anticonceptivo' => $p[3],
                'cantidad'              => $p[4],
                'es_subsecuente'        => $p[5],
                'observaciones'         => null,
                'created_at'            => $p[2],
                'updated_at'            => $p[2],
            ]);
        }

        // -------------------------------------------------------
        // 10 atenciones medicas
        // jazmín id 6 (doctora) | ana karen id 5 (enfermera)
        // -------------------------------------------------------
        $atenciones = [
            [$ids['231810045'], 6, $h('2026-05-06',  9, 30), 'Dolor de cabeza',     'M', 21, 70.0, 172.0, '120/80', 36.5, 98, 0, 1,  'Reposo y abundante agua'],
            [$ids['241630088'], 5, $h('2026-05-06', 10, 45), 'Gripe con fiebre',     'F', 19, 56.0, 157.0, '110/70', 38.1, 96, 0, 23, 'Tomar cada 8 horas'],
            [$ids['231910033'], 6, $h('2026-05-06', 12,  0), 'Dolor muscular',       'M', 22, 75.0, 176.0, '125/82', 36.7, 99, 0, 6,  'Aplicar frío y reposo'],
            [$ids['252910198'], 5, $h('2026-05-06', 14, 20), 'Náuseas y mareos',     'M', 20, 68.0, 170.0, '118/78', 36.4, 97, 0, 8,  'Evitar comidas grasosas'],
            [$ids['231640219'], 6, $h('2026-05-07',  9, 10), 'Dolor de garganta',    'F', 23, 60.0, 162.0, '112/72', 37.2, 98, 0, 3,  'Completar el tratamiento'],
            [$ids['231640302'], 5, $h('2026-05-07', 10, 30), 'Alergia respiratoria', 'F', 22, 58.0, 159.0, '108/68', 36.6, 97, 0, 10, 'Una tableta por la noche'],
            [$ids['231610122'], 6, $h('2026-05-07', 12, 15), 'Dolor abdominal',      'F', 21, 55.0, 155.0, '110/70', 36.5, 98, 0, 64, 'Tomar después de alimentos'],
            [$ids['241720011'], 5, $h('2026-05-07', 14,  0), 'Fiebre moderada',      'F', 20, 62.0, 161.0, '115/75', 38.4, 96, 0, 23, 'Reposo en cama'],
            [$ids['231610167'], 6, $h('2026-05-08',  9, 45), 'Tos con flemas',       'F', 24, 64.0, 163.0, '120/80', 36.8, 97, 0, 2,  'Tomar cada 6 horas'],
            [$ids['231610011'], 5, $h('2026-05-08', 11, 20), 'Dolor articular',      'F', 22, 57.0, 158.0, '112/72', 36.5, 98, 0, 6,  'Antiinflamatorio 5 días'],
        ];

        foreach ($atenciones as $a) {
            DB::table('atenciones')->insert([
                'paciente_type'         => $tipo,
                'paciente_id'           => $a[0],
                'usuario_id'            => $a[1],
                'fecha'                 => $a[2],
                'motivo'                => $a[3],
                'sexo'                  => $a[4],
                'edad'                  => $a[5],
                'peso'                  => $a[6],
                'talla'                 => $a[7],
                'ta'                    => $a[8],
                'temperatura'           => $a[9],
                'sato2'                 => $a[10],
                'es_subsecuente'        => 0,
                'es_justificante'       => $a[11],
                'medicamento_basico_id' => $a[12],
                'tratamiento_basico'    => $a[13],
                'genera_receta'         => 0,
                'created_at'            => $a[2],
                'updated_at'            => $a[2],
            ]);
        }

        // -------------------------------------------------------
        // 3 consultas nutricionales
        // -------------------------------------------------------
        $consultas = [
            [$ids['241630088'], 4, $h('2026-05-06', 13,  0), 'Control de peso',  58.0, 157.0, 28.5, 35.2],
            [$ids['231810045'], 4, $h('2026-05-07', 13, 30), 'Pérdida de peso',  70.0, 172.0, 18.2, 42.1],
            [$ids['231910033'], 4, $h('2026-05-08', 13,  0), 'Dieta balanceada', 68.0, 170.0, 17.8, 41.3],
        ];

        foreach ($consultas as $c) {
            $tallaMts = $c[5] / 100;
            $imc = round($c[4] / ($tallaMts * $tallaMts), 2);
            DB::table('consultas_nutricionales')->insert([
                'paciente_type'  => $tipo,
                'paciente_id'    => $c[0],
                'usuario_id'     => $c[1],
                'fecha'          => $c[2],
                'motivo'         => $c[3],
                'es_subsecuente' => 0,
                'peso'           => $c[4],
                'talla'          => $c[5],
                'imc'            => $imc,
                'grasa_corporal' => $c[6],
                'musculo'        => $c[7],
                'created_at'     => $c[2],
                'updated_at'     => $c[2],
            ]);
        }

        echo "Listo!\n";
        echo "Alumnos: "                 . count($alumnos)         . "\n";
        echo "Planificaciones: "         . count($planificaciones)  . "\n";
        echo "Atenciones medicas: "      . count($atenciones)       . "\n";
        echo "Consultas nutricionales: " . count($consultas)        . "\n";
    }
}

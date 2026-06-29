<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Alumno;
use App\Models\Empleado;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsuarios = Usuario::where('rol', '!=', 'administrador')->where('activo', true)->count();
        $doctoras      = Usuario::where('rol', 'doctora')->where('activo', true)->count();
        $enfermeras    = Usuario::where('rol', 'enfermera')->where('activo', true)->count();
        $nutriologas   = Usuario::where('rol', 'nutriologa')->where('activo', true)->count();

        return view('admin.dashboard', compact('totalUsuarios', 'doctoras', 'enfermeras', 'nutriologas'));
    }

    public function usuarios()
    {
        $usuarios = Usuario::where('rol', '!=', 'administrador')->orderBy('nombre')->get();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function crearUsuario()
    {
        return view('admin.usuarios.crear');
    }

    public function guardarUsuario(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:100',
            'usuario'  => 'required|string|max:50|unique:usuarios,usuario',
            'password' => 'required|string|min:6',
            'rol'      => 'required|in:doctora,enfermera,nutriologa',
        ]);

        Usuario::create([
            'nombre'     => $request->nombre,
            'usuario'    => $request->usuario,
            'password'   => Hash::make($request->password),
            'rol'        => $request->rol,
            'activo'     => true,
            'created_by' => session('usuario_id'),
        ]);

        return redirect()->route('admin.usuarios')->with('success', 'Usuario creado correctamente.');
    }

    public function editarUsuario($id)
    {
        $usuario = Usuario::where('id', $id)->where('rol', '!=', 'administrador')->firstOrFail();
        return view('admin.usuarios.editar', compact('usuario'));
    }

    public function actualizarUsuario(Request $request, $id)
    {
        $usuario = Usuario::where('id', $id)->where('rol', '!=', 'administrador')->firstOrFail();

        $request->validate([
            'nombre'   => 'required|string|max:100',
            'usuario'  => 'required|string|max:50|unique:usuarios,usuario,' . $id,
            'rol'      => 'required|in:doctora,enfermera,nutriologa',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'password.min'       => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $datos = [
            'nombre'     => $request->nombre,
            'usuario'    => $request->usuario,
            'rol'        => $request->rol,
            'updated_by' => session('usuario_id'),
        ];

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $usuario->update($datos);

        return redirect()->route('admin.usuarios')->with('success', 'Usuario actualizado correctamente.');
    }

    public function darDeBaja($id)
    {
        if ($id == session('usuario_id')) {
            return redirect()->back()->with('error', 'No puedes darte de baja a ti mismo.');
        }

        $usuario = Usuario::where('id', $id)->where('rol', '!=', 'administrador')->firstOrFail();
        $usuario->update(['activo' => false, 'updated_by' => session('usuario_id')]);

        return redirect()->route('admin.usuarios')->with('success', 'Usuario dado de baja correctamente.');
    }

    public function cambiarPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:6',
        ]);

        $usuario = Usuario::where('id', $id)->where('rol', '!=', 'administrador')->firstOrFail();
        $usuario->update(['password' => Hash::make($request->password)]);

        return redirect()->route('admin.usuarios')->with('success', 'Contrasena actualizada correctamente.');
    }

    public function importar()
    {
        // contar registros actuales
        $totalAlumnos   = Alumno::where('activo', true)->count();
        $totalEmpleados = Empleado::count();
        return view('admin.importar', compact('totalAlumnos', 'totalEmpleados'));
    }

    public function importarAlumnos(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $archivo     = $request->file('archivo');
            $spreadsheet = IOFactory::load($archivo->getPathname());
            $hoja        = $spreadsheet->getActiveSheet();
            $filas       = $hoja->toArray();

            if (empty($filas)) {
                return redirect()->route('admin.importar')->with('error', 'El archivo esta vacio.');
            }

            // primera fila son los encabezados
            $encabezados = array_map('strtolower', array_map('trim', $filas[0]));

            // verificar columnas requeridas
            $requeridas = ['matricula', 'nombre_completo', 'correo_institucional', 'carrera'];
            $faltantes  = array_diff($requeridas, $encabezados);

            if (!empty($faltantes)) {
                return redirect()->route('admin.importar')
                    ->with('error', 'Faltan columnas en el Excel: ' . implode(', ', $faltantes));
            }

            // mapear indices de columnas
            $idx = array_flip($encabezados);

            $importados = 0;
            $errores    = 0;
            $detalle    = [];

            // procesar filas desde la segunda
            for ($i = 1; $i < count($filas); $i++) {
                $fila = $filas[$i];

                // saltar filas vacias
                if (empty(array_filter($fila))) continue;

                $matricula  = trim($fila[$idx['matricula']] ?? '');
                $nombre     = trim($fila[$idx['nombre_completo']] ?? '');
                $correo     = trim($fila[$idx['correo_institucional']] ?? '');
                $carrera    = trim($fila[$idx['carrera']] ?? '');

                // validar datos basicos
                if (empty($matricula) || empty($nombre) || empty($correo) || empty($carrera)) {
                    $errores++;
                    $detalle[] = "Fila " . ($i + 1) . ": datos incompletos";
                    continue;
                }

                // validar dominio institucional
                if (!str_ends_with($correo, '@uptex.edu.mx')) {
                    $errores++;
                    $detalle[] = "Fila " . ($i + 1) . ": correo invalido ($correo)";
                    continue;
                }

                // insertar o actualizar por matricula
                Alumno::updateOrCreate(
                    ['matricula' => $matricula],
                    [
                        'nombre_completo'       => $nombre,
                        'correo_institucional'  => $correo,
                        'carrera'               => $carrera,
                        'activo'                => true,
                    ]
                );

                $importados++;
            }

            $mensaje = "Importacion completada: $importados alumnos importados.";
            if ($errores > 0) {
                $mensaje .= " $errores filas con error.";
            }

            return redirect()->route('admin.importar')->with('success', $mensaje);

        } catch (\Exception $e) {
            return redirect()->route('admin.importar')
                ->with('error', 'Error al leer el archivo: ' . $e->getMessage());
        }
    }

    public function importarEmpleados(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $archivo     = $request->file('archivo');
            $spreadsheet = IOFactory::load($archivo->getPathname());
            $hoja        = $spreadsheet->getActiveSheet();
            $filas       = $hoja->toArray();

            if (empty($filas)) {
                return redirect()->route('admin.importar')->with('error', 'El archivo esta vacio.');
            }

            $encabezados = array_map('strtolower', array_map('trim', $filas[0]));

            // verificar columnas requeridas
            $requeridas = ['num_empleado', 'nombre_completo', 'correo_institucional', 'tipo_empleado', 'area_departamento'];
            $faltantes  = array_diff($requeridas, $encabezados);

            if (!empty($faltantes)) {
                return redirect()->route('admin.importar')
                    ->with('error', 'Faltan columnas en el Excel: ' . implode(', ', $faltantes));
            }

            $idx = array_flip($encabezados);

            $importados = 0;
            $errores    = 0;

            for ($i = 1; $i < count($filas); $i++) {
                $fila = $filas[$i];

                if (empty(array_filter($fila))) continue;

                $numEmpleado = trim($fila[$idx['num_empleado']] ?? '');
                $nombre      = trim($fila[$idx['nombre_completo']] ?? '');
                $correo      = trim($fila[$idx['correo_institucional']] ?? '');
                $tipo        = trim($fila[$idx['tipo_empleado']] ?? '');
                $area        = trim($fila[$idx['area_departamento']] ?? '');

                if (empty($numEmpleado) || empty($nombre) || empty($correo) || empty($tipo) || empty($area)) {
                    $errores++;
                    continue;
                }

                if (!str_ends_with($correo, '@uptex.edu.mx')) {
                    $errores++;
                    continue;
                }

                Empleado::updateOrCreate(
                    ['num_empleado' => $numEmpleado],
                    [
                        'nombre_completo'      => $nombre,
                        'correo_institucional' => $correo,
                        'tipo_empleado'        => $tipo,
                        'area_departamento'    => $area,
                        'activo'               => true,
                    ]
                );

                $importados++;
            }

            $mensaje = "Importacion completada: $importados empleados importados.";
            if ($errores > 0) {
                $mensaje .= " $errores filas con error.";
            }

            return redirect()->route('admin.importar')->with('success', $mensaje);

        } catch (\Exception $e) {
            return redirect()->route('admin.importar')
                ->with('error', 'Error al leer el archivo: ' . $e->getMessage());
        }
    }

    public function logs()
    {
        return view('admin.logs');
    }

    public function perfil()
    {
        $usuario = Usuario::find(session('usuario_id'));
        return view('admin.perfil', compact('usuario'));
    }

    public function actualizarPerfil(Request $request)
    {
        $usuario = Usuario::find(session('usuario_id'));

        $request->validate([
            'nombre'   => 'required|string|max:100',
            'password' => 'nullable|string|min:6',
        ]);

        $data = ['nombre' => $request->nombre];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);
        session(['usuario_nombre' => $request->nombre]);

        return redirect()->route('admin.perfil')->with('success', 'Perfil actualizado correctamente.');
    }

    // doctora gestiona enfermeras y nutriologas
    public function personalDoctora()
    {
        $personal = Usuario::whereIn('rol', ['enfermera', 'nutriologa'])->orderBy('nombre')->get();
        return view('personal.index', compact('personal'));
    }

    public function crearPersonal()
    {
        return view('personal.crear');
    }

    public function guardarPersonal(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:100',
            'usuario'  => 'required|string|max:50|unique:usuarios,usuario',
            'password' => 'required|string|min:6',
            'rol'      => 'required|in:enfermera,nutriologa',
        ]);

        Usuario::create([
            'nombre'     => $request->nombre,
            'usuario'    => $request->usuario,
            'password'   => Hash::make($request->password),
            'rol'        => $request->rol,
            'activo'     => true,
            'created_by' => session('usuario_id'),
        ]);

        return redirect()->route('personal.index')->with('success', 'Personal creado correctamente.');
    }

    public function editarPersonal($id)
    {
        $usuario = Usuario::whereIn('rol', ['enfermera', 'nutriologa'])->findOrFail($id);
        return view('personal.editar', compact('usuario'));
    }

    public function actualizarPersonal(Request $request, $id)
    {
        $usuario = Usuario::whereIn('rol', ['enfermera', 'nutriologa'])->findOrFail($id);

        $request->validate([
            'nombre'  => 'required|string|max:100',
            'usuario' => 'required|string|max:50|unique:usuarios,usuario,' . $id,
            'rol'     => 'required|in:enfermera,nutriologa',
        ]);

        $usuario->update([
            'nombre'     => $request->nombre,
            'usuario'    => $request->usuario,
            'rol'        => $request->rol,
            'updated_by' => session('usuario_id'),
        ]);

        return redirect()->route('personal.index')->with('success', 'Personal actualizado correctamente.');
    }

    public function bajaPersonal($id)
    {
        if ($id == session('usuario_id')) {
            return redirect()->back()->with('error', 'No puedes darte de baja a ti mismo.');
        }

        $usuario = Usuario::whereIn('rol', ['enfermera', 'nutriologa'])->findOrFail($id);
        $usuario->update(['activo' => false, 'updated_by' => session('usuario_id')]);

        return redirect()->route('personal.index')->with('success', 'Personal dado de baja correctamente.');
    }

    public function eliminarAlumno($id)
    {
        $alumno = Alumno::findOrFail($id);
        $alumno->update(['activo' => false]);

        return redirect()->route('admin.importar')->with('success', 'Alumno eliminado del padrón correctamente.');
    }

    public function importarBajasAlumnos(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $archivo     = $request->file('archivo');
            $spreadsheet = IOFactory::load($archivo->getPathname());
            $hoja        = $spreadsheet->getActiveSheet();
            $filas       = $hoja->toArray();

            if (empty($filas)) {
                return redirect()->route('admin.importar')->with('error', 'El archivo esta vacio.');
            }

            $encabezados = array_map('strtolower', array_map('trim', $filas[0]));

            if (!in_array('matricula', $encabezados)) {
                return redirect()->route('admin.importar')
                    ->with('error', 'El archivo debe tener una columna llamada matricula.');
            }

            $idx       = array_flip($encabezados);
            $procesados = 0;
            $noEncontrados = 0;

            for ($i = 1; $i < count($filas); $i++) {
                $fila = $filas[$i];
                if (empty(array_filter($fila))) continue;

                $matricula = trim($fila[$idx['matricula']] ?? '');
                if (empty($matricula)) continue;

                $alumno = Alumno::where('matricula', $matricula)->first();
                if ($alumno) {
                    $alumno->update(['activo' => false]);
                    $procesados++;
                } else {
                    $noEncontrados++;
                }
            }

            $mensaje = "Bajas procesadas: $procesados alumnos dados de baja.";
            if ($noEncontrados > 0) {
                $mensaje .= " $noEncontrados matrículas no encontradas.";
            }

            return redirect()->route('admin.importar')->with('success', $mensaje);

        } catch (\Exception $e) {
            return redirect()->route('admin.importar')
                ->with('error', 'Error al leer el archivo: ' . $e->getMessage());
        }
    }
}

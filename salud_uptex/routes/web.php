<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\NutricionController;
use App\Http\Controllers\PacienteNutricionController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\PlanificacionController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\ActividadLogController;
use App\Http\Controllers\HistorialGeneralController;
use App\Http\Controllers\PerfilController;
// login general
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// login admin (ruta oculta)
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// busqueda de paciente para todos los roles clinicos
Route::get('/medico/buscar-paciente', [MedicoController::class, 'buscarPaciente'])
    ->middleware('rol:doctora,enfermera,nutriologa')
    ->name('medico.buscar');

// rutas admin
Route::prefix('admin')->middleware('rol:administrador')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios');
    Route::get('/usuarios/crear', [AdminController::class, 'crearUsuario'])->name('admin.usuarios.crear');
    Route::post('/usuarios', [AdminController::class, 'guardarUsuario'])->name('admin.usuarios.guardar');
    Route::get('/usuarios/{id}/editar', [AdminController::class, 'editarUsuario'])->name('admin.usuarios.editar');
    Route::put('/usuarios/{id}', [AdminController::class, 'actualizarUsuario'])->name('admin.usuarios.actualizar');
    Route::patch('/usuarios/{id}/baja', [AdminController::class, 'darDeBaja'])->name('admin.usuarios.baja');
    Route::patch('/usuarios/{id}/password', [AdminController::class, 'cambiarPassword'])->name('admin.usuarios.password');
    Route::get('/importar', [AdminController::class, 'importar'])->name('admin.importar');
    Route::post('/importar/alumnos', [AdminController::class, 'importarAlumnos'])->name('admin.importar.alumnos');
    Route::post('/importar/empleados', [AdminController::class, 'importarEmpleados'])->name('admin.importar.empleados');
    Route::delete('/alumnos/{id}', [AdminController::class, 'eliminarAlumno'])->name('admin.alumnos.eliminar');
    Route::post('/importar/bajas-alumnos', [AdminController::class, 'importarBajasAlumnos'])->name('admin.importar.bajas');
    Route::get('/logs', [ActividadLogController::class, 'index'])->name('admin.logs');
    Route::get('/perfil', [AdminController::class, 'perfil'])->name('admin.perfil');
    Route::put('/perfil', [AdminController::class, 'actualizarPerfil'])->name('admin.perfil.actualizar');
});

// rutas medico (doctora y enfermera)
Route::prefix('medico')->middleware('rol:doctora,enfermera')->group(function () {
    Route::get('/dashboard', [MedicoController::class, 'dashboard'])->name('medico.dashboard');

    // atenciones — rutas fijas antes de {id}
    Route::get('/atenciones', [MedicoController::class, 'index'])->name('medico.atenciones');
    Route::get('/atenciones/nueva', [MedicoController::class, 'nueva'])->name('medico.atenciones.nueva');
    Route::post('/atenciones', [MedicoController::class, 'guardar'])->name('medico.atenciones.guardar');
    Route::get('/atenciones/{id}', [MedicoController::class, 'ver'])->name('medico.atenciones.ver');
    Route::get('/atenciones/{id}/receta-pdf', [MedicoController::class, 'generarRecetaPdf'])->name('medico.receta.pdf');
    Route::get('/medicamentos/buscar', [MedicamentoController::class, 'buscar'])->name('medicamentos.buscar');

    Route::middleware('rol:doctora')->group(function () {
        Route::get('/atenciones/{id}/editar', [MedicoController::class, 'editar'])->name('medico.atenciones.editar');
        Route::put('/atenciones/{id}', [MedicoController::class, 'actualizar'])->name('medico.atenciones.actualizar');
        Route::delete('/atenciones/{id}', [MedicoController::class, 'eliminar'])->name('medico.atenciones.eliminar');
    });

    // planificacion — rutas fijas antes de {id}
    Route::get('/planificacion', [PlanificacionController::class, 'index'])->name('planificacion.index');
    Route::get('/planificacion/nueva', [PlanificacionController::class, 'nueva'])->name('planificacion.nueva');
    Route::post('/planificacion', [PlanificacionController::class, 'guardar'])->name('planificacion.guardar');
    Route::get('/planificacion/{id}', [PlanificacionController::class, 'ver'])->name('planificacion.ver');

    Route::middleware('rol:doctora')->group(function () {
        Route::get('/planificacion/{id}/editar', [PlanificacionController::class, 'editar'])->name('planificacion.editar');
        Route::put('/planificacion/{id}', [PlanificacionController::class, 'actualizar'])->name('planificacion.actualizar');
        Route::delete('/planificacion/{id}', [PlanificacionController::class, 'eliminar'])->name('planificacion.eliminar');
    });

    // citas — rutas fijas antes de {id}
    Route::get('/citas', [CitaController::class, 'indexMedico'])->name('citas.medico');
    Route::get('/citas/planificacion', [CitaController::class, 'indexPlanificacion'])->name('citas.planificacion');
    Route::get('/citas/eventos', [CitaController::class, 'eventos'])->name('citas.eventos');
    Route::post('/citas', [CitaController::class, 'guardar'])->name('citas.guardar');
    Route::put('/citas/{id}', [CitaController::class, 'actualizar'])->name('citas.actualizar');
    Route::delete('/citas/{id}', [CitaController::class, 'eliminar'])->name('citas.eliminar');
});

// catalogo medicamentos
Route::prefix('medicamentos')->group(function () {
    Route::middleware('rol:doctora,enfermera,nutriologa')->group(function () {
        Route::get('/', [MedicamentoController::class, 'index'])->name('medicamentos.index');
    });
    Route::middleware('rol:doctora')->group(function () {
        Route::get('/crear', [MedicamentoController::class, 'crear'])->name('medicamentos.crear');
        Route::post('/', [MedicamentoController::class, 'guardar'])->name('medicamentos.guardar');
        Route::get('/{id}/editar', [MedicamentoController::class, 'editar'])->name('medicamentos.editar');
        Route::put('/{id}', [MedicamentoController::class, 'actualizar'])->name('medicamentos.actualizar');
        Route::patch('/{id}/baja', [MedicamentoController::class, 'darDeBaja'])->name('medicamentos.baja');
    });
});

// rutas nutricion — enfermera no tiene acceso a este modulo
Route::prefix('nutricion')->middleware('rol:nutriologa,doctora')->group(function () {
    Route::get('/dashboard', [NutricionController::class, 'dashboard'])->name('nutricion.dashboard');

    // pacientes — solo nutriologa puede crear/editar/eliminar perfiles
    Route::middleware('rol:nutriologa')->group(function () {
        Route::get('/pacientes/crear', [PacienteNutricionController::class, 'crear'])->name('nutricion.pacientes.crear');
        Route::post('/pacientes', [PacienteNutricionController::class, 'guardar'])->name('nutricion.pacientes.guardar');
        Route::get('/pacientes/{id}/editar', [PacienteNutricionController::class, 'editar'])->name('nutricion.pacientes.editar');
        Route::put('/pacientes/{id}', [PacienteNutricionController::class, 'actualizar'])->name('nutricion.pacientes.actualizar');
        Route::get('/pacientes/{id}/plan', [PacienteNutricionController::class, 'verPlan'])->name('nutricion.pacientes.plan');
        Route::delete('/pacientes/{id}/plan', [PacienteNutricionController::class, 'eliminarPlan'])->name('nutricion.pacientes.eliminar-plan');
        Route::delete('/pacientes/{id}', [PacienteNutricionController::class, 'eliminar'])->name('nutricion.pacientes.eliminar');
    });

    // ver pacientes: nutriologa y doctora
    Route::get('/pacientes', [PacienteNutricionController::class, 'index'])->name('nutricion.pacientes.index');
    Route::get('/pacientes/{id}', [PacienteNutricionController::class, 'ver'])->name('nutricion.pacientes.ver');

    // consultas — registrar, ver y editar: nutriologa y doctora
    Route::get('/consultas', [NutricionController::class, 'consultas'])->name('nutricion.consultas');
    Route::get('/consultas/nueva', [NutricionController::class, 'nueva'])->name('nutricion.consultas.nueva');
    Route::post('/consultas', [NutricionController::class, 'guardar'])->name('nutricion.consultas.guardar');
    Route::get('/consultas/{id}', [NutricionController::class, 'ver'])->name('nutricion.consultas.ver');
    Route::get('/consultas/{id}/editar', [NutricionController::class, 'editar'])->name('nutricion.consultas.editar');
    Route::put('/consultas/{id}', [NutricionController::class, 'actualizar'])->name('nutricion.consultas.actualizar');

    // eliminar consulta y plan: solo nutriologa
    Route::middleware('rol:nutriologa')->group(function () {
        Route::get('/consultas/{id}/plan', [NutricionController::class, 'verPlan'])->name('nutricion.consultas.plan');
        Route::delete('/consultas/{id}/plan', [NutricionController::class, 'eliminarPlan'])->name('nutricion.consultas.eliminar-plan');
        Route::delete('/consultas/{id}', [NutricionController::class, 'eliminar'])->name('nutricion.consultas.eliminar');
    });

    // citas nutricionales
    Route::get('/citas', [CitaController::class, 'indexNutricion'])->name('citas.nutricion');
    Route::get('/citas/eventos', [CitaController::class, 'eventosNutricion'])->name('citas.nutricion.eventos');
    Route::post('/citas/nutricional', [CitaController::class, 'guardarNutricional'])->name('citas.nutricional.guardar');
    Route::put('/citas/{id}', [CitaController::class, 'actualizarNutricional'])->name('citas.nutricional.actualizar');
    Route::delete('/citas/{id}', [CitaController::class, 'eliminarNutricional'])->name('citas.nutricional.eliminar');
});

// historial general
// historial general
Route::prefix('historial')->middleware('rol:doctora,enfermera,nutriologa')->group(function () {
    Route::get('/', [HistorialGeneralController::class, 'index'])->name('historial.index');
    Route::get('/pdf/{periodo}', [HistorialGeneralController::class, 'generarPdf'])->name('historial.pdf');
    Route::middleware('rol:doctora')->group(function () {
        Route::delete('/borrar/{periodo}', [HistorialGeneralController::class, 'borrar'])->name('historial.borrar');
    });
});

// reportes y estadisticas
Route::prefix('reportes')->middleware('rol:doctora,enfermera,nutriologa')->group(function () {
    Route::get('/', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/estadisticas', [ReporteController::class, 'estadisticas'])->name('reportes.estadisticas');
    Route::get('/exportar-excel', [ReporteController::class, 'exportarExcel'])->name('reportes.excel');
    Route::get('/pdf-cuatrimestre', [ReporteController::class, 'pdfCuatrimestre'])->name('reportes.pdf');

    Route::middleware('rol:doctora')->group(function () {
        Route::get('/purga', [ReporteController::class, 'purga'])->name('reportes.purga');
        Route::post('/purga/ejecutar', [ReporteController::class, 'ejecutarPurga'])->name('reportes.purga.ejecutar');
    });
});

// gestion de personal
Route::prefix('personal')->middleware('rol:doctora')->group(function () {
    Route::get('/', [AdminController::class, 'personalDoctora'])->name('personal.index');
    Route::get('/crear', [AdminController::class, 'crearPersonal'])->name('personal.crear');
    Route::post('/', [AdminController::class, 'guardarPersonal'])->name('personal.guardar');
    Route::get('/{id}/editar', [AdminController::class, 'editarPersonal'])->name('personal.editar');
    Route::put('/{id}', [AdminController::class, 'actualizarPersonal'])->name('personal.actualizar');
    Route::patch('/{id}/baja', [AdminController::class, 'bajaPersonal'])->name('personal.baja');
});

// perfil de usuario (roles clinicos)
Route::prefix('perfil')->middleware('rol:doctora,enfermera,nutriologa')->group(function () {
    Route::get('/', [PerfilController::class, 'index'])->name('perfil.index');
    Route::put('/usuario', [PerfilController::class, 'actualizar'])->name('perfil.actualizar');
    Route::put('/password', [PerfilController::class, 'cambiarPassword'])->name('perfil.password');
});

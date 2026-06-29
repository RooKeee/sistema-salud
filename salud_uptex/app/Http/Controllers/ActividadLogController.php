<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActividadLog;
use App\Models\Usuario;

class ActividadLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActividadLog::orderBy('created_at', 'desc');

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('modulo')) {
            $query->where('modulo', $request->modulo);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $logs     = $query->paginate(30);
        $usuarios = Usuario::where('activo', true)->orderBy('nombre')->get();
        $modulos  = ActividadLog::select('modulo')->distinct()->pluck('modulo');

        return view('admin.logs', compact('logs', 'usuarios', 'modulos'));
    }
}

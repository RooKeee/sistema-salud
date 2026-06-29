<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Medicamento;

class MedicamentoController extends Controller
{
    // lista de medicamentos con filtro de busqueda y estado
    public function index(Request $request)
    {
        $query = Medicamento::orderBy('nombre');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', '%' . $buscar . '%')
                  ->orWhere('gramaje', 'like', '%' . $buscar . '%')
                  ->orWhere('presentacion', 'like', '%' . $buscar . '%')
                  ->orWhere('generico', 'like', '%' . $buscar . '%');
            });
        }

        if ($request->get('estado', 'activos') === 'todos') {
            $medicamentos = $query->get();
        } else {
            $medicamentos = $query->where('activo', true)->get();
        }

        $totalActivos   = Medicamento::where('activo', true)->count();
        $totalInactivos = Medicamento::where('activo', false)->count();

        return view('medicamentos.index', compact('medicamentos', 'totalActivos', 'totalInactivos'));
    }

    // muestra el formulario de nuevo medicamento
    public function crear()
    {
        return view('medicamentos.crear');
    }

    // guarda el nuevo medicamento en la base de datos
    public function guardar(Request $request)
    {
        $gramaje = $this->formatearGramaje($request->gramaje);

        $presentacion = $request->presentacion;
        $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('medicamentos')->where(function($query) use ($gramaje, $presentacion) {
                    return $query->where('gramaje', $gramaje)->where('presentacion', $presentacion);
                }),
            ],
            'gramaje'      => 'nullable|string|max:50',
            'presentacion' => 'nullable|string|max:100',
            'generico'     => 'nullable|string|max:100',
        ], [
            'nombre.unique' => 'Ya existe un medicamento con ese nombre, gramaje y presentación.',
        ]);

        Medicamento::create([
            'nombre'       => ucwords(strtolower($request->nombre)),
            'generico'     => $request->filled('generico') ? ucwords(strtolower($request->generico)) : null,
            'gramaje'      => $gramaje,
            'presentacion' => $request->presentacion,
            'activo'       => true,
        ]);

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento agregado correctamente.');
    }

    // muestra el formulario de edicion
    public function editar($id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.editar', compact('medicamento'));
    }

    // actualiza los datos del medicamento
    public function actualizar(Request $request, $id)
    {
        $medicamento = Medicamento::findOrFail($id);
        $gramaje     = $this->formatearGramaje($request->gramaje);

        $presentacion = $request->presentacion;
        $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('medicamentos')->where(function($query) use ($gramaje, $presentacion) {
                    return $query->where('gramaje', $gramaje)->where('presentacion', $presentacion);
                })->ignore($id),
            ],
            'gramaje'      => 'nullable|string|max:50',
            'presentacion' => 'nullable|string|max:100',
            'generico'     => 'nullable|string|max:100',
        ], [
            'nombre.unique' => 'Ya existe un medicamento con ese nombre, gramaje y presentación.',
        ]);

        $medicamento->update([
            'nombre'       => ucwords(strtolower($request->nombre)),
            'generico'     => $request->filled('generico') ? ucwords(strtolower($request->generico)) : null,
            'gramaje'      => $gramaje,
            'presentacion' => $request->presentacion,
        ]);

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento actualizado correctamente.');
    }

    // activa o desactiva el medicamento (soft delete)
    public function darDeBaja($id)
    {
        $medicamento = Medicamento::findOrFail($id);
        $medicamento->update(['activo' => !$medicamento->activo]);

        $msg = $medicamento->activo ? 'Medicamento reactivado.' : 'Medicamento dado de baja.';
        return redirect()->route('medicamentos.index')->with('success', $msg);
    }

    // si es solo numero agrega mg, si ya tiene unidad lo deja igual
    private function formatearGramaje(?string $gramaje): ?string
    {
        if (empty($gramaje)) return null;

        $gramaje = trim($gramaje);

        if (is_numeric($gramaje)) {
            return $gramaje . 'mg';
        }

        if (preg_match('/^(\d+\.?\d*)\s*(mg|ml|g|mcg|ui|%)$/i', $gramaje, $matches)) {
            return $matches[1] . strtolower($matches[2]);
        }

        return $gramaje;
    }

    // busqueda de medicamentos en tiempo real para los formularios
    public function buscar(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 1) return response()->json([]);

        $medicamentos = Medicamento::where('activo', true)
            ->where(function($query) use ($q) {
                $query->where('nombre', 'like', "%$q%")
                    ->orWhere('gramaje', 'like', "%$q%");
            })
            ->orderBy('nombre')
            ->limit(10)
            ->get()
            ->map(fn($m) => [
                'id'    => $m->id,
                'label' => $m->nombre . ($m->gramaje ? ' ' . $m->gramaje : '') . ($m->presentacion ? ' · ' . $m->presentacion : ''),
            ]);

        return response()->json($medicamentos);
    }
}
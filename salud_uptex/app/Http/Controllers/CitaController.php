<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Alumno;
use App\Models\Empleado;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CitaController extends Controller
{
    // calendario de citas medicas y planificacion familiar
    public function indexMedico()
    {
        return view('citas.medico');
    }

    // calendario de citas nutricionales
    public function indexNutricion()
    {
        return view('citas.nutricion');
    }

    // calendario de citas de planificacion familiar
    public function indexPlanificacion()
    {
        return view('citas.planificacion');
    }

    // devuelve eventos para fullcalendar en formato json
    public function eventos(Request $request)
    {
        $rol   = session('usuario_rol');
        $query = Cita::with(['paciente', 'usuario']);

        // doctora ve todas las citas
        // enfermera ve medicas y planificacion
        // nutriologa ve solo nutricionales
        if ($rol === 'doctora') {
            // sin filtro, ve todo
        } elseif ($rol === 'enfermera') {
            $query->whereIn('tipo_cita', ['medica', 'planificacion_familiar']);
        } else {
            $query->where('tipo_cita', 'nutricional');
        }

        $citas = $query->get()->map(function($cita) {
            $paciente = $cita->paciente;
            $nombre   = $paciente ? $paciente->nombre_completo : 'Paciente eliminado';

            $color = match($cita->tipo_cita) {
                'medica'                 => $cita->es_subsecuente ? '#1d4ed8' : '#3b82f6',
                'planificacion_familiar' => $cita->es_subsecuente ? '#7e22ce' : '#a855f7',
                'nutricional'            => $cita->es_subsecuente ? '#15803d' : '#22c55e',
                default                  => '#6b7280',
            };

            return [
                'id'              => $cita->id,
                'title'           => $nombre,
                'start'           => $cita->fecha_hora,
                'backgroundColor' => $color,
                'borderColor'     => $color,
                'textColor'       => '#ffffff',
                'extendedProps'   => [
                    'tipo'        => $cita->tipo_cita,
                    'motivo'      => $cita->motivo,
                    'subsecuente' => $cita->es_subsecuente,
                    'atendio'     => $cita->usuario->nombre ?? '-',
                ],
            ];
        });

        return response()->json($citas);
    }

    // eventos nutricionales para json
    public function eventosNutricion()
    {
        $query = Cita::with(['paciente', 'usuario'])
            ->where('tipo_cita', 'nutricional');

        if (session('usuario_rol') === 'nutriologa') {
            $query->where('usuario_id', session('usuario_id'));
        }

        $citas = $query->get()->map(function($cita) {
            $paciente = $cita->paciente;
            $nombreCompleto = $paciente ? $paciente->nombre_completo : 'Paciente eliminado';
            $nombre = $paciente ? explode(' ', $paciente->nombre_completo)[0] : 'Eliminado';
            $color    = $cita->es_subsecuente ? '#15803d' : '#22c55e';

            return [
                'id'              => $cita->id,
                'title'           => $nombre,
                'start'           => $cita->fecha_hora,
                'backgroundColor' => $color,
                'borderColor'     => $color,
                'textColor'       => '#ffffff',
                'extendedProps'   => [
                    'tipo'        => 'nutricional',
                    'motivo'      => $cita->motivo,
                    'subsecuente' => $cita->es_subsecuente,
                    'nombreCompleto' => $nombreCompleto,
                ],
            ];
        });

        return response()->json($citas);
    }

    // guarda una cita medica o de planificacion familiar
    public function guardar(Request $request)
    {
        $request->validate([
            'paciente_id'   => 'required|integer',
            'paciente_type' => 'required|string',
            'fecha_hora'    => 'required|date|after:now',
            'tipo_cita'     => 'required|in:medica,planificacion_familiar',
            'motivo'        => 'nullable|string|max:300',
        ], [
            'fecha_hora.after' => 'La fecha y hora deben ser posteriores al momento actual.',
        ]);

        $cita = Cita::create([
            'paciente_type'            => $request->paciente_type,
            'paciente_id'              => $request->paciente_id,
            'usuario_id'               => session('usuario_id'),
            'fecha_hora'               => $request->fecha_hora,
            'tipo_cita'                => $request->tipo_cita,
            'es_subsecuente'           => $request->boolean('es_subsecuente'),
            'motivo'                   => $request->motivo,
            'recordatorio_hoy_enviado' => false,
        ]);

        $this->enviarConfirmacion($cita);

        $ruta = $request->tipo_cita === 'planificacion_familiar' ? 'planificacion.index' : 'citas.medico';
        return redirect()->route($ruta)
            ->with('success', 'Cita agendada correctamente.');
    }

    // guarda una cita nutricional
    public function guardarNutricional(Request $request)
    {
        $request->validate([
            'paciente_id'   => 'required|integer',
            'paciente_type' => 'required|string',
            'fecha_hora'    => 'required|date|after:now',
            'motivo'        => 'nullable|string|max:300',
        ]);

        $cita = Cita::create([
            'paciente_type'            => $request->paciente_type,
            'paciente_id'              => $request->paciente_id,
            'usuario_id'               => session('usuario_id'),
            'fecha_hora'               => $request->fecha_hora,
            'tipo_cita'                => 'nutricional',
            'es_subsecuente'           => $request->boolean('es_subsecuente'),
            'motivo'                   => $request->motivo,
            'recordatorio_hoy_enviado' => false,
        ]);

        $this->enviarConfirmacion($cita);

        return redirect()->route('citas.nutricion')
            ->with('success', 'Cita nutricional agendada. Se envio correo de confirmacion.');
    }

    // actualiza una cita medica o planificacion
    public function actualizar(Request $request, $id)
    {
        $cita = Cita::findOrFail($id);

        $request->validate([
            'fecha_hora' => 'required|date|after:now',
            'motivo'     => 'nullable|string|max:300',
        ]);

        $cita->update([
            'fecha_hora'               => $request->fecha_hora,
            'motivo'                   => $request->motivo,
            'es_subsecuente'           => $request->boolean('es_subsecuente'),
            'recordatorio_hoy_enviado' => false,
            'fecha_envio_recordatorio' => null,
        ]);

        $ruta = $cita->tipo_cita === 'planificacion_familiar' ? 'planificacion.index' : 'citas.medico';
        return redirect()->route($ruta)
            ->with('success', 'Cita actualizada correctamente.');
    }

    // actualiza una cita nutricional
    public function actualizarNutricional(Request $request, $id)
    {
        $cita = Cita::findOrFail($id);

        $request->validate([
            'fecha_hora' => 'required|date|after:now',
            'motivo'     => 'nullable|string|max:300',
        ]);

        $cita->update([
            'fecha_hora'               => $request->fecha_hora,
            'motivo'                   => $request->motivo,
            'es_subsecuente'           => $request->boolean('es_subsecuente'),
            'recordatorio_hoy_enviado' => false,
            'fecha_envio_recordatorio' => null,
        ]);

        return redirect()->route('citas.nutricion')
            ->with('success', 'Cita actualizada correctamente.');
    }

    // elimina una cita medica o planificacion
    public function eliminar($id)
    {
        Cita::findOrFail($id)->delete();
        return redirect()->route('planificacion.index')->with('success', 'Cita eliminada.');
    }

    // elimina una cita nutricional
    public function eliminarNutricional($id)
    {
        Cita::findOrFail($id)->delete();
        return redirect()->route('citas.nutricion')->with('success', 'Cita eliminada.');
    }

    // envia correo de confirmacion inmediato al agendar
    private function enviarConfirmacion(Cita $cita)
    {
        try {
            $paciente = $cita->paciente;
            if (!$paciente || !$paciente->correo_institucional) return;

            if (str_starts_with($paciente->correo_institucional, 'temporal.')) return;

            $fecha = Carbon::parse($cita->fecha_hora)->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY');
            $hora  = Carbon::parse($cita->fecha_hora)->format('H:i');
            $tipo  = match($cita->tipo_cita) {
                'medica'                 => 'Cita medica',
                'planificacion_familiar' => 'Planificacion familiar',
                'nutricional'            => 'Consulta nutricional',
                default                  => 'Cita',
            };

            Mail::send([], [], function($message) use ($paciente, $cita, $fecha, $hora, $tipo) {
                $message->to($paciente->correo_institucional, $paciente->nombre_completo)
                    ->subject("Confirmacion de $tipo - UPTEX")
                    ->html("
                        <div style='font-family: Arial, sans-serif; max-width: 500px; margin: 0 auto;'>
                            <div style='background: #1d4ed8; color: white; padding: 20px; border-radius: 8px 8px 0 0;'>
                                <h2 style='margin:0;'>Sistema de Salud UPTEX</h2>
                            </div>
                            <div style='padding: 24px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px;'>
                                <p>Hola <strong>{$paciente->nombre_completo}</strong>,</p>
                                <p>Tu cita ha sido agendada exitosamente.</p>
                                <div style='background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin: 16px 0;'>
                                    <p style='margin:0 0 8px;'><strong>Tipo:</strong> $tipo</p>
                                    <p style='margin:0 0 8px;'><strong>Fecha:</strong> $fecha</p>
                                    <p style='margin:0;'><strong>Hora:</strong> $hora hrs</p>
                                    " . ($cita->motivo ? "<p style='margin:8px 0 0;'><strong>Motivo:</strong> {$cita->motivo}</p>" : "") . "
                                </div>
                                <p style='color: #6b7280; font-size: 13px;'>Presentate puntualmente en el departamento de salud.</p>
                            </div>
                        </div>
                    ");
            });

            $cita->update(['fecha_envio_recordatorio' => null]);

        } catch (\Exception $e) {
            \Log::error('Error enviando confirmacion de cita: ' . $e->getMessage());
        }
    }
}
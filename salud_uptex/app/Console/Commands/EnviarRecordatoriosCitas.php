<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Cita;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class EnviarRecordatoriosCitas extends Command
{
    protected $signature   = 'citas:recordatorios';
    protected $description = 'envia recordatorios de citas del dia a las 8 am';

    public function handle()
    {
        $hoy = Carbon::today();

        // buscar citas de hoy que no tienen recordatorio enviado
        $citas = Cita::with('paciente')
            ->whereDate('fecha_hora', $hoy)
            ->where('recordatorio_hoy_enviado', false)
            ->get();

        $enviados = 0;

        foreach ($citas as $cita) {
            $paciente = $cita->paciente;

            if (!$paciente || !$paciente->correo_institucional) continue;

            // no enviar a correos temporales
            if (str_starts_with($paciente->correo_institucional, 'temporal.')) continue;

            try {
                $hora  = Carbon::parse($cita->fecha_hora)->format('H:i');
                $tipo  = match($cita->tipo_cita) {
                    'medica'                 => 'Cita medica',
                    'planificacion_familiar' => 'Planificacion familiar',
                    'nutricional'            => 'Consulta nutricional',
                    default                  => 'Cita',
                };

                Mail::send([], [], function($message) use ($paciente, $cita, $hora, $tipo) {
                    $message->to($paciente->correo_institucional, $paciente->nombre_completo)
                        ->subject("Recordatorio: $tipo hoy - UPTEX")
                        ->html("
                            <div style='font-family: Arial, sans-serif; max-width: 500px; margin: 0 auto;'>
                                <div style='background: #1d4ed8; color: white; padding: 20px; border-radius: 8px 8px 0 0;'>
                                    <h2 style='margin:0;'>Recordatorio de cita - UPTEX</h2>
                                </div>
                                <div style='padding: 24px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px;'>
                                    <p>Hola <strong>{$paciente->nombre_completo}</strong>,</p>
                                    <p>Te recordamos que tienes una cita <strong>hoy</strong>.</p>
                                    <div style='background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin: 16px 0;'>
                                        <p style='margin:0 0 8px;'><strong>Tipo:</strong> $tipo</p>
                                        <p style='margin:0;'><strong>Hora:</strong> $hora hrs</p>
                                        " . ($cita->motivo ? "<p style='margin:8px 0 0;'><strong>Motivo:</strong> {$cita->motivo}</p>" : "") . "
                                    </div>
                                    <p style='color: #6b7280; font-size: 13px;'>Presentate puntualmente en el departamento de salud.</p>
                                </div>
                            </div>
                        ");
                });

                // marcar como enviado
                $cita->update([
                    'recordatorio_hoy_enviado'  => true,
                    'fecha_envio_recordatorio'  => now(),
                ]);

                $enviados++;

            } catch (\Exception $e) {
                $this->error("Error enviando a {$paciente->correo_institucional}: " . $e->getMessage());
            }
        }

        $this->info("Recordatorios enviados: $enviados de {$citas->count()} citas de hoy.");
        return Command::SUCCESS;
    }
}

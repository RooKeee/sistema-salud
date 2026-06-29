@php
    $logoUptex = base64_encode(file_get_contents(public_path('logos/Logouptex.png')));
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #333; }

        /* encabezado */
        .header {
            background: #1e40af;
            padding: 10px 16px;
            margin-bottom: 14px;
            display: table;
            width: 100%;
        }
        .header-logo {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
        }
        .header-logo img {
            width: 70px;
            height: auto;
        }
        .header-texto {
            display: table-cell;
            vertical-align: middle;
            padding-left: 10px;
        }
        .header-texto h1 {
            color: #fff;
            font-size: 13px;
            font-weight: bold;
        }
        .header-texto p {
            color: rgba(255,255,255,0.8);
            font-size: 9px;
            margin-top: 2px;
        }
        .header-periodo {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
        }
        .badge-periodo {
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 9px;
            color: #fff;
            display: inline-block;
        }

        /* tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        thead tr {
            background: #1e40af;
        }
        thead th {
            color: #fff;
            padding: 7px 8px;
            text-align: left;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border: 1px solid #1e3a8a;
        }
        tbody td {
            padding: 6px 8px;
            font-size: 9.5px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) { background: #f1f5f9; }
        tbody tr:nth-child(odd)  { background: #ffffff; }

        /* badges de tipo */
        .tipo-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        .tipo-consulta      { background: #dbeafe; color: #1d4ed8; }
        .tipo-nutricional   { background: #dcfce7; color: #16a34a; }
        .tipo-planificacion { background: #f3e8ff; color: #7e22ce; }
        .tipo-receta        { background: #ffedd5; color: #c2410c; }

        .sin-registros {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            font-size: 11px;
            border: 1px solid #e2e8f0;
        }

        /* filtros activos */
        .filtros {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 5px 10px;
            font-size: 8.5px;
            color: #475569;
            margin-bottom: 10px;
        }
        .filtros span { font-weight: bold; color: #1e40af; }

        /* pie */
        .footer {
            margin-top: 16px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            display: table;
            width: 100%;
        }
        .footer-izq { display: table-cell; font-size: 8px; color: #94a3b8; }
        .footer-der { display: table-cell; text-align: right; font-size: 8px; color: #94a3b8; }
    </style>
</head>
<body>

    {{-- encabezado --}}
    <div class="header">
        <div class="header-logo">
            <img src="data:image/png;base64,{{ $logoUptex }}" alt="UPTEX">
        </div>
        <div class="header-texto">
            <h1>Universidad Politécnica de Texcoco</h1>
            <p>Departamento de Salud — Historial General</p>
        </div>
        <div class="header-periodo">
            <span class="badge-periodo">{{ $titulo }}</span>
        </div>
    </div>

    {{-- filtros activos --}}
    @if(!empty($filtrosTexto))
    <div class="filtros">
        <span>Filtros aplicados:</span> {{ $filtrosTexto }}
    </div>
    @endif

    {{-- tabla --}}
    @if($registros->isEmpty())
        <div class="sin-registros">No hay registros para este período.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Matrícula</th>
                    <th>Paciente</th>
                    <th>Atendió</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registros as $r)
                <tr>
                    <td>{{ $r['fecha'] }}</td>
                    <td>
                        @php
                            $clase = match($r['tipo']) {
                                'Consulta general'       => 'tipo-consulta',
                                'Consulta nutricional'   => 'tipo-nutricional',
                                'Planificación familiar' => 'tipo-planificacion',
                                'Receta médica'          => 'tipo-receta',
                                default                  => '',
                            };
                        @endphp
                        <span class="tipo-badge {{ $clase }}">{{ $r['tipo'] }}</span>
                    </td>
                    <td>{{ $r['matricula'] }}</td>
                    <td>{{ $r['paciente'] }}</td>
                    <td>{{ $r['atendio'] }}</td>
                    <td>{{ $r['detalle'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- pie --}}
    <div class="footer">
        <div class="footer-izq">Total de registros: {{ $registros->count() }}</div>
        <div class="footer-der">Generado el {{ $fecha }}</div>
    </div>

</body>
</html>


@php
    $logoUptex  = base64_encode(file_get_contents(public_path('logos/Logouptex.png')));
    $logoSalud  = base64_encode(file_get_contents(public_path('logos/Logosalud.png')));
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Receta Medica</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1a1a5e;
            background: #ffffff;
        }

        /* encabezado */
        .header {
            display: table;
            width: 100%;
            padding: 12px 20px 10px 20px;
            border-bottom: 2px solid #1a1a5e;
        }

        .header-logo {
            display: table-cell;
            width: 110px;
            vertical-align: middle;
        }

        .header-logo img {
            width: 95px;
            height: auto;
        }

        .header-center {
            display: table-cell;
            text-align: center;
            vertical-align: middle;
            padding: 0 10px;
        }

        .header-center h1 {
            font-size: 15px;
            font-weight: bold;
            color: #1a1a5e;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .header-center h2 {
            font-size: 12px;
            font-weight: bold;
            color: #1a1a5e;
            margin-bottom: 3px;
        }

        .header-center p {
            font-size: 10px;
            color: #1a1a5e;
            margin-bottom: 1px;
        }

        .header-caduceo {
            display: table-cell;
            width: 70px;
            text-align: center;
            vertical-align: middle;
        }

        .header-caduceo img {
            width: 52px;
            height: auto;
        }

        /* cuerpo */
        .body {
            padding: 12px 20px;
        }

        /* fila nombre y fecha */
        .fila-nombre-fecha {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .campo-nombre {
            display: table-cell;
            width: 68%;
            vertical-align: middle;
        }

        .campo-fecha {
            display: table-cell;
            width: 32%;
            vertical-align: middle;
            padding-left: 10px;
        }

        .campo-label {
            background: #e8e8f0;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 10px;
            color: #1a1a5e;
        }

        .campo-label .label { color: #555; margin-right: 6px; }
        .campo-label .valor { font-weight: bold; color: #1a1a5e; }

        /* fila datos clinicos */
        .fila-clinica {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }

        .dato-clinico { display: table-cell; vertical-align: middle; padding-right: 4px; }

        .dato-clinico-box {
            background: #e8e8f0;
            border-radius: 20px;
            padding: 5px 8px;
            font-size: 10px;
            text-align: center;
            white-space: nowrap;
        }

        .dato-clinico-box .label { color: #555; margin-right: 2px; }
        .dato-clinico-box .valor { font-weight: bold; color: #1a1a5e; }

        /* caja tratamiento */
        .caja-tratamiento {
            background: #e8e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            min-height: 240px;
            margin-bottom: 12px;
        }

        .caja-tratamiento .titulo {
            font-weight: bold;
            font-size: 11px;
            color: #1a1a5e;
            margin-bottom: 10px;
        }

        .medicamento-item {
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px dashed #c0c0d0;
        }

        .medicamento-item:last-child { border-bottom: none; }

        .medicamento-nombre {
            font-weight: bold;
            font-size: 11px;
            color: #1a1a5e;
        }

        .medicamento-detalle {
            font-size: 10px;
            color: #444;
            margin-top: 2px;
        }

        /* indicaciones */
        .indicaciones { margin-bottom: 14px; }
        .indicaciones .titulo { font-weight: bold; font-size: 11px; color: #1a1a5e; margin-bottom: 4px; }
        .indicaciones .texto { font-size: 10px; color: #333; min-height: 28px; }

        /* firma */
        .firma { text-align: right; padding-right: 20px; margin-bottom: 14px; }
        .firma-linea { border-top: 1px solid #1a1a5e; width: 200px; margin-left: auto; margin-bottom: 4px; }
        .firma-nombre { font-weight: bold; font-size: 11px; color: #1a1a5e; }
        .firma-cedula { font-size: 10px; color: #555; }

        /* pie */
        .footer {
            background: #1a1a5e;
            padding: 8px 20px;
            color: #ffffff;
            font-size: 9px;
            text-align: center;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }
    </style>
</head>
<body>

{{-- ENCABEZADO --}}
<div class="header">
    <div class="header-logo">
        <img src="data:image/png;base64,{{ $logoUptex }}" alt="UPTEX">
    </div>
    <div class="header-center">
        <h1>UNIVERSIDAD POLITECNICA DE TEXCOCO</h1>
        <h2>DRA. JAZMIN PEREZ CASTANEDA</h2>
        <p>Medico Cirujano - UNAM</p>
        <p>Cedula profesional: 13551410</p>
    </div>
    <div class="header-caduceo">
        <img src="data:image/png;base64,{{ $logoSalud }}" alt="Medico">
    </div>
</div>

{{-- CUERPO --}}
<div class="body">

    {{-- fila nombre y fecha --}}
    <div class="fila-nombre-fecha">
        <div class="campo-nombre">
            <div class="campo-label">
                <span class="label">Nombre:</span>
                <span class="valor">{{ $paciente->nombre_completo ?? '' }}</span>
            </div>
        </div>
        <div class="campo-fecha">
            <div class="campo-label" style="text-align:center;">
                <span class="label">Fecha:</span>
                <span class="valor">{{ \Carbon\Carbon::parse($atencion->fecha)->format('d') }}</span>
                <span class="label"> / </span>
                <span class="valor">{{ \Carbon\Carbon::parse($atencion->fecha)->format('m') }}</span>
                <span class="label"> / </span>
                <span class="valor">{{ \Carbon\Carbon::parse($atencion->fecha)->format('Y') }}</span>
            </div>
        </div>
    </div>

    {{-- datos clinicos --}}
    <div class="fila-clinica">
        <div class="dato-clinico" style="width:12%">
            <div class="dato-clinico-box">
                <span class="label">Edad:</span>
                <span class="valor">{{ $atencion->edad ?? '-' }}</span>
            </div>
        </div>
        <div class="dato-clinico" style="width:12%">
            <div class="dato-clinico-box">
                <span class="label">Sexo:</span>
                <span class="valor">{{ $atencion->sexo ?? '-' }}</span>
            </div>
        </div>
        <div class="dato-clinico" style="width:13%">
            <div class="dato-clinico-box">
                <span class="label">Peso:</span>
                <span class="valor">{{ $atencion->peso ?? '-' }}</span>
            </div>
        </div>
        <div class="dato-clinico" style="width:13%">
            <div class="dato-clinico-box">
                <span class="label">Talla:</span>
                <span class="valor">{{ $atencion->talla ?? '-' }}</span>
            </div>
        </div>
        <div class="dato-clinico" style="width:11%">
            <div class="dato-clinico-box">
                <span class="label">FC:</span>
                <span class="valor">{{ $atencion->fc ?? '-' }}</span>
            </div>
        </div>
        <div class="dato-clinico" style="width:11%">
            <div class="dato-clinico-box">
                <span class="label">TA:</span>
                <span class="valor">{{ $atencion->ta ?? '-' }}</span>
            </div>
        </div>
        <div class="dato-clinico" style="width:13%">
            <div class="dato-clinico-box">
                <span class="label">Temp:</span>
                <span class="valor">{{ $atencion->temperatura ?? '-' }}</span>
            </div>
        </div>
        <div class="dato-clinico" style="width:15%; padding-right:0;">
            <div class="dato-clinico-box">
                <span class="label">SatO2%:</span>
                <span class="valor">{{ $atencion->sato2 ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- caja tratamiento --}}
    <div class="caja-tratamiento">
        <div class="titulo">Tratamiento:</div>

        @if($atencion->diagnostico)
        <div style="margin-bottom:10px; font-size:10px; color:#333;">
            <strong>Diagnostico:</strong> {{ $atencion->diagnostico }}
        </div>
        @endif

        @forelse($medicamentos as $rm)
        <div class="medicamento-item">
            <div class="medicamento-nombre">
                {{ $loop->iteration }}.
                {{ $rm->medicamento->nombre ?? $rm->medicamento_otro ?? 'Medicamento' }}
                @if($rm->medicamento?->gramaje) {{ $rm->medicamento->gramaje }} @endif
                @if($rm->medicamento?->presentacion) - {{ $rm->medicamento->presentacion }} @endif
            </div>
            <div class="medicamento-detalle">
                @if($rm->dosis_prescrita) Dosis: {{ $rm->dosis_prescrita }} &nbsp; @endif
                @if($rm->frecuencia_dosis) Frecuencia: {{ $rm->frecuencia_dosis }} &nbsp; @endif
                @if($rm->via_administracion) Via: {{ $rm->via_administracion }} @endif
            </div>
        </div>
        @empty
        <div style="font-size:10px; color:#888;">Sin medicamentos registrados</div>
        @endforelse
    </div>

    {{-- indicaciones generales --}}
    <div class="indicaciones">
        <div class="titulo">Indicaciones generales:</div>
        <div class="texto">{{ $atencion->indicaciones_generales ?? '' }}</div>
    </div>

    {{-- firma --}}
    <div class="firma">
        <div class="firma-linea"></div>
        <div class="firma-nombre">Dra. Jazmin Perez Castaneda</div>
        <div class="firma-cedula">Medico general C.P. 13551410</div>
    </div>

</div>

{{-- PIE --}}
<div class="footer">
    &#9679; &nbsp; Carretera Federal los reyes - Texcoco, San Miguel Coatlinchán, 56250, Texcoco de Mora, Mexico.
</div>

</body>
</html>

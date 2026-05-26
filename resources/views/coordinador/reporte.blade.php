<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Diario — {{ $fechaCarbon->format('d/m/Y') }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            color: #1a1a2e;
            background: #fff;
            padding: 32px 40px;
        }

        /* ── Encabezado ── */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #1a3a6b;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .header-left { display: flex; align-items: center; gap: 16px; }
        .header-logo {
            width: 52px;
            height: 52px;
            background: #39a900;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 900;
            font-size: 18px;
            letter-spacing: -1px;
        }
        .header-title h1 { font-size: 18px; font-weight: 800; color: #1a3a6b; }
        .header-title p  { font-size: 11px; color: #6b7280; margin-top: 2px; }
        .header-right    { text-align: right; }
        .header-right .fecha-badge {
            background: #1a3a6b;
            color: #fff;
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
        }
        .header-right .meta {
            font-size: 10px;
            color: #9ca3af;
            margin-top: 5px;
        }

        /* ── Resumen general ── */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }
        .summary-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 18px;
            text-align: center;
        }
        .summary-card .label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 4px;
        }
        .summary-card .value {
            font-size: 28px;
            font-weight: 900;
            line-height: 1;
        }
        .summary-card.green  .value { color: #16a34a; }
        .summary-card.red    .value { color: #dc2626; }
        .summary-card.blue   .value { color: #2563eb; }

        /* ── Tabla de asesores ── */
        .section-title {
            font-size: 13px;
            font-weight: 800;
            color: #1a3a6b;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }
        thead tr {
            background: #1a3a6b;
            color: #fff;
        }
        thead th {
            padding: 9px 12px;
            text-align: left;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        thead th.center { text-align: center; }
        tbody tr { border-bottom: 1px solid #f1f5f9; }
        tbody tr:nth-child(even) { background: #f8faff; }
        tbody tr:last-child { border-bottom: none; }
        tbody td {
            padding: 10px 12px;
            font-size: 11.5px;
            color: #374151;
            vertical-align: middle;
        }
        tbody td.center { text-align: center; }
        tbody td.bold   { font-weight: 700; }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 700;
        }
        .badge-green  { background: #dcfce7; color: #16a34a; }
        .badge-yellow { background: #fef9c3; color: #ca8a04; }
        .badge-red    { background: #fee2e2; color: #dc2626; }

        .modulo-tag {
            display: inline-block;
            background: #f1f5f9;
            border-radius: 5px;
            padding: 2px 6px;
            font-size: 9.5px;
            font-weight: 600;
            color: #374151;
            margin: 1px;
        }

        /* ── Fila de totales ── */
        tfoot tr {
            background: #1a3a6b;
            color: #fff;
        }
        tfoot td {
            padding: 10px 12px;
            font-size: 11.5px;
            font-weight: 700;
        }
        tfoot td.center { text-align: center; }

        /* ── Pie de página ── */
        .footer {
            border-top: 1.5px solid #e2e8f0;
            padding-top: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #9ca3af;
            font-size: 10px;
        }
        .footer strong { color: #6b7280; }

        /* ── Botones (solo pantalla) ── */
        .no-print {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 9px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-print   { background: #1a3a6b; color: #fff; }
        .btn-back    { background: #f1f5f9; color: #374151; border: 1.5px solid #e2e8f0; }
        .btn-print:hover { background: #142d55; }
        .btn-back:hover  { background: #e2e8f0; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 20px 28px; }
            @page { margin: 1cm; size: A4 landscape; }
        }
    </style>
</head>
<body>

{{-- Botones solo en pantalla --}}
<div class="no-print">
    <button class="btn btn-print" onclick="window.print()">
        🖨️ Imprimir / Guardar PDF
    </button>
    <a href="{{ route('coordinador.estadisticas') }}?fecha={{ $fechaCarbon->toDateString() }}" class="btn btn-back">
        ← Volver a estadísticas
    </a>
</div>

{{-- Encabezado --}}
<div class="header">
    <div class="header-left">
        <div class="header-logo">APE</div>
        <div class="header-title">
            <h1>Reporte Diario de Atención</h1>
            <p>Sistema de Gestión de Turnos — SENA</p>
        </div>
    </div>
    <div class="header-right">
        <div class="fecha-badge">{{ $fechaCarbon->translatedFormat('d \d\e F \d\e Y') }}</div>
        <div class="meta">
            Generado el {{ now()->translatedFormat('d/m/Y') }} a las {{ now()->format('H:i') }}<br>
            Por: <strong>{{ $coordinadorNombre }}</strong>
        </div>
    </div>
</div>

{{-- Resumen general --}}
<div class="summary-grid">
    <div class="summary-card green">
        <div class="label">Total atendidos</div>
        <div class="value">{{ $totales['turnos'] }}</div>
    </div>
    <div class="summary-card red">
        <div class="label">No presentados</div>
        <div class="value">{{ $totales['no_presentados'] }}</div>
    </div>
    <div class="summary-card blue">
        <div class="label">Tiempo promedio general</div>
        <div class="value" style="font-size:20px;padding-top:4px">{{ $totales['tiempo_prom'] }}</div>
    </div>
</div>

{{-- Tabla de asesores --}}
@if($porAsesor->count() > 0)
<p class="section-title">📋 Detalle por asesor — {{ $porAsesor->count() }} {{ $porAsesor->count() === 1 ? 'asesor' : 'asesores' }}</p>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Asesor</th>
            <th>Módulos</th>
            <th class="center">Atendidos</th>
            <th class="center">No presentes</th>
            <th class="center">Eficiencia</th>
            <th class="center">T. promedio</th>
            <th class="center">T. pausa</th>
        </tr>
    </thead>
    <tbody>
        @foreach($porAsesor->sortByDesc('turnos_atendidos')->values() as $i => $a)
        @php
            $totalConNoPres = $a['turnos_atendidos'] + $a['no_presentados'];
            $ef = $totalConNoPres > 0 ? round($a['turnos_atendidos'] / $totalConNoPres * 100) : 0;
            $efClass = $ef >= 80 ? 'badge-green' : ($ef >= 60 ? 'badge-yellow' : 'badge-red');
        @endphp
        <tr>
            <td class="center bold" style="color:#9ca3af">{{ $i + 1 }}</td>
            <td class="bold">{{ $a['nombre'] }}</td>
            <td>
                @foreach($a['modulos'] as $m)
                    <span class="modulo-tag">
                        M{{ str_pad($m['ventanilla'], 2, '0', STR_PAD_LEFT) }}
                        · {{ $m['inicio'] }}–{{ $m['fin'] }}
                    </span>
                @endforeach
            </td>
            <td class="center bold" style="color:#16a34a;font-size:14px">{{ $a['turnos_atendidos'] }}</td>
            <td class="center bold" style="color:#dc2626">{{ $a['no_presentados'] }}</td>
            <td class="center">
                <span class="badge {{ $efClass }}">{{ $ef }}%</span>
            </td>
            <td class="center" style="color:#7c3aed;font-weight:700">{{ $a['tiempo_prom'] }}</td>
            <td class="center" style="color:#ea580c;font-weight:600">{{ $a['tiempo_pausa'] }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="font-size:11px;opacity:.85">TOTALES DEL DÍA</td>
            <td class="center" style="font-size:15px">{{ $totales['turnos'] }}</td>
            <td class="center" style="font-size:15px">{{ $totales['no_presentados'] }}</td>
            <td class="center">
                @php
                    $totalConNoPres = $totales['turnos'] + $totales['no_presentados'];
                    $efTotal = $totalConNoPres > 0 ? round($totales['turnos'] / $totalConNoPres * 100) : 0;
                @endphp
                {{ $efTotal }}%
            </td>
            <td class="center">{{ $totales['tiempo_prom'] }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>
@else
<div style="text-align:center;padding:40px;color:#9ca3af;border:1.5px dashed #e2e8f0;border-radius:10px;margin-bottom:24px">
    <p style="font-size:24px;margin-bottom:8px">📭</p>
    <p style="font-weight:600">No hay datos de atención para esta fecha</p>
</div>
@endif

{{-- Pie de página --}}
<div class="footer">
    <span>Sistema APE — SENA &nbsp;|&nbsp; Reporte generado automáticamente</span>
    <span>{{ $fechaCarbon->translatedFormat('l, d \d\e F \d\e Y') }}</span>
</div>

</body>
</html>

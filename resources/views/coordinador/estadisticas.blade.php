<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadisticas — APE Coordinador</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f4f7f4; min-height: 100vh; }
        .card { background: #fff; border-radius: 14px; border: 1.5px solid #e8ede8; }
        .label-xs { font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
        .field { background: #eef5ee; border: 1.5px solid #d4e8d4; border-radius: 10px; padding: 10px 14px; font-size: .88rem; color: #1a1a1a; outline: none; transition: border-color .2s; width: 100%; }
        .field:focus { border-color: #39A900; }
        select.field { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23666' stroke-width='1.5' fill='none'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-color: #eef5ee; padding-right: 32px; }
        .btn-primary { background: #39A900; color: #fff; font-weight: 700; font-size: .88rem; padding: 10px 20px; border-radius: 10px; border: none; cursor: pointer; transition: background .2s; white-space: nowrap; }
        .btn-primary:hover { background: #2d8600; }
        .btn-ghost { background: #fff; color: #6b7280; font-weight: 600; font-size: .88rem; padding: 10px 16px; border-radius: 10px; border: 1.5px solid #e2e8f0; cursor: pointer; transition: all .2s; white-space: nowrap; }
        .btn-ghost:hover { border-color: #39A900; color: #39A900; }
        .stat-mini { background: #f4f7f4; border-radius: 10px; border: 1px solid #e8ede8; padding: 12px 16px; text-align: center; }
        .nav-tab { padding: 9px 18px; border-radius: 9px; font-size: .85rem; font-weight: 600; cursor: pointer; text-decoration: none; color: #6b7280; transition: all .2s; }
        .nav-tab:hover { background: #f1f5f9; color: #374151; }
        .nav-tab.active { background: #39A900; color: #fff; }
        .view-tab { padding: 8px 16px; border-radius: 8px; font-size: .82rem; font-weight: 600; cursor: pointer; border: none; background: transparent; color: #6b7280; transition: all .2s; }
        .view-tab.active { background: #39A900; color: #fff; }
        .asesor-card { background: #fff; border-radius: 12px; border: 1.5px solid #e8ede8; overflow: hidden; transition: box-shadow .2s; }
        .asesor-card:hover { box-shadow: 0 4px 16px rgba(57,169,0,.1); }
        .asesor-header { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; }
        .asesor-body { padding: 16px 20px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .8rem; color: #fff; flex-shrink: 0; }
        .modulo-tag { display: inline-flex; align-items: center; gap: 4px; background: #eef5ee; border-radius: 6px; padding: 3px 8px; font-size: .72rem; font-weight: 600; color: #374151; margin: 2px; }
        .skeleton { background: linear-gradient(90deg,#f1f5f9 25%,#e2e8f0 50%,#f1f5f9 75%); background-size: 200% 100%; animation: shimmer 1.2s infinite; border-radius: 8px; }
        @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
        .empty-state { text-align: center; padding: 60px 20px; color: #9ca3af; }
        .empty-state p:first-child { font-size: 2.5rem; margin-bottom: 8px; }
        .bar-wrap { background: #e8ede8; border-radius: 99px; height: 9px; overflow: hidden; flex: 1; min-width: 50px; }
        .bar-fill  { height: 100%; border-radius: 99px; transition: width .7s cubic-bezier(.4,0,.2,1); }
        .sort-th   { cursor: pointer; user-select: none; white-space: nowrap; }
        .sort-th:hover { color: #39A900; }
        .sort-th.active { color: #39A900; }
        .rank-tr:hover td { background: #f0fae8; }
        .rank-tr td { transition: background .15s; }
    </style>
</head>
<body>

<header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between sticky top-0 z-40 shadow-sm">
    <div class="flex items-center gap-4">
        @include('partials.navbar-logo')
        <div class="w-px h-8 bg-gray-200"></div>
        <div>
            <p class="font-bold text-gray-800 text-sm leading-tight">{{ session('coordinador_nombre') }}</p>
            <p class="text-gray-400 text-xs">Panel de Coordinacion</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <nav class="flex items-center gap-1 bg-gray-100 rounded-xl p-1">
            <a href="{{ route('coordinador.panel') }}" class="nav-tab" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Dashboard</a>
            <a href="{{ route('coordinador.asesores') }}" class="nav-tab" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Asesores</a>
            <a href="{{ route('coordinador.modulos') }}" class="nav-tab" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Módulos</a>
            <a href="{{ route('coordinador.estadisticas') }}" class="nav-tab active" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;background:#39A900;color:#fff;text-decoration:none;">Estadísticas</a>
        </nav>
        <form method="POST" action="{{ route('coordinador.logout') }}">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-700 text-sm font-medium transition">Cerrar sesion</button>
        </form>
    </div>
</header>

<div class="max-w-7xl mx-auto px-6 py-6">

    <div class="flex items-start justify-between mb-5">
        <div>
            <h1 class="text-2xl font-black text-gray-900">Estadisticas por asesor</h1>
            <p class="text-gray-400 text-sm mt-1" id="subtitulo-fecha">Cargando datos de hoy...</p>
        </div>
        <div class="flex items-center gap-1 bg-gray-100 rounded-xl p-1">
            <button class="view-tab active" id="tab-individual" onclick="setVista('individual')">Individual</button>
            <button class="view-tab" id="tab-comparativa" onclick="setVista('comparativa')">Comparativa</button>
        </div>
    </div>

    <div class="card p-5 mb-5">
        <p class="label-xs mb-3">Filtros</p>
        <div class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-36">
                <label class="label-xs mb-1 block">Fecha</label>
                <input type="date" id="filtro-fecha" class="field" value="{{ today()->toDateString() }}">
            </div>
            <div class="flex-1 min-w-36">
                <label class="label-xs mb-1 block">Modulo</label>
                <select id="filtro-ventanilla" class="field">
                    <option value="">Todos los modulos</option>
                    @foreach($ventanillas as $v)
                        <option value="{{ $v->id }}">Modulo {{ $v->numero }} — {{ $v->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-36" id="wrap-asesor">
                <label class="label-xs mb-1 block">Asesor</label>
                <select id="filtro-asesor" class="field">
                    <option value="">Todos los asesores</option>
                    @foreach($asesores as $a)
                        <option value="{{ $a->id }}">{{ $a->nombre_completo }}</option>
                    @endforeach
                </select>
            </div>
            <button onclick="buscar()" class="btn-primary">Consultar</button>
            <button onclick="limpiar()" class="btn-ghost">Limpiar</button>
            <button onclick="descargarReporte()" class="btn-ghost" id="btn-reporte" title="Descargar reporte del día en PDF">
                🖨️ Reporte
            </button>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-3 mb-5" id="totales-row" style="display:none">
        <div class="stat-mini"><p class="label-xs">Total atendidos</p><p class="text-2xl font-black text-gray-900" id="tot-atendidos">—</p></div>
        <div class="stat-mini"><p class="label-xs">No presentados</p><p class="text-2xl font-black text-red-500" id="tot-nopres">—</p></div>
        <div class="stat-mini"><p class="label-xs">Tiempo prom. general</p><p class="text-2xl font-black text-blue-600" id="tot-tiempo">—</p></div>
    </div>

    <div id="resultados">
        <div class="empty-state"><p>📊</p><p class="font-semibold text-gray-500">Cargando...</p></div>
    </div>
</div>

<script>
const DATA_URL = "{{ route('coordinador.estadisticas.data') }}";
let vistaActual  = 'individual';
let datosActuales = null;
let sortCol = 'turnos_atendidos';
let sortDir = 'desc';

const AVATAR_COLS = ['#39A900','#7c3aed','#d97706','#e11d48','#0891b2','#059669','#db2777'];

function avatarColor(i) { return AVATAR_COLS[i % AVATAR_COLS.length]; }
function ef(a) {
    const t = a.turnos_atendidos + a.no_presentados;
    return t > 0 ? Math.round(a.turnos_atendidos / t * 100) : 0;
}
function efColor(p) { return p >= 80 ? '#22c55e' : p >= 60 ? '#eab308' : '#ef4444'; }
function efBg(p)    { return p >= 80 ? '#dcfce7' : p >= 60 ? '#fef9c3' : '#fee2e2'; }

// ── Tabs de vista ──────────────────────────────────────────────
function setVista(v) {
    vistaActual = v;
    document.getElementById('tab-individual').classList.toggle('active', v === 'individual');
    document.getElementById('tab-comparativa').classList.toggle('active', v === 'comparativa');
    const wa = document.getElementById('wrap-asesor');
    wa.style.opacity = v === 'comparativa' ? '.4' : '1';
    document.getElementById('filtro-asesor').disabled = v === 'comparativa';
    if (datosActuales) renderResultados(datosActuales);
}

// ── Fetch ──────────────────────────────────────────────────────
function buscar() {
    const fecha      = document.getElementById('filtro-fecha').value;
    const ventanilla = document.getElementById('filtro-ventanilla').value;
    const asesor     = vistaActual === 'individual' ? document.getElementById('filtro-asesor').value : '';
    mostrarSkeleton();
    const p = new URLSearchParams({ fecha });
    if (ventanilla) p.append('ventanilla_id', ventanilla);
    if (asesor)     p.append('asesor_id', asesor);
    fetch(`${DATA_URL}?${p}`)
        .then(r => r.json())
        .then(data => { datosActuales = data; renderResultados(data); })
        .catch(() => {
            document.getElementById('resultados').innerHTML =
                '<div class="empty-state"><p>⚠️</p><p class="font-semibold text-red-400">Error al cargar los datos</p></div>';
        });
}

function limpiar() {
    document.getElementById('filtro-fecha').value = new Date().toISOString().split('T')[0];
    document.getElementById('filtro-ventanilla').value = '';
    document.getElementById('filtro-asesor').value = '';
    datosActuales = null;
    document.getElementById('resultados').innerHTML =
        '<div class="empty-state"><p>📊</p><p class="font-semibold text-gray-500">Selecciona los filtros y presiona Consultar</p></div>';
    document.getElementById('totales-row').style.display = 'none';
    document.getElementById('subtitulo-fecha').textContent = 'Selecciona los filtros y consulta el rendimiento del equipo';
}

function descargarReporte() {
    const fecha      = document.getElementById('filtro-fecha').value;
    const ventanilla = document.getElementById('filtro-ventanilla').value;
    const asesor     = vistaActual === 'individual' ? document.getElementById('filtro-asesor').value : '';
    const base       = "{{ route('coordinador.estadisticas.reporte') }}";
    const p          = new URLSearchParams({ fecha });
    if (ventanilla) p.append('ventanilla_id', ventanilla);
    if (asesor)     p.append('asesor_id', asesor);
    window.open(`${base}?${p}`, '_blank');
}

function mostrarSkeleton() {
    document.getElementById('resultados').innerHTML =
        '<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">' +
        [1,2,3].map(() =>
            '<div class="asesor-card"><div class="asesor-header gap-3">' +
            '<div class="skeleton w-9 h-9 rounded-full"></div>' +
            '<div class="flex-1 ml-3"><div class="skeleton h-4 w-32 mb-2"></div><div class="skeleton h-3 w-20"></div></div>' +
            '</div><div class="asesor-body grid grid-cols-3 gap-3">' +
            [1,2,3].map(() => '<div class="stat-mini"><div class="skeleton h-3 w-14 mx-auto mb-2"></div><div class="skeleton h-6 w-10 mx-auto"></div></div>').join('') +
            '</div></div>'
        ).join('') + '</div>';
}

// ── Render principal ───────────────────────────────────────────
function renderResultados(data) {
    document.getElementById('subtitulo-fecha').textContent = data.fecha;
    if (data.asesores.length > 0) {
        document.getElementById('totales-row').style.display = '';
        document.getElementById('tot-atendidos').textContent = data.totales.turnos;
        document.getElementById('tot-nopres').textContent    = data.totales.no_presentados;
        document.getElementById('tot-tiempo').textContent    = data.totales.tiempo_prom;
    } else {
        document.getElementById('totales-row').style.display = 'none';
    }
    if (!data.asesores.length) {
        document.getElementById('resultados').innerHTML =
            '<div class="empty-state"><p>🔍</p><p class="font-semibold text-gray-500">No hay datos para los filtros seleccionados</p></div>';
        return;
    }
    vistaActual === 'comparativa' ? renderComparativa(data.asesores) : renderIndividual(data.asesores);
}

// ── Vista individual ───────────────────────────────────────────
function renderIndividual(asesores) {
    const cards = asesores.map((a, i) => {
        const ini = a.nombre.substring(0, 2).toUpperCase();
        const pct = ef(a);
        const modulos = a.modulos.map(m =>
            '<span class="modulo-tag">M' + String(m.ventanilla).padStart(2,'0') +
            ' · ' + m.inicio + '–' + m.fin + '</span>'
        ).join('');
        return '<div class="asesor-card">' +
            '<div class="asesor-header">' +
                '<div class="flex items-center gap-3">' +
                    '<div class="avatar" style="background:' + avatarColor(i) + '">' + ini + '</div>' +
                    '<div><p class="font-bold text-gray-800 text-sm">' + a.nombre + '</p>' +
                    '<div class="flex flex-wrap mt-1">' + modulos + '</div></div>' +
                '</div>' +
                '<div class="text-right"><p class="label-xs">Eficiencia</p>' +
                '<span class="inline-block px-2 py-1 rounded-lg font-black text-base" style="background:' + efBg(pct) + ';color:' + efColor(pct) + '">' + pct + '%</span></div>' +
            '</div>' +
            '<div class="asesor-body">' +
                '<div class="grid grid-cols-3 gap-3 mb-3">' +
                    '<div class="stat-mini"><p class="label-xs">Atendidos</p><p class="text-2xl font-black text-green-600">' + a.turnos_atendidos + '</p></div>' +
                    '<div class="stat-mini"><p class="label-xs">No presentes</p><p class="text-2xl font-black text-red-500">' + a.no_presentados + '</p></div>' +
                    '<div class="stat-mini"><p class="label-xs">T. pausa</p><p class="text-xl font-black text-orange-500">' + a.tiempo_pausa + '</p></div>' +
                '</div>' +
                '<div class="flex items-center justify-between bg-blue-50 rounded-xl px-4 py-3">' +
                    '<div><p class="label-xs" style="color:#1d4ed8">Tiempo promedio por turno</p>' +
                    '<p class="text-xl font-black text-blue-700">' + a.tiempo_prom + '</p></div>' +
                    '<span class="text-2xl">⏱️</span>' +
                '</div>' +
            '</div>' +
        '</div>';
    }).join('');
    document.getElementById('resultados').innerHTML =
        '<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">' + cards + '</div>';
}

// ── Vista comparativa ──────────────────────────────────────────
function sortBy(col) {
    if (sortCol === col) {
        sortDir = sortDir === 'desc' ? 'asc' : 'desc';
    } else {
        sortCol = col;
        sortDir = 'desc';
    }
    if (datosActuales) renderComparativa(datosActuales.asesores);
}

function renderComparativa(asesores) {
    const datos = asesores.map((a, i) => ({ ...a, _ef: ef(a), _i: i }));

    const sorted = [...datos].sort((a, b) => {
        const va = a[sortCol] ?? 0;
        const vb = b[sortCol] ?? 0;
        return sortDir === 'desc' ? vb - va : va - vb;
    });

    const max = {
        turnos_atendidos: Math.max(...datos.map(a => a.turnos_atendidos), 1),
        no_presentados:   Math.max(...datos.map(a => a.no_presentados), 1),
        _ef:              100,
        tiempo_prom_seg:  Math.max(...datos.map(a => a.tiempo_prom_seg), 1),
        tiempo_pausa_seg: Math.max(...datos.map(a => a.tiempo_pausa_seg), 1),
    };

    function th(col, label) {
        const active = sortCol === col;
        const arrow  = active ? (sortDir === 'desc' ? ' ↓' : ' ↑') : ' ↕';
        return '<th class="sort-th label-xs pb-3 pr-6 text-left' + (active ? ' active' : '') +
               '" onclick="sortBy(\'' + col + '\')">' + label + arrow + '</th>';
    }

    function bar(val, maxVal, color) {
        const pct = Math.round((val / maxVal) * 100);
        return '<div class="flex items-center gap-2">' +
               '<div class="bar-wrap"><div class="bar-fill" style="width:' + pct + '%;background:' + color + '"></div></div>' +
               '</div>';
    }

    const medals = ['🥇','🥈','🥉'];

    const filas = sorted.map((a, rank) => {
        const medal = rank < 3
            ? '<span class="text-lg">' + medals[rank] + '</span>'
            : '<span class="text-sm font-bold text-gray-400">' + (rank + 1) + '</span>';
        const ini = a.nombre.substring(0, 2).toUpperCase();
        const pct = a._ef;

        return '<tr class="rank-tr border-t border-gray-100">' +
            '<td class="py-3 pr-4 text-center">' + medal + '</td>' +
            '<td class="py-3 pr-6">' +
                '<div class="flex items-center gap-2">' +
                    '<div class="avatar" style="background:' + avatarColor(a._i) + ';width:30px;height:30px;font-size:.72rem">' + ini + '</div>' +
                    '<span class="font-semibold text-gray-800 text-sm">' + a.nombre + '</span>' +
                '</div>' +
            '</td>' +
            '<td class="py-3 pr-6">' +
                '<div class="flex items-center gap-2">' +
                bar(a.turnos_atendidos, max.turnos_atendidos, '#22c55e') +
                '<span class="text-sm font-bold text-gray-700 w-6 text-right flex-shrink-0">' + a.turnos_atendidos + '</span>' +
                '</div>' +
            '</td>' +
            '<td class="py-3 pr-6">' +
                '<div class="flex items-center gap-2">' +
                bar(a.no_presentados, max.no_presentados, '#ef4444') +
                '<span class="text-sm font-bold text-gray-700 w-6 text-right flex-shrink-0">' + a.no_presentados + '</span>' +
                '</div>' +
            '</td>' +
            '<td class="py-3 pr-6">' +
                '<div class="flex items-center gap-2">' +
                bar(pct, 100, efColor(pct)) +
                '<span class="text-sm font-bold w-10 text-right flex-shrink-0" style="color:' + efColor(pct) + '">' + pct + '%</span>' +
                '</div>' +
            '</td>' +
            '<td class="py-3 pr-6">' +
                '<div class="flex items-center gap-2">' +
                bar(a.tiempo_prom_seg, max.tiempo_prom_seg, '#8b5cf6') +
                '<span class="text-xs font-bold text-gray-600 w-14 text-right flex-shrink-0">' + a.tiempo_prom + '</span>' +
                '</div>' +
            '</td>' +
            '<td class="py-3">' +
                '<div class="flex items-center gap-2">' +
                bar(a.tiempo_pausa_seg, max.tiempo_pausa_seg, '#f97316') +
                '<span class="text-xs font-bold text-gray-600 w-14 text-right flex-shrink-0">' + a.tiempo_pausa + '</span>' +
                '</div>' +
            '</td>' +
        '</tr>';
    }).join('');

    document.getElementById('resultados').innerHTML =
        '<div class="card overflow-hidden">' +
            '<div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">' +
                '<p class="font-bold text-gray-800 text-sm">Ranking de desempeño — ' + sorted.length + ' asesores</p>' +
                '<p class="text-xs text-gray-400">Haz clic en una columna para ordenar</p>' +
            '</div>' +
            '<div class="overflow-x-auto">' +
                '<table class="w-full px-6" style="border-collapse:collapse">' +
                    '<thead><tr class="px-6">' +
                        '<th class="label-xs pb-3 pr-4 text-center w-10 pl-6">#</th>' +
                        '<th class="label-xs pb-3 pr-6 text-left">Asesor</th>' +
                        th('turnos_atendidos', 'Atendidos') +
                        th('no_presentados',   'No presentes') +
                        th('_ef',              'Eficiencia') +
                        th('tiempo_prom_seg',  'T. promedio') +
                        th('tiempo_pausa_seg', 'T. pausa') +
                    '</tr></thead>' +
                    '<tbody>' + filas + '</tbody>' +
                '</table>' +
            '</div>' +
            '<div class="px-6 py-3 border-t border-gray-100 flex gap-6 text-xs text-gray-400">' +
                '<span><span style="color:#22c55e">■</span> Atendidos</span>' +
                '<span><span style="color:#ef4444">■</span> No presentes</span>' +
                '<span><span style="color:#39A900">■</span> Eficiencia</span>' +
                '<span><span style="color:#8b5cf6">■</span> T. promedio</span>' +
                '<span><span style="color:#f97316">■</span> T. pausa</span>' +
            '</div>' +
        '</div>';
}

buscar();
</script>

</body>
</html>

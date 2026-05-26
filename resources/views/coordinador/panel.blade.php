<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Coordinador — APE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f4f7f4; min-height: 100vh; }
        .card { background: #fff; border-radius: 14px; border: 1.5px solid #e8ede8; }
        .label-xs { font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
        .badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 700; padding: 3px 9px; border-radius: 99px; }
        .badge-disponible { background: #dcfce7; color: #166534; }
        .badge-ocupado    { background: #fef9c3; color: #854d0e; }
        .badge-pausa      { background: #ffedd5; color: #9a3412; }
        .badge-inactivo   { background: #f1f5f9; color: #64748b; }
        .badge-espera     { background: #f0fae8; color: #39A900; }
        .badge-libre      { background: #f1f5f9; color: #64748b; }
        .stat-card { background: #fff; border-radius: 12px; border: 1.5px solid #e8ede8; padding: 18px 22px; }
        .btn-primary { background: #39A900; color: #fff; font-weight: 700; border-radius: 10px; padding: 14px 20px; border: none; cursor: pointer; transition: background .2s; width: 100%; font-size: .95rem; }
        .btn-primary:hover { background: #2d8600; }
        .btn-primary:disabled { background: #b5d9a0; cursor: not-allowed; color: #fff; }
        .btn-outline { background: #fff; color: #39A900; font-weight: 600; border-radius: 10px; padding: 12px 20px; border: 1.5px solid #c8e6b8; cursor: pointer; transition: all .2s; width: 100%; font-size: .9rem; }
        .btn-outline:hover { background: #f0fae8; border-color: #39A900; }
        .btn-danger { background: #fff; color: #dc2626; font-weight: 600; border-radius: 10px; padding: 12px 20px; border: 1.5px solid #fca5a5; cursor: pointer; transition: all .2s; width: 100%; font-size: .9rem; }
        .btn-danger:hover { background: #fef2f2; }
        .btn-orange { background: #fff; color: #d97706; font-weight: 600; border-radius: 10px; padding: 12px 20px; border: 1.5px solid #fde68a; cursor: pointer; transition: all .2s; width: 100%; font-size: .9rem; }
        .btn-orange:hover { background: #fffbeb; }
        .row-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 10px; background: #f8faf8; border: 1px solid #e8ede8; margin-bottom: 7px; transition: background .15s; }
        .row-item:hover { background: #f0fae8; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .78rem; color: #fff; flex-shrink: 0; }
        .ventanilla-card { border-radius: 12px; border: 1.5px solid #e8ede8; padding: 14px 16px; transition: all .3s; }
        .ventanilla-activa  { border-color: #86efac; background: #f0fdf4; }
        .ventanilla-ocupado { border-color: #fde68a; background: #fefce8; }
        .ventanilla-pausa   { border-color: #fed7aa; background: #fff7ed; }
        .ventanilla-libre   { border-color: #e8ede8; background: #f8faf8; }
        .section-title { font-size: .8rem; font-weight: 800; color: #374151; display: flex; align-items: center; gap: 8px; }
        .live-dot { width: 7px; height: 7px; border-radius: 50%; background: #39A900; display: inline-block; animation: pulse-dot 1.5s ease-in-out infinite; flex-shrink: 0; }
        .progress-bar { height: 6px; border-radius: 99px; background: #e8ede8; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 99px; background: #39A900; transition: width .6s ease; }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.3} }
        @keyframes fadeIn { from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:translateY(0)} }
        .fade-in { animation: fadeIn .3s ease both; }
        .kpi-val { font-size: 2rem; font-weight: 900; line-height: 1; transition: all .3s; }
        #estado-conexion { transition: color .3s; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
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
        <p class="font-bold text-gray-700 tabular-nums text-sm hidden md:block" id="reloj">--:--:--</p>
        <nav class="flex items-center gap-1 bg-gray-100 rounded-xl p-1">
            <a href="{{ route('coordinador.panel') }}" class="nav-tab active" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;background:#39A900;color:#fff;text-decoration:none;">Dashboard</a>
            <a href="{{ route('coordinador.asesores') }}" class="nav-tab" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Asesores</a>
            <a href="{{ route('coordinador.modulos') }}" class="nav-tab" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Módulos</a>
            <a href="{{ route('coordinador.estadisticas') }}" class="nav-tab" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Estadisticas</a>
        </nav>
        <span id="estado-conexion" class="badge badge-disponible">
            <span class="live-dot"></span> En vivo
        </span>
        <form method="POST" action="{{ route('coordinador.logout') }}">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-700 text-sm font-medium transition">Cerrar sesion</button>
        </form>
    </div>
</header>

<div class="max-w-7xl mx-auto px-6 py-5">

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3 mb-4">
        <div class="stat-card"><p class="label-xs">Asesores activos</p><p class="kpi-val text-gray-900" id="k-asesores">—</p><p class="text-xs text-gray-400 mt-1">En sesion ahora</p></div>
        <div class="stat-card"><p class="label-xs">En pausa</p><p class="kpi-val text-orange-500" id="k-pausas">—</p><p class="text-xs text-gray-400 mt-1">Pausas activas</p></div>
        <div class="stat-card"><p class="label-xs">Cola espera</p><p class="kpi-val text-[#39A900]" id="k-cola">—</p><p class="text-xs text-gray-400 mt-1">Pendientes</p></div>
        <div class="stat-card"><p class="label-xs">Atendidos hoy</p><p class="kpi-val text-[#39A900]" id="k-atendidos">—</p><p class="text-xs text-gray-400 mt-1" id="k-atendidos-sub">De — totales</p></div>
        <div class="stat-card"><p class="label-xs">No presentados</p><p class="kpi-val text-red-500" id="k-nopres">—</p><p class="text-xs text-gray-400 mt-1">Hoy</p></div>
        <div class="stat-card"><p class="label-xs">Tiempo promedio</p><p class="kpi-val text-gray-900" id="k-tiempo">—</p><p class="text-xs text-gray-400 mt-1" id="k-tiempo-sub">Sin datos</p></div>
    </div>

    {{-- Barra progreso --}}
    <div class="card px-5 py-3 mb-4 flex items-center gap-4">
        <p class="label-xs whitespace-nowrap">Progreso del dia</p>
        <div class="progress-bar flex-1"><div class="progress-fill" id="progreso-bar" style="width:0%"></div></div>
        <p class="text-xs font-bold text-gray-600 whitespace-nowrap" id="progreso-txt">0% atendidos</p>
    </div>

    {{-- Ventanillas --}}
    <div class="card p-5 mb-4">
        <p class="section-title mb-3"><span class="live-dot"></span> Estado de modulos</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3" id="ventanillas-grid">
            @foreach($ventanillas as $v)
            <div class="ventanilla-card ventanilla-libre" id="vent-{{ $v->numero }}">
                <div class="flex items-center justify-between mb-1">
                    <p class="font-black text-gray-800 text-lg">M{{ str_pad($v->numero, 2, '0', STR_PAD_LEFT) }}</p>
                    <span class="badge badge-libre vent-badge-{{ $v->numero }}">Libre</span>
                </div>
                <p class="text-xs text-gray-500 truncate vent-asesor-{{ $v->numero }}">Sin asesor</p>
                <p class="text-xs text-gray-400 mt-1 vent-info-{{ $v->numero }}"></p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Asesores + Cola --}}
    <div class="grid grid-cols-12 gap-4 mb-4">

        <div class="col-span-12 lg:col-span-7">
            <div class="card p-5 h-full">
                <div class="flex items-center justify-between mb-4">
                    <p class="section-title"><span class="live-dot"></span> Asesores en sesion</p>
                    <span class="badge badge-disponible" id="badge-asesores">0 activos</span>
                </div>
                <div id="lista-asesores">
                    <p class="text-center text-gray-400 text-sm py-8">Cargando...</p>
                </div>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-5">
            <div class="card p-5 h-full">
                <div class="flex items-center justify-between mb-4">
                    <p class="section-title"><span class="live-dot"></span> Cola de espera</p>
                    <span class="badge badge-espera" id="badge-cola">0 turnos</span>
                </div>
                <div id="lista-cola">
                    <p class="text-center text-gray-400 text-sm py-8">Cargando...</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Últimos atendidos --}}
    <div class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <p class="section-title"><span class="live-dot"></span> Ultimos turnos atendidos hoy</p>
            <span class="text-xs text-gray-400" id="badge-atendidos-total"></span>
        </div>
        <div id="tabla-atendidos">
            <p class="text-center text-gray-400 text-sm py-6">Cargando...</p>
        </div>
    </div>

</div>

<script>
const DATA_URL = "{{ route('coordinador.panel.data') }}";

const COLORES_PREFIJO = { V:'#7c3aed', E:'#d97706', P:'#e11d48', G:'#39A900' };
const BADGE_ESTADO = {
    disponible: ['badge-disponible', 'Disponible'],
    ocupado:    ['badge-ocupado',    'En atencion'],
    pausa:      ['badge-pausa',      'En pausa'],
    inactivo:   ['badge-inactivo',   'Inactivo'],
    libre:      ['badge-libre',      'Libre'],
};
const AVATAR_COLOR = {
    disponible: '#22c55e', ocupado: '#eab308', pausa: '#f97316', inactivo: '#94a3b8',
};
const VENT_CLASS = {
    disponible: 'ventanilla-activa', ocupado: 'ventanilla-ocupado',
    pausa: 'ventanilla-pausa', inactivo: 'ventanilla-pausa', libre: 'ventanilla-libre',
};

function set(id, val) {
    const el = document.getElementById(id);
    if (el && el.textContent !== String(val)) el.textContent = val;
}

function renderKpis(k) {
    set('k-asesores', k.asesores_activos);
    set('k-pausas',   k.pausas_activas);
    set('k-cola',     k.cola_espera);
    set('k-atendidos', k.atendidos_hoy);
    set('k-atendidos-sub', `De ${k.turnos_hoy} totales`);
    set('k-nopres',   k.no_presentados);
    set('k-tiempo',   k.tiempo_promedio ?? '—');
    set('k-tiempo-sub', k.tiempo_promedio ? 'min por turno' : 'Sin datos');
    const bar = document.getElementById('progreso-bar');
    if (bar) bar.style.width = k.progreso_pct + '%';
    set('progreso-txt', k.progreso_pct + '% atendidos');
}

function renderVentanillas(ventanillas) {
    ventanillas.forEach(v => {
        const num = v.numero;
        const card  = document.getElementById(`vent-${num}`);
        const badge = document.querySelector(`.vent-badge-${num}`);
        const asesorEl = document.querySelector(`.vent-asesor-${num}`);
        const infoEl   = document.querySelector(`.vent-info-${num}`);
        if (!card) return;

        const [badgeCls, badgeTxt] = BADGE_ESTADO[v.estado] ?? BADGE_ESTADO.libre;
        const ventCls = VENT_CLASS[v.estado] ?? 'ventanilla-libre';

        card.className = `ventanilla-card ${ventCls}`;
        if (badge) { badge.className = `badge ${badgeCls} vent-badge-${num}`; badge.textContent = badgeTxt; }
        if (asesorEl) asesorEl.textContent = v.asesor ?? 'Sin asesor';
        if (infoEl) {
            infoEl.textContent = v.turno
                ? `${v.turno === 'manana' ? '🌅 Mañana' : '🌇 Tarde'} · Desde ${v.desde}`
                : '';
        }
    });
}

function renderAsesores(sesiones) {
    const el = document.getElementById('lista-asesores');
    set('badge-asesores', sesiones.length + ' activos');
    if (!sesiones.length) {
        el.innerHTML = `<div class="text-center py-10 text-gray-400 text-sm"><p class="text-3xl mb-2">👤</p>No hay asesores activos</div>`;
        return;
    }
    el.innerHTML = sesiones.map(s => {
        const [badgeCls, badgeTxt] = BADGE_ESTADO[s.estado] ?? BADGE_ESTADO.inactivo;
        const avatarColor = AVATAR_COLOR[s.estado] ?? '#94a3b8';
        const turnoIcon = s.turno === 'manana' ? '🌅' : '🌇';
        const extra = s.estado === 'pausa'
            ? `<p class="text-xs text-orange-500 mt-0.5">⏸ Pausa: ${s.pausa_motivo} · ${s.pausa_desde}</p>`
            : s.turno_codigo
                ? `<p class="text-xs text-[#39A900] mt-0.5">🎫 Atendiendo: <strong>${s.turno_codigo}</strong></p>`
                : '';
        return `
        <div class="row-item fade-in">
            <div class="flex items-center gap-3">
                <div class="avatar" style="background:${avatarColor}">${s.iniciales}</div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">${s.nombre}</p>
                    <p class="text-xs text-gray-400">Modulo ${s.ventanilla} &bull; Desde ${s.inicio_sesion}</p>
                    ${extra}
                </div>
            </div>
            <span class="badge ${badgeCls}"><span class="w-1.5 h-1.5 rounded-full bg-current"></span> ${badgeTxt}</span>
        </div>`;
    }).join('');
}

function renderCola(cola) {
    const el = document.getElementById('lista-cola');
    set('badge-cola', cola.length + ' turnos');
    if (!cola.length) {
        el.innerHTML = `<div class="text-center py-10 text-gray-400 text-sm"><p class="text-3xl mb-2">✅</p>Cola vacia</div>`;
        return;
    }
    el.innerHTML = cola.slice(0, 10).map(t => {
        const col = COLORES_PREFIJO[t.prefijo] ?? '#39A900';
        const tiempoColor = t.espera_min > 15 ? 'color:#ef4444;font-weight:700' : 'color:#6b7280';
        const sig = t.es_primero ? `<span class="badge badge-disponible text-xs">SIGUIENTE</span>` : '';
        return `
        <div class="row-item">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-black flex-shrink-0" style="background:${col}">${t.prefijo}</div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">${t.codigo}</p>
                    <p class="text-xs text-gray-400">${t.tipo}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs" style="${tiempoColor}">${t.espera_min}m</p>
                ${sig}
            </div>
        </div>`;
    }).join('');
    if (cola.length > 10) {
        el.innerHTML += `<p class="text-center text-xs text-gray-400 mt-2">+ ${cola.length - 10} turnos mas</p>`;
    }
}

function renderAtendidos(lista) {
    const el = document.getElementById('tabla-atendidos');
    set('badge-atendidos-total', lista.length + ' registros');
    if (!lista.length) {
        el.innerHTML = `<p class="text-center text-gray-400 text-sm py-6">No hay turnos atendidos hoy todavia</p>`;
        return;
    }
    const filas = lista.map(t => {
        const col = COLORES_PREFIJO[t.prefijo] ?? '#39A900';
        return `<tr class="border-t border-gray-100">
            <td class="py-2.5 pr-4 font-bold text-gray-800">${t.codigo}</td>
            <td class="py-2.5 pr-4"><span class="inline-block px-2 py-0.5 rounded text-white text-xs font-bold" style="background:${col}">${t.prefijo}</span></td>
            <td class="py-2.5 pr-4 text-gray-600 text-sm">${t.asesor}</td>
            <td class="py-2.5 pr-4 text-gray-500 tabular-nums text-sm">${t.inicio}</td>
            <td class="py-2.5 pr-4 text-gray-500 tabular-nums text-sm">${t.fin}</td>
            <td class="py-2.5 font-semibold text-gray-700 tabular-nums text-sm">${t.duracion}</td>
        </tr>`;
    }).join('');
    el.innerHTML = `
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left">
                <th class="label-xs pb-3 pr-4">Turno</th>
                <th class="label-xs pb-3 pr-4">Tipo</th>
                <th class="label-xs pb-3 pr-4">Asesor</th>
                <th class="label-xs pb-3 pr-4">Inicio</th>
                <th class="label-xs pb-3 pr-4">Fin</th>
                <th class="label-xs pb-3">Duracion</th>
            </tr></thead>
            <tbody>${filas}</tbody>
        </table>
    </div>`;
}

async function fetchData() {
    try {
        const res  = await fetch(DATA_URL);
        const data = await res.json();

        renderKpis(data.kpis);
        renderVentanillas(data.ventanillas);
        renderAsesores(data.sesiones);
        renderCola(data.cola);
        renderAtendidos(data.ultimos_atendidos);

        const badge = document.getElementById('estado-conexion');
        badge.className = 'badge badge-disponible';
        badge.innerHTML = '<span class="live-dot"></span> En vivo';
    } catch (e) {
        const badge = document.getElementById('estado-conexion');
        badge.className = 'badge badge-inactivo';
        badge.innerHTML = '⚠️ Sin conexion';
    }
}

// Reloj
setInterval(() => {
    document.getElementById('reloj').textContent = new Date().toLocaleTimeString('es-CO');
}, 1000);

// Primera carga y polling cada 5 segundos
fetchData();
setInterval(fetchData, 5000);
</script>

</body>
</html>

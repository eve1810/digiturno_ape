<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Asesor — APE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f4f7f4; min-height: 100vh; }
        .card { background: #fff; border-radius: 14px; border: 1.5px solid #e8ede8; }
        .btn-primary { background: #39A900; color: #fff; font-weight: 700; border-radius: 10px; padding: 14px 20px; border: none; cursor: pointer; transition: background .2s; width: 100%; font-size: .95rem; }
        .btn-primary:hover { background: #2d8600; }
        .btn-primary:disabled { background: #b5d9a0; cursor: not-allowed; color: #fff; }
        .btn-outline { background: #fff; color: #39A900; font-weight: 600; border-radius: 10px; padding: 12px 20px; border: 1.5px solid #c8e6b8; cursor: pointer; transition: all .2s; width: 100%; font-size: .9rem; }
        .btn-outline:hover { background: #f0fae8; border-color: #39A900; }
        .btn-danger { background: #fff; color: #dc2626; font-weight: 600; border-radius: 10px; padding: 12px 20px; border: 1.5px solid #fca5a5; cursor: pointer; transition: all .2s; width: 100%; font-size: .9rem; }
        .btn-danger:hover { background: #fef2f2; }
        .btn-orange { background: #fff; color: #d97706; font-weight: 600; border-radius: 10px; padding: 12px 20px; border: 1.5px solid #fde68a; cursor: pointer; transition: all .2s; width: 100%; font-size: .9rem; }
        .btn-orange:hover { background: #fffbeb; }
        .badge { display: inline-flex; align-items: center; gap: 5px; font-size: .75rem; font-weight: 700; padding: 4px 10px; border-radius: 99px; }
        .badge-disponible { background: #dcfce7; color: #166534; }
        .badge-ocupado    { background: #fef9c3; color: #854d0e; }
        .badge-pausa      { background: #ffedd5; color: #9a3412; }
        .badge-inactivo   { background: #f1f5f9; color: #64748b; }
        .fila-item { display: flex; align-items: center; justify-content: space-between; padding: 13px 16px; border-radius: 10px; background: #f8faf8; border: 1px solid #e8ede8; margin-bottom: 8px; transition: background .15s; }
        .fila-item:hover { background: #f0fae8; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .78rem; color: #fff; flex-shrink: 0; }
        .motivo-btn { border: 1.5px solid #e0ebe0; border-radius: 10px; padding: 14px 10px; text-align: center; cursor: pointer; transition: all .2s; background: #fff; font-size: .85rem; font-weight: 600; color: #555; }
        .motivo-btn:hover, .motivo-btn.activo { border-color: #39A900; background: #f0fae8; color: #1a5c00; }
        #modal-pausa { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 50; align-items: center; justify-content: center; }
        #modal-pausa.open { display: flex; }
        .stat-card { background: #fff; border-radius: 12px; border: 1.5px solid #e8ede8; padding: 16px 20px; }
        .label-xs { font-size: .7rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
    </style>
</head>
<body>

@php
    $estado      = $asesor->ase_estado;
    $enPausa     = $estado === 'inactivo' && $pausaActiva;
    $enTurno     = $estado === 'ocupado' && $turnoActual;
    $disponible  = $estado === 'disponible';
    $turnoEstado = $turnoActual?->estado;
    $badgeCls = match($estado) {
        'disponible' => 'badge-disponible',
        'ocupado'    => 'badge-ocupado',
        'inactivo'   => 'badge-pausa',
        default      => 'badge-inactivo',
    };
    $badgeTxt = match($estado) {
        'disponible' => 'Disponible',
        'ocupado'    => 'En atencion',
        'inactivo'   => 'En pausa',
        default      => 'Inactivo',
    };
@endphp

{{-- NAVBAR --}}
<header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between sticky top-0 z-40">
    <div class="flex items-center gap-4">
        @include('partials.navbar-logo')
        <div class="w-px h-8 bg-gray-200"></div>
        <div>
            <p class="font-bold text-gray-800 text-sm leading-tight">{{ session('asesor_nombre') }}</p>
            <p class="text-gray-400 text-xs">
                Modulo {{ $ventanilla->numero ?? '-' }} — {{ $ventanilla->nombre ?? '' }}
            </p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <span class="badge {{ $badgeCls }}">
            <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ $badgeTxt }}
        </span>
        <form method="POST" action="{{ route('asesor.logout') }}">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-700 text-sm font-medium transition">Cerrar sesion</button>
        </form>
    </div>
</header>

{{-- FLASH --}}
@foreach(['success'=>'green','info'=>'blue','error'=>'red'] as $t=>$c)
    @if(session($t))
        <div class="mx-6 mt-3 px-4 py-3 rounded-xl text-sm bg-{{ $c }}-50 border border-{{ $c }}-200 text-{{ $c }}-700">{{ session($t) }}</div>
    @endif
@endforeach
@if(session('turno_llamado'))
    <div class="mx-6 mt-3 px-4 py-3 rounded-xl text-sm font-semibold" style="background:#f0fae8;border:1px solid #bbf7d0;color:#166534">
        🔔 Turno <strong>{{ session('turno_llamado') }}</strong> llamado — Modulo {{ $ventanilla->numero ?? '-' }}
    </div>
@endif

<div class="max-w-6xl mx-auto px-6 py-5 grid grid-cols-12 gap-5">

    {{-- ── COLUMNA IZQUIERDA ── --}}
    <div class="col-span-12 lg:col-span-4 flex flex-col gap-4">

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-3">
            <div class="stat-card">
                <p class="label-xs">Cola de espera</p>
                <p class="text-3xl font-black text-gray-900">{{ $turnosEspera->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">Espera media: ~{{ $turnosEspera->count() * 8 }}m</p>
            </div>
            <div class="stat-card">
                <p class="label-xs">Tiempo sesion</p>
                <p class="text-3xl font-black text-gray-900 tabular-nums" id="sesion-timer">00:00</p>
                <p class="text-xs text-gray-400 mt-1">Turno activo</p>
            </div>
        </div>

        {{-- Controles --}}
        <div class="card p-5">
            <p class="label-xs mb-4">Controles principales</p>

            @if($enPausa)
                <form method="POST" action="{{ route('asesor.reanudar') }}" class="mb-3">
                    @csrf
                    <button class="btn-primary">▶ Reanudar</button>
                </form>

            @elseif($enTurno)
                @if($turnoEstado === 'llamado')
                    <form method="POST" action="{{ route('asesor.turno.iniciar', $turnoActual->id) }}" class="mb-3">
                        @csrf
                        <button class="btn-primary">>> Iniciar Atencion</button>
                    </form>
                    {{-- Countdown 2 minutos --}}
                    <div class="rounded-xl px-4 py-3 mb-3 text-center" style="background:#fffbeb;border:1.5px solid #fde68a;">
                        <p class="label-xs" style="color:#92400e">Tiempo para presentarse</p>
                        <p id="countdown-llamado" class="text-3xl font-black tabular-nums" style="color:#d97706">2:00</p>
                        <p class="text-xs mt-1" style="color:#92400e">Si no se presenta, se marcará automáticamente</p>
                    </div>
                    <form method="POST" action="{{ route('asesor.turno.no-presentado', $turnoActual->id) }}" id="form-no-presentado">
                        @csrf
                        <button class="btn-danger">No se presento</button>
                    </form>
                @elseif($turnoEstado === 'atendido')
                    <div class="text-center mb-4">
                        <p class="label-xs">Tiempo en atencion</p>
                        <p id="cronometro" data-inicio="{{ ($turnoActual->inicio_atencion ?? $turnoActual->llamado_at)?->timestamp }}"
                           class="text-4xl font-black tabular-nums" style="color:#39A900">00:00</p>
                    </div>
                    <form method="POST" action="{{ route('asesor.turno.finalizar', $turnoActual->id) }}"
                        @if(!$turnoActual->inicio_atencion) onsubmit="return confirm('La atencion no fue iniciada formalmente. ¿Cerrar turno?')" @endif>
                        @csrf
                        <button class="btn-danger">Finalizar Atencion</button>
                    </form>
                @endif

            @else
                @if($turnosEspera->count() > 0)
                    <form method="POST" action="{{ route('asesor.turno.aceptar') }}" class="mb-3">
                        @csrf
                        <button class="btn-primary">>> Aceptar Proximo Usuario</button>
                    </form>
                @else
                    <button disabled class="btn-primary mb-3">Sin turnos pendientes</button>
                @endif
                @if($disponible)
                    <form method="POST" action="{{ route('asesor.pausar') }}">
                        @csrf
                        <input type="hidden" name="motivo" value="otro">
                        <button class="btn-orange">⏸ Pausar</button>
                    </form>
                @endif
            @endif
        </div>

        {{-- Cola --}}
        <div class="card p-5 flex-1">
            <div class="flex items-center justify-between mb-4">
                <p class="label-xs">Siguientes en la fila</p>
                <span class="badge badge-disponible">EN VIVO</span>
            </div>
            @forelse($turnosEspera->take(6) as $t)
            @php
                $p = strtoupper($t->tipoPoblacion->prefijo ?? 'G');
                $colores = ['V'=>'#7c3aed','E'=>'#d97706','P'=>'#e11d48','G'=>'#39A900'];
                $col = $colores[$p] ?? '#39A900';
                $ini = strtoupper(substr($t->tipoPoblacion->nombre ?? 'G', 0, 2));
            @endphp
            <div class="fila-item">
                <div class="flex items-center gap-3">
                    <div class="avatar" style="background:{{ $col }}">{{ $ini }}</div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">{{ $t->codigo }}</p>
                        <p class="text-xs text-gray-400">{{ $t->created_at?->diffForHumans() }}</p>
                    </div>
                </div>
                @if($loop->first)
                    <span class="badge badge-disponible text-xs">SIGUIENTE</span>
                @endif
            </div>
            @empty
            <p class="text-center text-gray-400 text-sm py-6">Cola vacia</p>
            @endforelse
        </div>
    </div>

    {{-- ── COLUMNA DERECHA ── --}}
    <div class="col-span-12 lg:col-span-8">
        <div class="card p-6 min-h-96">

            @if($enTurno)
            @php
                $prefijo  = strtoupper($turnoActual->tipoPoblacion->prefijo ?? '');
                $colorMap = ['V'=>'#7c3aed','E'=>'#d97706','P'=>'#e11d48'];
                $color    = $colorMap[$prefijo] ?? '#39A900';
                $nombre   = $turnoActual->tipoPoblacion->nombre ?? 'Atencion General';
            @endphp

            {{-- Header turno --}}
            <div class="flex items-start justify-between mb-6 pb-5 border-b border-gray-100">
                <div>
                    <p class="label-xs mb-2">Turno actual</p>
                    <p class="font-black text-gray-900 leading-none" style="font-size:5rem">{{ $turnoActual->codigo }}</p>
                    <span class="inline-block mt-3 text-xs font-bold px-3 py-1 rounded-full text-white" style="background:{{ $color }}">
                        {{ $nombre }}
                    </span>
                </div>
                <div class="text-right">
                    <p class="label-xs">Modulo</p>
                    <p class="font-bold text-gray-700 text-lg">Modulo {{ $ventanilla->numero ?? '-' }} — {{ $ventanilla->nombre ?? '' }}</p>
                    <p class="text-xs text-gray-400 mt-1">Llamado: {{ $turnoActual->llamado_at?->format('H:i:s') }}</p>
                    @if($turnoEstado === 'atendido')
                        <p class="label-xs mt-3">Tiempo atencion</p>
                        <p id="cronometro-right" data-inicio="{{ ($turnoActual->inicio_atencion ?? $turnoActual->llamado_at)?->timestamp }}"
                           class="text-2xl font-black tabular-nums" style="color:#39A900">00:00</p>
                    @endif
                </div>
            </div>

            {{-- Detalle --}}
            <p class="label-xs mb-2">Descripcion del turno</p>
            <div class="rounded-xl p-4 text-sm text-gray-600 leading-relaxed mb-5" style="background:#f8faf8;border:1px solid #e8ede8">
                Turno <strong>{{ $turnoActual->codigo }}</strong> —
                {{ $nombre }}.
                Documento: <strong>{{ $turnoActual->tipo_documento }} {{ $turnoActual->numero_documento }}</strong>.
                @if($turnoActual->numero_telefono)
                    Telefono: <strong>{{ $turnoActual->numero_telefono }}</strong>.
                @endif
            </div>

            {{-- Notas --}}
            <p class="label-xs mb-2">Notas internas</p>
            <textarea rows="3" placeholder="Escribe tus notas para esta atencion aqui..."
                class="w-full rounded-xl px-4 py-3 text-sm text-gray-600 resize-none focus:outline-none"
                style="background:#f8faf8;border:1px solid #e8ede8;"></textarea>

            {{-- Acciones --}}
            <div class="flex gap-3 mt-5">
                @if($turnoEstado === 'llamado')
                    <form method="POST" action="{{ route('asesor.turno.iniciar', $turnoActual->id) }}" class="flex-1">
                        @csrf
                        <button class="btn-primary">Iniciar Atencion</button>
                    </form>
                    <form method="POST" action="{{ route('asesor.turno.no-presentado', $turnoActual->id) }}" class="flex-1" id="form-no-presentado-right">
                        @csrf
                        <button class="btn-danger">No se presento</button>
                    </form>
                @elseif($turnoEstado === 'atendido')
                    <form method="POST" action="{{ route('asesor.turno.finalizar', $turnoActual->id) }}" class="flex-1"
                        @if(!$turnoActual->inicio_atencion) onsubmit="return confirm('¿Cerrar turno sin haber iniciado formalmente?')" @endif>
                        @csrf
                        <button class="btn-danger">Finalizar Atencion</button>
                    </form>
                @endif
            </div>

            @else
            {{-- Sin turno activo --}}
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mb-4" style="background:#e8f5e0">
                    @if($enPausa) ⏸️ @else 👤 @endif
                </div>
                <p class="text-xl font-bold text-gray-700 mb-2">
                    @if($enPausa) En pausa
                    @elseif($disponible && $turnosEspera->count() > 0) Listo para atender
                    @else Sin turnos activos @endif
                </p>
                <p class="text-gray-400 text-sm max-w-xs">
                    @if($enPausa)
                        El asesor no esta disponible en este momento.
                    @elseif($turnosEspera->count() > 0)
                        Hay <strong>{{ $turnosEspera->count() }}</strong> {{ $turnosEspera->count() === 1 ? 'turno' : 'turnos' }} en espera. Acepta el proximo desde los controles.
                    @else
                        No hay turnos en espera en este momento.
                    @endif
                </p>
            </div>
            @endif

        </div>
    </div>

</div>

{{-- MODAL PAUSA --}}
<div id="modal-pausa">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 mx-4">
        <h3 class="text-lg font-bold text-gray-800 mb-1">Registrar pausa</h3>
        <p class="text-gray-400 text-sm mb-5">Selecciona el motivo de tu pausa</p>
        <form method="POST" action="{{ route('asesor.pausar') }}" id="form-pausa">
            @csrf
            <input type="hidden" name="motivo" id="motivo-val" value="">
            <div class="grid grid-cols-3 gap-3 mb-4">
                @foreach([['bano','🚻','Bano'],['descanso','☕','Descanso'],['otro','📝','Otro']] as [$v,$i,$l])
                <button type="button" onclick="selMotivo('{{ $v }}')" id="mb-{{ $v }}" class="motivo-btn">
                    <span class="text-2xl block mb-1">{{ $i }}</span>{{ $l }}
                </button>
                @endforeach
            </div>
            <div id="detalle-otro" class="hidden mb-4">
                <textarea name="motivo_detalle" maxlength="100" rows="2" placeholder="Describe el motivo..."
                    class="w-full rounded-xl px-3 py-2 text-sm resize-none focus:outline-none"
                    style="border:1.5px solid #e0ebe0;"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('modal-pausa').classList.remove('open')"
                    class="flex-1 py-3 rounded-xl text-gray-600 font-semibold text-sm" style="border:1.5px solid #e0ebe0;">
                    Cancelar
                </button>
                <button type="submit" id="btn-pausa" disabled
                    class="flex-1 py-3 rounded-xl font-bold text-white text-sm disabled:opacity-40"
                    style="background:#39A900">
                    Confirmar pausa
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function selMotivo(v) {
    document.getElementById("motivo-val").value = v;
    document.querySelectorAll(".motivo-btn").forEach(b => b.classList.remove("activo"));
    document.getElementById("mb-"+v).classList.add("activo");
    document.getElementById("detalle-otro").classList.toggle("hidden", v !== "otro");
    document.getElementById("btn-pausa").disabled = false;
}

function fmt(s) {
    const h = Math.floor(s/3600), m = Math.floor((s%3600)/60), sec = s%60;
    return h > 0
        ? `${String(h).padStart(2,"0")}:${String(m).padStart(2,"0")}:${String(sec).padStart(2,"0")}`
        : `${String(m).padStart(2,"0")}:${String(sec).padStart(2,"0")}`;
}

["cronometro","cronometro-right","cronometro-pausa"].forEach(id => {
    const el = document.getElementById(id);
    if (!el || !el.dataset.inicio) return;
    const inicio = parseInt(el.dataset.inicio, 10);
    setInterval(() => { el.textContent = fmt(Math.max(0, Math.floor(Date.now()/1000) - inicio)); }, 1000);
});

const sesionEl = document.getElementById("sesion-timer");
if (sesionEl) {
    const start = Date.now();
    setInterval(() => { sesionEl.textContent = fmt(Math.floor((Date.now()-start)/1000)); }, 1000);
}

const hayTurno = {{ $turnoActual ? 'true' : 'false' }};
if (!hayTurno) setInterval(() => window.location.reload(), 15000);

// ── Countdown 2 minutos para turno llamado ──────────────────
@if($turnoActual && $turnoEstado === 'llamado')
(function() {
    const LIMITE_SEG = 120; // 2 minutos
    const llamadoAt  = {{ $turnoActual->llamado_at?->timestamp ?? 'null' }};
    if (!llamadoAt) return;

    const elSidebar = document.getElementById('countdown-llamado');

    function actualizarCountdown() {
        const transcurrido = Math.floor(Date.now() / 1000) - llamadoAt;
        const restante     = Math.max(0, LIMITE_SEG - transcurrido);
        const min = Math.floor(restante / 60);
        const seg = restante % 60;
        const texto = min + ':' + String(seg).padStart(2, '0');

        if (elSidebar) {
            elSidebar.textContent = texto;
            // Cambiar color cuando queden menos de 30 segundos
            elSidebar.style.color = restante <= 30 ? '#dc2626' : '#d97706';
        }

        if (restante === 0) {
            clearInterval(intervalo);
            // Enviar automáticamente el form de no presentado
            const form = document.getElementById('form-no-presentado')
                      || document.getElementById('form-no-presentado-right');
            if (form) form.submit();
        }
    }

    actualizarCountdown();
    const intervalo = setInterval(actualizarCountdown, 1000);
})();
@endif
</script>

</body>
</html>

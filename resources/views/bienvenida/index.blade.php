<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar Atencion - APE SENA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: url('{{ asset('images/bg-ape.jpg') }}') center center / cover no-repeat fixed;
            min-height: 100vh; display: flex; flex-direction: column;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background: rgba(232, 245, 224, 0.38);
            z-index: 0;
        }
        body > * { position: relative; z-index: 1; }
        .card { background: #fff; border-radius: 16px; border: 1.5px solid #e0ebe0; transition: all .2s ease; cursor: pointer; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(39,120,0,.13); border-color: #39A900; }
        .card.selected { background: #2d7a00; border-color: #2d7a00; color: #fff; }
        .card.selected .card-title { color: #fff; }
        .card.selected .card-desc { color: rgba(255,255,255,.8); }
        .card.selected .card-icon-wrap { background: rgba(255,255,255,.18); }
        .card.selected .btn-sel { color: #fff; border-color: rgba(255,255,255,.4); }
        .card-icon-wrap { width: 64px; height: 64px; border-radius: 50%; background: #e6f4e6; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 16px; }
        .card-title { font-size: 1rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #1a5c00; margin-bottom: 8px; }
        .card-desc { font-size: .85rem; color: #555; line-height: 1.5; margin-bottom: 16px; }
        .btn-sel { display: flex; align-items: center; justify-content: space-between; font-size: .8rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #1a5c00; border-top: 1.5px solid #e0ebe0; padding-top: 14px; margin-top: auto; }
        .ticker { background: #1a2a1a; color: #fff; font-size: .78rem; padding: 10px 0; white-space: nowrap; overflow: hidden; }
        .ticker-inner { display: inline-block; animation: ticker 30s linear infinite; }
        @keyframes ticker { from { transform: translateX(100vw); } to { transform: translateX(-100%); } }
    </style>
</head>
<body>
    <nav class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
        @include('partials.navbar-logo')
        <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-500">
            <span class="font-bold" style="color:#39A900" id="reloj">--:--</span>
            <span id="fecha-nav" class="text-gray-400 text-xs"></span>
        </div>
    </nav>

    <main class="flex-1 flex flex-col items-center justify-center px-6 py-12">
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-5xl font-black text-gray-900 mb-2">Bienvenido</h1>
            <p class="text-gray-900 text-base md:text-lg font-medium">Seleccione su tipo de atencion</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5 w-full max-w-5xl mb-8">
            @forelse($tipos as $tipo)
            @php
                $p = strtoupper($tipo->prefijo);
                $esV = str_contains(strtoupper($tipo->nombre),"VICTIMA") || $p === "V";
                $esE = str_contains(strtoupper($tipo->nombre),"EMPRESARIO") || $p === "E";
                $esP = str_contains(strtoupper($tipo->nombre),"PRIORITARIA") || $p === "P";
                $icono = $esV ? "&#128330;" : ($esE ? "&#128188;" : ($esP ? "&#9855;" : "&#128100;"));
                $desc  = $esV ? "Atencion a Poblacion Victima del conflicto armado."
                    : ($esE ? "Orientacion para empresarios y emprendedores."
                    : ($esP ? "Atencion Prioritaria (Adulto Mayor, Discapacidad, Embarazadas)."
                             : "Atencion General para tramites y servicios estandar."));
            @endphp
            <form method="POST" action="{{ route('bienvenida.seleccionar') }}">
                @csrf
                <input type="hidden" name="tipo_poblacion_id" value="{{ $tipo->id }}">
                <button type="submit" class="card w-full p-6 flex flex-col text-left h-full">
                    <div class="card-icon-wrap">{!! $icono !!}</div>
                    <p class="card-title">{{ $tipo->nombre }}</p>
                    <p class="card-desc">{{ $desc }}</p>
                    <div class="btn-sel">SELECCIONAR <span>&#8250;</span></div>
                </button>
            </form>
            @empty
            <div class="col-span-4 text-center text-gray-400 py-10">No hay tipos disponibles.</div>
            @endforelse
        </div>

        <div class="flex items-start gap-3 bg-white border border-gray-200 rounded-xl px-5 py-4 max-w-xl text-sm text-gray-500">
            <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs flex-shrink-0 mt-0.5" style="background:#39A900">i</span>
            <span>Si requiere asistencia adicional, por favor acerquese al modulo de informacion ubicado a su derecha.</span>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-4 text-center text-xs text-gray-400">
        Por favor, presione el boton que corresponda a su situacion para generar su turno.
        <span class="mx-3">|</span> Terminos de Servicio <span class="mx-3">|</span> Centro de Ayuda
    </footer>

    <div class="ticker">
        <span class="ticker-inner">BIENVENIDOS A LA AGENCIA PUBLICA DE EMPLEO &nbsp;&bull;&nbsp; POR FAVOR ESPERE A QUE SU NUMERO SEA LLAMADO &nbsp;&bull;&nbsp; TENGA SU DOCUMENTO DE IDENTIDAD LISTO &nbsp;&bull;&nbsp; BIENVENIDOS A LA AGENCIA PUBLICA DE EMPLEO &nbsp;&bull;&nbsp; POR FAVOR ESPERE A QUE SU NUMERO SEA LLAMADO &nbsp;&bull;&nbsp;</span>
    </div>

    <script>
        function tick() {
            const d = new Date();
            document.getElementById("reloj").textContent = d.toLocaleTimeString("es-CO", { hour:"2-digit", minute:"2-digit" });
            document.getElementById("fecha-nav").textContent = d.toLocaleDateString("es-CO", { weekday:"long", day:"numeric", month:"short" });
        }
        tick(); setInterval(tick, 1000);
    </script>
</body>
</html>
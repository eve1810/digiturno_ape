<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Atencion — APE SENA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; background: #0f1c14; color: #fff; overflow: hidden; }

        .turno-destacado {
            border: 2.5px solid #d97706;
            border-radius: 14px;
            background: #141f17;
            padding: 28px 32px;
        }
        .turno-row {
            background: #1a2a1e;
            border-radius: 12px;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-left: 4px solid #39A900;
        }
        .anuncio-card {
            background: #1a2a1e;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: .82rem;
        }
        .anuncio-card.verde { background: #39A900; }
        .label-sm { font-size: .65rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #6b8f6b; margin-bottom: 4px; }
        .codigo-xl { font-size: clamp(3rem, 7vw, 5.5rem); font-weight: 900; line-height: 1; }
        .codigo-lg { font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 900; line-height: 1; }
        .ventanilla-xl { font-size: clamp(2rem, 5vw, 4rem); font-weight: 900; color: #39A900; line-height: 1; }
        .ventanilla-lg { font-size: clamp(1.2rem, 3vw, 2rem); font-weight: 800; color: #39A900; }

        .ticker-wrap { background: #0a140d; border-top: 1px solid #1e3020; padding: 8px 0; white-space: nowrap; overflow: hidden; }
        .ticker-inner { display: inline-block; animation: ticker 35s linear infinite; font-size: .75rem; color: #6b8f6b; letter-spacing: .05em; }
        @keyframes ticker { from { transform: translateX(100vw); } to { transform: translateX(-100%); } }

        @keyframes fadeIn { from { opacity:0; transform:scale(.95); } to { opacity:1; transform:scale(1); } }
        .nuevo { animation: fadeIn .4s ease both; }
    </style>
</head>
<body class="flex flex-col h-screen">

    {{-- HEADER --}}
    <header class="flex items-center justify-between px-6 py-4 border-b border-white/10" style="background:#0f1c14">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/sena-logo.png') }}" alt="SENA" class="h-10 w-auto object-contain">
            <div class="w-px h-8 bg-white/20"></div>
            <div class="flex flex-col leading-tight">
                <div class="flex items-center gap-1.5 mb-0.5">
                    <svg width="28" height="13" viewBox="0 0 36 18" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="8"  cy="5" r="3.5" fill="#f5a623"/>
                        <circle cx="18" cy="5" r="3.5" fill="#60a5fa"/>
                        <circle cx="28" cy="5" r="3.5" fill="#f87171"/>
                        <path d="M2 17 Q8 11 14 17"  stroke="#f5a623" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <path d="M12 17 Q18 11 24 17" stroke="#60a5fa" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <path d="M22 17 Q28 11 34 17" stroke="#f87171" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                    </svg>
                    <span style="font-size:.9rem;font-weight:900;line-height:1">
                        <span style="color:#f5a623">a</span><span style="color:#60a5fa">p</span><span style="color:#f87171">e</span>
                    </span>
                </div>
                <span style="font-size:.55rem;color:#6ee7b7;font-weight:600;line-height:1.3">
                    Agencia Publica de Empleo<br>Regional Cauca
                </span>
            </div>
        </div>
        <div class="text-right">
            <p class="font-black text-3xl tracking-widest tabular-nums" id="reloj">--:--:--</p>
            <p class="text-green-500 text-xs uppercase tracking-widest" id="fecha"></p>
        </div>
    </header>

    {{-- BODY --}}
    <div class="flex flex-1 overflow-hidden gap-4 p-4">

        {{-- COLUMNA IZQUIERDA: turno destacado + historial --}}
        <div class="flex-1 flex flex-col gap-4 overflow-hidden">

            {{-- Turno destacado --}}
            <div id="turno-destacado" class="turno-destacado nuevo">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="label-sm" style="color:#d97706">Turno en llamado</p>
                        <p id="dest-codigo" class="codigo-xl text-white mt-1">---</p>
                        <p id="dest-tipo" class="text-green-400 text-sm mt-2 font-semibold">—</p>
                    </div>
                    <div class="text-right">
                        <p class="label-sm">Dirijase a / Modulo</p>
                        <p id="dest-ventanilla" class="ventanilla-xl mt-1">—</p>
                        <div id="dest-countdown-wrap" style="display:none;margin-top:10px">
                            <p class="label-sm" style="color:#d97706">Tiempo para dirigirse</p>
                            <p id="dest-countdown" class="text-5xl font-black tabular-nums" style="color:#d97706;line-height:1">2:00</p>
                            <div style="background:#1e3020;border-radius:99px;height:6px;margin-top:8px;overflow:hidden">
                                <div id="dest-countdown-bar" style="height:100%;border-radius:99px;background:#d97706;width:100%;transition:width 1s linear"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Historial de turnos --}}
            <div id="lista-turnos" class="flex flex-col gap-3 overflow-y-auto flex-1">
                <div class="turno-row opacity-40">
                    <div><p class="label-sm">Turno</p><p class="codigo-lg text-white">---</p></div>
                    <div class="text-right"><p class="label-sm">Modulo / Asesor</p><p class="ventanilla-lg">—</p></div>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: anuncios --}}
        <div class="w-64 flex flex-col gap-3 overflow-y-auto">
            <p class="label-sm flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-green-400 inline-block"></span> Anuncios
            </p>
            <div class="anuncio-card">
                <p class="font-bold text-sm mb-1">Horario de Atencion</p>
                <p class="text-gray-400 text-xs leading-relaxed">Lunes a viernes de 8:00 AM a 5:00 PM. Sabados de 8:00 AM a 12:00 PM.</p>
            </div>
            <div class="anuncio-card verde mt-auto">
                <p class="font-bold text-xs uppercase tracking-wide mb-1">Consejo Rapido</p>
                <p class="text-white/90 text-xs leading-relaxed">Tenga su identificacion y numero de tramite listos antes de acercarse al modulo.</p>
            </div>
            <div class="mt-2 text-center">
                <p class="text-gray-600 text-xs" id="estado-conexion">● En linea</p>
            </div>
        </div>
    </div>

    {{-- TICKER --}}
    <div class="ticker-wrap">
        <span class="ticker-inner">
            BIENVENIDOS A NUESTRO CENTRO DE ATENCION &nbsp;&bull;&nbsp;
            POR FAVOR ESPERE A QUE SU NUMERO SEA LLAMADO &nbsp;&bull;&nbsp;
            TENGA SU DOCUMENTO DE IDENTIDAD LISTO &nbsp;&bull;&nbsp;
            BIENVENIDOS A NUESTRO CENTRO DE ATENCION &nbsp;&bull;&nbsp;
            POR FAVOR ESPERE A QUE SU NUMERO SEA LLAMADO &nbsp;&bull;&nbsp;
        </span>
    </div>

    <script>
    let ultimoCodigo = null;
    let primeraCarga = true;
    let countdownIntervalo = null;

    function sonar() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            // Secuencia: dos tonos ascendentes + uno largo final
            const notas = [
                [880, 0.0,  0.15, 0.5],
                [988, 0.18, 0.15, 0.5],
                [1175,0.36, 0.5,  0.7],
            ];
            notas.forEach(([freq, inicio, duracion, volumen]) => {
                const osc  = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = "sine";
                osc.frequency.value = freq;
                gain.gain.setValueAtTime(0, ctx.currentTime + inicio);
                gain.gain.linearRampToValueAtTime(volumen, ctx.currentTime + inicio + 0.04);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + inicio + duracion);
                osc.start(ctx.currentTime + inicio);
                osc.stop(ctx.currentTime + inicio + duracion + 0.05);
            });
        } catch(e) {}
    }

    function iniciarCountdown(llamadoAt) {
        if (countdownIntervalo) clearInterval(countdownIntervalo);

        const LIMITE = 120; // 2 minutos
        const wrap = document.getElementById('dest-countdown-wrap');
        const el   = document.getElementById('dest-countdown');
        const bar  = document.getElementById('dest-countdown-bar');
        wrap.style.display = 'block';

        function tick() {
            const transcurrido = Math.floor(Date.now() / 1000) - llamadoAt;
            const restante = Math.max(0, LIMITE - transcurrido);
            const min = Math.floor(restante / 60);
            const seg = restante % 60;
            el.textContent = min + ':' + String(seg).padStart(2, '0');
            bar.style.width = ((restante / LIMITE) * 100) + '%';

            // Color rojo cuando quedan menos de 30s
            const color = restante <= 30 ? '#ef4444' : '#d97706';
            el.style.color  = color;
            bar.style.background = color;

            if (restante === 0) clearInterval(countdownIntervalo);
        }

        tick();
        countdownIntervalo = setInterval(tick, 1000);
    }

    function renderizar(data) {
        const turnos = data.turnos;
        if (!turnos || !turnos.length) {
            document.getElementById("dest-codigo").textContent = "---";
            document.getElementById("dest-tipo").textContent = "Sin turnos activos";
            document.getElementById("dest-ventanilla").textContent = "—";
            document.getElementById("dest-countdown-wrap").style.display = 'none';
            if (countdownIntervalo) clearInterval(countdownIntervalo);
            return;
        }
        const p = turnos[0];
        if (p.codigo !== ultimoCodigo) {
            document.getElementById("dest-codigo").textContent = p.codigo;
            document.getElementById("dest-tipo").textContent = p.tipo;
            document.getElementById("dest-ventanilla").textContent = "Modulo " + String(p.modulo ?? "—").padStart(2,"0");
            const dest = document.getElementById("turno-destacado");
            dest.classList.remove("nuevo"); void dest.offsetWidth; dest.classList.add("nuevo");
            if (!primeraCarga) sonar();
            ultimoCodigo = p.codigo;

            // Iniciar countdown desde llamado_at
            if (p.llamado_at_ts) {
                iniciarCountdown(p.llamado_at_ts);
            }
        }

        document.getElementById("lista-turnos").innerHTML = turnos.slice(1).map(t => `
            <div class="turno-row">
                <div><p class="label-sm">Turno</p><p class="codigo-lg text-white">${t.codigo}</p></div>
                <div class="text-right">
                    <p class="label-sm">Modulo / Asesor</p>
                    <p class="ventanilla-lg">Modulo ${String(t.modulo ?? "—").padStart(2,"0")}</p>
                </div>
            </div>`).join("") || `<div class="turno-row opacity-30"><div><p class="label-sm">Turno</p><p class="codigo-lg text-white">---</p></div></div>`;

        primeraCarga = false;
    }

    async function fetchTurnos() {
        try {
            const r = await fetch("{{ route('pantalla.turnos.data') }}");
            renderizar(await r.json());
            document.getElementById("estado-conexion").textContent = "● En linea";
            document.getElementById("estado-conexion").style.color = "#4ade80";
        } catch(e) {
            document.getElementById("estado-conexion").textContent = "● Sin conexion";
            document.getElementById("estado-conexion").style.color = "#f87171";
        }
    }

    fetchTurnos(); setInterval(fetchTurnos, 4000);

    function tick() {
        const d = new Date();
        document.getElementById("reloj").textContent = d.toLocaleTimeString("es-CO");
        const dias = ["DOMINGO","LUNES","MARTES","MIERCOLES","JUEVES","VIERNES","SABADO"];
        const meses = ["ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC"];
        document.getElementById("fecha").textContent = dias[d.getDay()] + ", " + d.getDate() + " " + meses[d.getMonth()];
    }
    tick(); setInterval(tick, 1000);

    document.addEventListener("click", () => {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            ctx.resume();
            audioDesbloqueado = true;
            document.getElementById('btn-audio')?.remove();
        } catch(e) {}
    }, { once: true });

    // Botón visible para desbloquear audio (requerido por navegadores)
    let audioDesbloqueado = false;
    window.addEventListener('load', () => {
        const btn = document.createElement('div');
        btn.id = 'btn-audio';
        btn.style.cssText = 'position:fixed;bottom:16px;right:16px;background:#d97706;color:#fff;padding:10px 18px;border-radius:10px;font-size:.8rem;font-weight:700;cursor:pointer;z-index:999;box-shadow:0 4px 12px rgba(0,0,0,.3)';
        btn.textContent = '🔊 Activar sonido';
        btn.onclick = () => {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                ctx.resume();
                audioDesbloqueado = true;
                btn.remove();
                sonar();
            } catch(e) {}
        };
        document.body.appendChild(btn);
    });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Su turno — APE SENA</title>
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
        @keyframes pulse-ring {
            0%   { box-shadow: 0 0 0 0 rgba(57,169,0,.35); }
            70%  { box-shadow: 0 0 0 18px rgba(57,169,0,0); }
            100% { box-shadow: 0 0 0 0 rgba(57,169,0,0); }
        }
        .codigo-badge { animation: pulse-ring 2s infinite; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
        .fade-up { animation: fadeUp .5s ease both; }
        .delay-1 { animation-delay: .1s; }
        .delay-2 { animation-delay: .2s; }
        .delay-3 { animation-delay: .3s; }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            body::before { display: none !important; }
            main { justify-content: flex-start !important; padding: 20px !important; }
            .fade-up { animation: none !important; }
            .codigo-badge { animation: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <main class="flex-1 flex flex-col items-center justify-center px-6 py-12 min-h-screen">

        @php
            $prefijo = strtoupper($turno->tipoPoblacion->prefijo ?? '');
            $nombre  = $turno->tipoPoblacion->nombre ?? 'Atencion General';
            $colorMap = ['V' => '#7c3aed', 'E' => '#d97706', 'P' => '#e11d48'];
            $color = $colorMap[$prefijo] ?? '#39A900';
            $iconoMap = ['V' => '🕊️', 'E' => '💼', 'P' => '♿'];
            $icono = $iconoMap[$prefijo] ?? '👤';
        @endphp

        <p class="fade-up text-gray-500 text-sm mb-6">Su turno ha sido generado exitosamente</p>

        <div class="fade-up delay-1 bg-white rounded-2xl shadow-lg w-full max-w-sm p-8 text-center">

            {{-- Tipo --}}
            <span class="inline-flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full mb-6"
                  style="background:{{ $color }}20; color:{{ $color }}">
                {{ $icono }} {{ $nombre }}
            </span>

            {{-- Código grande --}}
            <div class="codigo-badge inline-flex items-center justify-center w-36 h-36 rounded-full mx-auto mb-5"
                 style="background:{{ $color }}">
                <span class="text-white font-black tracking-wider" style="font-size:2.4rem">{{ $turno->codigo }}</span>
            </div>

            <p class="text-gray-400 text-sm mb-6">Por favor espere a ser llamado</p>

            {{-- Info --}}
            <div class="bg-gray-50 rounded-xl p-4 mb-5 text-left space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-400">Turnos adelante</span>
                    <span class="font-bold text-gray-800">{{ $turnosAdelante }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-400">Tiempo estimado</span>
                    <span class="font-bold text-gray-800">
                        @if($tiempoEstimado === 0) Proximo en ser atendido
                        @else ~{{ $tiempoEstimado }} min @endif
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-400">Estado</span>
                    <span class="font-bold" style="color:#d97706">En espera</span>
                </div>
            </div>

            {{-- WhatsApp --}}
            @if($turno->numero_telefono)
                @if($whatsappEnviado)
                    <div class="flex items-center gap-2 rounded-xl px-4 py-3 text-sm text-green-700 mb-4"
                         style="background:#f0fae8; border:1px solid #bbf7d0">
                        <span>✅</span>
                        <span>Turno enviado por WhatsApp al <strong>{{ $turno->numero_telefono }}</strong></span>
                    </div>
                @else
                    <div class="flex items-center gap-2 rounded-xl px-4 py-3 text-sm text-yellow-700 mb-4"
                         style="background:#fefce8; border:1px solid #fde68a">
                        <span>⚠️</span>
                        <span>No se pudo enviar por WhatsApp. Su turno es <strong>{{ $turno->codigo }}</strong></span>
                    </div>
                @endif
            @endif

            {{-- Countdown --}}
            <p class="no-print text-gray-300 text-xs">
                Esta pantalla se cerrara en <span id="countdown" class="font-bold text-gray-400">120</span>s
            </p>
            <div class="no-print bg-gray-100 rounded-full h-1 mt-2 overflow-hidden">
                <div id="progress-bar" class="h-1 rounded-full transition-all" style="width:100%;background:{{ $color }}"></div>
            </div>

            {{-- Botón imprimir --}}
            <button onclick="imprimirComprobante()"
                class="no-print mt-5 w-full py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition"
                style="background:#f1f5f9; color:#374151; border:1.5px solid #e2e8f0;">
                🖨️ Imprimir comprobante
            </button>
        </div>

        <a href="{{ route('bienvenida') }}" class="no-print fade-up delay-3 mt-6 text-gray-400 text-sm underline hover:text-gray-600 transition">
            Volver al inicio
        </a>
    </main>

    <script>
        // Sonido de confirmacion
        window.addEventListener("load", () => {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                [[880,.0,.5],[660,.4,.5],[880,.8,.7]].forEach(([f,t,d]) => {
                    const o = ctx.createOscillator(), g = ctx.createGain();
                    o.connect(g); g.connect(ctx.destination);
                    o.type = "sine"; o.frequency.value = f;
                    g.gain.setValueAtTime(.4, ctx.currentTime+t);
                    g.gain.exponentialRampToValueAtTime(.001, ctx.currentTime+t+d);
                    o.start(ctx.currentTime+t); o.stop(ctx.currentTime+t+d);
                });
            } catch(e) {}
        });

        // Countdown
        let rem = 120;
        const bar = document.getElementById("progress-bar");
        const cd  = document.getElementById("countdown");
        const intervalo = setInterval(() => {
            rem--;
            cd.textContent = rem;
            bar.style.width = ((rem/120)*100) + "%";
            if (rem <= 0) window.location.href = "{{ route('bienvenida') }}";
        }, 1000);

        function imprimirComprobante() {
            clearInterval(intervalo); // pausar countdown al imprimir
            window.print();
        }
    </script>
</body>
</html>

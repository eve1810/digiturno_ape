<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agencia Publica de Empleo - SENA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body {
            background: url('{{ asset('images/bg-inicio.jpg') }}') center center / cover no-repeat fixed;
            display: flex; flex-direction: column; min-height: 100vh;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background: rgba(232, 245, 224, 0.45);
            z-index: 0;
        }
        body > * { position: relative; z-index: 1; }
        @keyframes float { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-10px); } }
        @keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        @keyframes pulse-dot { 0%,100% { opacity:1; } 50% { opacity:.4; } }
        .float-anim { animation: float 3.5s ease-in-out infinite; }
        .fade-up { animation: fadeUp .6s ease both; }
        .delay-1 { animation-delay: .15s; }
        .delay-2 { animation-delay: .3s; }
        .pulse-dot { animation: pulse-dot 1.5s ease-in-out infinite; }
        .btn-asesor { display: inline-flex; align-items: center; gap: 8px; background: #39A900; border: none; color: #fff; font-size: 0.85rem; font-weight: 700; padding: 9px 18px; border-radius: 10px; text-decoration: none; transition: background .2s; }
        .btn-asesor:hover { background: #2d8600; }
        .btn-coordinador { display: inline-flex; align-items: center; gap: 8px; background: #fff; border: 1.5px solid #3b6fd4; color: #3b6fd4; font-size: 0.85rem; font-weight: 700; padding: 9px 18px; border-radius: 10px; text-decoration: none; transition: all .2s; }
        .btn-coordinador:hover { background: #3b6fd4; color: #fff; }
    </style>
</head>
<body>
    <nav class="bg-white border-b border-gray-200 px-8 py-3 flex items-center justify-between">
        @include('partials.navbar-logo')
        <div class="flex items-center gap-5">
            <div class="text-right hidden md:block">
                <p class="font-bold text-gray-800 text-lg tabular-nums" id="reloj">--:--</p>
                <p class="text-gray-400 text-xs" id="fecha-larga"></p>
            </div>
            <a href="{{ route('asesor.login') }}" class="btn-asesor">&#128274; Asesor</a>
            <a href="{{ route('coordinador.login') }}" class="btn-coordinador">&#128101; Coordinador</a>
        </div>
    </nav>

    <div class="text-xs py-2 px-8 flex justify-between items-center bg-white border-b border-gray-100 text-gray-400">
        <span>Republica de Colombia &bull; Gobierno Nacional</span>
        <span id="fecha-top" class="hidden sm:block"></span>
    </div>

    <main class="flex-1 flex flex-col items-center justify-center text-center px-6 py-16">
        <img src="{{ asset('images/sena-logo-transparente.png') }}" alt="SENA" class="float-anim h-28 w-auto object-contain mb-6 drop-shadow-lg" style="mix-blend-mode:multiply">
        <h1 class="fade-up text-5xl md:text-6xl font-black text-gray-900 tracking-tight leading-tight mb-4"
            style="text-shadow: 0 2px 8px rgba(255,255,255,0.8)">
            Agencia Publica<br>de Empleo
        </h1>
        <p class="fade-up delay-1 text-gray-900 font-semibold text-lg max-w-md mx-auto leading-relaxed mb-8"
           style="text-shadow: 0 1px 6px rgba(255,255,255,0.9)">
            Bienvenido al sistema de gestion de turnos.<br>
            Si eres asesor, inicia sesion para acceder a tu modulo.
        </p>
        <div class="fade-up delay-2 inline-flex items-center gap-3 bg-white border border-gray-200 rounded-full px-6 py-3 text-sm text-gray-500 shadow-sm">
            <span class="pulse-dot w-2 h-2 rounded-full inline-block" style="background:#39A900"></span>
            <span class="font-medium">Sistema de atencion activo</span>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-4 text-center text-xs text-gray-400">
        Agencia Publica de Empleo &bull; SENA &copy; {{ date("Y") }}
    </footer>

    <script>
        function tick() {
            const d = new Date();
            document.getElementById("reloj").textContent = d.toLocaleTimeString("es-CO", { hour:"2-digit", minute:"2-digit" });
            const dias = ["Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sabado"];
            const meses = ["enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre"];
            document.getElementById("fecha-larga").textContent = dias[d.getDay()] + ", " + d.getDate() + " de " + meses[d.getMonth()];
            document.getElementById("fecha-top").textContent = d.toLocaleDateString("es-CO", { weekday:"long", year:"numeric", month:"long", day:"numeric" });
        }
        tick(); setInterval(tick, 1000);
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Coordinador — APE SENA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: url('/evelit/ape/public/images/bg-ape.jpg') center center / cover no-repeat fixed;
            min-height: 100vh; display: flex; flex-direction: column;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background: rgba(220, 230, 245, 0.40);
            z-index: 0;
        }
        body > * { position: relative; z-index: 1; }
        .field { background: #eef2fb; border: none; border-radius: 10px; padding: 14px 16px; font-size: .95rem; color: #1a1a1a; width: 100%; outline: none; transition: box-shadow .2s; }
        .field:focus { box-shadow: 0 0 0 2.5px #3b6fd4; }
        .field-label { font-size: .78rem; color: #666; margin-bottom: 6px; display: block; }
        .btn-primary { background: #3b6fd4; color: #fff; font-weight: 700; font-size: 1rem; padding: 15px; border-radius: 12px; border: none; cursor: pointer; width: 100%; transition: background .2s; }
        .btn-primary:hover { background: #2d58b0; }
        .strength-bar { height: 4px; border-radius: 99px; transition: all .3s; }
    </style>
</head>
<body>
    <main class="flex-1 flex flex-col items-center justify-center px-6 py-12 min-h-screen">

        {{-- Logo --}}
        <div class="flex items-center gap-3 mb-8">
            <img src="{{ asset('images/sena-logo.png') }}" alt="SENA" class="h-12 w-auto">
            <div class="w-px h-10 bg-gray-300"></div>
            <div>
                <p class="font-black text-gray-800 text-lg leading-tight">APE SENA</p>
                <p class="text-gray-400 text-xs">Agencia Publica de Empleo</p>
            </div>
        </div>

        <h1 class="text-3xl font-black text-gray-900 mb-1 text-center">Crear cuenta</h1>
        <p class="text-gray-400 text-sm mb-8 text-center">Registro de nuevo coordinador</p>

        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8">
            <form method="POST" action="{{ route('coordinador.registro.post') }}" id="form-registro">
                @csrf

                <div class="mb-5">
                    <label class="field-label">Nombre completo</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}"
                        placeholder="Ej: Maria Gonzalez" class="field" required autofocus>
                    @error('nombre') <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="field-label">Correo electronico</label>
                    <input type="email" name="correo" value="{{ old('correo') }}"
                        placeholder="coordinador@ape.gov.co" class="field" required>
                    @error('correo') <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="field-label">Contrasena</label>
                    <div class="relative">
                        <input type="password" name="password" id="pwd"
                            placeholder="Minimo 8 caracteres" class="field pr-12" required
                            oninput="checkStrength(this.value)">
                        <button type="button" onclick="togglePwd('pwd')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-lg">👁</button>
                    </div>
                    <div class="mt-2 flex gap-1">
                        <div id="s1" class="strength-bar flex-1 bg-gray-200"></div>
                        <div id="s2" class="strength-bar flex-1 bg-gray-200"></div>
                        <div id="s3" class="strength-bar flex-1 bg-gray-200"></div>
                        <div id="s4" class="strength-bar flex-1 bg-gray-200"></div>
                    </div>
                    <p id="strength-txt" class="text-xs text-gray-400 mt-1"></p>
                    @error('password') <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p> @enderror
                </div>

                <div class="mb-7">
                    <label class="field-label">Confirmar contrasena</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="pwd2"
                            placeholder="Repite tu contrasena" class="field pr-12" required>
                        <button type="button" onclick="togglePwd('pwd2')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-lg">👁</button>
                    </div>
                    <p id="match-txt" class="text-xs mt-1 hidden"></p>
                    @error('password_confirmation') <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary">Crear cuenta &rarr;</button>
            </form>
        </div>

        <a href="{{ route('coordinador.login') }}" class="mt-6 text-gray-400 text-xs hover:text-gray-600 transition">
            ¿Ya tienes cuenta? Inicia sesion aqui
        </a>
    </main>

    <script>
        function togglePwd(id) {
            const i = document.getElementById(id);
            i.type = i.type === "password" ? "text" : "password";
        }

        function checkStrength(val) {
            const bars = [1,2,3,4].map(n => document.getElementById('s'+n));
            const txt  = document.getElementById('strength-txt');
            let score  = 0;
            if (val.length >= 8)              score++;
            if (/[A-Z]/.test(val))            score++;
            if (/[0-9]/.test(val))            score++;
            if (/[^A-Za-z0-9]/.test(val))     score++;

            const colors = ['#ef4444','#f97316','#eab308','#22c55e'];
            const labels = ['Muy debil','Debil','Aceptable','Fuerte'];
            bars.forEach((b, i) => {
                b.style.background = i < score ? colors[score-1] : '#e5e7eb';
            });
            txt.textContent = val.length > 0 ? labels[score-1] ?? '' : '';
            txt.style.color = score > 0 ? colors[score-1] : '#9ca3af';
        }

        document.getElementById('pwd2').addEventListener('input', function() {
            const p1  = document.getElementById('pwd').value;
            const txt = document.getElementById('match-txt');
            txt.classList.remove('hidden');
            if (this.value === p1) {
                txt.textContent = '✓ Las contrasenas coinciden';
                txt.style.color = '#22c55e';
            } else {
                txt.textContent = '✗ Las contrasenas no coinciden';
                txt.style.color = '#ef4444';
            }
        });
    </script>
</body>
</html>

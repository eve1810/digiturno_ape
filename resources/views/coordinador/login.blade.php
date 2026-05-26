<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Coordinador — APE SENA</title>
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
        .field { background: #eef5ee; border: none; border-radius: 10px; padding: 14px 16px; font-size: .95rem; color: #1a1a1a; width: 100%; outline: none; transition: box-shadow .2s; }
        .field:focus { box-shadow: 0 0 0 2.5px #39A900; }
        .field-label { font-size: .78rem; color: #666; margin-bottom: 6px; display: block; }
        .btn-login { background: #39A900; color: #fff; font-weight: 700; font-size: 1rem; padding: 15px; border-radius: 12px; border: none; cursor: pointer; width: 100%; transition: background .2s; }
        .btn-login:hover { background: #2d8600; }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between shadow-sm relative z-10">
        @include('partials.navbar-logo')
        <a href="{{ route('inicio') }}"
           class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition flex items-center gap-1">
            ← Volver al inicio
        </a>
    </header>

    <main class="flex-1 flex flex-col items-center justify-center px-6 py-12 min-h-screen">

        <h1 class="text-4xl font-black text-gray-900 mb-2 text-center">Acceso Coordinador</h1>
        <p class="text-gray-900 text-base font-semibold mb-10 text-center drop-shadow">Ingresa tus credenciales para acceder al panel</p>

        @if(session('error'))
            <div class="w-full max-w-md mb-4 px-4 py-3 rounded-xl text-sm bg-red-50 border border-red-200 text-red-600">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="w-full max-w-md mb-4 px-4 py-3 rounded-xl text-sm bg-green-50 border border-green-200 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8">
            <form method="POST" action="{{ route('coordinador.login.post') }}">
                @csrf

                <div class="mb-5">
                    <label class="field-label">Correo electronico</label>
                    <input type="email" name="correo" value="{{ old('correo') }}"
                        placeholder="coordinador@ape.gov.co" class="field" required autofocus>
                    @error('correo') <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p> @enderror
                </div>

                <div class="mb-7">
                    <label class="field-label">Contrasena</label>
                    <div class="relative">
                        <input type="password" name="password" id="pwd" placeholder="••••••••" class="field pr-12" required>
                        <button type="button" onclick="togglePwd()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-lg">👁</button>
                    </div>
                    @error('password') <p class="text-red-500 text-xs mt-1">⚠️ {{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-login">Iniciar sesion &rarr;</button>
            </form>
        </div>

        <a href="{{ route('asesor.login') }}" class="mt-6 text-gray-900 text-xs font-semibold hover:text-gray-600 transition drop-shadow">
            ¿Eres asesor? Ingresa aqui
        </a>

    </main>

    <script>
        function togglePwd() {
            const i = document.getElementById("pwd");
            i.type = i.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>

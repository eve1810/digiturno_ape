<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Módulos — APE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f4f7f4; min-height: 100vh; }
        .card { background: #fff; border-radius: 14px; border: 1.5px solid #e8ede8; }
        .label-xs { font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
        .field { background: #eef5ee; border: 1.5px solid #d4e8d4; border-radius: 10px; padding: 10px 14px; font-size: .88rem; width: 100%; outline: none; transition: border-color .2s; color: #1a1a1a; }
        .field:focus { border-color: #39A900; }
        select.field { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23666' stroke-width='1.5' fill='none'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-color: #eef5ee; padding-right: 32px; }
        .modulo-header { background: #1a5c00; color: #fff; border-radius: 12px 12px 0 0; padding: 14px 20px; }
        .modulo-body { padding: 20px; }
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
            <p class="text-gray-400 text-xs">Gestión de Módulos</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <nav class="flex items-center gap-1 bg-gray-100 rounded-xl p-1">
            <a href="{{ route('coordinador.panel') }}"        style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Dashboard</a>
            <a href="{{ route('coordinador.asesores') }}"     style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Asesores</a>
            <a href="{{ route('coordinador.modulos') }}"      style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;background:#39A900;color:#fff;text-decoration:none;">Módulos</a>
            <a href="{{ route('coordinador.estadisticas') }}" style="padding:7px 14px;border-radius:8px;font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Estadísticas</a>
        </nav>
        <form method="POST" action="{{ route('coordinador.logout') }}">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-700 text-sm font-medium transition">Cerrar sesión</button>
        </form>
    </div>
</header>

<div class="max-w-5xl mx-auto px-6 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-black text-gray-900">Gestión de Módulos</h1>
        <p class="text-gray-400 text-sm mt-1">Asigna un asesor a cada módulo. Al iniciar sesión, el asesor quedará vinculado automáticamente.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            ✅ {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('coordinador.modulos.guardar') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-6">
            @foreach($ventanillas as $v)
            @php
                $asig = $asignaciones->get($v->id)?->first();
            @endphp

            <div class="card overflow-hidden">
                <div class="modulo-header flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold opacity-60 uppercase tracking-widest">Módulo</p>
                        <p class="text-3xl font-black leading-none mt-0.5">{{ str_pad($v->numero, 2, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <p class="text-sm opacity-70">{{ $v->nombre }}</p>
                </div>

                <div class="modulo-body">
                    <input type="hidden" name="asignaciones[{{ $v->id }}][ventanilla_id]" value="{{ $v->id }}">
                    <label class="label-xs block mb-2">Asesor asignado</label>
                    <select name="asignaciones[{{ $v->id }}][asesor_id]" class="field">
                        <option value="">— Sin asignar —</option>
                        @foreach($asesores as $a)
                            <option value="{{ $a->id }}" {{ $asig?->asesor_id == $a->id ? 'selected' : '' }}>
                                {{ $a->nombre }}
                            </option>
                        @endforeach
                    </select>

                    @if($asig?->asesor)
                        <p class="text-xs text-green-600 font-semibold mt-2">
                            ✓ Actualmente: {{ $asig->asesor->nombre }}
                        </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="px-8 py-3 rounded-xl font-bold text-white text-sm transition"
                style="background:#39A900">
                💾 Guardar asignaciones
            </button>
        </div>
    </form>
</div>

</body>
</html>

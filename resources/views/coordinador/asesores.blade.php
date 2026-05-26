<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Asesores — APE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: "Inter", sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f4f7f4; min-height: 100vh; }
        .card { background: #fff; border-radius: 14px; border: 1.5px solid #e8ede8; }
        .label-xs { font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
        .btn-primary { background: #39A900; color: #fff; font-weight: 700; padding: 10px 20px; border-radius: 10px; transition: background .2s; }
        .btn-primary:hover { background: #2d8600; }
        .field { background: #eef5ee; border: 1.5px solid #d4e8d4; border-radius: 10px; padding: 10px 14px; font-size: .9rem; width: 100%; outline: none; }
        .field:focus { border-color: #39A900; box-shadow: 0 0 0 3px rgba(57,169,0,0.1); }
        select.field { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23666' stroke-width='1.5' fill='none'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-color: #eef5ee; padding-right: 32px; }
    </style>
</head>
<body><header class="bg-white border-b border-gray-200 px-4 md:px-6 py-3 flex flex-wrap items-center justify-between sticky top-0 z-40 shadow-sm gap-y-2">
    <div class="flex items-center gap-3">
        @include('partials.navbar-logo')
        <div class="w-px h-8 bg-gray-200 hidden sm:block"></div>
        <div class="hidden sm:block">
            <p class="font-bold text-gray-800 text-sm leading-tight">{{ session('coordinador_nombre') }}</p>
            <p class="text-gray-400 text-xs">Gestión de Asesores</p>
        </div>
    </div>
    <div class="flex items-center gap-2 md:gap-3 w-full md:w-auto justify-between md:justify-end">
        <nav class="flex items-center gap-1 bg-gray-100 rounded-xl p-1 overflow-x-auto no-scrollbar">
            <a href="{{ route('coordinador.panel') }}" class="nav-tab whitespace-nowrap" style="padding:6px 10px; md:padding:7px 14px;border-radius:8px;font-size:.75rem; md:font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Panel</a>
            <a href="{{ route('coordinador.asesores') }}" class="nav-tab active whitespace-nowrap" style="padding:6px 10px; md:padding:7px 14px;border-radius:8px;font-size:.75rem; md:font-size:.82rem;font-weight:600;background:#39A900;color:#fff;text-decoration:none;">Asesores</a>
            <a href="{{ route('coordinador.modulos') }}" class="nav-tab whitespace-nowrap" style="padding:6px 10px; md:padding:7px 14px;border-radius:8px;font-size:.75rem; md:font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Módulos</a>
            <a href="{{ route('coordinador.estadisticas') }}" class="nav-tab whitespace-nowrap" style="padding:6px 10px; md:padding:7px 14px;border-radius:8px;font-size:.75rem; md:font-size:.82rem;font-weight:600;color:#6b7280;text-decoration:none;">Stats</a>
        </nav>
        <form method="POST" action="{{ route('coordinador.logout') }}">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-700 text-xs md:text-sm font-medium transition">Salir</button>
        </form>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 md:px-6 py-6 md:py-8">

    <div class="flex flex-col-reverse md:flex-row gap-6 md:gap-8">
        
        {{-- Listado de Asesores --}}
        <div class="flex-1">
            <h1 class="text-xl md:text-2xl font-black text-gray-900 mb-4 md:mb-6">Asesores Registrados</h1>
            
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm">
                    @foreach($errors->all() as $e) <p>⚠️ {{ $e }}</p> @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 gap-3 md:gap-4">
                @foreach($asesores as $ase)
                <div class="card p-4 md:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold text-base md:text-lg">
                            {{ strtoupper(substr($ase->nombre, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm md:text-base">{{ $ase->nombre }}</p>
                            <p class="text-[10px] md:text-xs text-gray-400">{{ $ase->ase_correo }} · Doc: {{ $ase->documento }}</p>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <span class="text-[10px] md:text-xs font-semibold text-gray-500">
                                    Modulo: {{ $ase->ventanilla ? $ase->ventanilla->numero : 'Ninguno' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <button onclick="editAsesor({{ $ase }})" class="text-xs md:text-sm font-bold text-green-600 hover:text-green-800 w-full sm:w-auto text-left sm:text-right">Editar Asignación</button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Formulario Registro/Edición --}}
        <div class="w-full md:w-80 lg:w-96">
            <div class="card p-5 md:p-6 sticky top-24">
                <h2 class="text-base md:text-lg font-black text-gray-900 mb-4" id="form-title">Registrar Nuevo Asesor</h2>
                
                <form action="{{ route('coordinador.asesores.store') }}" method="POST" id="asesor-form">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    
                    <div class="mb-4">
                        <label class="label-xs">Nombre Completo</label>
                        <input type="text" name="nombre" id="f-nombre" class="field" required>
                    </div>

                    <div class="mb-4" id="div-documento">
                        <label class="label-xs">Documento de Identidad</label>
                        <input type="text" name="documento" id="f-documento" class="field" required minlength="10" maxlength="15" pattern="\d{10,15}" title="Mínimo 10 dígitos">
                    </div>

                    <div class="mb-4" id="div-correo">
                        <label class="label-xs">Correo Electrónico</label>
                        <input type="email" name="correo" id="f-correo" class="field" required>
                    </div>

                    <div class="mb-4" id="div-password">
                        <label class="label-xs">Contraseña</label>
                        <input type="password" name="password" id="f-password" class="field" placeholder="Mín. 4 caracteres">
                    </div>

                    <div class="mb-4">
                        <label class="label-xs">Asignar Modulo</label>
                        <select name="ventanilla_id" id="f-ventanilla" class="field">
                            <option value="">Sin asignar</option>
                            @foreach($ventanillas as $v)
                                <option value="{{ $v->id }}">Modulo {{ $v->numero }} ({{ $v->nombre }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6 flex items-center gap-2" id="div-activo" style="display:none">
                        <input type="checkbox" name="activo" id="f-activo" value="1" checked>
                        <label class="text-sm font-bold text-gray-700">Asesor Activo</label>
                    </div>

                    <button type="submit" class="btn-primary w-full" id="btn-submit">Guardar Asesor</button>
                    <button type="button" onclick="resetForm()" class="mt-3 text-xs text-gray-400 font-bold hover:text-gray-600 w-full text-center" id="btn-cancel" style="display:none">Cancelar Edición</button>
                </form>

                {{-- Formulario eliminar (oculto, se activa al editar) --}}
                <form id="form-eliminar" method="POST" style="display:none" class="mt-3">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('¿Seguro que deseas eliminar este asesor? Esta acción no se puede deshacer.')"
                        class="w-full py-2.5 rounded-xl text-sm font-bold text-red-600 border border-red-200 bg-white hover:bg-red-50 transition">
                        🗑 Eliminar Asesor
                    </button>
                </form>
            </div>
        </div>

    </div>

</main>

<script>
    function editAsesor(ase) {
        document.getElementById('form-title').textContent = 'Editar Asesor: ' + ase.nombre;
        
        const url = "{{ route('coordinador.asesores.update', ['id' => ':id']) }}".replace(':id', ase.id);
        document.getElementById('asesor-form').action = url;
        document.getElementById('form-method').value = 'POST';
        
        document.getElementById('f-nombre').value = ase.nombre;
        document.getElementById('f-nombre').readOnly = true;
        document.getElementById('f-nombre').removeAttribute('required'); // evita bloqueo del submit
        document.getElementById('div-documento').style.display = 'none';
        document.getElementById('div-correo').style.display = 'none';
        document.getElementById('div-password').style.display = 'none';
        document.getElementById('div-activo').style.display = 'flex';
        
        document.getElementById('f-ventanilla').value = ase.ventanilla_id || '';
        document.getElementById('f-activo').checked = ase.activo == 1;
        
        document.getElementById('btn-submit').textContent = 'Actualizar Asignación';
        document.getElementById('btn-cancel').style.display = 'block';

        const urlEliminar = "{{ route('coordinador.asesores.destroy', ['id' => ':id']) }}".replace(':id', ase.id);
        const formEliminar = document.getElementById('form-eliminar');
        formEliminar.action = urlEliminar;
        formEliminar.style.display = 'block';

        // Scroll al formulario
        document.getElementById('form-title').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function resetForm() {
        document.getElementById('form-title').textContent = 'Registrar Nuevo Asesor';
        document.getElementById('asesor-form').action = "{{ route('coordinador.asesores.store') }}";
        document.getElementById('form-method').value = 'POST';
        
        document.getElementById('f-nombre').value = '';
        document.getElementById('f-nombre').readOnly = false;
        document.getElementById('f-nombre').setAttribute('required', 'required'); // restaurar required
        document.getElementById('div-documento').style.display = 'block';
        document.getElementById('div-correo').style.display = 'block';
        document.getElementById('div-password').style.display = 'block';
        document.getElementById('div-activo').style.display = 'none';
        
        document.getElementById('asesor-form').reset();
        
        document.getElementById('btn-submit').textContent = 'Guardar Asesor';
        document.getElementById('btn-cancel').style.display = 'none';
        document.getElementById('form-eliminar').style.display = 'none';
    }
</script>

</body>
</html>

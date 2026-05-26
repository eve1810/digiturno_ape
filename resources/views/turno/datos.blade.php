<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingrese sus datos - APE SENA</title>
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
        .btn-continuar { background: #39A900; color: #fff; font-weight: 700; font-size: 1rem; padding: 15px; border-radius: 12px; border: none; cursor: pointer; width: 100%; transition: background .2s; }
        .btn-continuar:hover { background: #2d8600; }
        select.field { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23666' stroke-width='1.5' fill='none'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; background-color: #eef5ee; padding-right: 36px; }
    </style>
</head>
<body>

    <main class="flex-1 flex flex-col items-center justify-center px-6 py-12">

        <h1 class="text-4xl font-black text-gray-900 mb-2 text-center">Ingrese sus datos</h1>
        <p class="text-gray-400 text-sm mb-8 text-center">{{ $tipo['nombre'] ?? 'Atención General' }}</p>

        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8">

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 text-sm text-red-600">
                    @foreach($errors->all() as $e) <p>⚠️ {{ $e }}</p> @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('turno.registrar') }}" id="form-datos">
                @csrf

                <div class="mb-5">
                    <label class="field-label">Tipo de Documento</label>
                    <select name="tipo_documento" class="field" required>
                        <option value="">Seleccione una opcion</option>
                        @foreach($tipos_documento as $val => $label)
                            <option value="{{ $val }}" {{ old('tipo_documento') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="field-label">Numero de Documento</label>
                    <input type="number" name="numero_documento" value="{{ old('numero_documento') }}"
                        placeholder="Ej: 1023456789" class="field" required min="1000000000" maxlength="15">
                </div>

                <div class="mb-6">
                    <label class="field-label">Numero de Telefono <span class="text-gray-400 font-normal">(opcional)</span></label>
                    <div class="flex gap-2">
                        <span class="field w-auto px-3 text-gray-500 text-sm flex items-center flex-shrink-0">+57</span>
                        <input type="tel" name="numero_telefono" id="numero_telefono"
                            value="{{ old('numero_telefono') }}"
                            placeholder="300 123 4567" class="field" maxlength="10" pattern="3[0-9]{9}">
                    </div>
                    <p id="tel-error" class="text-red-500 text-xs mt-1 hidden">Numero invalido. Ej: 3001234567</p>
                </div>

                <p class="text-xs text-gray-400 text-center mb-5">
                    Al hacer clic en "Continuar", aceptas nuestros
                    <span class="underline" style="color:#39A900">Terminos de Servicio</span>
                    y la <span class="underline" style="color:#39A900">Politica de Privacidad</span>.
                </p>

                <button type="submit" class="btn-continuar">Continuar &rarr;</button>
            </form>
        </div>
    </main>

    <script>
        const tel = document.getElementById("numero_telefono");
        const err = document.getElementById("tel-error");
        tel.addEventListener("input", () => {
            if (tel.value.length > 0 && !/^3[0-9]{0,9}$/.test(tel.value)) {
                err.classList.remove("hidden"); tel.style.boxShadow = "0 0 0 2.5px #ef4444";
            } else {
                err.classList.add("hidden"); tel.style.boxShadow = "";
            }
        });
        document.getElementById("form-datos").addEventListener("submit", e => {
            if (tel.value.length > 0 && !/^3[0-9]{9}$/.test(tel.value)) {
                e.preventDefault(); err.classList.remove("hidden"); tel.focus();
            }
        });
    </script>
</body>
</html>

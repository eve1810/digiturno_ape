<?php

namespace App\Http\Controllers;

use App\Models\TipoPoblacion;
use Illuminate\Http\Request;

class BienvenidaController extends Controller
{
    // Tiempo de inactividad en segundos antes de resetear (FA-01)
    const TIMEOUT_SEGUNDOS = 30;

    public function inicio()
    {
        $tipos = TipoPoblacion::activos()->orderBy('nombre')->get();
        return view('bienvenida.inicio', compact('tipos'));
    }

    public function index()
    {
        $tipos = TipoPoblacion::activos()->orderBy('nombre')->get();
        return view('bienvenida.index', ['tipos' => $tipos]);
    }

    public function seleccionar(Request $request)
    {
        $request->validate([
            'tipo_poblacion_id' => 'required|exists:tipos_poblacion,id',
        ]);

        $tipo = TipoPoblacion::findOrFail($request->tipo_poblacion_id);

        // Guardar en sesión para el siguiente paso (CU-02)
        session(['tipo_atencion' => $tipo->toArray()]);

        // FA-02: Si es VICTIMA va al mismo flujo de datos (verificación RUV pendiente de implementar)
        return redirect()->route('turno.datos');
    }
}

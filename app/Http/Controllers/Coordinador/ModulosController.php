<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Asesor;
use App\Models\ModuloAsignacion;
use App\Models\Ventanilla;
use Illuminate\Http\Request;

class ModulosController extends Controller
{
    public function index()
    {
        $ventanillas = Ventanilla::activas()->orderBy('numero')->get();
        $asesores    = Asesor::where('activo', true)->orderBy('nombre')->get();

        // Cargar asignaciones actuales indexadas por ventanilla_id
        $asignaciones = ModuloAsignacion::with('asesor')
            ->get()
            ->groupBy('ventanilla_id');

        return view('coordinador.modulos', compact('ventanillas', 'asesores', 'asignaciones'));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'asignaciones'                 => 'required|array',
            'asignaciones.*.ventanilla_id' => 'required|exists:ventanillas,id',
            'asignaciones.*.asesor_id'     => 'nullable|exists:asesors,id',
        ]);

        foreach ($request->asignaciones as $item) {
            ModuloAsignacion::updateOrCreate(
                ['ventanilla_id' => $item['ventanilla_id']],
                ['asesor_id'     => $item['asesor_id'] ?: null]
            );
        }

        return back()->with('success', 'Asignaciones guardadas correctamente.');
    }
}

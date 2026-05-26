<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Asesor;
use App\Models\AsesorPausa;
use App\Models\AsesorSesion;
use App\Models\Turno;
use App\Models\Ventanilla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PanelController extends Controller
{
    public function index()
    {
        $ventanillas = Ventanilla::activas()->orderBy('numero')->get();

        return view('coordinador.panel', compact('ventanillas'));
    }

    public function asesores()
    {
        $asesores = Asesor::with('ventanilla')->orderBy('nombre')->get();
        $ventanillas = Ventanilla::activas()->orderBy('numero')->get();
        return view('coordinador.asesores', compact('asesores', 'ventanillas'));
    }

    public function storeAsesor(Request $request)
    {
        $request->validate([
            'nombre'        => 'required|string|max:150',
            'documento'     => 'required|string|min:10|max:15|unique:asesors,documento',
            'correo'        => 'required|email|unique:asesors,ase_correo',
            'password'      => 'required|min:4',
            'ventanilla_id' => 'nullable|exists:ventanillas,id',
        ]);

        Asesor::create([
            'nombre'        => $request->nombre,
            'documento'     => $request->documento,
            'ase_correo'    => $request->correo,
            'ase_password'  => Hash::make($request->password),
            'ventanilla_id' => $request->ventanilla_id,
            'jornada'       => 'completo',
            'activo'        => true,
            'ase_estado'    => 'inactivo',
        ]);

        return back()->with('success', 'Asesor registrado correctamente.');
    }

    public function destroyAsesor($id)
    {
        $asesor = Asesor::findOrFail($id);

        // Cerrar sesiones activas antes de eliminar
        AsesorSesion::where('asesor_id', $asesor->id)
            ->where('estado', 'activo')
            ->update(['estado' => 'cerrado', 'fin_sesion' => now()]);

        $asesor->delete();

        return back()->with('success', 'Asesor eliminado correctamente.');
    }

    public function updateAsesor(Request $request, $id)
    {
        $asesor = Asesor::findOrFail($id);

        $request->validate([
            'ventanilla_id' => 'nullable|exists:ventanillas,id',
        ]);

        $ventanillaId = $request->ventanilla_id ?: null;

        $asesor->update([
            'ventanilla_id' => $ventanillaId,
            'activo'        => $request->has('activo'),
        ]);

        // Sincronizar también en modulo_asignaciones
        if ($ventanillaId) {
            \App\Models\ModuloAsignacion::updateOrCreate(
                ['ventanilla_id' => $ventanillaId],
                ['asesor_id'     => $asesor->id]
            );
        } else {
            // Si se quitó el módulo, limpiar la asignación
            \App\Models\ModuloAsignacion::where('asesor_id', $asesor->id)->delete();
        }

        return back()->with('success', 'Datos del asesor actualizados.');
    }

    public function data()
    {
        $hoy = today();

        // Sesiones activas con estado de pausa y turno actual
        $sesionesActivas = AsesorSesion::with(['asesor', 'ventanilla'])
            ->where('estado', 'activo')
            ->get()
            ->map(function ($sesion) {
                $pausa = AsesorPausa::where('asesor_id', $sesion->asesor_id)
                    ->whereNull('fin_pausa')->latest()->first();
                $turnoActual = Turno::with('tipoPoblacion')
                    ->where('asesor_id', $sesion->asesor_id)
                    ->whereIn('estado', ['llamado', 'atendido'])
                    ->latest()->first();

                $asesor  = $sesion->asesor;
                $estado  = $asesor?->ase_estado ?? 'inactivo';
                $enPausa = $pausa !== null;

                return [
                    'id'           => $sesion->id,
                    'nombre'       => $asesor?->nombre_completo ?? $asesor?->ase_correo ?? 'Asesor',
                    'iniciales'    => strtoupper(mb_substr($asesor?->nombre_completo ?? 'AS', 0, 2)),
                    'ventanilla'   => $sesion->ventanilla?->numero ?? '-',
                    'turno'        => $sesion->turno,
                    'inicio_sesion'=> $sesion->inicio_sesion?->format('H:i'),
                    'estado'       => $enPausa ? 'pausa' : $estado,
                    'pausa_motivo' => $enPausa ? ucfirst($pausa->motivo) : null,
                    'pausa_desde'  => $enPausa ? $pausa->inicio_pausa?->diffForHumans() : null,
                    'turno_codigo' => $turnoActual?->codigo,
                ];
            });

        // Cola de espera
        $turnosEspera = Turno::with('tipoPoblacion')
            ->where('estado', 'espera')
            ->orderBy('id')
            ->get()
            ->values()
            ->map(fn($t, $i) => [
                'codigo'     => $t->codigo,
                'prefijo'    => strtoupper($t->tipoPoblacion->prefijo ?? 'G'),
                'tipo'       => $t->tipoPoblacion->nombre ?? '—',
                'espera_min' => (int) $t->created_at?->diffInMinutes(now()),
                'es_primero' => $i === 0,
            ]);

        // KPIs del día
        $turnosHoy           = Turno::whereDate('created_at', $hoy)->count();
        $turnosAtendidos     = Turno::whereDate('created_at', $hoy)->where('estado', 'atendido')->count();
        $turnosNoPresentados = Turno::whereDate('created_at', $hoy)->whereNotNull('no_presentado_at')->count();
        $tiempoPromedio      = Turno::whereDate('created_at', $hoy)->whereNotNull('duracion_segundos')->avg('duracion_segundos');

        // Estado de ventanillas
        $ventanillas = Ventanilla::activas()->orderBy('numero')->get()->map(function ($v) {
            $sesion = AsesorSesion::with('asesor')
                ->where('ventanilla_id', $v->id)
                ->where('estado', 'activo')
                ->first();
            $asesor = $sesion?->asesor;
            return [
                'numero' => $v->numero,
                'nombre' => $v->nombre,
                'estado' => $sesion ? ($asesor?->ase_estado ?? 'inactivo') : 'libre',
                'asesor' => $asesor?->nombre_completo ?? null,
                'turno'  => $sesion?->turno,
                'desde'  => $sesion?->inicio_sesion?->format('H:i'),
            ];
        });

        // Últimos 10 atendidos hoy
        $ultimosAtendidos = Turno::with(['tipoPoblacion', 'asesor'])
            ->whereDate('created_at', $hoy)
            ->where('estado', 'atendido')
            ->latest()->take(10)->get()
            ->map(fn($t) => [
                'codigo'   => $t->codigo,
                'prefijo'  => strtoupper($t->tipoPoblacion->prefijo ?? 'G'),
                'asesor'   => $t->asesor?->nombre_completo ?? '—',
                'inicio'   => $t->inicio_atencion?->format('H:i:s') ?? '—',
                'fin'      => $t->fin_atencion?->format('H:i:s') ?? '—',
                'duracion' => $t->duracion_segundos
                    ? floor($t->duracion_segundos / 60).'m '.($t->duracion_segundos % 60).'s'
                    : '—',
            ]);

        return response()->json([
            'kpis' => [
                'asesores_activos' => $sesionesActivas->count(),
                'pausas_activas'   => $sesionesActivas->where('estado', 'pausa')->count(),
                'cola_espera'      => $turnosEspera->count(),
                'atendidos_hoy'    => $turnosAtendidos,
                'turnos_hoy'       => $turnosHoy,
                'no_presentados'   => $turnosNoPresentados,
                'tiempo_promedio'  => $tiempoPromedio ? round($tiempoPromedio / 60, 1) : null,
                'progreso_pct'     => $turnosHoy > 0 ? round($turnosAtendidos / $turnosHoy * 100) : 0,
            ],
            'sesiones'          => $sesionesActivas->values(),
            'cola'              => $turnosEspera->values(),
            'ventanillas'       => $ventanillas->values(),
            'ultimos_atendidos' => $ultimosAtendidos->values(),
        ]);
    }
}

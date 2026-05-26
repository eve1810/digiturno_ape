<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Asesor;
use App\Models\AsesorPausa;
use App\Models\AsesorSesion;
use App\Models\Turno;
use App\Models\Ventanilla;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EstadisticasController extends Controller
{
    public function index(Request $request)
    {
        $ventanillas = Ventanilla::activas()->orderBy('numero')->get();
        $asesores    = Asesor::orderBy('nombre')->get();

        return view('coordinador.estadisticas', compact('ventanillas', 'asesores'));
    }

    public function data(Request $request)
    {
        // Filtros
        $fecha       = $request->input('fecha', today()->toDateString());
        $ventanillaId = $request->input('ventanilla_id');
        $asesorId    = $request->input('asesor_id');

        $fechaCarbon = Carbon::parse($fecha);

        // Sesiones del día filtrado
        $sesionesQuery = AsesorSesion::with(['asesor', 'ventanilla'])
            ->whereDate('inicio_sesion', $fechaCarbon);

        if ($ventanillaId) {
            $sesionesQuery->where('ventanilla_id', $ventanillaId);
        }
        if ($asesorId) {
            $sesionesQuery->where('asesor_id', $asesorId);
        }

        $sesiones = $sesionesQuery->get();

        // Agrupar por asesor (puede tener varias sesiones en el día)
        $porAsesor = $sesiones->groupBy('asesor_id')->map(function ($sesionesAsesor) use ($fechaCarbon) {
            $primera  = $sesionesAsesor->first();
            $asesor   = $primera->asesor;

            // Turnos atendidos en esas sesiones en esa fecha
            $turnosAtendidos = Turno::whereDate('created_at', $fechaCarbon)
                ->where('asesor_id', $primera->asesor_id)
                ->where('estado', 'atendido')
                ->get();

            $totalTurnos    = $turnosAtendidos->count();
            $tiempoPromSeg  = $turnosAtendidos->whereNotNull('duracion_segundos')->avg('duracion_segundos');
            $noPresentados  = Turno::whereDate('created_at', $fechaCarbon)
                ->where('asesor_id', $primera->asesor_id)
                ->whereNotNull('no_presentado_at')
                ->count();

            // Tiempo total en pausa (segundos)
            $pausas = AsesorPausa::where('asesor_id', $primera->asesor_id)
                ->whereDate('inicio_pausa', $fechaCarbon)
                ->get();

            $tiempoPausaSeg = $pausas->sum(function ($p) {
                $fin = $p->fin_pausa ?? now();
                return $p->inicio_pausa->diffInSeconds($fin);
            });

            // Módulos y turnos usados en el día
            $modulos = $sesionesAsesor->map(fn($s) => [
                'ventanilla' => $s->ventanilla?->numero ?? '-',
                'turno'      => $s->turno,
                'inicio'     => $s->inicio_sesion?->format('H:i'),
                'fin'        => $s->fin_sesion?->format('H:i') ?? 'Activo',
            ])->values()->toArray();

            return [
                'asesor_id'      => $primera->asesor_id,
                'nombre'         => $asesor?->nombre_completo ?? $asesor?->ase_correo ?? 'Asesor',
                'modulos'        => $modulos,
                'turnos_atendidos' => $totalTurnos,
                'no_presentados' => $noPresentados,
                'tiempo_prom'    => $tiempoPromSeg ? $this->formatSeg((int) $tiempoPromSeg) : '—',
                'tiempo_prom_seg'=> (int) ($tiempoPromSeg ?? 0),
                'tiempo_pausa'   => $this->formatSeg($tiempoPausaSeg),
                'tiempo_pausa_seg' => $tiempoPausaSeg,
            ];
        })->values();

        // Totales generales
        $totalTurnos    = $porAsesor->sum('turnos_atendidos');
        $totalNoPres    = $porAsesor->sum('no_presentados');
        $promGeneral    = $porAsesor->where('tiempo_prom_seg', '>', 0)->avg('tiempo_prom_seg');

        return response()->json([
            'fecha'    => $fechaCarbon->translatedFormat('l, d \d\e F \d\e Y'),
            'asesores' => $porAsesor,
            'totales'  => [
                'turnos'        => $totalTurnos,
                'no_presentados'=> $totalNoPres,
                'tiempo_prom'   => $promGeneral ? $this->formatSeg((int) $promGeneral) : '—',
            ],
        ]);
    }

    public function reporte(Request $request)
    {
        $fecha        = $request->input('fecha', today()->toDateString());
        $ventanillaId = $request->input('ventanilla_id');
        $asesorId     = $request->input('asesor_id');

        $fechaCarbon = Carbon::parse($fecha);

        $sesionesQuery = AsesorSesion::with(['asesor', 'ventanilla'])
            ->whereDate('inicio_sesion', $fechaCarbon);

        if ($ventanillaId) {
            $sesionesQuery->where('ventanilla_id', $ventanillaId);
        }
        if ($asesorId) {
            $sesionesQuery->where('asesor_id', $asesorId);
        }

        $sesiones = $sesionesQuery->get();

        $porAsesor = $sesiones->groupBy('asesor_id')->map(function ($sesionesAsesor) use ($fechaCarbon) {
            $primera = $sesionesAsesor->first();
            $asesor  = $primera->asesor;

            $turnosAtendidos = Turno::whereDate('created_at', $fechaCarbon)
                ->where('asesor_id', $primera->asesor_id)
                ->where('estado', 'atendido')
                ->get();

            $totalTurnos   = $turnosAtendidos->count();
            $tiempoPromSeg = $turnosAtendidos->whereNotNull('duracion_segundos')->avg('duracion_segundos');
            $noPresentados = Turno::whereDate('created_at', $fechaCarbon)
                ->where('asesor_id', $primera->asesor_id)
                ->whereNotNull('no_presentado_at')
                ->count();

            $pausas = AsesorPausa::where('asesor_id', $primera->asesor_id)
                ->whereDate('inicio_pausa', $fechaCarbon)
                ->get();

            $tiempoPausaSeg = $pausas->sum(function ($p) {
                $fin = $p->fin_pausa ?? now();
                return $p->inicio_pausa->diffInSeconds($fin);
            });

            $modulos = $sesionesAsesor->map(fn($s) => [
                'ventanilla' => $s->ventanilla?->numero ?? '-',
                'turno'      => $s->turno,
                'inicio'     => $s->inicio_sesion?->format('H:i'),
                'fin'        => $s->fin_sesion?->format('H:i') ?? 'Activo',
            ])->values()->toArray();

            $totalConNoPres = $totalTurnos + $noPresentados;
            $eficiencia     = $totalConNoPres > 0
                ? round($totalTurnos / $totalConNoPres * 100)
                : 0;

            return [
                'nombre'           => $asesor?->nombre_completo ?? $asesor?->ase_correo ?? 'Asesor',
                'modulos'          => $modulos,
                'turnos_atendidos' => $totalTurnos,
                'no_presentados'   => $noPresentados,
                'eficiencia'       => $eficiencia,
                'tiempo_prom'      => $tiempoPromSeg ? $this->formatSeg((int) $tiempoPromSeg) : '—',
                'tiempo_prom_seg'  => (int) ($tiempoPromSeg ?? 0),
                'tiempo_pausa'     => $this->formatSeg($tiempoPausaSeg),
                'tiempo_pausa_seg' => $tiempoPausaSeg,
            ];
        })->values();

        $totalTurnos = $porAsesor->sum('turnos_atendidos');
        $totalNoPres = $porAsesor->sum('no_presentados');
        $promGeneral = $porAsesor->where('tiempo_prom_seg', '>', 0)->avg('tiempo_prom_seg');

        $totales = [
            'turnos'         => $totalTurnos,
            'no_presentados' => $totalNoPres,
            'tiempo_prom'    => $promGeneral ? $this->formatSeg((int) $promGeneral) : '—',
        ];

        $coordinadorNombre = session('coordinador_nombre', 'Coordinador');

        return view('coordinador.reporte', compact(
            'porAsesor',
            'totales',
            'fechaCarbon',
            'coordinadorNombre'
        ));
    }

    private function formatSeg(int $seg): string
    {
        if ($seg <= 0) return '0s';
        $h = intdiv($seg, 3600);
        $m = intdiv($seg % 3600, 60);
        $s = $seg % 60;
        if ($h > 0) return "{$h}h {$m}m";
        if ($m > 0) return "{$m}m {$s}s";
        return "{$s}s";
    }
}

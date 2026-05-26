<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Asesor;
use App\Models\AsesorPausa;
use App\Models\Turno;
use App\Models\Ventanilla;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    private function asesorActivo(): ?Asesor
    {
        return Asesor::with('ventanilla')->find(session('asesor_id'));
    }

    public function index()
    {
        if (!session('asesor_id')) {
            return redirect()->route('asesor.login');
        }

        $asesor     = $this->asesorActivo();
        $ventanilla = Ventanilla::find(session('ventanilla_id'));

        $turnoActual = Turno::with('tipoPoblacion')
            ->where('asesor_id', $asesor->id)
            ->whereIn('estado', ['llamado', 'atendido'])
            ->latest()
            ->first();

        $turnosEspera = Turno::with('tipoPoblacion')
            ->where('estado', 'espera')
            ->orderBy('id')
            ->get();

        $pausaActiva = AsesorPausa::where('asesor_id', $asesor->id)
            ->whereNull('fin_pausa')
            ->latest()
            ->first();

        return view('asesor.panel', compact(
            'asesor', 'ventanilla', 'turnoActual', 'turnosEspera', 'pausaActiva'
        ));
    }

    // ── Aceptar turno ──────────────────────────────────────────
    public function aceptarTurno()
    {
        $asesor = $this->asesorActivo();

        if ($asesor->ase_estado !== 'disponible') {
            return back()->with('error', 'Debe estar disponible para aceptar un turno.');
        }

        $turno = Turno::with('tipoPoblacion')
            ->where('estado', 'espera')
            ->orderBy('id')
            ->first();

        if (!$turno) {
            return back()->with('info', 'No hay turnos en espera.');
        }

        $turno->update([
            'estado'        => 'llamado',
            'asesor_id'     => $asesor->id,
            'ventanilla_id' => session('ventanilla_id'),
            'llamado_at'    => Carbon::now(),
        ]);

        $asesor->update(['ase_estado' => 'ocupado']);

        return back()->with('turno_llamado', $turno->codigo);
    }

    // ── Iniciar atención ───────────────────────────────────────
    public function iniciarAtencion(int $turnoId)
    {
        $asesor = $this->asesorActivo();

        $turno = Turno::where('id', $turnoId)
            ->where('asesor_id', $asesor->id)
            ->firstOrFail();

        $turno->update([
            'estado'          => 'atendido',
            'inicio_atencion' => Carbon::now(),
            'atendido_at'     => Carbon::now(),
        ]);

        return back()->with('success', 'Atención iniciada.');
    }

    // ── Finalizar atención ─────────────────────────────────────
    public function finalizarAtencion(int $turnoId)
    {
        $asesor = $this->asesorActivo();

        $turno = Turno::where('id', $turnoId)
            ->where('asesor_id', $asesor->id)
            ->firstOrFail();

        $fin    = Carbon::now();
        $inicio = $turno->inicio_atencion ?? $turno->llamado_at ?? $fin->copy()->subMinute();

        // Asegurar que inicio sea anterior a fin
        if ($inicio->greaterThanOrEqualTo($fin)) {
            $inicio = $fin->copy()->subMinute();
        }

        $turno->update([
            'estado'            => 'atendido',
            'inicio_atencion'   => $turno->inicio_atencion ?? $inicio,
            'fin_atencion'      => $fin,
            'duracion_segundos' => (int) $inicio->diffInSeconds($fin),
        ]);

        $asesor->update(['ase_estado' => 'disponible']);

        return back()->with('success', 'Atención finalizada correctamente.');
    }

    // ── No presentado ──────────────────────────────────────────
    public function noPresentado(int $turnoId)
    {
        $asesor = $this->asesorActivo();

        $turno = Turno::where('id', $turnoId)
            ->where('asesor_id', $asesor->id)
            ->firstOrFail();

        $turno->update([
            'estado'           => 'cancelado',
            'no_presentado_at' => Carbon::now()->toDateTimeString(),
        ]);

        $asesor->update(['ase_estado' => 'disponible']);

        return back()->with('info', 'Turno marcado como no presentado.');
    }

    // ── Pausar ─────────────────────────────────────────────────
    public function pausar(Request $request)
    {
        $request->validate([
            'motivo'         => 'required|in:bano,descanso,otro',
            'motivo_detalle' => 'nullable|string|max:100',
        ]);

        $asesor = $this->asesorActivo();

        AsesorPausa::create([
            'asesor_id'      => $asesor->id,
            'motivo'         => $request->motivo,
            'motivo_detalle' => $request->motivo_detalle,
            'inicio_pausa'   => Carbon::now(),
        ]);

        $asesor->update(['ase_estado' => 'inactivo']);

        return back()->with('info', 'Pausa registrada.');
    }

    // ── Reanudar ───────────────────────────────────────────────
    public function reanudar()
    {
        $asesor = $this->asesorActivo();

        AsesorPausa::where('asesor_id', $asesor->id)
            ->whereNull('fin_pausa')
            ->update(['fin_pausa' => Carbon::now()]);

        $asesor->update(['ase_estado' => 'disponible']);

        return back()->with('success', 'Bienvenido de vuelta. Estado: Disponible.');
    }
}

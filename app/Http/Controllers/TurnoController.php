<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Carbon\Carbon;
class TurnoController extends Controller
{
    const TIMEOUT_SEGUNDOS = 60;

    public function datos()
    {
        if (!session('tipo_atencion')) {
            return redirect()->route('bienvenida');
        }

        return view('turno.datos', [
            'tipo'    => session('tipo_atencion'),
            'timeout' => self::TIMEOUT_SEGUNDOS,
            'tipos_documento' => [
                'CC'  => 'Cédula de Ciudadanía',
                'CE'  => 'Cédula de Extranjería',
                'TI'  => 'Tarjeta de Identidad',
                'PA'  => 'Pasaporte',
            ],
        ]);
    }

    public function registrar(Request $request, WhatsappService $whatsapp)
    {
        $request->validate([
            'tipo_documento'   => 'required|in:CC,CE,TI,PA',
            'numero_documento' => 'required|digits_between:10,15',
            'numero_telefono'  => ['nullable', 'regex:/^3[0-9]{9}$/'],
        ], [
            'tipo_documento.required'         => 'Seleccione el tipo de documento.',
            'numero_documento.required'       => 'Ingrese su número de documento.',
            'numero_documento.digits_between' => 'El número de documento debe tener entre 10 y 15 dígitos.',
            'numero_telefono.regex'           => 'El número de celular no es válido (ej: 3001234567).',
        ]);

        $tipo = session('tipo_atencion');
        if (!$tipo) {
            return redirect()->route('bienvenida');
        }

        // Generar código de turno secuencial por día
        $prefijo  = strtoupper($tipo['prefijo']);
        $hoy      = Carbon::today();
        $contador = Turno::whereDate('created_at', $hoy)
                         ->where('codigo', 'like', $prefijo . '%')
                         ->count() + 1;
        $codigo   = $prefijo . str_pad($contador, 3, '0', STR_PAD_LEFT);

        $turno = Turno::create([
            'tipo_poblacion_id' => $tipo['id'],
            'codigo'            => $codigo,
            'tipo_documento'    => $request->tipo_documento,
            'numero_documento'  => $request->numero_documento,
            'numero_telefono'   => $request->numero_telefono,
            'estado'            => 'espera',
        ]);

        // FA-01: intentar WhatsApp, si falla el turno igual queda generado
        $whatsappEnviado = false;
        if ($request->numero_telefono) {
            $turno->load('tipoPoblacion');
            $whatsappEnviado = $whatsapp->enviarTurno($turno);
        }

        session()->forget('tipo_atencion');

        return redirect()->route('turno.confirmacion', [
            'id'       => $turno->id,
            'whatsapp' => $whatsappEnviado ? '1' : '0',
        ]);
    }

    public function confirmacion(int $id, Request $request)
    {
        $turno = Turno::with('tipoPoblacion')->findOrFail($id);

        // FA-02: calcular posición en la cola
        $turnosAdelante = Turno::where('estado', 'espera')
            ->where('id', '<', $turno->id)
            ->count();

        $tiempoEstimado = $turnosAdelante * 8; // ~8 min por turno

        return view('turno.confirmacion', [
            'turno'           => $turno,
            'turnosAdelante'  => $turnosAdelante,
            'tiempoEstimado'  => $tiempoEstimado,
            'whatsappEnviado' => $request->query('whatsapp') === '1',
        ]);
    }

    // ── Pantalla TV ────────────────────────────────────────────
    public function pantallaTurnos()
    {
        return view('pantalla.turnos');
    }

    public function pantallaTurnosData()
    {
        $turnos = Turno::with(['tipoPoblacion', 'asesor'])
            ->whereIn('estado', ['llamado', 'atendido'])
            ->orderByDesc('llamado_at')
            ->take(6)
            ->get()
            ->map(fn($t) => [
                'codigo'         => $t->codigo,
                'estado'         => $t->estado,
                'modulo'         => $t->ventanilla_id,
                'tipo'           => $t->tipoPoblacion->nombre ?? 'General',
                'prefijo'        => strtoupper($t->tipoPoblacion->prefijo ?? 'G'),
                'llamado_at'     => $t->llamado_at?->format('H:i:s'),
                'llamado_at_ts'  => $t->llamado_at?->timestamp,
            ]);

        return response()->json([
            'turnos'    => $turnos,
            'timestamp' => now()->timestamp,
        ]);
    }


}

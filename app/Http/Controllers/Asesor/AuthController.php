<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Asesor;
use App\Models\AsesorSesion;
use App\Models\ModuloAsignacion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Si ya hay sesión activa, ir al panel
        if (session('asesor_id')) {
            return redirect()->route('asesor.panel');
        }

        return view('asesor.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo'   => 'required|email',
            'password' => 'required',
        ], [
            'correo.required'   => 'Ingrese su correo.',
            'correo.email'      => 'Correo inválido.',
            'password.required' => 'Ingrese su contraseña.',
        ]);

        // FA-01: validar credenciales
        $asesor = Asesor::where('ase_correo', $request->correo)->first();

        if (!$asesor || !$asesor->verificarPassword($request->password)) {
            return back()->withInput()->withErrors([
                'correo' => 'Credenciales incorrectas. Verifique su correo y contraseña.',
            ]);
        }

        // FA-02: verificar que el coordinador le haya asignado módulo
        $asignacion = ModuloAsignacion::where('asesor_id', $asesor->id)->first();

        if (!$asignacion) {
            return back()->withInput()->withErrors([
                'correo' => 'No tiene módulo asignado. Contacte al coordinador.',
            ]);
        }

        $ventanillaId = $asignacion->ventanilla_id;

        // FA-03: verificar si el módulo ya tiene otro asesor activo
        $moduloOcupado = AsesorSesion::where('ventanilla_id', $ventanillaId)
            ->where('estado', 'activo')
            ->where('asesor_id', '!=', $asesor->id)
            ->exists();

        if ($moduloOcupado) {
            return back()->withInput()->withErrors([
                'correo' => 'El módulo asignado ya tiene un asesor activo. Contacte al coordinador.',
            ])->with('alerta_coordinador', true);
        }

        // Cerrar sesión previa del mismo asesor si existe
        AsesorSesion::where('asesor_id', $asesor->id)
            ->where('estado', 'activo')
            ->update(['estado' => 'cerrado', 'fin_sesion' => Carbon::now()]);

        // Crear nueva sesión
        $sesion = AsesorSesion::create([
            'asesor_id'     => $asesor->id,
            'ventanilla_id' => $ventanillaId,
            'turno'         => 'completo',
            'estado'        => 'activo',
            'inicio_sesion' => Carbon::now(),
        ]);

        // Actualizar estado del asesor y su ventanilla activa
        $asesor->update(['ase_estado' => 'disponible', 'ventanilla_id' => $ventanillaId]);

        // Guardar en sesión
        session([
            'asesor_id'     => $asesor->id,
            'asesor_nombre' => $asesor->nombre_completo,
            'asesor_sesion' => $sesion->id,
            'ventanilla_id' => $ventanillaId,
        ]);

        return redirect()->route('asesor.panel');
    }

    public function logout(Request $request)
    {
        $asesorId = session('asesor_id');
        $sesionId = session('asesor_sesion');

        if ($asesorId) {
            Asesor::where('id', $asesorId)
                  ->update(['ase_estado' => 'inactivo']);
        }

        if ($sesionId) {
            AsesorSesion::where('id', $sesionId)
                ->update(['estado' => 'cerrado', 'fin_sesion' => Carbon::now()]);
        }

        session()->forget(['asesor_id', 'asesor_nombre', 'asesor_sesion', 'ventanilla_id', 'turno']);

        return redirect()->route('asesor.login');
    }
}

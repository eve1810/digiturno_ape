<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Coordinador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('coordinador_id')) {
            return redirect()->route('coordinador.panel');
        }

        return view('coordinador.login');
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

        $coordinador = Coordinador::where('correo', $request->correo)
            ->where('activo', true)
            ->first();

        if (!$coordinador || !$coordinador->verificarPassword($request->password)) {
            return back()->withInput()->withErrors([
                'correo' => 'Credenciales incorrectas.',
            ]);
        }

        session([
            'coordinador_id'     => $coordinador->id,
            'coordinador_nombre' => $coordinador->nombre,
        ]);

        return redirect()->route('coordinador.panel');
    }

    public function showRegistro()
    {
        if (session('coordinador_id')) {
            return redirect()->route('coordinador.panel');
        }

        return view('coordinador.registro');
    }

    public function registro(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:150',
            'correo'   => 'required|email|unique:coordinadores,correo',
            'password' => 'required|min:8|confirmed',
        ], [
            'nombre.required'    => 'Ingrese su nombre completo.',
            'correo.required'    => 'Ingrese su correo.',
            'correo.email'       => 'Correo inválido.',
            'correo.unique'      => 'Este correo ya está registrado.',
            'password.required'  => 'Ingrese una contraseña.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        Coordinador::create([
            'nombre'   => $request->nombre,
            'correo'   => $request->correo,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('coordinador.login')
            ->with('success', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['coordinador_id', 'coordinador_nombre']);
        return redirect()->route('coordinador.login')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}

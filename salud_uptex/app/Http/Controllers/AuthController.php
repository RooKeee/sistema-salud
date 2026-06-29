<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\ActividadLog;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('usuario_id')) {
            return redirect()->route('medico.dashboard');
        }
        return view('auth.login');
    }

    public function showAdminLogin()
    {
        if (session('usuario_id') && session('usuario_rol') === 'administrador') {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login-admin');
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuario'  => 'required|string',
            'password' => 'required|string',
        ], [
            'usuario.required'  => 'El usuario es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $usuario = Usuario::where('usuario', $request->usuario)
            ->where('activo', true)
            ->where('rol', '!=', 'administrador')
            ->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return back()->withErrors(['usuario' => 'Credenciales incorrectas.'])->withInput();
        }

        session([
            'usuario_id'     => $usuario->id,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol'    => $usuario->rol,
        ]);

        ActividadLog::create([
            'usuario_id'     => $usuario->id,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol'    => $usuario->rol,
            'accion'         => 'Inició sesión',
            'modulo'         => 'Sesión',
            'created_at'     => now(),
        ]);

        return match ($usuario->rol) {
            'doctora', 'enfermera' => redirect()->route('medico.dashboard'),
            'nutriologa'           => redirect()->route('nutricion.dashboard'),
            default                => redirect('/'),
        };
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'usuario'  => 'required|string',
            'password' => 'required|string',
        ]);

        $usuario = Usuario::where('usuario', $request->usuario)
            ->where('rol', 'administrador')
            ->where('activo', true)
            ->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return back()->withErrors(['usuario' => 'Credenciales incorrectas.'])->withInput();
        }

        session([
            'usuario_id'     => $usuario->id,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol'    => $usuario->rol,
        ]);

        ActividadLog::create([
            'usuario_id'     => $usuario->id,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol'    => $usuario->rol,
            'accion'         => 'Inició sesión',
            'modulo'         => 'Sesión',
            'created_at'     => now(),
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        if (session('usuario_id')) {
            ActividadLog::create([
                'usuario_id'     => session('usuario_id'),
                'usuario_nombre' => session('usuario_nombre'),
                'usuario_rol'    => session('usuario_rol'),
                'accion'         => 'Cerró sesión',
                'modulo'         => 'Sesión',
                'created_at'     => now(),
            ]);
        }

        $request->session()->flush();
        return redirect()->route('login');
    }
}

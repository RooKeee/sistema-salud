<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function index()
    {
        $usuario = Usuario::findOrFail(session('usuario_id'));
        return view('perfil.index', compact('usuario'));
    }

    public function actualizar(Request $request)
    {
        $usuario = Usuario::findOrFail(session('usuario_id'));

        $request->validate([
            'usuario' => 'required|string|min:3|max:50|unique:usuarios,usuario,' . $usuario->id,
        ], [
            'usuario.required' => 'El nombre de usuario es obligatorio.',
            'usuario.min'      => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'usuario.unique'   => 'Ese nombre de usuario ya está en uso.',
        ]);

        $usuario->update(['usuario' => $request->usuario]);

        // actualizar sesion
        session(['usuario_nombre' => $usuario->nombre]);

        return redirect()->route('perfil.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function cambiarPassword(Request $request)
    {
        $usuario = Usuario::findOrFail(session('usuario_id'));

        $request->validate([
            'password_actual' => 'required|string',
            'password_nuevo'  => 'required|string|min:6|confirmed',
        ], [
            'password_actual.required' => 'La contraseña actual es obligatoria.',
            'password_nuevo.required'  => 'La nueva contraseña es obligatoria.',
            'password_nuevo.min'       => 'La nueva contraseña debe tener al menos 6 caracteres.',
            'password_nuevo.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        if (!Hash::check($request->password_actual, $usuario->password)) {
            return back()->withErrors(['password_actual' => 'La contraseña actual es incorrecta.']);
        }

        $usuario->update(['password' => Hash::make($request->password_nuevo)]);

        return redirect()->route('perfil.index')
            ->with('success', 'Contraseña actualizada correctamente.');
    }
}

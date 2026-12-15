<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    /**
     * Muestra la página Mi perfil.
     */
    public function index()
    {
        return view('perfil.index');
    }

    /**
     * Actualiza el nombre del usuario.
     */
    public function actualizarNombre(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede superar los 100 caracteres.',
        ]);

        $request->user()->update([
            'name' => $datos['name'],
        ]);

        return redirect()
            ->route('perfil.index')
            ->with('exito', 'Tu nombre se actualizó correctamente.');
    }

    /**
     * Actualiza la contraseña del usuario.
     */
    public function actualizarContrasena(Request $request)
    {
        $datos = $request->validate([
            'password_actual' => ['required', 'string'],
            'password_nueva' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password_actual.required' => 'Debes ingresar tu contraseña actual.',
            'password_nueva.required' => 'Debes ingresar una nueva contraseña.',
            'password_nueva.min' => 'La nueva contraseña debe tener al menos 6 caracteres.',
            'password_nueva.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        $usuario = $request->user();

        if (!Hash::check($datos['password_actual'], $usuario->password)) {
            return back()
                ->withErrors([
                    'password_actual' => 'La contraseña actual es incorrecta.',
                ]);
        }

        $usuario->update([
            'password' => $datos['password_nueva'],
        ]);

        return redirect()
            ->route('perfil.index')
            ->with('exito', 'Tu contraseña se actualizó correctamente.');
    }
}

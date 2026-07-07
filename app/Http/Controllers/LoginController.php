<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Administrador;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // Buscar al administrador por correo
        $admin = Administrador::where('correo', $request->correo)->first();

        // Si existe pero está inactivo
        if ($admin && $admin->estado == 'Inactivo') {
            return back()->withErrors(['status' => 'Esta cuenta se encuentra desactivada.'])->withInput();
        }
        
        // Credenciales para el intento de login
        $credenciales = [
            'correo'   => $request->correo,
            'password' => $request->password,
            'estado'   => 'Activo' // Solo permite login si está activo
        ];

        // Intento de autenticación con guard "admin"
        if (Auth::guard('admin')->attempt($credenciales)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        // Si falla el login por credenciales incorrectas
        return back()->withErrors(['error' => 'Credenciales incorrectas.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Mensaje de éxito al cerrar sesión
        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    }
}

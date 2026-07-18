<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Administrador;

class LoginController extends Controller
{
    public function login(Request $request) {
        // Buscar al administrador por correo
        $admin = Administrador::where('correo', $request->correo)->first();

        // Si existe pero está inactivo
        if ($admin && $admin->estado == 'Inactivo') {
            return response()->json(['error' => 'Tu cuenta está inactiva. Por favor, contacta al administrador.'], 403);
        }
        
        if (!$admin) {
            return response()->json(['error' => 'Credenciales incorrectas.'], 401);
        }

        $token = $admin->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesión exitoso',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'admin' => $admin
        ]);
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

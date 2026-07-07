<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Administrador;

class SocialController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $userSocial = Socialite::driver('google')->user();

        // Buscar si el correo existe en administradores
        $admin = Administrador::where('correo', $userSocial->getEmail())->first();

        if ($admin) {
            // Validar estado
            if ($admin->estado === 'Activo') {
                Auth::guard('admin')->login($admin);
                return redirect()->intended('/');
            } else {
                return redirect('/login')->withErrors(['error' => 'Cuenta de administrador inactiva.']);
            }
        }

        // Si no existe en administradores
        return redirect('/login')->withErrors(['error' => 'No tienes permisos de administrador.']);
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|min:4',
            'correo' => 'required|email|unique:administradores,correo',
            'password' => 'required|min:8',
        ]);

        $admin = Administrador::create([
            "nombre" => $request->nombre,
            "correo" => $request->correo,
            "password" => bcrypt($request->password),
        ]);

        $token = $admin->createToken("admin_token")->plainTextToken;

        return response()->json([
            "message" => "Administrador registrado correctamente",
            "token" => $token,
        ], 200);
    }

    public function login(Request $request)
    {
        $admin = Administrador::where('correo', $request->correo)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(["error" => "Credenciales inválidas"], 401);
        }

        $token = $admin->createToken("admin_token")->plainTextToken;

        return response()->json([
            "message" => "Login exitoso",
            "token" => $token,
            "admin" => $admin
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(["message" => "Sesión cerrada"], 200);
    }

    public function listar()
    {
        return response()->json(Administrador::all(), 200);
    }

    public function update(Request $request, $id)
    {
        $admin = Administrador::findOrFail($id);
        $admin->update($request->all());
        return response()->json(["message" => "Administrador actualizado", "data" => $admin], 200);
    }

    public function delete($id)
    {
        $admin = Administrador::findOrFail($id);
        $admin->delete();
        return response()->json(["message" => "Administrador eliminado"], 200);
    }
}

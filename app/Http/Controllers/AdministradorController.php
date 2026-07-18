<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Administrador;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdministradorController extends Controller
{

    //index
    public function index() {
        //return "Este es el dashboard de administradores";
        return response()->json(['message' => 'Bienvenido al dashboard de administradores']);
    }

    //
    public function listado() {
        //return "Este es el listado de administradores";
        $administradores = Administrador::all();
        // return view('/administradores/inicio', ['administradores' => $administradores]);
        return response()->json(compact('administradores'));
    }

    public function crear() {
        return response()->json(['message' => 'Formulario de creación de administrador']);
    }
    
    public function guardar(Request $request) {

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|min:3|max:100',
            'apellido_paterno' => 'required|min:3|max:100',
            'apellido_materno' => 'required|min:3|max:100',
            'rol' => 'required|max:100',
            'direccion' => 'required|max:255',
            'telefono' => ['nullable','regex:/^[0-9]{10}$/'],
            'estado' => 'required',
            'correo' => 'required|email|unique:administradores,correo',
            'contrasena' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()], 422);
        }

        // Crear administrador
        $administrador = new Administrador();
        $administrador->nombre = $request->input('nombre');
        $administrador->apellido_paterno = $request->input('apellido_paterno');
        $administrador->apellido_materno = $request->input('apellido_materno');
        $administrador->rol = $request->input('rol');
        $administrador->direccion = $request->input('direccion');
        $administrador->telefono = $request->input('telefono');
        $administrador->estado = $request->input('estado');
        $administrador->correo = $request->input('correo');
        $administrador->contrasena = Hash::make($request->input('contrasena'));

        $administrador->save();

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'administrador_' . $administrador->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('administradores', $nombre, 'public');
            $administrador->imagen = url('/storage/' . $ruta);
        }

        $administrador->save();

        return response()->json(['message' => 'Administrador creado exitosamente', 'administrador' => $administrador], 201); //201 Created o que si se creo
    }

    public function editar(Request $request) {
        $id = $request->route('id');
        $administrador = Administrador::find($id);
        if (!$administrador) {
            return redirect('/administradores')->with('error', 'Administrador no encontrado');
        }
        return response()->json(['message' => 'Formulario de edición de administrador', 'administrador' => $administrador]);
    }

    // public function edit($id) {
        // $administrador = Administrador::find($id);
        // if (!$administrador) {
            // return redirect('/administradores')->with('error', 'Administrador no encontrado');
        // }
        // return view('/administradores/editacion', ['administrador' => $administrador]);
    // }

    public function actualizar(Request $request, $id) {
        $administrador = Administrador::find($id);
        if (!$administrador) {
            return response()->json(['error' => 'Administrador no encontrado'], 404); //404 Not Found
        }
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|min:3|max:100',
            'apellido_paterno' => 'required|min:3|max:100',
            'apellido_materno' => 'required|min:3|max:100',
            'rol' => 'required|max:100',
            'direccion' => 'required|max:255',
            'telefono' => ['nullable','regex:/^[0-9]{10}$/'],
            'estado' => 'required',
            'correo' => 'required|email|unique:administradores,correo,'.$id,
            'contrasena' => 'nullable|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()], 422);
        }

        //Actualizar administrador
        $administrador->nombre = $request->input('nombre');
        $administrador->apellido_paterno = $request->input('apellido_paterno');
        $administrador->apellido_materno = $request->input('apellido_materno');
        $administrador->rol = $request->input('rol');
        $administrador->direccion = $request->input('direccion');
        $administrador->telefono = $request->input('telefono');
        $administrador->estado = $request->input('estado');
        $administrador->correo = $request->input('correo');

        if ($request->filled('contrasena')) {
            $administrador->contrasena = Hash::make($request->input('contrasena'));
        }

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'administrador_' . $administrador->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('administradores', $nombre, 'public');
            $administrador->imagen = url('/storage/' . $ruta);
        }

        $administrador->save();

        return response()->json(['message' => 'Administrador actualizado exitosamente', 'administrador' => $administrador], 200); //200 OK      
    }

    public function mostrar(Request $request, $id) {
        $administrador = Administrador::find($id);
        if (!$administrador) {
            return response()->json(['error' => 'Administrador no encontrado'], 404); //404 Not Found
        }
        return response()->json(['administrador' => $administrador]);
    }

    public function eliminar(Request $request, $id) {
        $administrador = Administrador::find($id);
        if (!$administrador) {
            return response()->json(['error' => 'Administrador no encontrado'], 404); //404 Not Found
        }
        $administrador->delete();
        return response()->json(['message' => 'Administrador eliminado exitosamente'], 200); //200 OK
    }

    public function eliminarLogico(Request $request, $id) {
        $administrador = Administrador::find($id);
        if (!$administrador) {
            return response()->json(['error' => 'Administrador no encontrado'], 404); //404 Not Found
        }
        $administrador->estado = 'Inactivo';
        $administrador->save();
        return response()->json(['message' => 'Administrador desactivado exitosamente'], 200); //200 OK
    }
}

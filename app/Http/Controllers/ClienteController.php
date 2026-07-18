<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Cliente;
use Illuminate\Support\Facades\Validator;

class ClienteController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de clientes";
        $clientes = Cliente::all();
        return response()->json($clientes);
     }

     public function crear() {
        return response()->json(['message' => 'Formulario de creación de cliente']);
     }

     public function guardar(Request $request) {

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|min:3|max:100',
            'apellido_paterno' => 'nullable|min:3|max:100',
            'apellido_materno' => 'nullable|min:3|max:100',
            'telefono' => ['nullable','regex:/^[0-9]{10}$/'],
            'correo' => 'required|email|unique:clientes,correo',
            'contrasena' => 'required|min:6',
            'direccion' => 'nullable|max:255',
            'estado' => 'required',
            'fecha_registro' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()], 422);
        }

        $cliente = new Cliente();
        $cliente->nombre = $request->input('nombre');
        $cliente->apellido_paterno = $request->input('apellido_paterno') ?? null;
        $cliente->apellido_materno = $request->input('apellido_materno') ?? null;
        $cliente->telefono = $request->input('telefono') ?? null;
        $cliente->correo = $request->input('correo');
        $cliente->contrasena = Hash::make($request->input('contrasena'));
        $cliente->direccion = $request->input('direccion') ?? null;
        $cliente->estado = $request->input('estado');

        // Fecha de registro: usar la proporcionada o la fecha actual
        $fecha = $request->input('fecha_registro');
        if ($fecha) {
            $cliente->fecha_registro = $fecha;
        } else {
            $cliente->fecha_registro = now();
        }

        $cliente->save();

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'cliente_' . $cliente->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('clientes', $nombre, 'public');
            $cliente->imagen = url('/storage/' . $ruta);
        }
         $cliente->save();


        return response()->json(['message' => 'Cliente creado exitosamente'], 201); //201 Created
     }

     public function editar(Request $request) {
        $id = $request->route('id');
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404); //404 Not Found
        }
        return response()->json(['message' => 'Formulario de edición de cliente', 'cliente' => $cliente]);
     }

     public function actualizar(Request $request, $id) {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404); //404 Not Found
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|min:3|max:100',
            'apellido_paterno' => 'nullable|min:3|max:100',
            'apellido_materno' => 'nullable|min:3|max:100',
            'telefono' => ['nullable','regex:/^[0-9]{10}$/'],
            'correo' => 'required|email|unique:clientes,correo,' . $cliente->id,
            'contrasena' => 'nullable|min:6',
            'direccion' => 'nullable|max:255',
            'estado' => 'required',
            'fecha_registro' => 'nullable|date',
        ]);

        $cliente->nombre = $request->input('nombre');
        $cliente->apellido_paterno = $request->input('apellido_paterno');
        $cliente->apellido_materno = $request->input('apellido_materno');
        $cliente->telefono = $request->input('telefono');
        $cliente->correo = $request->input('correo');
        if ($request->filled('contrasena')) {
            $cliente->contrasena = Hash::make($request->input('contrasena'));
        }
        $cliente->direccion = $request->input('direccion');
        $cliente->estado = $request->input('estado');
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'cliente_' . $cliente->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('clientes', $nombre, 'public');
            $cliente->imagen = url('/storage/' . $ruta);
        }
        // Actualizar fecha de registro si viene en el formulario
        if ($request->filled('fecha_registro')) {
            $cliente->fecha_registro = $request->input('fecha_registro');
        }

         if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'cliente_' . $cliente->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('clientes', $nombre, 'public');
            $cliente->imagen = url('/storage/' . $ruta);
        }

        $cliente->save();

        return response()->json(['message' => 'Cliente actualizado exitosamente', 'cliente' => $cliente]);
     }

     public function mostrar(Request $request, $id) {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404); //404 Not Found
        }
        return response()->json(['message' => 'Detalles del cliente', 'cliente' => $cliente]); 
     }

     public function eliminar(Request $request, $id) {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404); //404 Not Found
        }
        $cliente->delete();

        return response()->json(['message' => 'Cliente eliminado exitosamente'], 200); //200 OK
     }

     public function eliminarLogico(Request $request, $id) {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404); //404 Not Found
        }
        $cliente->estado = 'inactivo';
        $cliente->save();

        return response()->json(['message' => 'Cliente eliminado lógicamente exitosamente'], 200); //200 OK
     }
}
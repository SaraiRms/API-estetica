<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicio;
use Illuminate\Support\Facades\Validator;

class ServicioController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de servicios";
        $servicios = Servicio::all();
        return response()->json(compact('servicios'));
     }
     public function crear() {
        return response()->json(['message' => 'Formulario de creación de servicio']);
     }

     public function guardar(Request $request) {

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric',
            'duracion' => 'required|integer',
            'imagen1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagen2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagen3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'estado' => 'nullable|string|in:Activo,Inactivo',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // crear servicio
        $servicio = new Servicio();
        $servicio->nombre = $request->input('nombre');
        $servicio->descripcion = $request->input('descripcion');
        $servicio->precio = $request->input('precio');
        $servicio->duracion = $request->input('duracion');
        $servicio->imagen1 = $request->input('imagen1');
        $servicio->imagen2 = $request->input('imagen2');
        $servicio->imagen3 = $request->input('imagen3');
        $servicio->estado = $request->input('estado', 'Activo');
        
        $servicio->save();
        
        if($request->hasFile('imagen1')) {
            $file = $request->file('imagen1');
            $nombre = 'servicio_' . $servicio->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('servicios', $nombre, 'public');
            $servicio->imagen1 = url('/storage/' . $ruta);
        }

        if($request->hasFile('imagen2')) {
            $file = $request->file('imagen2');
            $nombre = 'servicio_' . $servicio->id . '_2.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('servicios', $nombre, 'public');
            $servicio->imagen2 = url('/storage/' . $ruta);
        }

        if($request->hasFile('imagen3')) {
            $file = $request->file('imagen3');
            $nombre = 'servicio_' . $servicio->id . '_3.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('servicios', $nombre, 'public');
            $servicio->imagen3 = url('/storage/' . $ruta);
        }
        
        $servicio->save();

        return response()->json(['message' => 'Servicio creado exitosamente', 'servicio' => $servicio], 200);
     }

     public function editar(Request $request) {
        $id = $request->route('id');
        $servicio = Servicio::find($id);
        if (!$servicio) {
            return response()->json(['error' => 'Servicio no encontrado'], 404);
        }
        return response()->json(['message' => 'Formulario de edición de servicio', 'servicio' => $servicio]);
     }

     public function actualizar(Request $request, $id) {
        $servicio = Servicio::find($id);
        if (!$servicio) {
            return response()->json(['error' => 'Servicio no encontrado'], 404);
        }

        $servicio->nombre = $request->input('nombre');
        $servicio->descripcion = $request->input('descripcion');
        $servicio->precio = $request->input('precio');
        $servicio->duracion = $request->input('duracion');
        $servicio->imagen1 = $request->input('imagen1');
        $servicio->imagen2 = $request->input('imagen2');
        $servicio->imagen3 = $request->input('imagen3');
        $servicio->estado = $request->input('estado', $servicio->estado);

        $servicio->save();

        if($request->hasFile('imagen1')) {
            $file = $request->file('imagen1');
            $nombre = 'servicio_' . $servicio->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('servicios', $nombre, 'public');
            $servicio->imagen1 = url('/storage/' . $ruta);
        }

        if($request->hasFile('imagen2')) {
            $file = $request->file('imagen2');
            $nombre = 'servicio_' . $servicio->id . '_2.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('servicios', $nombre, 'public');
            $servicio->imagen2 = url('/storage/' . $ruta);
        }

        if($request->hasFile('imagen3')) {
            $file = $request->file('imagen3');
            $nombre = 'servicio_' . $servicio->id . '_3.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('servicios', $nombre, 'public');
            $servicio->imagen3 = url('/storage/' . $ruta);
        }

        $servicio->save();

        return response()->json(['message' => 'Servicio actualizado exitosamente', 'servicio' => $servicio], 200);
     }

     public function mostrar(Request $request, $id) {
        $servicio = Servicio::find($id);
        if (!$servicio) {
            return response()->json(['error' => 'Servicio no encontrado'], 404);
        }
        return response()->json(['message' => 'Detalles del servicio', 'servicio' => $servicio]);
     }

     public function eliminar(Request $request, $id) {
        $servicio = Servicio::find($id);
        if (!$servicio) {
            return response()->json(['error' => 'Servicio no encontrado'], 404);
        }
        $servicio->delete();
        return response()->json(['message' => 'Servicio eliminado exitosamente'], 200);
     }

     public function eliminarLogico(Request $request, $id) {
        $servicio = Servicio::find($id);
        if (!$servicio) {
            return response()->json(['error' => 'Servicio no encontrado'], 404);
        }
        $servicio->estado = 'Inactivo';
        $servicio->save();
        return response()->json(['message' => 'Servicio eliminado lógicamente exitosamente'], 200);
     }
}
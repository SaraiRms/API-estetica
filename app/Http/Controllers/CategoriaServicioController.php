<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriaServicio;
use Illuminate\Support\Facades\Validator;

class CategoriaServicioController extends Controller
{
    public function listado()
    {
        $categorias = CategoriaServicio::all();
        return response()->json(compact('categorias'));
    }

    public function crear()
    {
        return response()->json(['message' => 'Formulario de creación de categoría de servicio']);
    }

    public function guardar(Request $request) {

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'estado' => 'nullable|string|in:Activo,Inactivo'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $categoria = new CategoriaServicio();
        $categoria->nombre = $request->input('nombre');
        $categoria->estado = $request->input('estado', 'Activo');
        $categoria->save();

        if($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'categoria_servicio_' . $categoria->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('categoria_servicios', $nombre, 'public');
            $categoria->imagen = url('/storage/' . $ruta);
            $categoria->save();
        }

        return response()->json(['message' => 'Categoría de servicio creada exitosamente'], 200); // 200 Created
    }

    public function editar(Request $request)
    {
        $id = $request->route('id');
        $categoria = CategoriaServicio::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de servicio no encontrada'], 404);
        }
        return response()->json(['categoria' => $categoria]);
    }

    public function actualizar(Request $request, $id) {
        $categoria = CategoriaServicio::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de servicio no encontrada'], 404);
        }

        $categoria->nombre = $request->input('nombre');
        $categoria->estado = $request->input('estado', $categoria->estado);
        $categoria->save();

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'categoria_servicio_' . $categoria->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('categoria_servicios', $nombre, 'public');
            $categoria->imagen = url('/storage/' . $ruta);
            $categoria->save();
        }

        return response()->json(['message' => 'Categoría de servicio actualizada exitosamente'], 200);
    }

    public function mostrar(Request $request, $id)
    {
        $categoria = CategoriaServicio::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de servicio no encontrada'], 404);
        }
        return response()->json(['categoria' => $categoria]);
    }

    public function eliminar(Request $request, $id)
    {
        $categoria = CategoriaServicio::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de servicio no encontrada'], 404);
        }

        $categoria->delete();
        return response()->json(['message' => 'Categoría de servicio eliminada exitosamente'], 200);
    }

    public function eliminarLogico(Request $request, $id)
    {
        $categoria = CategoriaServicio::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de servicio no encontrada'], 404);
        }

        $categoria->estado = 'Inactivo';
        $categoria->save();

        return response()->json(['message' => 'Categoría de servicio deshabilitada exitosamente'], 200);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriaEstilo;
use Illuminate\Support\Facades\Validator;

class CategoriaEstiloController extends Controller
{
    public function listado()
    {
        $categorias = CategoriaEstilo::all();
        return response()->json(compact('categorias'));
    }

    public function crear()
    {
        return response()->json(['message' => 'Formulario de creación de categoría de estilo']);
    }

    public function guardar(Request $request) {

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'estado' => 'nullable|string|in:Activo,Inactivo'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $categoria = new CategoriaEstilo();
        $categoria->nombre = $request->input('nombre');
        $categoria->estado = $request->input('estado', 'Activo');
        $categoria->save();

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'categoria_estilo_' . $categoria->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('categoria_estilos', $nombre, 'public');
            $categoria->imagen = url('/storage/' . $ruta);
            $categoria->save();
        }

        return response()->json(['message' => 'Categoría de estilo creada exitosamente'], 200);
    }

    public function editar(Request $request)
    {
        $id = $request->route('id');
        $categoria = CategoriaEstilo::find($id);
        if (!$categoria) {
            return response()->json(['error' => 'Categoría de estilo no encontrada'], 404);
        }
        return response()->json(['categoria' => $categoria]);
    }

    public function actualizar(Request $request, $id)
    {
        $categoria = CategoriaEstilo::find($id);
        if (!$categoria) {
            return response()->json(['error' => 'Categoría de estilo no encontrada'], 404);
        }

        $categoria->nombre = $request->input('nombre');
        $categoria->estado = $request->input('estado', $categoria->estado);
        $categoria->save();
        
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'categoria_estilo_' . $categoria->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('categoria_estilos', $nombre, 'public');
            $categoria->imagen = url('/storage/' . $ruta);
            $categoria->save();
        }

        return response()->json(['message' => 'Categoría de estilo actualizada exitosamente'], 200);
    }

    public function mostrar(Request $request, $id)
    {
        $categoria = CategoriaEstilo::find($id);
        if (!$categoria) {
            return response()->json(['error' => 'Categoría de estilo no encontrada'], 404);
        }
        return response()->json(['categoria' => $categoria]);
    }

    public function eliminar(Request $request, $id)
    {
        $categoria = CategoriaEstilo::find($id);
        if (!$categoria) {
            return response()->json(['error' => 'Categoría de estilo no encontrada'], 404);
        }

        $categoria->delete();
        return response()->json(['message' => 'Categoría de estilo eliminada exitosamente'], 200);
    }

    public function eliminarLogico(Request $request, $id)
    {
        $categoria = CategoriaEstilo::find($id);
        if (!$categoria) {
            return response()->json(['error' => 'Categoría de estilo no encontrada'], 404);
        }

        $categoria->estado = 'Inactivo';
        $categoria->save();

        return response()->json(['message' => 'Categoría de estilo deshabilitada exitosamente'], 200);
    }
}

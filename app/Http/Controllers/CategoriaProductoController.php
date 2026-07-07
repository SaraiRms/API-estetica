<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriaProducto;
use Illuminate\Support\Facades\Validator;

class CategoriaProductoController extends Controller
{
    public function listado()
    {
        $categorias = CategoriaProducto::all();
        return response()->json(compact('categorias'));
    }

    public function crear()
    {
        return response()->json(['message' => 'Formulario de creación de categoría de producto']);
    }

    public function guardar(Request $request) {

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'estado' => 'nullable|string|in:Activo,Inactivo'
        ]); 

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $categoria = new CategoriaProducto();
        $categoria->nombre = $request->input('nombre');
        $categoria->estado = $request->input('estado', 'Activo');
        $categoria->save();
        if($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'categoria_producto_' . $categoria->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('categoria_productos', $nombre, 'public');
            $categoria->imagen = url('/storage/' . $ruta);
            $categoria->save();
        }

        return response()->json(['message' => 'Categoría de producto creada exitosamente'], 200);
    }

    public function editar(Request $request)
    {
        $id = $request->route('id');
        $categoria = CategoriaProducto::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de producto no encontrada'], 404);
        }
        return response()->json(['categoria' => $categoria]);
    }

    public function actualizar(Request $request, $id)
    {
        $categoria = CategoriaProducto::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de producto no encontrada'], 404);
        }

        $categoria->nombre = $request->input('nombre');
        $categoria->estado = $request->input('estado', $categoria->estado);
        $categoria->save();

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombre = 'categoria_producto_' . $categoria->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('categoria_productos', $nombre, 'public');
            $categoria->imagen = url('/storage/' . $ruta);
            $categoria->save();
        }

        return response()->json(['message' => 'Categoría de producto actualizada exitosamente'], 200);
    }

    public function mostrar(Request $request, $id)
    {
        $categoria = CategoriaProducto::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de producto no encontrada'], 404);
        }
        return response()->json(['categoria' => $categoria]);
    }

    public function eliminar(Request $request, $id)
    {
        $categoria = CategoriaProducto::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de producto no encontrada'], 404);
        }

        $categoria->delete();
        return response()->json(['message' => 'Categoría de producto eliminada exitosamente'], 200);
    }

    public function eliminarLogico(Request $request, $id)
    {
        $categoria = CategoriaProducto::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría de producto no encontrada'], 404);
        }

        $categoria->estado = 'Inactivo';
        $categoria->save();

        return response()->json(['message' => 'Categoría de producto deshabilitada exitosamente'], 200);
    }
}

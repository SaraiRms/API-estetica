<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\CategoriaServicio;
use App\Models\CategoriaProducto;
use App\Models\CategoriaEstilo;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de productos";
        $productos = Producto::with('categoria_servicios', 'categoria_productos', 'categoria_estilos')->get();
        return response()->json(compact('productos'));
     }

     public function crear() {
        $categoriasServicios = CategoriaServicio::all();
        $categoriasProductos = CategoriaProducto::all();
        $categoriasEstilos = CategoriaEstilo::all();
        return response()->json(compact(
            'categoriasServicios', 
            'categoriasProductos', 
            'categoriasEstilos'));
     }

     public function guardar(Request $request) {
        
    $validator = Validator::make($request->all(), [
        'nombre' => 'required|string|min:3|max:100',
        'precio' => 'required|numeric|min:0',
        'existencia' => 'required|integer|min:0',
        'descuento' => 'nullable|numeric|min:0|max:100',
        'estado' => 'required|in:Disponible,Agotado',
        'id_categoriaServicio' => 'nullable|exists:categoria_servicios,id',
        'id_categoriaProducto' => 'nullable|exists:categoria_productos,id',
        'id_categoriaEstilo' => 'nullable|exists:categoria_estilos,id',
        'imagen1' => 'nullable|image|max:2048',
        'imagen2' => 'nullable|image|max:2048',
        'imagen3' => 'nullable|image|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json(['message' => 'Error en la validación', 'errors' => $validator->errors()], 422);
    }

        $producto = new Producto();
        $producto->nombre = $validator->validated()['nombre'];
        $producto->precio = $validator->validated()['precio'];
        $producto->existencia = $validator->validated()['existencia'];
        $producto->descuento = $validator->validated()['descuento'] ?? null;
        $producto->estado = $validator->validated()['estado'];
        $producto->imagen1 = null;
        $producto->imagen2 = null;
        $producto->imagen3 = null;
        $producto->id_categoriaServicio = $validator->validated()['id_categoriaServicio'] ?? null;
        $producto->id_categoriaProducto = $validator->validated()['id_categoriaProducto'] ?? null;
        $producto->id_categoriaEstilo = $validator->validated()['id_categoriaEstilo'] ?? null;
        
        $producto->save();

        if ($request->hasFile('imagen1')) {
            $file = $request->file('imagen1');
            $nombre = 'producto_' . $producto->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('productos', $nombre, 'public');
            $producto->imagen1 = url('/storage/' . $ruta);
        }

         if ($request->hasFile('imagen2')) {
            $file = $request->file('imagen2');
            $nombre = 'producto_' . $producto->id . '_2.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('productos', $nombre, 'public');
            $producto->imagen2 = url('/storage/' . $ruta);
        }

        if ($request->hasFile('imagen3')) {
            $file = $request->file('imagen3');
            $nombre = 'producto_' . $producto->id . '_3.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('productos', $nombre, 'public');
            $producto->imagen3 = url('/storage/' . $ruta);
        }

         $producto->save();
        
        return response()->json(['message' => 'Producto creado exitosamente', 'producto' => $producto], 201);
     }

     public function editar(Request $request) {
        $id = $request->route('id');
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        $categoriasServicios = CategoriaServicio::all();
        $categoriasProductos = CategoriaProducto::all();
        $categoriasEstilos = CategoriaEstilo::all();
        return response()->json([
            'producto' => $producto,
            'categoriasServicios' => $categoriasServicios,
            'categoriasProductos' => $categoriasProductos,
            'categoriasEstilos' => $categoriasEstilos,
        ]);
     }

     public function actualizar(Request $request, $id) {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|min:3|max:100',
            'precio' => 'required|numeric|min:0',
            'existencia' => 'required|integer|min:0',
            'descuento' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|in:Disponible,Agotado',
            'id_categoriaServicio' => 'nullable|exists:categoria_servicios,id',
            'id_categoriaProducto' => 'nullable|exists:categoria_productos,id',
            'id_categoriaEstilo' => 'nullable|exists:categoria_estilos,id',
            'imagen1' => 'nullable|image|max:2048',
            'imagen2' => 'nullable|image|max:2048',
            'imagen3' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Error en la validación', 'errors' => $validator->errors()], 422);
        }

        $producto->nombre = $validator->validated()['nombre'];
        $producto->precio = $validator->validated()['precio'];
        $producto->existencia = $validator->validated()['existencia'];
        $producto->descuento = $validator->validated()['descuento'] ?? null;
        $producto->estado = $validator->validated()['estado'];
        $producto->id_categoriaServicio = $validator->validated()['id_categoriaServicio'] ?? null;
        $producto->id_categoriaProducto = $validator->validated()['id_categoriaProducto'] ?? null;
        $producto->id_categoriaEstilo = $validator->validated()['id_categoriaEstilo'] ?? null;

        $producto->save();

        if ($request->hasFile('imagen1')) {
            $file = $request->file('imagen1');
            $nombre = 'producto_' . $producto->id . '_1.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('productos', $nombre, 'public');
            $producto->imagen1 = url('/storage/' . $ruta);
        }

         if ($request->hasFile('imagen2')) {
            $file = $request->file('imagen2');
            $nombre = 'producto_' . $producto->id . '_2.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('productos', $nombre, 'public');
            $producto->imagen2 = url('/storage/' . $ruta);
        }

        if ($request->hasFile('imagen3')) {
            $file = $request->file('imagen3');
            $nombre = 'producto_' . $producto->id . '_3.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('productos', $nombre, 'public');
            $producto->imagen3 = url('/storage/' . $ruta);
        }

         $producto->save();

        return response()->json(['message' => 'Producto actualizado exitosamente', 'producto' => $producto]);
     }

     public function mostrar(Request $request, $id) {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        return response()->json(['producto' => $producto]);
     }

     public function eliminar(Request $request, $id) {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        $producto->delete();
        return response()->json(['message' => 'Producto eliminado exitosamente']);
     }

     public function eliminarLogico(Request $request, $id) {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        $producto->estado = 'Agotado';
        $producto->save();
        return response()->json(['message' => 'Producto eliminado lógicamente exitosamente']);
     }
}

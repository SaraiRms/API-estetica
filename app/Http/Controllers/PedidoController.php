<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Cliente;
use Illuminate\Support\Facades\Validator;

class PedidoController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de pedidos";
        $pedidos = Pedido::with('cliente')->get();
        return response()->json(compact('pedidos'));
     }

     public function crear() {
        $clientes = Cliente::all();
        return response()->json(compact('clientes'));
     }

     public function guardar(Request $request) {

      $validator = Validator::make($request->all(), [
            'id_cliente' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'iva' => 'required|numeric',
            'descuento' => 'required|numeric',
            'total' => 'required|numeric',
            'estado' => 'required|string|in:Pendiente,Pagado,Cancelado',
         ]);

         if ($validator->fails()) {
             return response()->json(['errors' => $validator->errors()], 422);
         }

         // crear pedido
        $pedido = new Pedido();
        $pedido->id_cliente = $request->input('id_cliente');
        $pedido->fecha = $request->input('fecha');
        $pedido->iva = $request->input('iva');
        $pedido->descuento = $request->input('descuento');
        $pedido->total = $request->input('total');
        $pedido->estado = $request->input('estado');
        
        $pedido->save();

        return response()->json(['message' => 'Pedido creado exitosamente', 'pedido' => $pedido], 200);
     }

     public function editar(Request $request) {
        $id = $request->route('id');
        $pedido = Pedido::find($id);
        if (!$pedido) {
            return response()->json(['error' => 'Pedido no encontrado'], 404);
        }
        $clientes = Cliente::all();
        return response()->json(compact('pedido', 'clientes'));
     }

     public function actualizar(Request $request, $id) {
        $pedido = Pedido::find($id);
        if (!$pedido) {
            return response()->json(['error' => 'Pedido no encontrado'], 404);
        }
        $pedido->id_cliente = $request->input('id_cliente');
        $pedido->fecha = $request->input('fecha');
        $pedido->iva = $request->input('iva');
        $pedido->descuento = $request->input('descuento');
        $pedido->total = $request->input('total');
        $pedido->estado = $request->input('estado');
        
        $pedido->save();

        return response()->json(['message' => 'Pedido actualizado exitosamente', 'pedido' => $pedido], 200);
     }

     public function mostrar(Request $request, $id) {
        $pedido = Pedido::with('cliente')->find($id);
        if (!$pedido) {
            return response()->json(['error' => 'Pedido no encontrado'], 404);
        }
        return response()->json(['message' => 'Detalles del pedido', 'pedido' => $pedido]);
     }

     public function eliminar(Request $request, $id) {
        $pedido = Pedido::find($id);
        if (!$pedido) {
            return response()->json(['error' => 'Pedido no encontrado'], 404);
        }
        $pedido->delete();
        return response()->json(['message' => 'Pedido eliminado exitosamente'], 200);
     }

     public function eliminarLogico(Request $request, $id) {
        $pedido = Pedido::find($id);
        if (!$pedido) {
            return response()->json(['error' => 'Pedido no encontrado'], 404);
        }
        $pedido->estado = 'Cancelado';
        $pedido->save();
        return response()->json(['message' => 'Pedido cancelado exitosamente'], 200);
     }
}

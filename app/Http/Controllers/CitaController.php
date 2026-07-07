<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Administrador;
use App\Models\Servicio;
use Illuminate\Support\Facades\Validator;

class CitaController extends Controller

{
    public function listado() {
        //return "Este es el listado de citas";
        $citas = Cita::with('cliente', 'administrador', 'servicio')->get();
        return response()->json(compact('citas'));
     }

     public function crear() {
        $clientes = Cliente::all();
        $administradores = Administrador::all();
        $servicios = Servicio::all();
        return response()->json([
            'message' => 'Formulario de creación de cita',
            'clientes' => $clientes,
            'administradores' => $administradores,
            'servicios' => $servicios,
        ]);
}

    public function guardar(Request $request) {

    $validator = Validator::make($request->all(), [
        'fecha' => 'required|date',
        'hora' => 'required|date_format:H:i',
        'id_cliente' => 'required|exists:clientes,id',
        'id_administrador' => 'required|exists:administradores,id',
        'id_servicio' => 'required|exists:servicios,id',
        'estado' => 'required|max:100',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $cita = new Cita();
    $cita->fecha = $request->input('fecha');
    $cita->hora = $request->input('hora');
    $cita->id_cliente = $request->input('id_cliente');
    $cita->id_administrador = $request->input('id_administrador');
    $cita->id_servicio = $request->input('id_servicio');
    $cita->estado = $request->input('estado');
    
    $cita->save();
    return response()->json(['message' => 'Cita agendada exitosamente'], 201); //201 Created
    }

    public function editar(Request $request) {
        $id = $request->route('id');
        $cita = Cita::find($id);
        if (!$cita) {
            return redirect('/citas')->with('error', 'Cita no encontrada');
        }
        $clientes = Cliente::all();
        $administradores = Administrador::all();
        $servicios = Servicio::all();
        return response()->json([
            'cita' => $cita,
            'clientes' => $clientes,
            'administradores' => $administradores,
            'servicios' => $servicios,
        ]);
    }

    public function actualizar(Request $request, $id) {
        $cita = Cita::find($id);
        if (!$cita) {
            return redirect('/citas')->with('error', 'Cita no encontrada');
        }
        $cita->fecha = $request->input('fecha');
        $cita->hora = $request->input('hora');
        $cita->id_cliente = $request->input('id_cliente');
        $cita->id_administrador = $request->input('id_administrador');
        $cita->id_servicio = $request->input('id_servicio');
        $cita->estado = $request->input('estado');
        
        $cita->save();
        
        return response()->json(['message' => 'Cita actualizada exitosamente', 'cita' => $cita], 200);
    }

    public function mostrar(Request $request, $id) {
        $cita = Cita::with('cliente', 'administrador', 'servicio')->find($id);
        if (!$cita) {
            return redirect('/citas')->with('error', 'Cita no encontrada');
        }
        return response()->json(['cita' => $cita], 200);
    }

    public function eliminar(Request $request) {
        $id = $request->route('id');
        $cita = Cita::find($id);
        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }
        $cita->delete();
        return response()->json(['message' => 'Cita eliminada exitosamente'], 200);
    }

    public function eliminarLogico(Request $request) {
        $id = $request->route('id');
        $cita = Cita::find($id);
        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }
        $cita->estado = 'cancelada';
        $cita->save();
        return response()->json(['message' => 'Cita cancelada exitosamente'], 200);
    }

}
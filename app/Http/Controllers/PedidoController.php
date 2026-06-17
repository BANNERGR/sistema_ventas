<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
// 🔴 NUEVAS LÍNEAS: Importa los Requests específicos para Pedido
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;

class PedidoController extends Controller
{
    public function index()
    {
        try {
            $datos = Pedido::with('cliente', 'empleado')->get(); // Suponiendo que tienes relaciones en tu modelo Pedido
            return response()->json(['success' => true, 'data' => $datos], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 🔴 CAMBIO AQUÍ: Ahora usa StorePedidoRequest para la validación de la creación
    public function store(StorePedidoRequest $request)
    {
        try {
            $dato = Pedido::create($request->all());
            return response()->json(['success' => true, 'message' => 'Pedido creado', 'data' => $dato], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        try {
            $dato = Pedido::with('cliente', 'empleado')->findOrFail($id); // Suponiendo relaciones
            return response()->json(['success' => true, 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    // 🔴 CAMBIO AQUÍ: Ahora usa UpdatePedidoRequest para la validación de la actualización
    public function update(UpdatePedidoRequest $request, $id)
    {
        try {
            $dato = Pedido::findOrFail($id);
            $dato->update($request->all());
            return response()->json(['success' => true, 'message' => 'Pedido actualizado', 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $dato = Pedido::findOrFail($id);
            $dato->delete();
            return response()->json(['success' => true, 'message' => 'Pedido eliminado'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }
}
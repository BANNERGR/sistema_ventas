<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use Illuminate\Http\Request;
// ✅ Importaciones corregidas
use App\Http\Requests\StoreDetallePedidoRequest;
use App\Http\Requests\UpdateDetallePedidoRequest;

class DetallePedidoController extends Controller
{
    // Función para ver detalles por ID de pedido
    public function porPedido($id_pedido)
    {
        try {
            $detalles = DetallePedido::where('id_pedido', $id_pedido)->with('producto')->get();
            return response()->json(['success' => true, 'data' => $detalles], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function index()
    {
        try {
            $datos = DetallePedido::with('pedido', 'producto')->get();
            return response()->json(['success' => true, 'data' => $datos], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(StoreDetallePedidoRequest $request)
    {
        try {
            $dato = DetallePedido::create($request->all());
            return response()->json(['success' => true, 'message' => 'Detalle de pedido creado', 'data' => $dato], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        try {
            $dato = DetallePedido::with('pedido', 'producto')->findOrFail($id);
            return response()->json(['success' => true, 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    public function update(UpdateDetallePedidoRequest $request, $id)
    {
        try {
            $dato = DetallePedido::findOrFail($id);
            $dato->update($request->all());
            return response()->json(['success' => true, 'message' => 'Detalle de pedido actualizado', 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $dato = DetallePedido::findOrFail($id);
            $dato->delete();
            return response()->json(['success' => true, 'message' => 'Detalle de pedido eliminado'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }
}
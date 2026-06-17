<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;
// ✅ Importaciones corregidas
use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;

class VentaController extends Controller
{
    public function index()
    {
        try {
            $datos = Venta::with('pedido', 'empleado')->get();
            return response()->json(['success' => true, 'data' => $datos], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(StoreVentaRequest $request)
    {
        try {
            $dato = Venta::create($request->all());
            return response()->json(['success' => true, 'message' => 'Venta registrada', 'data' => $dato], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        try {
            $dato = Venta::with('pedido', 'empleado')->findOrFail($id);
            return response()->json(['success' => true, 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    public function update(UpdateVentaRequest $request, $id)
    {
        try {
            $dato = Venta::findOrFail($id);
            $dato->update($request->all());
            return response()->json(['success' => true, 'message' => 'Venta actualizada', 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $dato = Venta::findOrFail($id);
            $dato->delete();
            return response()->json(['success' => true, 'message' => 'Venta eliminada'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }
}
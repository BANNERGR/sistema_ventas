<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
// ✅ Importación correcta
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

class ProductoController extends Controller
{
    public function index()
    {
        try {
            $datos = Producto::all();
            return response()->json(['success' => true, 'data' => $datos], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(StoreProductoRequest $request)
    {
        try {
            $dato = Producto::create($request->all());
            return response()->json(['success' => true, 'message' => 'Producto creado', 'data' => $dato], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        try {
            $dato = Producto::findOrFail($id);
            return response()->json(['success' => true, 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    public function update(UpdateProductoRequest $request, $id)
    {
        try {
            $dato = Producto::findOrFail($id);
            $dato->update($request->all());
            return response()->json(['success' => true, 'message' => 'Producto actualizado', 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $dato = Producto::findOrFail($id);
            $dato->delete();
            return response()->json(['success' => true, 'message' => 'Producto eliminado'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
// 🔴 NUEVAS LÍNEAS: Importa los Requests específicos para Cliente
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;

class ClienteController extends Controller
{
    public function index()
    {
        try {
            $datos = Cliente::all();
            return response()->json(['success' => true, 'data' => $datos], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 🔴 CAMBIO AQUÍ: Ahora usa StoreClienteRequest para la validación de la creación
    public function store(StoreClienteRequest $request)
    {
        try {
            // La validación ya se realizó automáticamente por StoreClienteRequest
            $dato = Cliente::create($request->all());
            return response()->json(['success' => true, 'message' => 'Cliente creado', 'data' => $dato], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        try {
            $dato = Cliente::findOrFail($id);
            return response()->json(['success' => true, 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    // 🔴 CAMBIO AQUÍ: Ahora usa UpdateClienteRequest para la validación de la actualización
    public function update(UpdateClienteRequest $request, $id)
    {
        try {
            $dato = Cliente::findOrFail($id);
            $dato->update($request->all());
            return response()->json(['success' => true, 'message' => 'Cliente actualizado', 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $dato = Cliente::findOrFail($id);
            $dato->delete();
            return response()->json(['success' => true, 'message' => 'Cliente eliminado'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }
}
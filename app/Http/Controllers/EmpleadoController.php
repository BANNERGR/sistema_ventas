<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
// 🔴 NUEVAS LÍNEAS: Importa los Requests específicos para Empleado
use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;

class EmpleadoController extends Controller
{
    public function index()
    {
        try {
            $datos = Empleado::all();
            return response()->json(['success' => true, 'data' => $datos], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 🔴 CAMBIO AQUÍ: Ahora usa StoreEmpleadoRequest para la validación de la creación
    public function store(StoreEmpleadoRequest $request)
    {
        try {
            $dato = Empleado::create($request->all());
            return response()->json(['success' => true, 'message' => 'Empleado creado', 'data' => $dato], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        try {
            $dato = Empleado::findOrFail($id);
            return response()->json(['success' => true, 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    // 🔴 CAMBIO AQUÍ: Ahora usa UpdateEmpleadoRequest para la validación de la actualización
    public function update(UpdateEmpleadoRequest $request, $id)
    {
        try {
            $dato = Empleado::findOrFail($id);
            $dato->update($request->all());
            return response()->json(['success' => true, 'message' => 'Empleado actualizado', 'data' => $dato], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $dato = Empleado::findOrFail($id);
            $dato->delete();
            return response()->json(['success' => true, 'message' => 'Empleado eliminado'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PersonaController extends Controller
{
    // Obtener todas las personas
    public function index()
    {
        $personas = Persona::latest()->get();
        return response()->json($personas, 200);
    }

    // Guardar nueva persona
    public function store(Request $request)
    {
        // Reglas de validación exactas
        $validator = Validator::make($request->all(), [
            'ci'           => 'required|string|max:20|unique:personas', // Ajustado al tamaño de tu BD
            'nombre'       => 'required|string|max:100',
            'apellido'     => 'required|string|max:100',
            'direccion'    => 'nullable|string|max:255',
            'telefono'     => 'nullable|string|max:20',
            'correo'       => 'nullable|email|max:150',
            'tipo_persona' => 'required|in:cliente,proveedor,empleado'
        ], [
            // Mensajes en español claros
            'ci.required' => 'El CI es obligatorio',
            'ci.unique' => 'Este CI ya está registrado en el sistema',
            'ci.max' => 'El CI no puede tener más de 20 caracteres',
            'nombre.required' => 'El nombre es obligatorio',
            'apellido.required' => 'El apellido es obligatorio',
            'correo.email' => 'El correo electrónico no tiene un formato válido',
            'tipo_persona.required' => 'El tipo de persona es obligatorio',
            'tipo_persona.in' => 'El tipo de persona debe ser exactamente: cliente, proveedor o empleado'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en los datos ingresados',
                'errors'  => $validator->errors()
            ], 422);
        }

        $persona = Persona::create($request->all());

        return response()->json([
            'message' => '✅ Persona guardada correctamente',
            'data'    => $persona
        ], 201);
    }

    // Mostrar una persona
    public function show($id)
    {
        try {
            $persona = Persona::findOrFail($id);
            return response()->json($persona, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Persona no encontrada'], 404);
        }
    }

    // Actualizar persona
    public function update(Request $request, $id)
    {
        try {
            $persona = Persona::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'ci'           => 'required|string|max:20|unique:personas,ci,' . $persona->id,
                'nombre'       => 'required|string|max:100',
                'apellido'     => 'required|string|max:100',
                'direccion'    => 'nullable|string|max:255',
                'telefono'     => 'nullable|string|max:20',
                'correo'       => 'nullable|email|max:150',
                'tipo_persona' => 'required|in:cliente,proveedor,empleado'
            ], [
                'ci.required' => 'El CI es obligatorio',
                'ci.unique' => 'Este CI ya está registrado en otra persona',
                'nombre.required' => 'El nombre es obligatorio',
                'apellido.required' => 'El apellido es obligatorio',
                'correo.email' => 'El correo electrónico no tiene un formato válido',
                'tipo_persona.required' => 'El tipo de persona es obligatorio',
                'tipo_persona.in' => 'El tipo de persona debe ser: cliente, proveedor o empleado'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Error en los datos ingresados',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $persona->update($request->all());

            return response()->json([
                'message' => '✅ Persona actualizada correctamente',
                'data'    => $persona
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'No se encontró la persona para actualizar'], 404);
        }
    }

    // Eliminar persona
    public function destroy($id)
    {
        try {
            $persona = Persona::findOrFail($id);
            $persona->delete();

            return response()->json([
                'message' => '✅ Persona eliminada correctamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'No se pudo eliminar la persona, no existe'], 404);
        }
    }
}
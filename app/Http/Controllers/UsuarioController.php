<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // Obtener todos los usuarios
    public function index()
    {
        $usuarios = Usuario::latest()->get();
        return response()->json($usuarios, 200);
    }

    // Guardar nuevo usuario
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre'   => 'required|string|max:100',
            'correo'   => 'required|email|max:150|unique:usuarios',
            'password' => 'required|string|min:6',
            'rol'      => 'required|in:admin,vendedor'
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'correo.required' => 'El correo es obligatorio',
            'correo.email'    => 'El formato del correo no es válido',
            'correo.unique'   => 'Este correo ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.min'    => 'La contraseña debe tener al menos 6 caracteres',
            'rol.required'    => 'El rol es obligatorio',
            'rol.in'          => 'El rol debe ser: admin o vendedor'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en los datos',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Encriptamos la contraseña antes de guardar
        $usuario = Usuario::create([
            'nombre'   => $request->nombre,
            'correo'   => $request->correo,
            'password' => Hash::make($request->password),
            'rol'      => $request->rol
        ]);

        return response()->json([
            'message' => '✅ Usuario guardado correctamente',
            'data'    => $usuario
        ], 201);
    }

    // Mostrar un solo usuario
    public function show($id)
    {
        try {
            $usuario = Usuario::findOrFail($id);
            return response()->json($usuario, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
    }

    // Actualizar usuario
    public function update(Request $request, $id)
    {
        try {
            $usuario = Usuario::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nombre'   => 'required|string|max:100',
                'correo'   => 'required|email|max:150|unique:usuarios,correo,' . $usuario->id,
                'password' => 'nullable|string|min:6',
                'rol'      => 'required|in:admin,vendedor'
            ], [
                'nombre.required' => 'El nombre es obligatorio',
                'correo.required' => 'El correo es obligatorio',
                'correo.email'    => 'El formato del correo no es válido',
                'correo.unique'   => 'Este correo ya está registrado',
                'password.min'    => 'La contraseña debe tener al menos 6 caracteres',
                'rol.required'    => 'El rol es obligatorio',
                'rol.in'          => 'El rol debe ser: admin o vendedor'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Error en los datos',
                    'errors'  => $validator->errors()
                ], 422);
            }

            // Si enviaron nueva contraseña, la encriptamos
            $datos = $request->only(['nombre', 'correo', 'rol']);
            if ($request->filled('password')) {
                $datos['password'] = Hash::make($request->password);
            }

            $usuario->update($datos);

            return response()->json([
                'message' => '✅ Usuario actualizado correctamente',
                'data'    => $usuario
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
    }

    // Eliminar usuario
    public function destroy($id)
    {
        try {
            $usuario = Usuario::findOrFail($id);
            $usuario->delete();

            return response()->json([
                'message' => '✅ Usuario eliminado correctamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'No se pudo eliminar el usuario'], 404);
        }
    }
}
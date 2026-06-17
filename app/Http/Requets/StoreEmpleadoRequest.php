<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpleadoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre'  => 'required|string|max:255',
            'cargo'   => 'required|string|max:100',
            'telefono'=> 'required|string|max:20'
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre es obligatorio',
            'cargo.required' => 'El cargo es obligatorio',
            'telefono.required' => 'El teléfono es obligatorio'
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePedidoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id_cliente'    => 'required|integer|exists:cliente,id_cliente',
            'id_empleado'   => 'required|integer|exists:empleado,id_empleado',
            'metodo_de_pago'=> 'required|string|max:100',
            'fecha_hora'    => 'required|date',
            'total'         => 'required|numeric|min:0'
        ];
    }

    public function messages()
    {
        return [
            'id_cliente.required' => 'El cliente es obligatorio',
            'id_cliente.exists'   => 'El cliente no existe en la base de datos',
            'id_empleado.required' => 'El empleado es obligatorio',
            'id_empleado.exists'   => 'El empleado no existe en la base de datos',
            'metodo_de_pago.required' => 'El método de pago es obligatorio',
            'fecha_hora.required' => 'La fecha y hora son obligatorias',
            'total.required' => 'El total es obligatorio'
        ];
    }
}
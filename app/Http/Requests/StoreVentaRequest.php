<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVentaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id_pedido'   => 'required|integer|exists:pedido,id_pedido',
            'id_empleado' => 'required|integer|exists:empleado,id_empleado',
            'fecha_hora'  => 'required|date',
            'total'       => 'required|numeric|min:0'
        ];
    }

    public function messages()
    {
        return [
            'id_pedido.required' => 'El pedido es obligatorio',
            'id_pedido.exists'   => 'El pedido no existe',
            'id_empleado.required' => 'El empleado es obligatorio',
            'id_empleado.exists'   => 'El empleado no existe',
            'fecha_hora.required' => 'La fecha es obligatoria',
            'total.required' => 'El total es obligatorio'
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVentaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id_pedido'   => 'integer|exists:pedido,id_pedido',
            'id_empleado' => 'integer|exists:empleado,id_empleado',
            'fecha_hora'  => 'date',
            'total'       => 'numeric|min:0'
        ];
    }
}
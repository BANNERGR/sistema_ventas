<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePedidoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id_cliente'    => 'integer|exists:cliente,id_cliente',
            'id_empleado'   => 'integer|exists:empleado,id_empleado',
            'metodo_de_pago'=> 'string|max:100',
            'fecha_hora'    => 'date',
            'total'         => 'numeric|min:0'
        ];
    }
}
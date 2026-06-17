<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDetallePedidoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id_pedido'  => 'integer|exists:pedido,id_pedido',
            'id_producto'=> 'integer|exists:producto,id_producto',
            'cantidad'   => 'integer|min:1',
            'subtotal'   => 'numeric|min:0'
        ];
    }
}
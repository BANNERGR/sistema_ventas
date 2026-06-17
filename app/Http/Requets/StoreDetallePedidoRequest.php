<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDetallePedidoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id_pedido'  => 'required|integer|exists:pedido,id_pedido',
            'id_producto'=> 'required|integer|exists:producto,id_producto',
            'cantidad'   => 'required|integer|min:1',
            'subtotal'   => 'required|numeric|min:0'
        ];
    }

    public function messages()
    {
        return [
            'id_pedido.required' => 'El pedido es obligatorio',
            'id_pedido.exists'   => 'El pedido no existe',
            'id_producto.required' => 'El producto es obligatorio',
            'id_producto.exists'   => 'El producto no existe',
            'cantidad.required' => 'La cantidad es obligatoria',
            'subtotal.required' => 'El subtotal es obligatorio'
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre'  => 'string|max:255',
            'precio'  => 'numeric|min:0',
            'stock'   => 'integer|min:0'
        ];
    }
}
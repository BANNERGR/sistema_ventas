<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre'    => 'string|max:255',
            'telefono'  => 'string|max:20',
            'direccion' => 'string|max:255'
        ];
    }
}
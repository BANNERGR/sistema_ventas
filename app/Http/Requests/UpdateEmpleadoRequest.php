<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmpleadoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre'  => 'string|max:255',
            'cargo'   => 'string|max:100',
            'telefono'=> 'string|max:20'
        ];
    }
}
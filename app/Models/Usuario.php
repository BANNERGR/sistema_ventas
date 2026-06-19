<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // 👇 Campos que se pueden llenar y guardar en la base de datos
    protected $fillable = [
        'nombre',
        'correo',
        'password',
        'rol'
    ];

    // 👇 Campos que NO se mostrarán en las respuestas JSON (por seguridad)
    protected $hidden = [
        'password'
    ];
}
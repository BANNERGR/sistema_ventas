<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'Cliente';
    protected $primaryKey = 'id_cliente';
    public $timestamps = false; // porque la tabla no tiene estos campos

    protected $fillable = [
        'nombre',
        'telefono',
        'direccion'
    ];

    protected $casts = [
        
    ];
}
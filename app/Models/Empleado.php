<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'Empleado';
    protected $primaryKey = 'id_empleado';
    public $timestamps = false; // porque la tabla no tiene estos campos

    protected $fillable = [
        'nombre',
        'cargo',
        'telefono'
    ];

    protected $casts = [
        
    ];
}
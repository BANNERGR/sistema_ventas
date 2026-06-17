<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'Producto';
    protected $primaryKey = 'id_producto';
    public $timestamps = false; // porque la tabla no tiene estos campos

    protected $fillable = [
        'nombre',
        'precio'
    ];

    protected $casts = [
        'precio' => 'decimal:2'
    ];
}
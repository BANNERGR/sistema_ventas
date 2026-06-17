<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    // NOMBRE EXACTO DE LA TABLA
    protected $table = 'pedido';

    // 🔴 NOMBRE EXACTO DE TU LLAVE PRIMARIA (LO QUE FALTABA)
    protected $primaryKey = 'id_pedido';

    // CAMPOS PERMITIDOS
    protected $fillable = [
        'id_cliente',
        'id_empleado',
        'metodo_de_pago',
        'fecha_hora',
        'total'
    ];
}
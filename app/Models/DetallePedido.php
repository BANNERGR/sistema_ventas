<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    use HasFactory;

    // 🔴 NOMBRE EXACTO DE TU TABLA
    protected $table = 'detalle_pedido';

    // 🔴 TU LLAVE PRIMARIA
    protected $primaryKey = 'id_detalle';

    // 🔴 CAMPOS PERMITIDOS
    protected $fillable = [
        'id_pedido',
        'id_producto',
        'cantidad',
        'precio'
    ];

    // 🔴 RELACIONES CORRECTAS (ASÍ FUNCIONA)
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }
}
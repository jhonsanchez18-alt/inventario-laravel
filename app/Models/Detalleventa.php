<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detalleventa extends Model
{
    protected $table = 'detalleventas';
    protected $fillable = [
        'venta_id',
        'producto_id',
        'cantidad',
        'precio',
        'subtotal',
    ];

    // Relación de muchos a uno con la venta
    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    // Relación de muchos a uno con el producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}

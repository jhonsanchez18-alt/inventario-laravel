<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detallecompra extends Model
{
    protected $table = 'detallecompras';
    protected $fillable = [
        'compra_id',
        'producto_id',
        'cantidad',
        'precio',
        'subtotal',
    ];

    // Relación de muchos a uno con la compra
    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    // Relación de muchos a uno con el producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}

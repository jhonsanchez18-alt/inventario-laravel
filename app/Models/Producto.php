<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio_compra',
        'precio_venta',
        'stock',
        'categoria_id',
    ];
    // Relación de muchos a uno con la categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    //relación uno a muchos con el detalle de venta
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}

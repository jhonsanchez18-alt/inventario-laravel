<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimientoinventario extends Model
{
     protected $table = 'movimientos_inventario';

    protected $fillable = [
        'producto_id',
        'tipo_movimiento',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'descripcion',
        'usuario_id'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}

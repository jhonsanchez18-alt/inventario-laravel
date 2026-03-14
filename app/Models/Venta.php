<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $fillable = [
        'cliente_id',
        'numero_factura',
        'fecha',
        'medio_pago',
        'subtotal',
        'impuesto',
        'total',
        'estado',
    ];

    // Relación de muchos a uno con el cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Relación de uno a muchos con el detalle de venta
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    //Relacion de uno a muchos con usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}

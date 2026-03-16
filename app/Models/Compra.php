<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    
    protected $fillable = [
        'user_id',
        'proveedor_id',
        'fecha',
        'total',
    ];

    // Relación de muchos a uno con proveedores
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
    // Relación de uno a muchos con detalles de compra
    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class);
    }
    //Relacion de muchos a uno con usuarios
    public function user()  
    {
        return $this->belongsTo(User::class);
    }   
}

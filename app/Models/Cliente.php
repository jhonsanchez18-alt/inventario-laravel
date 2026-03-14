<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $fillable = [
        'nombre', 
        'documento',
        'telefono',
        'email', 
        'direccion'
        ];

    // Relación de uno a muchos con ventas
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}

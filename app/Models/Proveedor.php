<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $fillable = [
        'nombre',
        'telefono',
        'direccion',
        'email',
    ];

    // Relación de uno a muchos con productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}

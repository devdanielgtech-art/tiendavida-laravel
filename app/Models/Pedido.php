<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_nombre',
        'cliente_telefono',
        'cliente_direccion',
        'productos',
        'total',
        'estado',
        'observacion'  // Este campo se mantiene como 'observacion' pero lo mostramos como 'Mensaje'
    ];

    public function getProductosArrayAttribute()
    {
        return json_decode($this->productos, true);
    }
}
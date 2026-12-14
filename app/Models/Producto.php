<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'producto_marca',
        'producto_modelo',
        'producto_descripcion',
        'producto_anio',
        'producto_color',
        'producto_precio',
        'producto_cantidad',
        'producto_imagen',
        'producto_estado',
        'categoria_id'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function estaDisponible()
    {
        return $this->producto_cantidad > 0 && $this->producto_estado === 'ACTIVO';
    }

    public function getNombreCompletoAttribute()
    {
        return $this->producto_marca . ' ' . $this->producto_modelo;
    }
}
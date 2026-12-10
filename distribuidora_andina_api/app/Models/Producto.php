<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['nombre', 'sku', 'precio_cop', 'stock', 'activo'];

    protected $casts = [
        'precio_cop' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}

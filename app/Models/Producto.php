<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Estos campos se pueden llenar masivamente
    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'precio',
        'stock',
        'codigo_barras'
    ];

    // Convertir tipos de datos
    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer'
    ];
}